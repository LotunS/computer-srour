<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductBrowsingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
    }

    public function test_product_listing_only_displays_active_products(): void
    {
        $category = Category::firstOrFail();

        $activeProduct = Product::factory()->create([
            'category_id' => $category->id,
            'is_active' => true,
        ]);

        $inactiveProduct = Product::factory()->create([
            'category_id' => $category->id,
            'is_active' => false,
        ]);

        Product::whereKeyNot([$activeProduct->id, $inactiveProduct->id])->delete();

        $response = $this->get(route('products.index'));

        $response->assertOk();

        $response->assertSee($activeProduct->name);
        $response->assertDontSee($inactiveProduct->name);
    }

    public function test_category_listing_only_displays_active_products(): void
    {
        $category = Category::firstOrFail();

        $activeProduct = Product::factory()->create([
            'category_id' => $category->id,
            'is_active' => true,
        ]);

        $inactiveProduct = Product::factory()->create([
            'category_id' => $category->id,
            'is_active' => false,
        ]);

        $response = $this->get(
            route('products.category', $category->slug)
        );

        $response->assertOk();
        $response->assertSee($activeProduct->name);
        $response->assertDontSee($inactiveProduct->name);
    }

    public function test_inactive_product_details_return_404(): void
    {
        $category = Category::firstOrFail();

        $product = Product::factory()->create([
            'category_id' => $category->id,
            'is_active' => false,
        ]);

        $response = $this->get(
            route('products.show', [
                'category' => $category->slug,
                'product' => $product->slug,
            ])
        );

        $response->assertNotFound();
    }

    public function test_product_details_require_the_correct_category(): void
    {
        $categories = Category::take(2)->get();

        $this->assertCount(2, $categories);

        $product = Product::factory()->create([
            'category_id' => $categories[0]->id,
            'is_active' => true,
        ]);

        $response = $this->get(
            route('products.show', [
                'category' => $categories[1]->slug,
                'product' => $product->slug,
            ])
        );

        $response->assertNotFound();
    }



    public function test_products_can_be_searched_by_name(): void
    {
        $category = Category::firstOrFail();

        $matchingProduct = Product::factory()->create([
            'category_id' => $category->id,
            'name' => 'Gaming Keyboard',
            'is_active' => true,
        ]);

        $otherProduct = Product::factory()->create([
            'category_id' => $category->id,
            'name' => 'Wireless Mouse',
            'is_active' => true,
        ]);

        $response = $this->get(route('products.index', [
            'search' => 'Gaming',
        ]));

        $response->assertOk();
        $response->assertSee($matchingProduct->name);
        $response->assertDontSee($otherProduct->name);
    }

    public function test_products_can_be_filtered_by_category(): void
    {
        $categories = Category::take(2)->get();

        $matchingProduct = Product::factory()->create([
            'category_id' => $categories[0]->id,
            'is_active' => true,
        ]);

        $otherProduct = Product::factory()->create([
            'category_id' => $categories[1]->id,
            'is_active' => true,
        ]);

        $response = $this->get(route('products.index', [
            'category' => $categories[0]->id,
        ]));

        $response->assertOk();
        $response->assertSee($matchingProduct->name);
        $response->assertDontSee($otherProduct->name);
    }

    public function test_products_can_be_filtered_by_price_range(): void
    {
        $category = Category::firstOrFail();

        $cheapProduct = Product::factory()->create([
            'category_id' => $category->id,
            'price' => 50,
            'is_active' => true,
        ]);

        $matchingProduct = Product::factory()->create([
            'category_id' => $category->id,
            'price' => 150,
            'is_active' => true,
        ]);

        $expensiveProduct = Product::factory()->create([
            'category_id' => $category->id,
            'price' => 300,
            'is_active' => true,
        ]);

        $response = $this->get(route('products.index', [
            'min_price' => 100,
            'max_price' => 200,
        ]));

        $response->assertOk();
        $response->assertSee($matchingProduct->name);
        $response->assertDontSee($cheapProduct->name);
        $response->assertDontSee($expensiveProduct->name);
    }

    public function test_products_can_be_sorted_by_price_ascending(): void
    {
        $category = Category::firstOrFail();

        Product::query()->delete();

        $expensiveProduct = Product::factory()->create([
            'category_id' => $category->id,
            'name' => 'Expensive Product',
            'price' => 300,
            'is_active' => true,
        ]);

        $cheapProduct = Product::factory()->create([
            'category_id' => $category->id,
            'name' => 'Cheap Product',
            'price' => 50,
            'is_active' => true,
        ]);

        $response = $this->get(route('products.index', [
            'sort' => 'price_asc',
        ]));

        $response->assertOk();

        $names = $response->viewData('products')
            ->getCollection()
            ->pluck('name')
            ->all();

        $this->assertSame(
            ['Cheap Product', 'Expensive Product'],
            $names
        );
    }

    public function test_products_can_be_sorted_by_price_descending(): void
    {
        $category = Category::firstOrFail();

        Product::query()->delete();

        $cheapProduct = Product::factory()->create([
            'category_id' => $category->id,
            'name' => 'Cheap Product',
            'price' => 50,
            'is_active' => true,
        ]);

        $expensiveProduct = Product::factory()->create([
            'category_id' => $category->id,
            'name' => 'Expensive Product',
            'price' => 300,
            'is_active' => true,
        ]);

        $response = $this->get(route('products.index', [
            'sort' => 'price_desc',
        ]));

        $response->assertOk();

        $names = $response->viewData('products')
            ->getCollection()
            ->pluck('name')
            ->all();

        $this->assertSame(
            ['Expensive Product', 'Cheap Product'],
            $names
        );
    }

    public function test_product_filters_can_be_combined(): void
    {
        $categories = Category::take(2)->get();

        $matchingProduct = Product::factory()->create([
            'category_id' => $categories[0]->id,
            'name' => 'Gaming Laptop',
            'price' => 1500,
            'is_active' => true,
        ]);

        $wrongCategory = Product::factory()->create([
            'category_id' => $categories[1]->id,
            'name' => 'Gaming Desktop',
            'price' => 1500,
            'is_active' => true,
        ]);

        $wrongPrice = Product::factory()->create([
            'category_id' => $categories[0]->id,
            'name' => 'Gaming Monitor',
            'price' => 300,
            'is_active' => true,
        ]);

        $response = $this->get(route('products.index', [
            'search' => 'Gaming',
            'category' => $categories[0]->id,
            'min_price' => 1000,
        ]));

        $response->assertOk();
        $response->assertSee($matchingProduct->name);
        $response->assertDontSee($wrongCategory->name);
        $response->assertDontSee($wrongPrice->name);
    }

    public function test_product_filters_are_preserved_during_pagination(): void
    {
        Product::query()->delete();

        $category = Category::firstOrFail();

        Product::factory()->count(13)->create([
            'category_id' => $category->id,
            'is_active' => true,
        ]);

        $response = $this->get(route('products.index', [
            'category' => $category->id,
            'sort' => 'price_asc',
        ]));

        $response->assertOk();

        $response->assertSee('category=' . $category->id, false);
        $response->assertSee('sort=price_asc', false);
    }

    public function test_invalid_category_filter_is_rejected(): void
    {
        $response = $this->get(route('products.index', [
            'category' => 999999,
        ]));

        $response->assertSessionHasErrors('category');
    }

    public function test_invalid_sort_option_is_rejected(): void
    {
        $response = $this->get(route('products.index', [
            'sort' => 'random',
        ]));

        $response->assertSessionHasErrors('sort');
    }

    public function test_maximum_price_cannot_be_lower_than_minimum_price(): void
    {
        $response = $this->get(route('products.index', [
            'min_price' => 200,
            'max_price' => 100,
        ]));

        $response->assertSessionHasErrors('max_price');
    }

    public function test_search_results_only_include_active_products(): void
    {
        $category = Category::firstOrFail();

        $activeProduct = Product::factory()->create([
            'category_id' => $category->id,
            'name' => 'Gaming Keyboard',
            'is_active' => true,
        ]);

        $inactiveProduct = Product::factory()->create([
            'category_id' => $category->id,
            'name' => 'Gaming Mouse',
            'is_active' => false,
        ]);

        $this->get(route('products.index', [
            'search' => 'Gaming',
        ]))
            ->assertOk()
            ->assertSee($activeProduct->name)
            ->assertDontSee($inactiveProduct->name);
    }
    public function test_negative_minimum_price_is_rejected(): void
    {
        $this->get(route('products.index', [
            'min_price' => -10,
        ]))->assertSessionHasErrors('min_price');
    }

    public function test_negative_maximum_price_is_rejected(): void
    {
        $this->get(route('products.index', [
            'max_price' => -10,
        ]))->assertSessionHasErrors('max_price');
    }
}
