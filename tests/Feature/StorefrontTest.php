<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StorefrontTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_storefront_pages_render_successfully(): void
    {
        foreach (['/', '/catalog', '/catalog/1', '/compose', '/cart', '/favorites', '/orders', '/profile', '/info', '/info/faq', '/admin/login'] as $uri) {
            $this->get($uri)->assertStatus(200);
        }
    }

    public function test_order_creation_is_idempotent_and_validates_stock(): void
    {
        $payload = [
            'idempotencyKey' => 'test-uuid-1234',
            'type' => 'order',
            'customerName' => 'Алишер К.',
            'customerPhone' => '+77771234567',
            'items' => [
                ['productId' => 1, 'variant' => 'demo-v-1', 'quantity' => 1],
            ],
        ];

        $first = $this->postJson('/api/orders/create', $payload)->assertStatus(200)->json();
        $this->assertTrue($first['ok']);

        $second = $this->postJson('/api/orders/create', $payload)->assertStatus(200)->json();
        $this->assertTrue($second['duplicate']);
        $this->assertSame($first['orderNumber'], $second['orderNumber']);

        // Out-of-stock variant returns 409 OUT_OF_STOCK
        $this->postJson('/api/orders/create', [
            'idempotencyKey' => 'test-uuid-oos',
            'type' => 'order',
            'customerName' => 'Алишер К.',
            'customerPhone' => '+77771234567',
            'items' => [
                ['productId' => 1, 'variant' => 'demo-v-4', 'quantity' => 1],
            ],
        ])->assertStatus(409)->assertJson(['code' => 'OUT_OF_STOCK']);
    }

    public function test_content_manager_rbac_restriction(): void
    {
        $cm = User::where('role', 'content_manager')->firstOrFail();
        $this->actingAs($cm)->get('/admin/products')->assertStatus(200);
        $this->actingAs($cm)->get('/admin')->assertStatus(403);
    }
}
