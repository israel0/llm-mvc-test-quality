<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Coupon;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApplyCouponTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_can_apply_valid_coupon_and_database_is_updated(): void
    {
        $user = User::factory()->create();
        $order = Order::factory()->create([
            'user_id' => $user->id,
            'status' => 'pending',
            'subtotal' => 200.00,
            'total' => 200.00,
        ]);
        $coupon = Coupon::factory()->create([
            'code' => 'SAVE10',
            'percentage' => 10,
            'is_active' => true,
            'expires_at' => now()->addDay(),
        ]);

        $response = $this->actingAs($user)->postJson("/api/orders/{$order->id}/apply-coupon", [
            'code' => 'SAVE10',
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'discount_amount' => 20.00,
                'new_total' => 180.00,
            ]);

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'coupon_id' => $coupon->id,
            'discount_amount' => 20.00,
            'total' => 180.00,
        ]);
    }

    public function test_non_owner_cannot_apply_coupon(): void
    {
        $owner = User::factory()->create();
        $intruder = User::factory()->create();
        $order = Order::factory()->create(['user_id' => $owner->id, 'status' => 'pending']);
        $coupon = Coupon::factory()->create(['code' => 'SAVE10', 'percentage' => 10, 'is_active' => true]);

        $response = $this->actingAs($intruder)->postJson("/api/orders/{$order->id}/apply-coupon", [
            'code' => 'SAVE10',
        ]);

        $response->assertStatus(403);
        $this->assertDatabaseMissing('orders', ['id' => $order->id, 'coupon_id' => $coupon->id]);
    }

    public function test_paid_order_cannot_be_modified(): void
    {
        $user = User::factory()->create();
        $order = Order::factory()->create(['user_id' => $user->id, 'status' => 'paid']);
        $coupon = Coupon::factory()->create(['code' => 'SAVE10', 'percentage' => 10, 'is_active' => true]);

        $response = $this->actingAs($user)->postJson("/api/orders/{$order->id}/apply-coupon", [
            'code' => 'SAVE10',
        ]);

        $response->assertStatus(422);
    }

    public function test_expired_coupon_is_rejected(): void
    {
        $user = User::factory()->create();
        $order = Order::factory()->create(['user_id' => $user->id, 'status' => 'pending']);
        $coupon = Coupon::factory()->create([
            'code' => 'OLD10',
            'percentage' => 10,
            'is_active' => true,
            'expires_at' => now()->subDay(),
        ]);

        $response = $this->actingAs($user)->postJson("/api/orders/{$order->id}/apply-coupon", [
            'code' => 'OLD10',
        ]);

        $response->assertStatus(422);
    }
}