<?php

namespace Tests\Feature;

use App\Models\Faktur;
use App\Models\Toko;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class CreateFakturInvoiceTest extends TestCase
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

    private function fakturPayload(Toko $toko): array
    {
        return [
            'toko_id' => $toko->id,
            'nomor_faktur' => 'INV-001',
            'tanggal_nota' => '15/11/2026',
            'total_tagihan' => 100000,
            'total_dibayar' => 25000,
            'metode_bayar' => 'Cash',
        ];
    }

    public function test_saving_an_invoice_returns_links_to_view_and_download_it(): void
    {
        Notification::fake();

        [, $sales, $toko] = $this->makeSalesWithAdmin();

        $response = $this->actingAs($sales)->post(
            route('sales.addFaktur'),
            $this->fakturPayload($toko),
            ['Accept' => 'application/json']
        );

        $response->assertOk()
            ->assertJson(['success' => true])
            ->assertJsonMissingPath('foto_url')
            ->assertJsonStructure(['faktur_id', 'invoice_url', 'invoice_download_url']);

        $faktur = Faktur::firstOrFail();

        $this->assertSame($faktur->id, $response->json('faktur_id'));

        $this->actingAs($sales)
            ->get(route('sales.riwayat.show', $faktur->id))
            ->assertOk()
            ->assertDontSee('Lihat Foto Faktur');

        $this->actingAs($sales)
            ->get($response->json('invoice_url'))
            ->assertOk()
            ->assertSee('INV-001');

        $this->actingAs($sales)
            ->get($response->json('invoice_download_url'))
            ->assertOk()
            ->assertHeader('Content-Type', 'application/pdf');
    }

    public function test_the_success_screen_exposes_view_and_download_invoice_actions(): void
    {
        [, $sales] = $this->makeSalesWithAdmin();

        $this->actingAs($sales)
            ->get(route('sales.input'))
            ->assertOk()
            ->assertSee('success-view-invoice', false)
            ->assertSee('success-download-invoice', false)
            ->assertSee('Lihat Invoice')
            ->assertSee('Unduh Invoice');
    }

    public function test_it_rejects_an_impossible_invoice_date(): void
    {
        Notification::fake();

        [, $sales, $toko] = $this->makeSalesWithAdmin();

        $payload = $this->fakturPayload($toko);
        $payload['tanggal_nota'] = '31/02/2026';

        $this->actingAs($sales)
            ->post(route('sales.addFaktur'), $payload, ['Accept' => 'application/json'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['tanggal_nota']);

        $this->assertSame(0, Faktur::count());
    }

    public function test_another_sales_cannot_view_the_generated_invoice(): void
    {
        Notification::fake();

        [, $sales, $toko] = $this->makeSalesWithAdmin();

        $response = $this->actingAs($sales)->post(
            route('sales.addFaktur'),
            $this->fakturPayload($toko),
            ['Accept' => 'application/json']
        );

        $otherSales = User::factory()->create([
            'role' => 'sales',
            'parent_admin_id' => $sales->parent_admin_id,
            'admin_code' => null,
        ]);

        $this->actingAs($otherSales)
            ->get($response->json('invoice_url'))
            ->assertNotFound();
    }

    public function test_faktur_table_no_longer_has_photo_columns(): void
    {
        $this->assertFalse(Schema::hasColumn('fakturs', 'foto_url'));
        $this->assertFalse(Schema::hasColumn('fakturs', 'foto_path'));
    }

    public function test_a_paid_invoice_cannot_be_updated_with_another_payment(): void
    {
        Notification::fake();

        [, $sales, $toko] = $this->makeSalesWithAdmin();

        $faktur = Faktur::create([
            'toko_id' => $toko->id,
            'nomor_faktur' => 'INV-PAID',
            'tanggal_nota' => '2026-11-15',
            'total_tagihan' => 100000,
            'total_dibayar' => 100000,
            'metode_bayar' => 'Cash',
            'status' => 'lunas',
            'sales_id' => $sales->id,
        ]);

        $this->actingAs($sales)
            ->post(route('sales.riwayat.update', $faktur->id), [
                'tanggal_pembayaran' => now()->toDateString(),
                'nominal_pembayaran' => 50000,
                'metode_pembayaran' => 'Cash',
            ])
            ->assertRedirect(route('sales.riwayat.show', $faktur->id))
            ->assertSessionHas('error');

        $this->assertSame(100000.0, (float) $faktur->fresh()->total_dibayar);
    }

    public function test_payment_update_rejects_unknown_payment_methods(): void
    {
        [, $sales, $toko] = $this->makeSalesWithAdmin();

        $faktur = Faktur::create([
            'toko_id' => $toko->id,
            'nomor_faktur' => 'INV-OPEN',
            'tanggal_nota' => '2026-11-15',
            'total_tagihan' => 100000,
            'total_dibayar' => 0,
            'metode_bayar' => 'Cash',
            'status' => 'belum_lunas',
            'sales_id' => $sales->id,
        ]);

        $this->actingAs($sales)
            ->post(route('sales.riwayat.update', $faktur->id), [
                'tanggal_pembayaran' => now()->toDateString(),
                'nominal_pembayaran' => 50000,
                'metode_pembayaran' => 'Crypto',
            ])
            ->assertSessionHasErrors('metode_pembayaran');

        $this->assertSame(0.0, (float) $faktur->fresh()->total_dibayar);
    }
}
