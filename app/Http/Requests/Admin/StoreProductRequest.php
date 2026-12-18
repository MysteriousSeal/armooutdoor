<?php

namespace App\Http\Requests\Admin;

use App\Models\Product;
use App\Models\ProductVariant;
use App\Rules\UniqueCatalogIdentifier;
use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    /**
     * The weight a product photo may arrive at, in kilobytes, whichever slot
     * it lands in. Named once because the cover, the gallery and a variant's
     * photos go through the same pipeline afterwards: three numbers side by
     * side would drift, and a cover refused where a gallery photo passes
     * reads as a bug rather than a rule.
     *
     * Ten megabytes leaves room for the 2500 px masters; the stored copy is
     * brought down to ImageThumbnailer::MAIN_SIZE whatever arrives, so this
     * governs the upload alone, never what the shop serves.
     */
    public const PHOTO_MAX_KB = 10240;

    public function authorize(): bool
    {
        return $this->user()?->isAdmin() === true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $product = $this->route('product');

        return [
            'name' => ['required', 'string', 'max:120'],
            'meta_title' => ['nullable', 'string', 'max:70'],
            'meta_description' => ['nullable', 'string', 'max:160'],
            'brand' => ['nullable', 'string', 'max:80'],
            'description' => ['required', 'string', 'max:50000'],
            'category_id' => ['required', 'exists:categories,id'],
            'supplier_id' => ['nullable', 'exists:suppliers,id'],
            'available_at_supplier' => ['sometimes', 'boolean'],
            'supplier_product_url' => ['nullable', 'url', 'max:2048'],
            'supplier_reference' => ['nullable', 'string', 'max:120'],
            'supplier_price' => ['nullable', 'numeric', 'min:0', 'max:99999.99'],
            'markup_percent' => ['nullable', 'numeric', 'min:0', 'max:1000'],
            'price' => ['required', 'numeric', 'min:0', 'max:99999.99'],
            'quantity' => ['sometimes', 'integer', 'min:0', 'max:99999'],
            'weight_grams' => ['nullable', 'integer', 'min:0', 'max:99999'],
            'carrier_ids' => ['nullable', 'array'],
            'carrier_ids.*' => ['integer', 'exists:carriers,id'],
            'is_active' => ['sometimes', 'boolean'],
            'age_restricted' => ['sometimes', 'boolean'],
            'image_may_vary' => ['sometimes', 'boolean'],
            'sku' => [
                'nullable',
                'string',
                'max:64',
                new UniqueCatalogIdentifier('sku', $product?->id),
            ],
            'gtin' => [
                'nullable',
                'string',
                'regex:/^(\d{8}|\d{12,14})$/',
                new UniqueCatalogIdentifier('gtin', $product?->id),
            ],
            'characteristic_label' => ['nullable', 'array'],
            'characteristic_label.*' => ['nullable', 'string', 'max:120'],
            'characteristic_value' => ['nullable', 'array'],
            'characteristic_value.*' => ['nullable', 'string', 'max:500'],
            'filter_label' => ['nullable', 'array'],
            'filter_label.*' => ['nullable', 'string', 'max:120'],
            'filter_value' => ['nullable', 'array'],
            'filter_value.*' => ['nullable', 'string', 'max:500'],
            'image_file' => ['nullable', 'image', 'max:'.self::PHOTO_MAX_KB],
            'gallery_images' => ['nullable', 'array'],
            'gallery_images.*' => ['image', 'max:'.self::PHOTO_MAX_KB],
            'remove_gallery_images' => ['nullable', 'array'],
            'remove_gallery_images.*' => ['integer'],
            'remove_main' => ['sometimes', 'boolean'],
            'gallery_order' => ['nullable', 'string'],

            'variants' => ['nullable', 'array'],
            'variants.*.id' => ['nullable', 'integer'],
            'variants.*._delete' => ['nullable', 'boolean'],
            'variants.*.attributes_text' => ['nullable', 'string', 'max:500'],
            'variants.*.sku' => ['nullable', 'string', 'max:64'],
            'variants.*.gtin' => ['nullable', 'string', 'regex:/^(\d{8}|\d{12,14})$/'],
            'variants.*.price' => ['nullable', 'numeric', 'min:0', 'max:99999.99'],
            'variants.*.quantity' => ['nullable', 'integer', 'min:0', 'max:99999'],
            'variants.*.is_active' => ['nullable', 'boolean'],
            'variants.*.remove_images' => ['nullable', 'array', 'max:'.count(ProductVariant::PHOTO_COLUMNS)],
            'variants.*.remove_images.*' => ['nullable', 'boolean'],
            'variants.*.supplier_id' => ['nullable', 'exists:suppliers,id'],
            'variants.*.available_at_supplier' => ['nullable', 'boolean'],
            'variants.*.supplier_reference' => ['nullable', 'string', 'max:120'],
            'variants.*.supplier_product_url' => ['nullable', 'url', 'max:2048'],
            'variant_images' => ['nullable', 'array'],
            'variant_images.*' => ['nullable', 'array', 'max:'.count(ProductVariant::PHOTO_COLUMNS)],
            'variant_images.*.*' => ['nullable', 'image', 'max:'.self::PHOTO_MAX_KB],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator): void {
            $product = $this->route('product');

            if ($product === null
                && ! $this->hasFile('image_file')
                && ! $this->hasFile('gallery_images')) {
                $validator->errors()->add('gallery_images', 'Add at least one product photo.');
            }

            $this->validateVariantUniqueness($validator, $product);
        });
    }

    private function validateVariantUniqueness($validator, ?Product $product): void
    {
        $rows = (array) $this->input('variants', []);

        foreach (['sku', 'gtin'] as $field) {
            $seen = [];

            foreach ($rows as $index => $row) {
                if (! empty($row['_delete'])) {
                    continue;
                }

                $variantId = filled($row['id'] ?? null) ? (int) $row['id'] : null;

                $value = trim((string) ($row[$field] ?? ''));

                if ($value === '') {
                    continue;
                }

                if (isset($seen[$value])) {
                    $validator->errors()->add("variants.{$index}.{$field}", 'This '.strtoupper($field).' is already used by another variant below.');

                    continue;
                }

                $seen[$value] = true;

                (new UniqueCatalogIdentifier($field, $product?->id, $variantId))->validate(
                    "variants.{$index}.{$field}",
                    $value,
                    fn (string $message) => $validator->errors()->add(
                        "variants.{$index}.{$field}",
                        str_replace(':attribute', strtoupper($field), $message),
                    ),
                );
            }
        }
    }
}
