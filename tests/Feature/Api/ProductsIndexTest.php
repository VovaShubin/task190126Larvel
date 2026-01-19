<?php

namespace Tests\Feature\Api;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class ProductsIndexTest extends TestCase
{
    use RefreshDatabase;

    public function test_returns_paginated_products(): void
    {
        Product::factory()->count(25)->create();

        $response = $this->getJson('/api/products?per_page=10');

        $response
            ->assertOk()
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'name',
                        'price',
                        'category_id',
                        'in_stock',
                        'rating',
                        'created_at',
                        'updated_at',
                    ],
                ],
                'links' => ['first', 'last', 'prev', 'next'],
                'meta' => [
                    'current_page',
                    'from',
                    'last_page',
                    'links',
                    'path',
                    'per_page',
                    'to',
                    'total',
                ],
            ])
            ->assertJsonPath('meta.per_page', 10)
            ->assertJsonPath('meta.total', 25);
    }

    public function test_filter_by_q_searches_by_substring_in_name(): void
    {
        Product::factory()->create(['name' => 'Apple iPhone 15']);
        Product::factory()->create(['name' => 'Samsung Galaxy']);

        $response = $this->getJson('/api/products?q=iphone&per_page=50');

        $response->assertOk();
        $this->assertCount(1, $response->json('data'));
        $this->assertSame('Apple iPhone 15', $response->json('data.0.name'));
    }

    public function test_filter_by_price_range(): void
    {
        Product::factory()->create(['name' => 'P10', 'price' => 10.00]);
        Product::factory()->create(['name' => 'P20', 'price' => 20.00]);
        Product::factory()->create(['name' => 'P30', 'price' => 30.00]);

        $response = $this->getJson('/api/products?price_from=15&price_to=25&per_page=50');

        $response->assertOk();
        $this->assertCount(1, $response->json('data'));
        $this->assertSame('P20', $response->json('data.0.name'));
    }

    public function test_filter_by_category_id(): void
    {
        $c1 = Category::factory()->create();
        $c2 = Category::factory()->create();

        Product::factory()->count(2)->create(['category_id' => $c1->id]);
        Product::factory()->count(3)->create(['category_id' => $c2->id]);

        $response = $this->getJson('/api/products?category_id='.$c1->id.'&per_page=50');

        $response->assertOk();
        $this->assertCount(2, $response->json('data'));
        foreach ($response->json('data') as $row) {
            $this->assertSame($c1->id, $row['category_id']);
        }
    }

    public function test_filter_by_in_stock_boolean(): void
    {
        Product::factory()->create(['name' => 'In', 'in_stock' => true]);
        Product::factory()->create(['name' => 'Out', 'in_stock' => false]);

        $response = $this->getJson('/api/products?in_stock=true&per_page=50');

        $response->assertOk();
        $this->assertCount(1, $response->json('data'));
        $this->assertSame('In', $response->json('data.0.name'));
    }

    public function test_filter_by_rating_from(): void
    {
        Product::factory()->create(['name' => 'Low', 'rating' => 2.0]);
        Product::factory()->create(['name' => 'High', 'rating' => 4.5]);

        $response = $this->getJson('/api/products?rating_from=4&per_page=50');

        $response->assertOk();
        $this->assertCount(1, $response->json('data'));
        $this->assertSame('High', $response->json('data.0.name'));
    }

    public function test_sort_price_asc(): void
    {
        $p1 = Product::factory()->create(['name' => 'A', 'price' => 30.00]);
        $p2 = Product::factory()->create(['name' => 'B', 'price' => 10.00]);
        $p3 = Product::factory()->create(['name' => 'C', 'price' => 20.00]);

        $response = $this->getJson('/api/products?sort=price_asc&per_page=50');

        $response->assertOk();
        $ids = array_column($response->json('data'), 'id');
        $this->assertSame([$p2->id, $p3->id, $p1->id], $ids);
    }

    public function test_sort_price_desc(): void
    {
        $p1 = Product::factory()->create(['name' => 'A', 'price' => 30.00]);
        $p2 = Product::factory()->create(['name' => 'B', 'price' => 10.00]);
        $p3 = Product::factory()->create(['name' => 'C', 'price' => 20.00]);

        $response = $this->getJson('/api/products?sort=price_desc&per_page=50');

        $response->assertOk();
        $ids = array_column($response->json('data'), 'id');
        $this->assertSame([$p1->id, $p3->id, $p2->id], $ids);
    }

    public function test_sort_rating_desc(): void
    {
        $p1 = Product::factory()->create(['name' => 'A', 'rating' => 1.0]);
        $p2 = Product::factory()->create(['name' => 'B', 'rating' => 4.9]);
        $p3 = Product::factory()->create(['name' => 'C', 'rating' => 3.0]);

        $response = $this->getJson('/api/products?sort=rating_desc&per_page=50');

        $response->assertOk();
        $ids = array_column($response->json('data'), 'id');
        $this->assertSame([$p2->id, $p3->id, $p1->id], $ids);
    }

    public function test_sort_newest_is_default_and_uses_created_at_desc(): void
    {
        $old = Product::factory()->create([
            'name' => 'Old',
            'created_at' => Carbon::parse('2020-01-01 00:00:00'),
        ]);

        $new = Product::factory()->create([
            'name' => 'New',
            'created_at' => Carbon::parse('2022-01-01 00:00:00'),
        ]);

        $response = $this->getJson('/api/products?per_page=50');

        $response->assertOk();
        $ids = array_column($response->json('data'), 'id');
        $this->assertSame([$new->id, $old->id], $ids);
    }

    public function test_invalid_sort_returns_422(): void
    {
        $response = $this->getJson('/api/products?sort=bad_value');

        $response->assertStatus(422)->assertJsonValidationErrors(['sort']);
    }
}
