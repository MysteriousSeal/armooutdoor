<?php

namespace App\Http\Controllers\Admin;

use App\Enums\StockMovementReason;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreProductRequest;
use App\Models\AdminActivityLog;
use App\Models\Carrier;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductSlug;
use App\Models\ProductVariant;
use App\Models\PurchaseOrderItem;
use App\Models\StockMovement;
use App\Models\Supplier;
use App\Support\Csv;
use App\Support\Ean13;
use App\Support\HtmlSanitizer;
use App\Support\ImageThumbnailer;
use App\Support\StockContext;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ProductController extends Controller
{
    /** Enough for a marketplace listing without doubling the file. */
    private const COVER_JPEG_QUALITY = 90;

    private const SORTS = ['id-asc', 'id-desc', 'name-asc', 'name-desc', 'stock-asc', 'stock-desc', 'supplier-asc', 'supplier-desc', 'price-asc', 'price-desc'];

    private const DEFAULT_SORT = 'id-desc';

    /** @var array<string, list<int>> Memo for seoFailingIds() — asked twice per request (count, then tab). */
    private array $seoFailingIds = [];

    /** @var list<int>|null Memo for priceMismatchIds(), asked for the count and then the tab. */
    private ?array $priceMismatchIds = null;

    private const SORT_COOKIE = 'admin_products_sort_v2';

    /** The number of photos every product should have. */
    private const PHOTO_GOAL = 5;

    public function index(Request $request): Response
    {
        $search = trim((string) $request->query('search', ''));
        $categorySlug = (string) $request->query('category', '');
        $supplierId = $request->filled('supplier') ? (int) $request->query('supplier') : null;
        $ai = in_array($request->query('ai'), ['reviewed', 'pending'], true)
            ? (string) $request->query('ai')
            : '';
        $seo = in_array($request->query('seo'), ['ok', 'off'], true)
            ? (string) $request->query('seo')
            : '';
        $fullPhotos = in_array($request->query('photos'), ['yes', 'no'], true)
            ? (string) $request->query('photos')
            : '';
        $variants = in_array($request->query('variants'), ['yes', 'no'], true)
            ? (string) $request->query('variants')
            : '';
        $tab = in_array($request->query('tab'), ['active', 'disabled', 'in-stock', 'restocking', 'at-supplier', 'out-of-stock', 'no-sku', 'no-gtin', 'no-weight', 'no-image', 'few-images', 'no-seo', 'price-mismatch'], true)
            ? (string) $request->query('tab')
            : 'active';

        // An explicit ?sort= always wins; otherwise fall back to the last
        // sort remembered from a previous visit, via cookie.
        $sort = in_array($request->query('sort'), self::SORTS, true)
            ? (string) $request->query('sort')
            : (in_array($request->cookie(self::SORT_COOKIE), self::SORTS, true) ? $request->cookie(self::SORT_COOKIE) : self::DEFAULT_SORT);

        $products = $this->filteredProductsQuery($search, $categorySlug, $tab, $supplierId, $ai, $seo, $fullPhotos, $variants)
            // The discount rides along: the list prints it on every row that
            // has one, and asking per row is twenty queries a page.
            ->with('category', 'supplier', 'discount', 'variants.supplier')
            // The gallery count feeds shopImageCount() without a query per row.
            ->withCount('variants', 'images')
            ->tap(fn ($query) => $this->applyProductSort($query, $sort))
            ->paginate(24)
            ->withQueryString();

        return response()->view('admin.products.index', [
            'products' => $products,
            'averageCosts' => Product::averagePurchaseCostsInclVatCents($products->pluck('id')),
            'tab' => $tab,
            'sort' => $sort,
            'productCount' => Product::query()->count(),
            'activeCount' => Product::query()->where('is_active', true)->count(),
            'disabledCount' => Product::query()->where('is_active', false)->count(),
            'inStockCount' => Product::query()->tap(fn ($query) => $this->inStock($query))->count(),
            'restockingCount' => Product::query()->tap(fn ($query) => $this->restocking($query))->count(),
            'atSupplierCount' => Product::query()->tap(fn ($query) => $this->atSupplier($query))->count(),
            'outOfStockCount' => Product::query()->tap(fn ($query) => $this->outOfStock($query))->count(),
            'noSkuCount' => Product::query()->tap(fn ($query) => $this->missingSku($query))->count(),
            'noGtinCount' => Product::query()->tap(fn ($query) => $this->missingGtin($query))->count(),
            'noWeightCount' => Product::query()->where('is_active', true)->where(fn ($query) => $query->whereNull('weight_grams')->orWhere('weight_grams', 0))->count(),
            'oneImageCount' => Product::query()->where('is_active', true)->doesntHave('images')->count(),
            'fewImagesCount' => Product::query()->tap(fn ($query) => $this->fewImages($query))->count(),
            'photoStats' => $this->activePhotoStats(),
            'fullPhotosStats' => $this->activeFullPhotosStats(),
            'sharpPhotoStats' => $this->activeSharpPhotoStats(),
            'noSeoCount' => count($this->seoFailingIds()),
            'priceMismatchCount' => count($this->priceMismatchIds()),
            'categories' => $this->categoryOptions(),
            'suppliers' => Supplier::query()->orderBy('name')->get(),
            'search' => $search,
            'categorySlug' => $categorySlug,
            'supplierId' => $supplierId,
            'ai' => $ai,
            'seo' => $seo,
            'fullPhotos' => $fullPhotos,
            'variants' => $variants,
        ])->cookie(self::SORT_COOKIE, $sort, 60 * 24 * 365);
    }

    public function export(Request $request): StreamedResponse
    {
        $search = trim((string) $request->query('search', ''));
        $categorySlug = (string) $request->query('category', '');
        $supplierId = $request->filled('supplier') ? (int) $request->query('supplier') : null;
        $ai = in_array($request->query('ai'), ['reviewed', 'pending'], true)
            ? (string) $request->query('ai')
            : '';
        $seo = in_array($request->query('seo'), ['ok', 'off'], true)
            ? (string) $request->query('seo')
            : '';
        $fullPhotos = in_array($request->query('photos'), ['yes', 'no'], true)
            ? (string) $request->query('photos')
            : '';
        $variants = in_array($request->query('variants'), ['yes', 'no'], true)
            ? (string) $request->query('variants')
            : '';
        $tab = in_array($request->query('tab'), ['active', 'disabled', 'in-stock', 'at-supplier', 'out-of-stock', 'no-sku', 'no-gtin', 'no-weight', 'no-image', 'few-images', 'no-seo', 'price-mismatch'], true)
            ? (string) $request->query('tab')
            : 'active';

        $products = $this->filteredProductsQuery($search, $categorySlug, $tab, $supplierId, $ai, $seo, $fullPhotos, $variants)
            ->with('category', 'supplier')
            ->orderBy('id')
            ->get();

        return Csv::download(
            'products-'.now()->format('Y-m-d').'.csv',
            ['ID', 'Name', 'SKU', 'GTIN', 'Category', 'Supplier', 'Price', 'Stock', 'Weight (g)', 'Active'],
            $products->map(fn (Product $product): array => [
                $product->id,
                $product->localizedName(),
                $product->sku ?? '',
                $product->gtin ?? '',
                $product->category?->localizedName() ?? '',
                $product->supplier?->name ?? '',
                number_format($product->price_cents / 100, 2, '.', ''),
                $product->quantity,
                $product->weight_grams ?? '',
                $product->is_active ? 'yes' : 'no',
            ])
        );
    }

    private function filteredProductsQuery(string $search, string $categorySlug, string $tab, ?int $supplierId = null, string $ai = '', string $seo = '', string $fullPhotos = '', string $variants = ''): Builder
    {
        return Product::query()
            ->tap(fn ($query) => $this->applyProductTab($query, $tab))
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('products.slug', 'like', '%'.$search.'%')
                        ->orWhere('products.name', 'like', '%'.$search.'%')
                        ->orWhere('products.sku', 'like', '%'.$search.'%')
                        // La référence imprimée sur l'article est souvent celle
                        // d'une déclinaison : quarante-six produits n'en portent
                        // aucune eux-mêmes et resteraient introuvables.
                        ->orWhereHas('variants', fn ($query) => $query->where('sku', 'like', '%'.$search.'%'));
                });
            })
            ->when($categorySlug !== '', function ($query) use ($categorySlug): void {
                $query->whereHas('category', function ($query) use ($categorySlug): void {
                    $query->where('slug', $categorySlug)
                        ->orWhereHas('parent', fn ($query) => $query->where('slug', $categorySlug));
                });
            })
            ->when($supplierId !== null, fn ($query) => $query->where('supplier_id', $supplierId))
            ->when($ai === 'reviewed', fn ($query) => $query->where('ai_validated', true))
            ->when($ai === 'pending', fn ($query) => $query->where('ai_validated', false))
            ->when($fullPhotos !== '', fn ($query) => $query->where('full_photos', $fullPhotos === 'yes'))
            // Any variant, active or not: the Variants column counts them all.
            ->when($variants === 'yes', fn ($query) => $query->has('variants'))
            ->when($variants === 'no', fn ($query) => $query->doesntHave('variants'))
            ->when($seo === 'off', fn ($query) => $query->whereIn('id', $this->seoFailingIds(activeOnly: false)))
            ->when($seo === 'ok', fn ($query) => $query->whereNotIn('id', $this->seoFailingIds(activeOnly: false)));
    }

    public function create(): View
    {
        return view('admin.products.form', [
            'product' => new Product([
                'is_active' => true,
                'sort_order' => 0,
            ]),
            'categories' => $this->categoryOptions(),
            // Checkout carriers only: a manual-only one is never offered, so restricting it means nothing.
            'carriers' => Carrier::query()->where('manual_only', false)->orderBy('sort_order')->get(),
            'suppliers' => Supplier::query()->orderBy('name')->get(),
            // Un produit qui n'existe pas encore n'a rien en commande.
            'inboundStock' => ['quantity' => 0, 'orders' => collect()],
        ]);
    }

    public function store(StoreProductRequest $request): RedirectResponse
    {
        // Le formulaire produit écrit des quantités à plusieurs endroits — le
        // produit, chaque ligne de déclinaison, la remise à zéro quand la
        // dernière disparaît. Une seule parenthèse les nomme toutes.
        $product = StockContext::during(StockMovementReason::ProductEdited, function () use ($request): Product {
            $product = Product::query()->create($this->payload($request));
            $this->syncImages($request, $product, null);
            $this->syncVariants($request, $product);
            $product->refresh();
            $this->clearMainProductFieldsIfHasVariants($product);
            $product->reconcileQuantity();

            return $product;
        });

        AdminActivityLog::record('product.created', $product, 'Created product '.$product->localizedName());

        return redirect()
            ->route('admin.products.edit', $product)
            ->with('status', 'Product created.');
    }

    /**
     * A printable label for one article.
     *
     * An article is a product without variants, or one variant of a product
     * that has them: each carries its own reference and its own barcode, and a
     * label belongs to one of those, never to the pair.
     *
     * A label needs its wording and both codes: one without a name says
     * nothing about the article, one without a barcode cannot be scanned, and
     * one without a reference cannot be looked up.
     */
    public function label(Request $request, Product $product, ?ProductVariant $variant = null): Response
    {
        if ($variant !== null) {
            abort_unless($variant->product_id === $product->id, 404);
        }

        $article = $variant ?? $product;

        // The same four the form checks before it offers the button: a label
        // with a gap in it is not a label.
        abort_unless($product->labelIsPrintable($variant), 404);

        // The wording lives on the product, so every size says the same thing.
        // The variant is the one part that differs, and it is named on the
        // subtitle: two labels from the same product are otherwise identical
        // to the eye, and the reference under them is easy to misread.
        $subtitle = $product->label?->subtitle;

        if ($variant !== null) {
            // The trim carries the edge cases: a variant with no attributes to
            // name, or a product whose subtitle is empty, leaves no stray dash.
            $subtitle = trim($subtitle.' - '.$variant->label(), ' -');
        }

        // The batch is the day the labels are printed: they go out on what is
        // packed today. Asked for, it is the day the article last came in
        // from a supplier instead, and there is no such label without one.
        $batchDate = now();

        if ($request->query('batch') === 'received') {
            $batchDate = StockMovement::lastReceivedDates([$product->id])[$product->id.':'.$variant?->id] ?? null;

            abort_if($batchDate === null, 404);
        }

        $pdf = Pdf::loadView('admin.products.label-pdf', [
            'title' => $product->label?->title,
            'subtitle' => $subtitle,
            'composition' => $product->label?->composition,
            'mention' => $product->label?->mention,
            'sku' => $article->sku,
            'gtin' => Ean13::normalise($article->gtin),
            'modules' => Ean13::modules($article->gtin),
            'batchDate' => $batchDate->format('Y-m-d'),
        ])
            // 500 × 700 CSS pixels at 96dpi: a portrait sheet, with the label
            // printed across it on its side.
            ->setPaper([0, 0, 375, 525]);

        return $pdf->download('label-'.Str::slug($article->sku).'.pdf');
    }

    public function edit(Product $product): View
    {
        return view('admin.products.form', [
            // The Vinted listing comes with its photos: the product page
            // says what it still needs, and counting them item by item would
            // start a query for each.
            'product' => $product->load('images', 'variants', 'vintedListing.images', 'cdiscountListing.template', 'cdiscountListing.variants'),
            'categories' => $this->categoryOptions(),
            // Checkout carriers only: a manual-only one is never offered, so restricting it means nothing.
            'carriers' => Carrier::query()->where('manual_only', false)->orderBy('sort_order')->get(),
            'suppliers' => Supplier::query()->orderBy('name')->get(),
            'averagePurchaseCostInclVatCents' => $product->averagePurchaseCostInclVatCents(),
            'inboundStock' => $product->inboundStock(),
            'receivedPurchaseUnits' => $product->receivedPurchaseUnits(),
        ]);
    }

    public function update(StoreProductRequest $request, Product $product): RedirectResponse
    {
        StockContext::during(StockMovementReason::ProductEdited, function () use ($request, $product): void {
            $hadVariants = $product->hasVariants();
            $oldCoverImage = $product->image;
            $product->update($this->payload($request, $product));
            $this->syncImages($request, $product, $oldCoverImage);
            $this->syncVariants($request, $product);
            $product->refresh();
            $this->clearMainProductFieldsIfHasVariants($product);

            if ($product->hasVariants()) {
                $product->reconcileQuantity();
            } elseif ($hadVariants) {
                // The last variant was just removed: its stock sum is stale
                // and no longer tracks anything real, so reset to zero rather
                // than leaving the product looking in stock by accident.
                $product->update(['quantity' => 0]);
            }
        });

        AdminActivityLog::record('product.updated', $product, 'Updated product '.$product->localizedName());

        return redirect()
            ->route('admin.products.edit', $product)
            ->with('status', 'Product saved.');
    }

    /**
     * Flips « disponible fournisseur » depuis la liste, sans passer par le
     * formulaire. Refusé pour un produit à déclinaisons — le drapeau y vit
     * sur chaque taille — et sans fournisseur, où il ne commanderait rien.
     */
    public function toggleSupplierAvailability(Request $request, Product $product): RedirectResponse|JsonResponse
    {
        abort_if($product->hasVariants() || $product->supplier_id === null, 422);

        $product->update(['available_at_supplier' => ! $product->available_at_supplier]);

        AdminActivityLog::record(
            'product.supplier_updated',
            $product,
            ($product->available_at_supplier ? 'Marked ' : 'Unmarked ').$product->localizedName().' as available at supplier'
        );

        return $this->supplierAvailabilityResponse($request, $product, $product->available_at_supplier);
    }

    /**
     * The same flip for one variant, from the list's variant panel. Refused
     * without a supplier, where the flag would command nothing.
     */
    public function toggleVariantSupplierAvailability(Request $request, Product $product, ProductVariant $variant): RedirectResponse|JsonResponse
    {
        abort_if($variant->product_id !== $product->id, 404);
        abort_if($variant->supplier_id === null, 422);

        $variant->update(['available_at_supplier' => ! $variant->available_at_supplier]);

        AdminActivityLog::record(
            'product.supplier_updated',
            $product,
            ($variant->available_at_supplier ? 'Marked ' : 'Unmarked ').$product->localizedName().' ('.($variant->label() ?: $variant->sku).') as available at supplier'
        );

        return $this->supplierAvailabilityResponse($request, $product->load('variants'), $variant->available_at_supplier);
    }

    /**
     * The list redraws the switch and the product's availability chip, a
     * variant's flag being able to move the whole product's reading.
     */
    private function supplierAvailabilityResponse(Request $request, Product $product, bool $on): RedirectResponse|JsonResponse
    {
        if ($request->expectsJson()) {
            $availability = $product->availabilityState();

            return response()->json([
                'available_at_supplier' => $on,
                'availability' => $availability,
                'availability_label' => [
                    'in_stock' => 'In stock',
                    'low_stock' => 'Last pieces',
                    'restocking' => 'Restocking',
                    'at_supplier' => 'At supplier',
                    'out_of_stock' => 'Out of stock',
                ][$availability],
            ]);
        }

        return back()->with('status', $on
            ? 'Marked as available at supplier.'
            : 'No longer marked as available at supplier.');
    }

    public function toggleStatus(Product $product): RedirectResponse
    {
        $product->update(['is_active' => ! $product->is_active]);
        AdminActivityLog::record(
            $product->is_active ? 'product.activated' : 'product.disabled',
            $product,
            ($product->is_active ? 'Activated ' : 'Disabled ').$product->localizedName()
        );

        return back()->with('status', $product->is_active ? 'Product activated.' : 'Product disabled.');
    }

    /**
     * The active products that have their full photos, already formatted so
     * the page and its script print the same figures. A product counts when
     * its own mark is ticked, or, sold in variants, once every active
     * variant has its tick.
     *
     * @return array{count: string, percent: string}
     */
    private function activeFullPhotosStats(): array
    {
        $active = Product::query()->where('is_active', true)->count();
        $activeVariant = fn (Builder $query) => $query->where('is_active', true);
        $marked = Product::query()
            ->where('is_active', true)
            ->where(fn (Builder $query) => $query
                ->where('full_photos', true)
                ->orWhere(fn (Builder $query) => $query
                    ->whereHas('variants', $activeVariant)
                    ->whereDoesntHave('variants', fn (Builder $query) => $activeVariant($query)->where('full_photos', false))))
            ->count();

        return [
            'count' => number_format($marked),
            'percent' => number_format($active > 0 ? $marked / $active * 100 : 0, 3),
        ];
    }

    /** The smallest side, in pixels, a photo needs to count as sharp. */
    private const SHARP_PHOTO_PX = 1024;

    /**
     * Google Merchant Center's recommended size for a product photo. Their
     * requirement is far lower (500 px from 31 January 2027), but a listing
     * is only shown in every format above this, so it is the bar worth
     * reading on the list rather than the one that merely avoids a refusal.
     */
    private const RECOMMENDED_PHOTO_PX = 1500;

    /**
     * Every photo of the active products, counted one by one: the cover, the
     * gallery and the photo slots of their active variants, against both
     * bars. A photo counts when its shorter side reaches them, read from the
     * stored file, the size the shop serves. A missing file or a remote URL
     * counts among the photos but under neither bar.
     *
     * Both figures come from one pass: reading a thousand files twice to
     * answer two questions about the same pixels would double the cost of
     * the page.
     *
     * @return array{sharp: string, recommended: string, total: string, percent: string, recommended_percent: string}
     */
    private function activeSharpPhotoStats(): array
    {
        // One query for them all, a branch per place a photo can sit: the list
        // page already runs a few dozen, and this must not add one per table.
        $query = DB::table('products')->where('is_active', true)->select('image as path');
        $query->unionAll(DB::table('product_images')
            ->join('products', 'products.id', '=', 'product_images.product_id')
            ->where('products.is_active', true)
            ->select('product_images.image as path'));

        foreach (ProductVariant::PHOTO_COLUMNS as $column) {
            $query->unionAll(DB::table('product_variants')
                ->join('products', 'products.id', '=', 'product_variants.product_id')
                ->where('products.is_active', true)
                ->where('product_variants.is_active', true)
                ->select("product_variants.{$column} as path"));
        }

        $paths = $query->pluck('path')->filter(fn (?string $path): bool => filled($path));

        // The shorter side of each photo, or null when there is nothing to
        // measure: a remote URL, or a path whose file has gone.
        $shorterSides = $paths->map(function (string $path): ?int {
            if (str_starts_with($path, 'http')) {
                return null;
            }

            $file = public_path('images/'.$path);
            $size = is_file($file) ? @getimagesize($file) : false;

            return $size === false ? null : min($size[0], $size[1]);
        });

        $total = $paths->count();
        $reaching = fn (int $pixels): int => $shorterSides
            ->filter(fn (?int $side): bool => $side !== null && $side >= $pixels)
            ->count();

        $sharp = $reaching(self::SHARP_PHOTO_PX);
        $recommended = $reaching(self::RECOMMENDED_PHOTO_PX);
        $share = fn (int $count): string => number_format($total > 0 ? $count / $total * 100 : 0, 3);

        return [
            'sharp' => number_format($sharp),
            'recommended' => number_format($recommended),
            'total' => number_format($total),
            'percent' => $share($sharp),
            'recommended_percent' => $share($recommended),
        ];
    }

    public function toggleFullPhotos(Request $request, Product $product): RedirectResponse|JsonResponse
    {
        $product->update(['full_photos' => ! $product->full_photos]);
        AdminActivityLog::record(
            'product.full_photos_updated',
            $product,
            ($product->full_photos ? 'Marked full photos on ' : 'Unmarked full photos on ').$product->localizedName()
        );

        $message = $product->full_photos ? 'Marked as having its full photos.' : 'No longer marked as having its full photos.';

        if ($request->expectsJson()) {
            return response()->json([
                'full_photos' => $product->full_photos,
                'full_photos_stats' => $this->activeFullPhotosStats(),
                'message' => $message,
            ]);
        }

        return back()->with('status', $message);
    }

    /**
     * The same mark for one variant, from the list's variant panel. Its
     * product counts toward the header's figure once every active variant
     * is ticked, so the reply carries the figure again.
     */
    public function toggleVariantFullPhotos(Request $request, Product $product, ProductVariant $variant): RedirectResponse|JsonResponse
    {
        abort_if($variant->product_id !== $product->id, 404);

        $variant->update(['full_photos' => ! $variant->full_photos]);
        AdminActivityLog::record(
            'product.full_photos_updated',
            $product,
            ($variant->full_photos ? 'Marked full photos on ' : 'Unmarked full photos on ').$product->localizedName().' ('.($variant->label() ?: $variant->sku).')'
        );

        $message = $variant->full_photos ? 'Variant marked as having its full photos.' : 'Variant no longer marked as having its full photos.';

        if ($request->expectsJson()) {
            return response()->json([
                'full_photos' => $variant->full_photos,
                'full_photos_stats' => $this->activeFullPhotosStats(),
                'message' => $message,
            ]);
        }

        return back()->with('status', $message);
    }

    /**
     * Tout ce qui a fait bouger le stock de ce produit.
     *
     * Ouverte à tous les administrateurs : la page ne montre ni prix d'achat
     * ni paiement, et celui qui réceptionne la marchandise est justement
     * celui qui a besoin de la relire.
     */
    /**
     * The cover image as a JPEG, converted on the way out.
     *
     * The shop stores WebP, which is right for a browser and wrong for
     * everywhere else — a marketplace form, a supplier, a printer. The file
     * on disk is left alone: this is a copy made for the download and thrown
     * away with the response.
     */
    public function coverImage(Product $product): Response
    {
        $source = $product->image !== '' ? public_path('images/'.$product->image) : null;

        abort_if($source === null || ! is_file($source), 404);

        $image = @imagecreatefromstring((string) file_get_contents($source));

        abort_if($image === false, 404);

        // A JPEG has no transparency: anything see-through would come out
        // black without a ground of its own.
        $flattened = imagecreatetruecolor(imagesx($image), imagesy($image));
        imagefill($flattened, 0, 0, imagecolorallocate($flattened, 255, 255, 255));
        imagecopy($flattened, $image, 0, 0, 0, 0, imagesx($image), imagesy($image));

        ob_start();
        imagejpeg($flattened, null, self::COVER_JPEG_QUALITY);
        $jpeg = (string) ob_get_clean();

        imagedestroy($image);
        imagedestroy($flattened);

        return response($jpeg, 200, [
            'Content-Type' => 'image/jpeg',
            'Content-Disposition' => 'attachment; filename="'.$product->slug.'.jpg"',
        ]);
    }

    public function stockHistory(Request $request, Product $product): View
    {
        $product->load('variants');

        $reason = StockMovementReason::tryFrom((string) $request->query('reason', ''));
        $variantId = (int) $request->query('variant', 0);

        $movements = $product->stockMovements()
            ->with(['user', 'subject'])
            ->when($reason !== null, fn ($query) => $query->where('reason', $reason))
            ->when($variantId > 0, fn ($query) => $query->where('product_variant_id', $variantId))
            ->simplePaginate(50)
            ->withQueryString();

        return view('admin.products.stock-history', [
            'product' => $product,
            'movements' => $movements,
            'reason' => $reason,
            'variantId' => $variantId,
            'drift' => $this->stockLedgerDrift($product),
        ]);
    }

    /**
     * Comment le coût d'achat moyen affiché sur la fiche produit a été
     * obtenu — une ligne par bon de commande reçu, dans le même calcul que
     * Product::averagePurchaseCostInclVatCents(), pour que la page et le
     * chiffre ne puissent jamais se contredire.
     */
    public function averageCost(Product $product): View
    {
        $lines = $product->purchaseOrderItems()
            ->with('purchaseOrder.items')
            ->where('quantity_received', '>', 0)
            ->get()
            ->sortBy(fn (PurchaseOrderItem $line) => $line->purchaseOrder->received_at ?? $line->purchaseOrder->created_at)
            ->values();

        // Sommée ici plutôt que reprise de moyenne × unités : la moyenne est
        // elle-même arrondie, donc le produit des deux ne retombe pas
        // toujours exactement sur la somme des lignes.
        $totalInclVatCents = (int) $lines->sum(
            fn (PurchaseOrderItem $line): int => $line->purchaseOrder->receivedLineTotalInclVatWithChargesCents($line),
        );

        return view('admin.products.average-cost', [
            'product' => $product,
            'lines' => $lines,
            'units' => $product->receivedPurchaseUnits(),
            'totalInclVatCents' => $totalInclVatCents,
            'averageCostInclVatCents' => $product->averagePurchaseCostInclVatCents(),
        ]);
    }

    /**
     * Ce que le journal croit, contre ce que la base dit vraiment.
     *
     * C'est tout l'intérêt de stocker le solde après coup : une écriture
     * passée à côté de l'observateur — un UPDATE direct, une requête au
     * query builder — se voit ici et nulle part ailleurs.
     *
     * @return list<array{label: string, expected: int, actual: int}>
     */
    private function stockLedgerDrift(Product $product): array
    {
        $stockables = $product->hasVariants()
            ? $product->variants->map(fn (ProductVariant $variant) => [
                'label' => $variant->label() ?: 'Variant #'.$variant->id,
                'quantity' => $variant->quantity,
                'movement' => $product->stockMovements()->where('product_variant_id', $variant->id)->first(),
            ])
            : collect([[
                'label' => $product->localizedName(),
                'quantity' => $product->quantity,
                'movement' => $product->stockMovements()->whereNull('product_variant_id')->first(),
            ]]);

        return $stockables
            // Sans mouvement enregistré, il n'y a rien à contredire : le
            // journal démarre vide et ne prétend pas connaître le passé.
            ->filter(fn (array $row) => $row['movement'] !== null && $row['movement']->quantity_after !== $row['quantity'])
            ->map(fn (array $row) => [
                'label' => $row['label'],
                'expected' => $row['movement']->quantity_after,
                'actual' => $row['quantity'],
            ])
            ->values()
            ->all();
    }

    /**
     * Sets the catalogue price alone, from the list's suggested price dialog,
     * without pushing the whole product form.
     */
    public function updatePrice(Request $request, Product $product): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'price_cents' => ['required', 'integer', 'min:1', 'max:'.Product::MAX_PRICE_CENTS],
        ]);

        $previousPrice = $product->formattedOriginalPrice();
        $product->update(['price_cents' => $validated['price_cents']]);

        AdminActivityLog::record(
            'product.price_updated',
            $product,
            'Set price for '.$product->localizedName().' from '.$previousPrice.' to '.$product->formattedOriginalPrice()
        );

        if ($request->expectsJson()) {
            return response()->json([
                'price_cents' => $product->price_cents,
                'price' => $product->formattedOriginalPrice(),
                'effective_price_cents' => $product->effectivePriceCents(),
                'effective_price' => $product->formattedPrice(),
            ]);
        }

        return back()->with('status', 'Price updated for '.$product->localizedName().'.');
    }

    public function updateQuantity(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:0'],
            'note' => ['nullable', 'string', 'max:255'],
        ]);

        $previousQuantity = $product->quantity;

        // La raison est facultative, mais c'est elle qui rend l'historique
        // utile : un chiffre corrigé sans explication ne se relit pas.
        StockContext::during(
            StockMovementReason::ManualAdjustment,
            fn () => $product->update(['quantity' => $validated['quantity']]),
            note: $validated['note'] ?? null,
        );

        AdminActivityLog::record(
            'product.restocked',
            $product,
            'Set stock for '.$product->localizedName().' from '.$previousQuantity.' to '.$validated['quantity']
        );

        return back()->with('status', 'Stock updated for '.$product->localizedName().'.');
    }

    /**
     * Saves only the supplier block, so an admin comparing suppliers can note
     * a price without pushing the whole product form — which would also
     * revalidate the description, the photos and every variant row.
     *
     * A product with variants keeps its supplier data on the variants, so the
     * block is refused here rather than silently written and later cleared.
     */
    public function updateSupplier(Request $request, Product $product): RedirectResponse|JsonResponse
    {
        abort_if($product->hasVariants(), 403);

        $validated = $request->validate([
            'supplier_id' => ['nullable', 'exists:suppliers,id'],
            'available_at_supplier' => ['sometimes', 'boolean'],
            'supplier_reference' => ['nullable', 'string', 'max:120'],
            'supplier_product_url' => ['nullable', 'url', 'max:2048'],
            'supplier_price' => ['nullable', 'numeric', 'min:0', 'max:99999.99'],
            'markup_percent' => ['nullable', 'numeric', 'min:0', 'max:1000'],
        ]);

        $product->update([
            'supplier_id' => $validated['supplier_id'] ?? null,
            'available_at_supplier' => $request->boolean('available_at_supplier'),
            'supplier_reference' => filled($validated['supplier_reference'] ?? null) ? trim((string) $validated['supplier_reference']) : null,
            'supplier_product_url' => filled($validated['supplier_product_url'] ?? null) ? trim((string) $validated['supplier_product_url']) : null,
            'supplier_price_cents' => filled($validated['supplier_price'] ?? null) ? (int) round((float) $validated['supplier_price'] * 100) : null,
            'markup_basis_points' => filled($validated['markup_percent'] ?? null) ? (int) round((float) $validated['markup_percent'] * 100) : null,
        ]);

        AdminActivityLog::record('product.supplier_updated', $product, 'Updated supplier details for '.$product->localizedName());

        $message = 'Supplier details saved for '.$product->localizedName().'.';

        if ($request->expectsJson()) {
            return response()->json(['message' => $message]);
        }

        return back()->with('status', $message);
    }

    private function applyProductSort(Builder $query, string $sort): void
    {
        [$column, $direction] = match ($sort) {
            'id-desc' => ['id', 'desc'],
            'name-asc' => ['name', 'asc'],
            'name-desc' => ['name', 'desc'],
            'stock-asc' => ['quantity', 'asc'],
            'stock-desc' => ['quantity', 'desc'],
            'supplier-asc' => ['supplier', 'asc'],
            'supplier-desc' => ['supplier', 'desc'],
            'price-asc' => ['price_cents', 'asc'],
            'price-desc' => ['price_cents', 'desc'],
            default => ['id', 'asc'],
        };

        if ($column === 'name') {
            $nameSql = $query->getConnection()->getDriverName() === 'sqlite'
                ? "json_extract(name, '$.fr')"
                : "json_unquote(json_extract(name, '$.fr'))";

            $query->orderByRaw($nameSql.' '.$direction)->orderBy('id');

            return;
        }

        if ($column === 'supplier') {
            if (empty($query->getQuery()->columns)) {
                $query->select('products.*');
            }

            $query->leftJoin('suppliers', 'suppliers.id', '=', 'products.supplier_id')
                ->orderByRaw('suppliers.name IS NULL')
                ->orderBy('suppliers.name', $direction)
                ->orderBy('products.id');

            return;
        }

        $query->orderBy($column, $direction);

        if ($column !== 'id') {
            $query->orderBy('id');
        }
    }

    /**
     * Products with something on the shelf, whatever the quantity.
     *
     * A product sold in several sizes is read through its sizes: its own
     * quantity is a total, and a total of zero can still hide a size that is
     * available.
     */
    private function inStock(Builder $query): void
    {
        $query->where('is_active', true)
            ->where(function (Builder $query): void {
                $query->where(fn (Builder $query) => $query->doesntHave('variants')->where('quantity', '>', 0))
                    ->orWhereHas('variants', fn (Builder $query) => $query->where('is_active', true)->where('quantity', '>', 0));
            });
    }

    /**
     * Nothing on the shelf, but the supplier can still fetch it.
     *
     * The exact opposite of outOfStock() among the products at zero, so the
     * two tabs split that group cleanly instead of overlapping.
     */
    /**
     * Les produits dont un réassort est en route.
     *
     * Même définition qu'en boutique : une ligne de commande fournisseur
     * encore incomplète, sur une commande envoyée ou partiellement reçue. La
     * déclinaison compte pour son produit.
     */
    private function restocking(Builder $query): void
    {
        $open = fn (Builder $item) => $item
            ->whereColumn('quantity_received', '<', 'quantity_ordered')
            ->whereHas('purchaseOrder', fn (Builder $po) => $po->open());

        $query->where('is_active', true)
            ->where(fn (Builder $inner) => $inner
                ->whereHas('purchaseOrderItems', $open)
                ->orWhereHas('variants.purchaseOrderItems', $open));
    }

    private function atSupplier(Builder $query): void
    {
        $query->where('is_active', true)
            ->where(function (Builder $query): void {
                // « Aucune déclinaison disponible » est vrai pour un produit
                // qui n'en a aucune : il faut donc exiger qu'il en ait.
                $query->where(fn (Builder $query) => $query->doesntHave('variants')->where('quantity', '<=', 0))
                    ->orWhere(fn (Builder $query) => $query->has('variants')
                        ->whereDoesntHave('variants', fn (Builder $query) => $query->where('is_active', true)->where('quantity', '>', 0)));
            })
            ->where(function (Builder $query): void {
                $query->where(fn (Builder $query) => $query->doesntHave('variants')
                    ->whereNotNull('supplier_id')
                    ->where('available_at_supplier', true))
                    ->orWhereHas('variants', fn (Builder $query) => $query->where('is_active', true)
                        ->whereNotNull('supplier_id')
                        ->where('available_at_supplier', true));
            });
    }

    /**
     * Products genuinely out of stock — nothing on the shelf, and nothing the
     * supplier can fetch.
     *
     * A quantity of zero alone is not the same thing: thirty of the fifty-one
     * rows this tab listed could still be ordered in, so the list of what
     * actually needs restocking was drowned in items that did not.
     */
    private function outOfStock(Builder $query): void
    {
        $query->where('is_active', true)
            ->where('quantity', '<=', 0)
            ->whereNot(function (Builder $query): void {
                // Sans déclinaison, c'est le produit qui porte le fournisseur.
                $query->where(fn (Builder $query) => $query->doesntHave('variants')
                    ->whereNotNull('supplier_id')
                    ->where('available_at_supplier', true))
                    // Avec déclinaisons, il suffit qu'une seule soit commandable.
                    ->orWhereHas('variants', fn (Builder $query) => $query->where('is_active', true)
                        ->whereNotNull('supplier_id')
                        ->where('available_at_supplier', true));
            });
    }

    /**
     * Products still owing a reference.
     *
     * A product sold in several sizes carries its reference on each of them,
     * not on itself. Listing it as incomplete while every size is covered
     * turns the tab into a to-do list that can never be emptied — so a
     * product drops out once nothing is left to fill in, whether that is on
     * the product or on its variants.
     */
    private function missingSku(Builder $query): void
    {
        $query->where('is_active', true)
            ->where(fn (Builder $query) => $query->whereNull('sku')->orWhere('sku', ''))
            ->whereNot(function (Builder $query): void {
                $query->has('variants')
                    ->whereDoesntHave('variants', fn (Builder $query) => $query->whereNull('sku')->orWhere('sku', ''));
            });
    }

    /**
     * Products still owing a GTIN, on the same terms as {@see missingSku()}:
     * a sized product carries it per variant, so it drops out once every
     * variant has one, whether or not the product's own column is set.
     */
    private function missingGtin(Builder $query): void
    {
        $query->where('is_active', true)
            ->where(fn (Builder $query) => $query->whereNull('gtin')->orWhere('gtin', ''))
            ->whereNot(function (Builder $query): void {
                $query->has('variants')
                    ->whereDoesntHave('variants', fn (Builder $query) => $query->whereNull('gtin')->orWhere('gtin', ''));
            });
    }

    /**
     * Ids of products whose SEO lengths fail. The verdict lives on the
     * model — meta fields first, HTML stripped from the fallback — so SQL
     * cannot ask the question; the catalogue is small enough to ask in PHP,
     * once per request.
     *
     * The Missing SEO tab only wants active products. The filter asks for
     * every product, so it still works on the Disabled tab.
     *
     * @return list<int>
     */
    private function seoFailingIds(bool $activeOnly = true): array
    {
        $key = $activeOnly ? 'active' : 'all';

        return $this->seoFailingIds[$key] ??= Product::query()
            ->when($activeOnly, fn (Builder $query) => $query->where('is_active', true))
            ->get(['id', 'name', 'description', 'meta_title', 'meta_description'])
            ->reject(fn (Product $product): bool => $product->seoContentOk())
            ->pluck('id')
            ->all();
    }

    /**
     * Active products whose catalogue price is not their suggested price.
     * The base price is compared, not the discounted one: a product set on
     * its suggestion stays off the list while a discount runs. A product
     * never received on a purchase order has no suggestion to miss.
     *
     * @return list<int>
     */
    private function priceMismatchIds(): array
    {
        if ($this->priceMismatchIds !== null) {
            return $this->priceMismatchIds;
        }

        $prices = Product::query()->where('is_active', true)->pluck('price_cents', 'id');
        $costs = Product::averagePurchaseCostsInclVatCents($prices->keys());

        return $this->priceMismatchIds = collect($costs)
            ->filter(fn (int $costCents, int $id): bool => (int) $prices[$id] !== Product::siteSuggestedPriceCents($costCents))
            ->keys()
            ->all();
    }

    private function applyProductTab(Builder $query, string $tab): void
    {
        match ($tab) {
            'disabled' => $query->where('is_active', false),
            'in-stock' => $this->inStock($query),
            'restocking' => $this->restocking($query),
            'at-supplier' => $this->atSupplier($query),
            'out-of-stock' => $this->outOfStock($query),
            'no-sku' => $this->missingSku($query),
            'no-gtin' => $this->missingGtin($query),
            'no-weight' => $query->where('is_active', true)->where(fn (Builder $query) => $query->whereNull('weight_grams')->orWhere('weight_grams', 0)),
            // The main image is always set, so a product with no gallery row
            // shows exactly one photo: this is the shelf of one-picture
            // listings, not of products without any picture at all.
            'no-image' => $query->where('is_active', true)->doesntHave('images'),
            'few-images' => $this->fewImages($query),
            'no-seo' => $query->whereIn('id', $this->seoFailingIds()),
            'price-mismatch' => $query->whereIn('id', $this->priceMismatchIds()),
            default => $query->where('is_active', true),
        };
    }

    /**
     * Photos across the active products, counted as the Photos column counts
     * them: the average, and how far the catalogue is toward five each. A
     * product counts for five at most toward the goal, so one with nine does
     * not make up for one with a single photo. Null while nothing is active.
     *
     * @return array{average: float, completion: float}|null
     */
    private function activePhotoStats(): ?array
    {
        $counts = Product::query()
            ->where('is_active', true)
            ->withCount('images')
            ->get(['id', 'image'])
            ->map(fn (Product $product): int => $product->shopImageCount());

        if ($counts->isEmpty()) {
            return null;
        }

        return [
            'average' => $counts->avg(),
            'completion' => $counts->sum(fn (int $count): int => min($count, self::PHOTO_GOAL)) / ($counts->count() * self::PHOTO_GOAL) * 100,
        ];
    }

    /**
     * Two to four photos: more than the one-image shelf, short of the five
     * every product should have. The main image counts as one, as there.
     */
    private function fewImages(Builder $query): Builder
    {
        return $query->where('is_active', true)->has('images', '>=', 1)->has('images', '<=', 3);
    }

    private function categoryOptions()
    {
        $all = Category::query()->with('parent')->orderBy('sort_order')->get();

        return $all->whereNull('parent_id')
            ->flatMap(function (Category $root) use ($all) {
                return collect([$root])->concat(
                    $all->where('parent_id', $root->id)->sortBy('sort_order')->values(),
                );
            })
            ->values();
    }

    /**
     * @return array<string, mixed>
     */
    private function payload(StoreProductRequest $request, ?Product $product = null): array
    {
        $slug = $product?->slug ?: Str::slug($request->string('name'));

        if ($slug === '') {
            $slug = 'product-'.Str::lower(Str::random(6));
        }

        if ($product === null) {
            $original = $slug;
            $i = 2;

            // Les adresses abandonnées comptent : elles redirigent encore.
            while (ProductSlug::query()->where('slug', $slug)->exists()) {
                $slug = $original.'-'.$i;
                $i++;
            }
        }

        return [
            'category_id' => $request->integer('category_id'),
            'supplier_id' => $request->filled('supplier_id') ? $request->integer('supplier_id') : null,
            'available_at_supplier' => $request->boolean('available_at_supplier'),
            'supplier_product_url' => $request->filled('supplier_product_url') ? $request->string('supplier_product_url')->trim()->toString() : null,
            'supplier_reference' => $request->filled('supplier_reference') ? $request->string('supplier_reference')->trim()->toString() : null,
            'supplier_price_cents' => $request->filled('supplier_price') ? (int) round((float) $request->input('supplier_price') * 100) : null,
            'markup_basis_points' => $request->filled('markup_percent') ? (int) round((float) $request->input('markup_percent') * 100) : null,
            'slug' => $slug,
            'is_active' => $request->boolean('is_active'),
            'age_restricted' => $request->boolean('age_restricted'),
            'image_may_vary' => $request->boolean('image_may_vary'),
            'sku' => $request->filled('sku') ? $request->string('sku')->trim()->toString() : null,
            'gtin' => $request->filled('gtin') ? $request->string('gtin')->trim()->toString() : null,
            'weight_grams' => $request->filled('weight_grams') ? $request->integer('weight_grams') : null,
            'carrier_ids' => array_map('intval', $request->input('carrier_ids', [])),
            'name' => [
                'fr' => $request->string('name')->toString(),
            ],
            'meta_title' => $request->filled('meta_title') ? $request->string('meta_title')->trim()->toString() : null,
            'meta_description' => $request->filled('meta_description') ? $request->string('meta_description')->trim()->toString() : null,
            'brand' => $request->filled('brand') ? $request->string('brand')->trim()->toString() : null,
            'description' => [
                'fr' => HtmlSanitizer::clean($request->input('description')) ?? '',
            ],
            'characteristics' => $this->characteristicsPayload($request),
            'filter_attributes' => $this->filterAttributesPayload($request),
            'price_cents' => (int) round(((float) $request->input('price')) * 100),
            'quantity' => $request->integer('quantity'),
            'image' => $this->resolveImage($request, $product, $slug),
            'sort_order' => $product?->sort_order ?? 0,
        ];
    }

    /**
     * @return list<array{label: string, value: string}>
     */
    private function characteristicsPayload(StoreProductRequest $request): array
    {
        $labels = (array) $request->input('characteristic_label', []);
        $values = (array) $request->input('characteristic_value', []);

        $characteristics = [];

        foreach ($labels as $index => $label) {
            $label = trim((string) $label);
            $value = trim((string) ($values[$index] ?? ''));

            if ($label === '' || $value === '') {
                continue;
            }

            $characteristics[] = ['label' => $label, 'value' => $value];
        }

        return $characteristics;
    }

    /**
     * @return list<array{label: string, value: string}>
     */
    private function filterAttributesPayload(StoreProductRequest $request): array
    {
        $labels = (array) $request->input('filter_label', []);
        $values = (array) $request->input('filter_value', []);

        $filterAttributes = [];

        foreach ($labels as $index => $label) {
            $label = trim((string) $label);
            $value = trim((string) ($values[$index] ?? ''));

            if ($label === '' || $value === '') {
                continue;
            }

            $filterAttributes[] = ['label' => $label, 'value' => $value];
        }

        return $filterAttributes;
    }

    /**
     * SKU, GTIN and supplier fields live on variants once a product has
     * them — the main product's own values would be stale/ambiguous, so
     * they're cleared regardless of what the (disabled) form fields sent.
     */
    private function clearMainProductFieldsIfHasVariants(Product $product): void
    {
        if (! $product->hasVariants()) {
            return;
        }

        $product->update([
            'sku' => null,
            'gtin' => null,
            'supplier_id' => null,
            'supplier_reference' => null,
            'supplier_product_url' => null,
            'supplier_price_cents' => null,
            'markup_basis_points' => null,
        ]);
    }

    /**
     * Variant attributes are entered as free text like "Taille: L, Couleur: Rouge"
     * so the admin isn't locked into a fixed set of attribute types.
     */
    private function syncVariants(StoreProductRequest $request, Product $product): void
    {
        $rows = (array) $request->input('variants', []);
        $files = $request->file('variant_images', []);

        foreach ($rows as $index => $row) {
            $variantId = filled($row['id'] ?? null) ? (int) $row['id'] : null;

            if (! empty($row['_delete'])) {
                if ($variantId !== null) {
                    $variant = ProductVariant::query()->find($variantId);

                    if ($variant !== null && $variant->product_id === $product->id) {
                        foreach ($variant->photos() as $photo) {
                            $this->deleteStoredImageFile($photo);
                        }

                        $variant->delete();
                    }
                }

                continue;
            }

            $attributesText = trim((string) ($row['attributes_text'] ?? ''));
            $sku = filled($row['sku'] ?? null) ? trim((string) $row['sku']) : null;
            $gtin = filled($row['gtin'] ?? null) ? trim((string) $row['gtin']) : null;

            if ($variantId === null && $attributesText === '' && $sku === null && $gtin === null) {
                continue;
            }

            $payload = [
                'attribute_values' => $this->parseVariantAttributes($attributesText),
                'sku' => $sku,
                'gtin' => $gtin,
                'price_cents' => filled($row['price'] ?? null) ? (int) round(((float) $row['price']) * 100) : null,
                'quantity' => (int) ($row['quantity'] ?? 0),
                'is_active' => ! empty($row['is_active']),
                'sort_order' => (int) $index,
                'supplier_id' => filled($row['supplier_id'] ?? null) ? (int) $row['supplier_id'] : null,
                'available_at_supplier' => ! empty($row['available_at_supplier']),
                'supplier_reference' => filled($row['supplier_reference'] ?? null) ? trim((string) $row['supplier_reference']) : null,
                'supplier_product_url' => filled($row['supplier_product_url'] ?? null) ? trim((string) $row['supplier_product_url']) : null,
            ];

            $uploads = is_array($files[$index] ?? null) ? $files[$index] : [];
            $removals = is_array($row['remove_images'] ?? null) ? $row['remove_images'] : [];

            if ($variantId !== null) {
                $variant = ProductVariant::query()->find($variantId);

                if ($variant === null || $variant->product_id !== $product->id) {
                    continue;
                }

                $variant->update($payload + $this->variantPhotoSlots($variant, $uploads, $removals, $product));

                continue;
            }

            $product->variants()->create($payload + $this->variantPhotoSlots(new ProductVariant, $uploads, [], $product));
        }
    }

    /**
     * The variant's eight photo slots after this save: a new file replaces
     * the slot's photo, a ticked Remove clears it, and the slots are then
     * packed to the front so `image` is always the main photo whenever the
     * variant has one.
     *
     * @param  array<int|string, mixed>  $uploads  slot => UploadedFile
     * @param  array<int|string, mixed>  $removals  slot => truthy
     * @return array<string, ?string> column => photo, for every PHOTO_COLUMNS entry
     */
    private function variantPhotoSlots(ProductVariant $variant, array $uploads, array $removals, Product $product): array
    {
        $slots = [];

        foreach (ProductVariant::PHOTO_COLUMNS as $slot => $column) {
            $current = $variant->getAttribute($column);
            $upload = $uploads[$slot] ?? null;

            if ($upload instanceof UploadedFile) {
                if (filled($current)) {
                    $this->deleteStoredImageFile($current);
                }

                $current = $this->storeUploadedImage($upload, $product->slug.'-variant');
            } elseif (! empty($removals[$slot]) && filled($current)) {
                $this->deleteStoredImageFile($current);
                $current = null;
            }

            if (filled($current)) {
                $slots[] = $current;
            }
        }

        return array_combine(
            ProductVariant::PHOTO_COLUMNS,
            array_pad($slots, count(ProductVariant::PHOTO_COLUMNS), null),
        );
    }

    /**
     * @return list<array{label: string, value: string}>
     */
    private function parseVariantAttributes(string $text): array
    {
        if ($text === '') {
            return [];
        }

        return collect(explode(',', $text))
            ->map(function (string $pair): array {
                $parts = explode(':', $pair, 2);

                return [
                    'label' => trim($parts[0] ?? ''),
                    'value' => trim($parts[1] ?? ''),
                ];
            })
            ->filter(fn (array $attribute): bool => $attribute['label'] !== '' && $attribute['value'] !== '')
            ->values()
            ->all();
    }

    private function resolveImage(StoreProductRequest $request, ?Product $product, string $slug): string
    {
        if ($request->hasFile('image_file')) {
            return $this->storeUploadedImage($request->file('image_file'), $slug);
        }

        return $product?->image ?? '';
    }

    private function storeUploadedImage(UploadedFile $file, string $slug): string
    {
        $directory = public_path('images/products');

        if (! is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        $name = Str::slug($slug).'-'.Str::lower(Str::random(6)).'.'.$file->getClientOriginalExtension();
        $file->move($directory, $name);

        $relativePath = ImageThumbnailer::normalizeMain('products/'.$name) ?? 'products/'.$name;

        ImageThumbnailer::generate($relativePath);

        return $relativePath;
    }

    /**
     * Reconciles the merged cover + gallery drag list against storage. The cover
     * lives on the `image` column while the rest live in `product_images`, but the
     * admin form presents them as one reorderable list, so this translates the
     * posted order back into that split.
     */
    private function syncImages(StoreProductRequest $request, Product $product, ?string $oldCoverImage): void
    {
        $this->removeGalleryImages($product, (array) $request->input('remove_gallery_images', []));

        $orderKeys = $this->parseImageOrder((string) $request->input('gallery_order', ''));
        $removeMain = $request->boolean('remove_main');
        $newCoverUploaded = $request->hasFile('image_file');

        $this->applyImageOrder($product, $orderKeys, $removeMain, $oldCoverImage, $newCoverUploaded);

        $newExtras = array_values(array_filter($request->file('gallery_images', []) ?? []));
        $this->appendGalleryImages($newExtras, $product);
    }

    /** @return array<int, string> */
    private function parseImageOrder(string $order): array
    {
        return array_values(array_filter(array_map('trim', explode(',', $order))));
    }

    /** @param  array<int, mixed>  $ids */
    private function removeGalleryImages(Product $product, array $ids): void
    {
        $ids = array_values(array_filter(array_map('intval', $ids)));

        if ($ids === []) {
            return;
        }

        $images = $product->images()->whereIn('id', $ids)->get();

        foreach ($images as $image) {
            $this->deleteStoredImageFile($image->image);
            $image->delete();
        }
    }

    /** @param  array<int, string>  $orderKeys */
    private function applyImageOrder(
        Product $product,
        array $orderKeys,
        bool $removeMain,
        ?string $oldCoverImage,
        bool $newCoverUploaded,
    ): void {
        if ($orderKeys === [] && ! $removeMain) {
            return;
        }

        $product->refresh();
        $existing = $product->images()->get()->keyBy(fn (ProductImage $image) => (string) $image->id);

        $slots = [];
        $mainIncluded = false;

        foreach ($orderKeys as $key) {
            if ($key === 'main') {
                if ($removeMain || $oldCoverImage === null) {
                    continue;
                }

                $mainIncluded = true;
                $slots[] = $oldCoverImage;

                continue;
            }

            if (! $existing->has($key)) {
                continue;
            }

            $slots[] = $existing->get($key)->image;
        }

        $oldCoverOrphaned = $removeMain && ! $mainIncluded && $oldCoverImage !== null;

        if ($newCoverUploaded) {
            // The cover is already the freshly uploaded file. Every surviving
            // existing key (including a demoted "main") becomes a gallery entry.
            $product->images()->delete();

            foreach (array_values($slots) as $index => $image) {
                ProductImage::query()->create([
                    'product_id' => $product->id,
                    'image' => $image,
                    'sort_order' => $index,
                ]);
            }
        } elseif ($slots === []) {
            if ($oldCoverOrphaned) {
                $product->forceFill(['image' => ''])->save();
            }
        } else {
            $product->images()->delete();

            $newCoverImage = array_shift($slots);
            $product->forceFill(['image' => $newCoverImage])->save();

            foreach (array_values($slots) as $index => $image) {
                ProductImage::query()->create([
                    'product_id' => $product->id,
                    'image' => $image,
                    'sort_order' => $index,
                ]);
            }
        }

        if ($oldCoverOrphaned) {
            $product->refresh();
            $inUse = collect([$product->image])->merge($product->images()->pluck('image'))->all();

            if (! in_array($oldCoverImage, $inUse, true)) {
                $this->deleteStoredImageFile($oldCoverImage);
            }
        }
    }

    /** @param  array<int, UploadedFile>  $files */
    private function appendGalleryImages(array $files, Product $product): void
    {
        if ($files === []) {
            return;
        }

        $position = (int) $product->images()->max('sort_order') + 1;

        foreach ($files as $file) {
            ProductImage::query()->create([
                'product_id' => $product->id,
                'image' => $this->storeUploadedImage($file, $product->slug),
                'sort_order' => $position,
            ]);

            $position++;
        }
    }

    private function deleteStoredImageFile(string $image): void
    {
        if ($image === '' || str_starts_with($image, 'http://') || str_starts_with($image, 'https://')) {
            return;
        }

        $path = public_path('images/'.$image);

        if (is_file($path)) {
            @unlink($path);
        }
    }
}
