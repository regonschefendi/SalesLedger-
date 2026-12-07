<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Toko extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'admin_id',
        'nama_toko',
        'no_telp',
        'alamat',
        'provinsi',
        'kota',
        'kode_pos',
        'sales_id',
    ];

    protected function casts(): array
    {
        return [
            'admin_id' => 'integer',
            'sales_id' => 'integer',
        ];
    }

    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    public function fakturs()
    {
        return $this->hasMany(Faktur::class);
    }

    public function sales()
    {
        return $this->belongsToMany(User::class, 'sales_tokos', 'toko_id', 'user_id');
    }

    public function scopeOwnedByAdmin(Builder $query, User|int $admin): Builder
    {
        return $query->where('admin_id', $admin instanceof User ? $admin->id : $admin);
    }

    /**
     * Tentukan status pembayaran toko dari hasil agregat faktur.
     *
     * Nilai bisa berupa string pada driver database tertentu (mis. bigint
     * PostgreSQL), jadi semua angka dikonversi manual terlebih dahulu.
     */
    public static function paymentStatusFromInvoices(mixed $fakturCount, mixed $totalTagihan, mixed $totalDibayar): string
    {
        if ((int) $fakturCount === 0) {
            return 'belum_ada_faktur';
        }

        $sisa = (float) $totalTagihan - (float) $totalDibayar;

        return $sisa > 0 ? 'belum_lunas' : 'lunas';
    }
}
