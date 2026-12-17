<?php

namespace Tests\Feature;

use App\Models\Faktur;
use App\Models\FakturPembayaran;
use App\Models\Toko;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class PaymentHistoryTest extends TestCase
{
    use RefreshDatabase;

    private function makeSalesWithAdmin(): array
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'admin_code' => 'ADMIN1',
        ]);

        $sales = User::factory()->create([
            'role' => 'sales',
            'parent_admin_id' => $admin->id,
            'admin_code' => null,
        ]);

        $toko = Toko::create([
            'admin_id' => $admin->id,
            'nama_toko' => 'Toko Sumber Rejeki',
        ]);

        return [$admin, $sales, $toko];
    }

    private function createFakturWithInitialPayment(User $sales, Toko $toko, int $tagihan = 200000, int $dibayar = 50000): Faktur
    {
        $this->actingAs($sales)
            ->postJson(route('sales.addFaktur'), [
                'toko_id' => $toko->id,
                'nomor_faktur' => 'INV-HISTORY',
                'tanggal_nota' => '15/11/2026',
                'total_tagihan' => $tagihan,
                'total_dibayar' => $dibayar,
                'metode_bayar' => 'Cash',
            ])
            ->assertOk()
            ->assertJson(['success' => true]);

        return Faktur::firstOrFail();
    }

    public function test_initial_payment_is_recorded_in_payment_history(): void
    {
        Notification::fake();

        [, $sales, $toko] = $this->makeSalesWithAdmin();

        $faktur = $this->createFakturWithInitialPayment($sales, $toko);

        $this->assertDatabaseHas('faktur_pembayarans', [
            'faktur_id' => $faktur->id,
            'nominal' => 50000,
            'metode_bayar' => 'Cash',
        ]);

        $this->actingAs($sales)
            ->get(route('sales.riwayat.show', $faktur->id))
            ->assertOk()
            ->assertSee('Riwayat Pembayaran')
            ->assertSee('Pembayaran Awal')
            ->assertSee('Rp50.000')
            ->assertSee('Total kumulatif: Rp50.000');
    }

    public function test_payment_updates_append_history_until_lunas_and_show_in_detail_pages(): void
    {
        Notification::fake();

        [$admin, $sales, $toko] = $this->makeSalesWithAdmin();
        $faktur = $this->createFakturWithInitialPayment($sales, $toko);

        $this->actingAs($sales)
            ->post(route('sales.riwayat.update', $faktur->id), [
                'tanggal_pembayaran' => '2026-11-16',
                'nominal_pembayaran' => 100000,
                'metode_pembayaran' => 'Transfer',
            ])
            ->assertOk();

        $this->actingAs($sales)
            ->post(route('sales.riwayat.update', $faktur->id), [
                'tanggal_pembayaran' => '2026-11-17',
                'nominal_pembayaran' => 50000,
                'metode_pembayaran' => 'Cash',
            ])
            ->assertOk();

        $this->assertSame(3, FakturPembayaran::where('faktur_id', $faktur->id)->count());
        $this->assertSame('lunas', $faktur->fresh()->status);

        $history = $faktur->pembayarans()->get();
        $this->assertSame(['50000.00', '100000.00', '50000.00'], $history->pluck('nominal')->map(fn ($n) => number_format((float) $n, 2, '.', ''))->all());
        $this->assertSame(['Cash', 'Transfer', 'Cash'], $history->pluck('metode_bayar')->all());

        $this->actingAs($sales)
            ->get(route('sales.riwayat.show', $faktur->id))
            ->assertOk()
            ->assertSee('Pembayaran Awal')
            ->assertSee('Pembayaran ke-2')
            ->assertSee('Pembayaran ke-3')
            ->assertSee('Total kumulatif: Rp150.000')
            ->assertSee('Total kumulatif: Rp200.000')
            ->assertSee('Lunas');

        $this->actingAs($admin)
            ->get(route('admin.pembukuan.show', $faktur->id))
            ->assertOk()
            ->assertSee('Riwayat Pembayaran')
            ->assertSee('Pembayaran Awal')
            ->assertSee('Pembayaran ke-2')
            ->assertSee('Pembayaran ke-3')
            ->assertSee('Total kumulatif: Rp200.000');
    }

    public function test_overpayment_history_records_only_the_applied_amount(): void
    {
        Notification::fake();

        [, $sales, $toko] = $this->makeSalesWithAdmin();
        $faktur = $this->createFakturWithInitialPayment($sales, $toko, 100000, 0);

        $this->actingAs($sales)
            ->post(route('sales.riwayat.update', $faktur->id), [
                'tanggal_pembayaran' => '2026-11-16',
                'nominal_pembayaran' => 150000,
                'metode_pembayaran' => 'Cash',
            ])
            ->assertOk();

        $this->assertDatabaseHas('faktur_pembayarans', [
            'faktur_id' => $faktur->id,
            'nominal' => 100000,
            'metode_bayar' => 'Cash',
        ]);

        $this->assertSame('lunas', $faktur->fresh()->status);
        $this->assertSame(100000.0, (float) $faktur->fresh()->total_dibayar);
    }
}
