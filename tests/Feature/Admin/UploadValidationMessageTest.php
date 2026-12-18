<?php

namespace Tests\Feature\Admin;

use App\Http\Requests\Admin\StoreProductRequest;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use App\Support\ImageThumbnailer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

/**
 * What a refused upload says out loud.
 *
 * Laravel picks the message for `max` from what it is measuring, so a file
 * reads validation.max.file. That line was missing from lang/fr, the
 * fallback locale is French as well and there is no lang/en, so nothing
 * caught it: the key itself went to the screen. These cover the handful of
 * refusals an admin can actually provoke by dropping a photo on the form.
 */
class UploadValidationMessageTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->admin()->create();
    }

    /** @return array<string, mixed> */
    private function payload(array $overrides = []): array
    {
        return [
            'name' => 'Photo test',
            'description' => 'Une description.',
            'category_id' => Category::factory()->create()->id,
            'price' => 19.99,
            'quantity' => 1,
            ...$overrides,
        ];
    }

    private function errorFor(array $payload, string $field): string
    {
        $errors = $this->actingAs($this->admin())
            ->post('/admin/products', $payload)
            ->assertSessionHasErrors($field)
            ->getSession()
            ->get('errors');

        return $errors->first($field);
    }

    public function test_an_oversized_photo_is_refused_in_french_not_by_its_translation_key(): void
    {
        $message = $this->errorFor(
            $this->payload(['image_file' => UploadedFile::fake()->image('huge.jpg')->size(StoreProductRequest::PHOTO_MAX_KB + 1)]),
            'image_file',
        );

        $this->assertStringNotContainsString('validation.', $message);
        $this->assertStringContainsString('ne peut pas dépasser', $message);
    }

    public function test_the_same_holds_for_a_gallery_photo(): void
    {
        // The gallery takes its rule from gallery_images.*, a different key
        // in the bag and the same missing line behind it.
        $message = $this->errorFor(
            $this->payload(['gallery_images' => [UploadedFile::fake()->image('huge.jpg')->size(StoreProductRequest::PHOTO_MAX_KB + 1)]]),
            'gallery_images.0',
        );

        $this->assertStringNotContainsString('validation.', $message);
    }

    public function test_a_photo_just_under_the_ceiling_is_accepted(): void
    {
        // A weight written out, not read from the rule: a test that says
        // PHOTO_MAX_KB - 1 follows the constant wherever it goes and would
        // stay green if the ceiling fell back to four megabytes. Nine is
        // above the old limit and below the new one.
        $this->actingAs($this->admin())
            ->post('/admin/products', $this->payload([
                'image_file' => UploadedFile::fake()->image('big.jpg', 1200, 1200)->size(9000),
            ]))
            ->assertSessionHasNoErrors()
            ->assertRedirect();

        $product = Product::query()->latest('id')->firstOrFail();

        @unlink(public_path('images/'.$product->image));
        @unlink(ImageThumbnailer::absoluteThumbnailPath($product->image));

        $this->assertNotSame('', $product->image);
    }

    public function test_a_file_that_is_not_an_image_is_refused_in_french(): void
    {
        $message = $this->errorFor(
            $this->payload(['image_file' => UploadedFile::fake()->create('notice.pdf', 12, 'application/pdf')]),
            'image_file',
        );

        $this->assertStringNotContainsString('validation.', $message);
        $this->assertStringContainsString('image', $message);
    }

    public function test_every_message_the_upload_rules_can_reach_is_translated(): void
    {
        // The rules on a product photo are `image` and `max`; `uploaded`
        // comes from PHP cutting the request short, which no request in a
        // test can produce, so it is checked at the source.
        foreach (['validation.image', 'validation.uploaded', 'validation.max.file', 'validation.min.file', 'validation.mimetypes'] as $key) {
            $this->assertNotSame($key, trans($key, ['attribute' => 'photo', 'max' => StoreProductRequest::PHOTO_MAX_KB, 'min' => 1, 'values' => 'webp']), "Missing: {$key}");
        }
    }
}
