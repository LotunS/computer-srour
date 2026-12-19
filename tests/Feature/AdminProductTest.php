<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\OrderItem;
use App\Models\StockAdjustment;

class AdminProductTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
    }

    public function test_admin_can_create_product(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $category = Category::firstOrFail();

        $response = $this->actingAs($admin)->post(
            route('admin.products.store'),
            [
                'category_id' => $category->id,
                'name' => 'Test Monitor',
                'description' => 'A test monitor.',
                'price' => 199.99,
                'stock' => 10,
                'is_active' => true,
            ]
        );

        $response->assertRedirect(route('admin.products.index'));
        $response->assertSessionHas(
            'success',
            'Product created successfully.'
        );

        $this->assertDatabaseHas('products', [
            'category_id' => $category->id,
            'name' => 'Test Monitor',
            'slug' => 'test-monitor',
            'price' => 199.99,
            'stock' => 10,
            'is_active' => true,
        ]);
    }

    public function test_admin_can_update_product(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $category = Category::firstOrFail();

        $product = Product::factory()->create([
            'category_id' => $category->id,
            'name' => 'Old Monitor',
            'slug' => 'old-monitor',
            'price' => 100,
            'stock' => 5,
        ]);

        $response = $this->actingAs($admin)->put(
            route('admin.products.update', $product),
            [
                'category_id' => $category->id,
                'name' => 'Updated Monitor',
                'description' => 'Updated description.',
                'price' => 249.99,
                'is_active' => true,
            ]
        );

        $response->assertRedirect(route('admin.products.index'));
        $response->assertSessionHas(
            'success',
            'Product updated successfully.'
        );

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'name' => 'Updated Monitor',
            'slug' => 'updated-monitor',
            'price' => 249.99,
            'stock' => 5,
            'is_active' => true,
        ]);
    }

    public function test_admin_can_delete_product(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $category = Category::firstOrFail();

        $product = Product::factory()->create([
            'category_id' => $category->id,
        ]);

        $response = $this->actingAs($admin)->delete(
            route('admin.products.destroy', $product)
        );

        $response->assertRedirect(route('admin.products.index'));
        $response->assertSessionHas(
            'success',
            'Product deleted successfully.'
        );

        $this->assertDatabaseMissing('products', [
            'id' => $product->id,
        ]);
    }

    public function test_product_creation_requires_a_name(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $category = Category::firstOrFail();

        $response = $this->actingAs($admin)->post(
            route('admin.products.store'),
            [
                'category_id' => $category->id,
                'name' => '',
                'price' => 100,
                'stock' => 10,
            ]
        );

        $response->assertSessionHasErrors('name');

        $this->assertDatabaseMissing('products', [
            'name' => '',
        ]);
    }

    public function test_product_creation_rejects_negative_price(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $category = Category::firstOrFail();

        $response = $this->actingAs($admin)->post(
            route('admin.products.store'),
            [
                'category_id' => $category->id,
                'name' => 'Invalid Product',
                'price' => -10,
                'stock' => 10,
            ]
        );

        $response->assertSessionHasErrors('price');

        $this->assertDatabaseMissing('products', [
            'name' => 'Invalid Product',
        ]);
    }

    public function test_product_creation_rejects_negative_stock(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $category = Category::firstOrFail();

        $response = $this->actingAs($admin)->post(
            route('admin.products.store'),
            [
                'category_id' => $category->id,
                'name' => 'Invalid Product',
                'price' => 100,
                'stock' => -1,
            ]
        );

        $response->assertSessionHasErrors('stock');

        $this->assertDatabaseMissing('products', [
            'name' => 'Invalid Product',
        ]);
    }

    public function test_product_creation_rejects_nonexistent_category(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $response = $this->actingAs($admin)->post(
            route('admin.products.store'),
            [
                'category_id' => 999999,
                'name' => 'Invalid Product',
                'price' => 100,
                'stock' => 10,
            ]
        );

        $response->assertSessionHasErrors('category_id');

        $this->assertDatabaseMissing('products', [
            'name' => 'Invalid Product',
        ]);
    }

    public function test_admin_can_upload_product_image(): void
    {
        Storage::fake(config('filesystems.default'));

        $admin = User::factory()->create(['is_admin' => true]);
        $category = Category::firstOrFail();

        $image = UploadedFile::fake()->createWithContent(
            'monitor.png',
            file_get_contents(base_path('tests/Fixtures/monitor.png'))
        );

        $response = $this->actingAs($admin)->post(
            route('admin.products.store'),
            [
                'category_id' => $category->id,
                'name' => 'Image Test Monitor',
                'description' => 'Monitor with an image.',
                'price' => 199.99,
                'stock' => 10,
                'is_active' => true,
                'image' => $image,
            ]
        );

        $response->assertRedirect(route('admin.products.index'));

        $product = Product::where('slug', 'image-test-monitor')->firstOrFail();

        $this->assertNotNull($product->image);
        $this->assertTrue(Storage::disk(config('filesystems.default'))->exists($product->image));
    }

    public function test_admin_can_replace_product_image(): void
    {
        Storage::fake(config('filesystems.default'));

        $admin = User::factory()->create(['is_admin' => true]);
        $category = Category::firstOrFail();

        $oldImage = UploadedFile::fake()->createWithContent(
            'old.jpg',
            file_get_contents(base_path('tests/Fixtures/monitor.png'))
        )->store('products');

        $product = Product::factory()->create([
            'category_id' => $category->id,
            'image' => $oldImage,
        ]);

        $this->assertTrue(Storage::disk(config('filesystems.default'))->exists($oldImage));

        $newImage = UploadedFile::fake()->createWithContent(
            'new.jpg',
            file_get_contents(base_path('tests/Fixtures/monitor.png'))
        );

        $response = $this->actingAs($admin)->put(
            route('admin.products.update', $product),
            [
                'category_id' => $category->id,
                'name' => $product->name,
                'description' => $product->description,
                'price' => $product->price,
                'stock' => $product->stock,
                'is_active' => true,
                'image' => $newImage,
            ]
        );

        $response->assertRedirect(route('admin.products.index'));

        $product->refresh();

        $this->assertNotEquals($oldImage, $product->image);
        $this->assertFalse(Storage::disk(config('filesystems.default'))->exists($oldImage));
        $this->assertTrue(Storage::disk(config('filesystems.default'))->exists($product->image));
    }

    public function test_admin_can_delete_product_and_its_image(): void
    {
        Storage::fake(config('filesystems.default'));

        $admin = User::factory()->create(['is_admin' => true]);
        $category = Category::firstOrFail();

        $image = UploadedFile::fake()->createWithContent(
            'monitor.jpg',
            file_get_contents(base_path('tests/Fixtures/monitor.png'))
        )->store('products');

        $product = Product::factory()->create([
            'category_id' => $category->id,
            'image' => $image,
        ]);

        $response = $this->actingAs($admin)->delete(
            route('admin.products.destroy', $product)
        );

        $response->assertRedirect(route('admin.products.index'));

        $this->assertDatabaseMissing('products', [
            'id' => $product->id,
        ]);


        $this->assertFalse(Storage::disk(config('filesystems.default'))->exists($image));
    }

    public function test_duplicate_product_names_receive_unique_slugs(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $category = Category::firstOrFail();

        Product::factory()->create([
            'category_id' => $category->id,
            'name' => 'Gaming Monitor',
            'slug' => 'gaming-monitor',
        ]);

        $this->actingAs($admin)->post(route('admin.products.store'), [
            'category_id' => $category->id,
            'name' => 'Gaming Monitor',
            'description' => 'Another gaming monitor.',
            'price' => 199.99,
            'stock' => 10,
            'is_active' => true,
        ])->assertRedirect(route('admin.products.index'));

        $this->assertDatabaseHas('products', [
            'name' => 'Gaming Monitor',
            'slug' => 'gaming-monitor-1',
        ]);
    }

    public function test_product_update_generates_a_unique_slug(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $category = Category::firstOrFail();

        Product::factory()->create([
            'category_id' => $category->id,
            'name' => 'Gaming Monitor',
            'slug' => 'gaming-monitor',
        ]);

        $product = Product::factory()->create([
            'category_id' => $category->id,
            'name' => 'Office Monitor',
            'slug' => 'office-monitor',
        ]);

        $this->actingAs($admin)->put(
            route('admin.products.update', $product),
            [
                'category_id' => $category->id,
                'name' => 'Gaming Monitor',
                'description' => 'Updated monitor.',
                'price' => 249.99,
                'stock' => 5,
                'is_active' => true,
            ]
        )->assertRedirect(route('admin.products.index'));

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'slug' => 'gaming-monitor-1',
        ]);
    }


    public function test_product_update_rejects_invalid_data(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $category = Category::firstOrFail();

        $product = Product::factory()->create([
            'category_id' => $category->id,
            'name' => 'Original Monitor',
            'price' => 100,
            'stock' => 10,
        ]);

        $response = $this->actingAs($admin)->put(
            route('admin.products.update', $product),
            [
                'category_id' => 999999,
                'name' => 'Updated Monitor',
                'description' => 'Updated description.',
                'price' => -10,
                'stock' => -1,
                'is_active' => true,
            ]
        );

        $response->assertSessionHasErrors([
            'category_id',
            'price',
        ]);

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'name' => 'Original Monitor',
            'price' => 100,
            'stock' => 10,
        ]);
    }


    public function test_product_creation_rejects_non_image_files(): void
    {
        Storage::fake(config('filesystems.default'));

        $admin = User::factory()->create(['is_admin' => true]);
        $category = Category::firstOrFail();

        $response = $this->actingAs($admin)->post(
            route('admin.products.store'),
            [
                'category_id' => $category->id,
                'name' => 'Invalid Image Product',
                'price' => 100,
                'stock' => 10,
                'image' => UploadedFile::fake()->create(
                    'document.pdf',
                    100,
                    'application/pdf'
                ),
            ]
        );

        $response->assertSessionHasErrors('image');

        $this->assertDatabaseMissing('products', [
            'name' => 'Invalid Image Product',
        ]);

        $this->assertEmpty(Storage::disk(config('filesystems.default'))->allFiles('products'));
    }

    public function test_deleting_product_also_deletes_its_cart_items(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $customer = User::factory()->create();
        $category = Category::firstOrFail();

        $product = Product::factory()->create([
            'category_id' => $category->id,
        ]);

        $cart = Cart::factory()->create([
            'user_id' => $customer->id,
        ]);

        $cartItem = CartItem::factory()->create([
            'cart_id' => $cart->id,
            'product_id' => $product->id,
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.products.destroy', $product))
            ->assertRedirect(route('admin.products.index'));

        $this->assertDatabaseMissing('products', ['id' => $product->id]);
        $this->assertDatabaseMissing('cart_items', ['id' => $cartItem->id]);
    }

    public function test_product_with_order_history_cannot_be_deleted(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $category = Category::firstOrFail();

        $product = Product::factory()->create([
            'category_id' => $category->id,
        ]);

        OrderItem::factory()->create([
            'product_id' => $product->id,
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.products.destroy', $product))
            ->assertRedirect(route('admin.products.index'))
            ->assertSessionHas(
                'error',
                'This product cannot be deleted because it has order or inventory history. Deactivate it instead.'
            );

        $this->assertDatabaseHas('products', ['id' => $product->id]);
    }

    public function test_product_with_stock_history_cannot_be_deleted(): void
    {
        Storage::fake(config('filesystems.default'));

        $admin = User::factory()->create(['is_admin' => true]);
        $category = Category::firstOrFail();

        $image = UploadedFile::fake()->createWithContent(
            'monitor.jpg',
            file_get_contents(base_path('tests/Fixtures/monitor.png'))
        )->store('products');

        $product = Product::factory()->create([
            'category_id' => $category->id,
            'image' => $image,
        ]);

        StockAdjustment::factory()->create([
            'product_id' => $product->id,
            'user_id' => $admin->id,
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.products.destroy', $product))
            ->assertRedirect(route('admin.products.index'))
            ->assertSessionHas(
                'error',
                'This product cannot be deleted because it has order or inventory history. Deactivate it instead.'
            );

        $this->assertDatabaseHas('products', ['id' => $product->id]);
        $this->assertTrue(Storage::disk(config('filesystems.default'))->exists($image));
    }
}
