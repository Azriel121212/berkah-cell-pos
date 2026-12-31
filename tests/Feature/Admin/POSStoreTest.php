<?php

namespace Tests\Feature\Admin;

use App\Models\DigitalProduct;
use App\Models\PhysicalProduct;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class POSStoreTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin'])->save();

        return $admin;
    }

    public function test_harga_diambil_dari_server_bukan_dari_klien(): void
    {
        $product = PhysicalProduct::create([
            'name' => 'Kabel',
            'price' => 10000,
            'stock' => 2,
        ]);

        $response = $this->actingAs($this->admin())->post(route('admin.pos.store'), [
            'customer_name' => 'Budi',
            'items' => [
                ['type' => 'physical', 'id' => $product->id, 'price' => 1, 'quantity' => 2],
            ],
            'paid_amount' => 20000,
            'is_debt' => false,
        ]);

        $response->assertRedirect(route('admin.pos.index'));
        $this->assertSame(0, $product->fresh()->stock);
        $this->assertDatabaseCount('transactions', 2);
        $this->assertDatabaseHas('transactions', [
            'product_id' => $product->id,
            'amount' => 10000,
            'customer_name' => 'Budi',
            'is_pos' => true,
            'status' => 'SUCCESS',
        ]);
    }

    public function test_stok_kurang_ditolak_dan_tidak_menulis_transaksi(): void
    {
        $product = PhysicalProduct::create([
            'name' => 'Kabel',
            'price' => 10000,
            'stock' => 2,
        ]);

        $response = $this->actingAs($this->admin())->post(route('admin.pos.store'), [
            'items' => [
                ['type' => 'physical', 'id' => $product->id, 'price' => 10000, 'quantity' => 2],
                ['type' => 'physical', 'id' => $product->id, 'price' => 10000, 'quantity' => 1],
            ],
            'paid_amount' => 30000,
            'is_debt' => false,
        ]);

        $response->assertSessionHasErrors('items');
        $this->assertSame(2, $product->fresh()->stock);
        $this->assertDatabaseCount('transactions', 0);
    }

    public function test_produk_digital_tidak_aktif_ditolak(): void
    {
        $product = DigitalProduct::create([
            'code' => 'PULSA10',
            'name' => 'Pulsa 10',
            'price' => 11000,
            'provider_price' => 10000,
            'status' => 'inactive',
        ]);

        $response = $this->actingAs($this->admin())->post(route('admin.pos.store'), [
            'items' => [
                ['type' => 'digital', 'id' => $product->id, 'price' => 11000, 'quantity' => 1],
            ],
            'paid_amount' => 11000,
            'is_debt' => false,
        ]);

        $response->assertSessionHasErrors('items');
        $this->assertDatabaseCount('transactions', 0);
    }
}
