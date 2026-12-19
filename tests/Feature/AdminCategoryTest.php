<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminCategoryTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
    }

    public function test_admin_can_create_category(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $response = $this->actingAs($admin)->post(
            route('admin.categories.store'),
            [
                'name' => 'Gaming Accessories',
                'description' => 'Accessories for gaming.',
            ]
        );

        $response->assertRedirect(route('admin.categories.index'));
        $response->assertSessionHas(
            'success',
            'Category created successfully.'
        );

        $this->assertDatabaseHas('categories', [
            'name' => 'Gaming Accessories',
            'slug' => 'gaming-accessories',
            'description' => 'Accessories for gaming.',
        ]);
    }

    public function test_admin_can_update_category(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $category = Category::factory()->create([
            'name' => 'Old Category',
            'slug' => 'old-category',
        ]);

        $response = $this->actingAs($admin)->put(
            route('admin.categories.update', $category),
            [
                'name' => 'Updated Category',
                'description' => 'Updated description.',
            ]
        );

        $response->assertRedirect(route('admin.categories.index'));
        $response->assertSessionHas(
            'success',
            'Category updated successfully.'
        );

        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
            'name' => 'Updated Category',
            'slug' => 'updated-category',
            'description' => 'Updated description.',
        ]);
    }

    public function test_admin_can_delete_empty_category(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $category = Category::factory()->create();

        $response = $this->actingAs($admin)->delete(
            route('admin.categories.destroy', $category)
        );

        $response->assertRedirect(route('admin.categories.index'));
        $response->assertSessionHas(
            'success',
            'Category deleted successfully.'
        );

        $this->assertDatabaseMissing('categories', [
            'id' => $category->id,
        ]);
    }

    public function test_admin_cannot_delete_category_with_products(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $category = Category::factory()->create();

        $product = Product::factory()->create([
            'category_id' => $category->id,
        ]);

        $response = $this->actingAs($admin)->delete(
            route('admin.categories.destroy', $category)
        );

        $response->assertRedirect(route('admin.categories.index'));
        $response->assertSessionHas(
            'error',
            'Cannot delete a category that contains products.'
        );

        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
        ]);

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'category_id' => $category->id,
        ]);
    }

    public function test_category_creation_requires_a_name(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $response = $this->actingAs($admin)->post(
            route('admin.categories.store'),
            [
                'name' => '',
                'description' => 'Test description.',
            ]
        );

        $response->assertSessionHasErrors('name');

        $this->assertDatabaseMissing('categories', [
            'name' => '',
        ]);
    }

    public function test_duplicate_category_names_receive_unique_slugs(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        Category::factory()->create([
            'name' => 'Gaming Accessories',
            'slug' => 'gaming-accessories',
        ]);

        $response = $this->actingAs($admin)->post(
            route('admin.categories.store'),
            [
                'name' => 'Gaming Accessories',
                'description' => 'Another category.',
            ]
        );

        $response->assertRedirect(route('admin.categories.index'));

        $this->assertDatabaseHas('categories', [
            'name' => 'Gaming Accessories',
            'slug' => 'gaming-accessories-1',
            'description' => 'Another category.',
        ]);
    }

    public function test_updating_category_with_duplicate_name_generates_unique_slug(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        Category::factory()->create([
            'name' => 'Gaming Accessories',
            'slug' => 'gaming-accessories',
        ]);

        $category = Category::factory()->create([
            'name' => 'Old Category',
            'slug' => 'old-category',
        ]);

        $response = $this->actingAs($admin)->put(
            route('admin.categories.update', $category),
            [
                'name' => 'Gaming Accessories',
                'description' => 'Updated description.',
            ]
        );

        $response->assertRedirect(route('admin.categories.index'));

        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
            'name' => 'Gaming Accessories',
            'slug' => 'gaming-accessories-1',
        ]);
    }
    public function test_category_update_requires_a_name(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $category = Category::factory()->create([
            'name' => 'Original Category',
        ]);

        $response = $this->actingAs($admin)->put(
            route('admin.categories.update', $category),
            [
                'name' => '',
                'description' => 'Updated description.',
            ]
        );

        $response->assertSessionHasErrors('name');

        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
            'name' => 'Original Category',
        ]);
    }
}
