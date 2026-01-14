<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;

class ProductTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_returns_the_list_of_products()
    {
        $category = Category::factory()->create();

        Product::factory()->count(3)->create([
            'category_id' => $category->id
        ]);

        $response = $this->getJson('/api/v1/products');

        $response->assertStatus(200)
                 ->assertJsonCount(3);
    }

    #[Test]
    public function it_validates_required_fields()
    {
        $response = $this->postJson('/api/v1/products', []);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors([
                     'name',
                     'price',
                     'category_id'
                 ]);
    }

    
    #[Test]
    public function it_create_a_new_product()
    {
        $category = Category::factory()->create();

        $data = [
            'name' => 'Producto de prueba',
            'description' => 'Descripción de prueba',
            'price' => 100,
            'category_id' => $category->id
        ];

        $response = $this->postJson('/api/v1/products', $data);

        $response->assertStatus(201)
                 ->assertJsonFragment(['name' => 'Producto de prueba']);

        $this->assertDatabaseHas('products', $data);
    }

    #[Test]
public function it_updates_a_product()
{
    $category = Category::factory()->create();
    $product = Product::factory()->create([
        'category_id' => $category->id
    ]);

    $data = [
        'name' => 'Producto actualizado',
        'price' => 150,
        'category_id' => $category->id
    ];

    $response = $this->putJson("/api/v1/products/{$product->id}", $data);

    $response->assertStatus(200)
             ->assertJsonFragment(['name' => 'Producto actualizado']);

    $this->assertDatabaseHas('products', [
        'id' => $product->id,
        'name' => 'Producto actualizado',
        'price' => 150
    ]);
}


    #[Test]
    public function it_deletes_a_product()
    {
        $category = Category::factory()->create();

        $product = Product::factory()->create([
            'category_id' => $category->id
        ]);

        $response = $this->deleteJson("/api/v1/products/{$product->id}");

        $response->assertStatus(200);

        $this->assertDatabaseMissing('products', [
            'id' => $product->id
        ]);
    }
}

