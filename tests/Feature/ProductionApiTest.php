<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductionApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_password_reset_request_is_available(): void
    {
        User::factory()->create(['email' => 'client@example.com']);

        $response = $this->postJson('/api/password/forgot', [
            'email' => 'client@example.com',
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('status', true);
    }

    public function test_admin_can_create_product(): void
    {
        Category::create(['name' => 'Supplements', 'active' => true]);
        $admin = User::factory()->create(['role_id' => User::ROLE_ADMIN]);

        $response = $this->actingAs($admin, 'sanctum')->postJson('/api/products', [
            'name' => 'Protein Powder',
            'slug' => 'protein-powder',
            'description' => 'Premium whey protein',
            'price' => 49.99,
            'stock_quantity' => 20,
            'category_id' => 1,
            'is_active' => true,
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('data.name', 'Protein Powder');
    }
}
