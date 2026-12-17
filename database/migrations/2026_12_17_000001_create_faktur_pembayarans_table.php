<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('faktur_pembayarans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('faktur_id')->constrained('fakturs')->onDelete('cascade');
            $table->date('tanggal_pembayaran');
            $table->decimal('nominal', 15, 2)->default(0);
            $table->string('metode_bayar')->nullable();
            $table->timestamps();
        });

        // Backfill faktur lama yang sudah punya pembayaran menjadi satu riwayat awal.
        DB::table('fakturs')
            ->where('total_dibayar', '>', 0)
            ->chunkById(500, function ($fakturs) {
                $rows = [];

                foreach ($fakturs as $faktur) {
                    $tanggal = $faktur->tanggal_pembayaran
                        ?? $faktur->tanggal_nota
                        ?? ($faktur->created_at ? substr((string) $faktur->created_at, 0, 10) : now()->toDateString());

                    $rows[] = [
                        'faktur_id' => $faktur->id,
                        'tanggal_pembayaran' => $tanggal,
                        'nominal' => $faktur->total_dibayar,
                        'metode_bayar' => $faktur->metode_bayar,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }

                if ($rows !== []) {
                    DB::table('faktur_pembayarans')->insert($rows);
                }
            });
    }

    public function down(): void
    {
        Schema::dropIfExists('faktur_pembayarans');
    }
};
