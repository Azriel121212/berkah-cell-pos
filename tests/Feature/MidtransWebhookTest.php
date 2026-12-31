<?php

namespace Tests\Feature;

use App\Models\PhysicalProduct;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MidtransWebhookTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();
    }

    private function produk(int $stok = 5): PhysicalProduct
    {
        return PhysicalProduct::create([
            'name' => 'Produk Uji',
            'description' => 'Uji webhook',
            'price' => 10000,
            'stock' => $stok,
        ]);
    }

    private function transaksi(array $ubah = []): Transaction
    {
        $produk = $this->produk();

        return Transaction::create(array_merge([
            'user_id' => $this->user->id,
            'product_type' => 'physical',
            'product_id' => $produk->id,
            'amount' => 10000,
            'status' => 'PENDING',
        ], $ubah));
    }

    private function kirim(Transaction $transaksi, string $status, array $ubah = [], ?string $kunci = null)
    {
        $payload = array_merge([
            'order_id' => 'TRX-'.$transaksi->id.'-0123456789',
            'transaction_status' => $status,
            'status_code' => '200',
            'gross_amount' => '10000.00',
            'payment_type' => 'bank_transfer',
            'fraud_status' => 'accept',
        ], $ubah);

        $kunci = $kunci ?? (string) config('services.midtrans.server_key');
        $payload['signature_key'] = hash('sha512', $payload['order_id'].$payload['status_code'].$payload['gross_amount'].$kunci);

        return $this->postJson('/api/midtrans/notification', $payload);
    }

    private function stok(Transaction $transaksi): int
    {
        return (int) PhysicalProduct::find($transaksi->product_id)->stock;
    }

    public function test_settlement_mengurangi_stok_satu_kali(): void
    {
        $transaksi = $this->transaksi();

        $this->kirim($transaksi, 'settlement')->assertOk();

        $this->assertSame('SUCCESS', $transaksi->fresh()->status);
        $this->assertSame(4, $this->stok($transaksi));
    }

    public function test_notifikasi_ulang_tidak_mengurangi_stok_lagi(): void
    {
        $transaksi = $this->transaksi();

        $this->kirim($transaksi, 'settlement')->assertOk();
        $this->kirim($transaksi, 'settlement')->assertOk();
        $this->kirim($transaksi, 'settlement')->assertOk();

        $this->assertSame(4, $this->stok($transaksi));
    }

    public function test_capture_lalu_settlement_hanya_mengurangi_sekali(): void
    {
        $transaksi = $this->transaksi();

        $this->kirim($transaksi, 'capture')->assertOk();
        $this->kirim($transaksi, 'settlement')->assertOk();

        $this->assertSame('SUCCESS', $transaksi->fresh()->status);
        $this->assertSame(4, $this->stok($transaksi));
    }

    public function test_nominal_tidak_cocok_diabaikan(): void
    {
        $transaksi = $this->transaksi();

        $this->kirim($transaksi, 'settlement', ['gross_amount' => '1000.00'])->assertOk();

        $this->assertSame('PENDING', $transaksi->fresh()->status);
        $this->assertSame(5, $this->stok($transaksi));
    }

    public function test_selisih_satu_sen_ditolak_pada_nominal_kecil(): void
    {
        $transaksi = $this->transaksi(['amount' => 10000]);

        $this->kirim($transaksi, 'settlement', ['gross_amount' => '10000.01'])->assertOk();

        $this->assertSame('PENDING', $transaksi->fresh()->status);
        $this->assertSame(5, $this->stok($transaksi));
    }

    public function test_selisih_satu_sen_ditolak_pada_nominal_besar(): void
    {
        $transaksi = $this->transaksi(['amount' => 20000]);

        $this->kirim($transaksi, 'settlement', ['gross_amount' => '20000.01'])->assertOk();

        $this->assertSame('PENDING', $transaksi->fresh()->status);
        $this->assertSame(5, $this->stok($transaksi));
    }

    public function test_nominal_sama_tetap_diterima_pada_nominal_besar(): void
    {
        $transaksi = $this->transaksi(['amount' => 20000]);

        $this->kirim($transaksi, 'settlement', ['gross_amount' => '20000.00'])->assertOk();

        $this->assertSame('SUCCESS', $transaksi->fresh()->status);
        $this->assertSame(4, $this->stok($transaksi));
    }

    public function test_cancel_setelah_sukses_mengembalikan_stok(): void
    {
        $transaksi = $this->transaksi();

        $this->kirim($transaksi, 'settlement')->assertOk();
        $this->kirim($transaksi, 'cancel')->assertOk();

        $this->assertSame('FAILED', $transaksi->fresh()->status);
        $this->assertSame(5, $this->stok($transaksi));
    }

    public function test_pending_tidak_menurunkan_status_sukses(): void
    {
        $transaksi = $this->transaksi();

        $this->kirim($transaksi, 'settlement')->assertOk();
        $this->kirim($transaksi, 'pending')->assertOk();

        $this->assertSame('SUCCESS', $transaksi->fresh()->status);
        $this->assertSame(4, $this->stok($transaksi));
    }

    public function test_tanda_tangan_salah_ditolak(): void
    {
        $transaksi = $this->transaksi();

        $this->kirim($transaksi, 'settlement', [], 'kunci-palsu')->assertStatus(400);

        $this->assertSame('PENDING', $transaksi->fresh()->status);
        $this->assertSame(5, $this->stok($transaksi));
    }

    public function test_payload_tanpa_order_id_ditolak(): void
    {
        $this->postJson('/api/midtrans/notification', [
            'transaction_status' => 'settlement',
            'status_code' => '200',
            'gross_amount' => '10000.00',
            'signature_key' => str_repeat('a', 128),
        ])->assertStatus(400);
    }

    public function test_status_tak_dikenal_diabaikan(): void
    {
        $transaksi = $this->transaksi();

        $this->kirim($transaksi, 'refund_partial')->assertOk();

        $this->assertSame('PENDING', $transaksi->fresh()->status);
        $this->assertSame(5, $this->stok($transaksi));
    }

    public function test_transaksi_tidak_ada_dibalas_404(): void
    {
        $transaksi = $this->transaksi();
        $transaksi->delete();

        $this->kirim($transaksi, 'settlement')->assertStatus(404);
    }

    public function test_stok_nol_tidak_menjadi_negatif(): void
    {
        $produk = $this->produk(0);
        $transaksi = $this->transaksi(['product_id' => $produk->id]);

        $this->kirim($transaksi, 'settlement')->assertOk();

        $this->assertSame('SUCCESS', $transaksi->fresh()->status);
        $this->assertSame(0, $this->stok($transaksi));
    }

    public function test_produk_digital_tidak_menyentuh_stok_fisik(): void
    {
        $produk = $this->produk();
        $transaksi = $this->transaksi(['product_type' => 'digital', 'product_id' => $produk->id]);

        $this->kirim($transaksi, 'settlement')->assertOk();

        $this->assertSame(5, $this->stok($transaksi));
    }
}
