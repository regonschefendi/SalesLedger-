<?php

namespace App\Http\Controllers\sales;

use App\Http\Controllers\Controller;
use App\Models\Faktur;
use App\Models\User;
use App\Notifications\SystemNotification;
use App\Support\Format;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;

class SalesRiwayatController extends Controller
{
    public function index(Request $request)
    {
        $query = Faktur::forSales(Auth::user())->orderBy('fakturs.created_at', 'desc');

        // Filter search bar
        if ($request->filled('q')) {
            $search = is_string($request->q) ? trim($request->q) : '';

            if ($search !== '') {
                $query->where(function ($q) use ($search) {
                    $q->whereLike('fakturs.nomor_faktur', "%{$search}%")
                        ->orWhereHas('toko', function ($qToko) use ($search) {
                            $qToko->whereLike('nama_toko', "%{$search}%");
                        });
                });
            }
        }

        // Filter status (Lunas / Belum Lunas)
        if ($request->filled('status') && $request->status !== 'semua') {
            $query->where('fakturs.status', $request->status);
        }

        $fakturs = $query
            ->leftJoin('tokos', function ($join) {
                $join->on('tokos.id', '=', 'fakturs.toko_id')->whereNull('tokos.deleted_at');
            })
            ->select('fakturs.*', 'tokos.nama_toko as toko_name')
            ->get();

        // Mengelompokkan berdasarkan tanggal untuk UI
        $groupedFakturs = $fakturs->groupBy(function ($faktur) {
            $date = Carbon::parse($faktur->created_at)->startOfDay();
            if ($date->isToday()) {
                return 'Hari ini';
            }
            if ($date->isYesterday()) {
                return 'Kemarin';
            }

            return $date->translatedFormat('d F Y');
        });

        return view('sales.riwayat.index', compact('groupedFakturs'));
    }

    public function show($id)
    {
        // Pastikan hanya bisa lihat faktur miliknya sendiri
        $faktur = Faktur::with(['toko', 'pembayarans'])->forSales(Auth::user())->findOrFail($id);

        return view('sales.riwayat.show', compact('faktur'));
    }

    // public function detail($id)
    // {
    //     $faktur = Faktur::with('toko')->where('sales_id', Auth::id())->findOrFail($id);
    //     return view('sales.riwayat.detail', compact('faktur'));
    // }

    public function editPembayaran($id)
    {
        $faktur = Faktur::with('toko')->forSales(Auth::user())->findOrFail($id);

        // Mencegah akses ke faktur yang sudah lunas
        if ($faktur->status === 'lunas') {
            return redirect()->route('sales.riwayat.show', $id)->with('error', 'Faktur sudah lunas.');
        }

        return view('sales.riwayat.edit', compact('faktur'));
    }

    public function updatePembayaran(Request $request, $id)
    {
        $faktur = Faktur::forSales(Auth::user())->findOrFail($id);

        if ($faktur->status === 'lunas') {
            return redirect()->route('sales.riwayat.show', $id)->with('error', 'Faktur sudah lunas.');
        }

        $request->validate([
            'tanggal_pembayaran' => 'required|date|before_or_equal:today',
            'nominal_pembayaran' => 'required|numeric|min:1',
            'metode_pembayaran' => 'required|in:Cash,Transfer',
        ], [
            'tanggal_pembayaran.before_or_equal' => 'Tanggal pembayaran tidak boleh melebihi hari ini.',
            'metode_pembayaran.in' => 'Metode pembayaran tidak valid.',
        ]);

        // Hitung nominal yang benar-benar dibayarkan (dibatasi sisa tagihan)
        $sisaTagihan = max(0, (float) $faktur->total_tagihan - (float) $faktur->total_dibayar);
        $nominalDibayar = min((float) $request->nominal_pembayaran, $sisaTagihan);

        if ($nominalDibayar <= 0) {
            return redirect()->route('sales.riwayat.show', $id)->with('error', 'Faktur sudah lunas.');
        }

        $totalDibayarBaru = (float) $faktur->total_dibayar + $nominalDibayar;
        $statusBaru = ($totalDibayarBaru >= (float) $faktur->total_tagihan) ? 'lunas' : 'belum_lunas';

        DB::transaction(function () use ($faktur, $request, $totalDibayarBaru, $statusBaru, $nominalDibayar) {
            $faktur->update([
                'total_dibayar' => $totalDibayarBaru,
                'metode_bayar' => $request->metode_pembayaran,
                'tanggal_pembayaran' => $request->tanggal_pembayaran,
                'status' => $statusBaru,
            ]);

            $faktur->pembayarans()->create([
                'tanggal_pembayaran' => $request->tanggal_pembayaran,
                'nominal' => $nominalDibayar,
                'metode_bayar' => $request->metode_pembayaran,
            ]);
        });

        // Notifikasi untuk admin bahwa sales mencatat pembayaran.
        /** @var User $sales */
        $sales = Auth::user();
        $admin = $sales->parentAdmin;

        if ($admin) {
            Notification::send(
                $admin,
                new SystemNotification(
                    'Pembayaran Dicatat',
                    $sales->full_name.' mencatat pembayaran nota '.$faktur->nomor_faktur
                        .' sebesar '.Format::rupiah($nominalDibayar).'.',
                    route('admin.pembukuan.show', $faktur->id),
                    'pembayaran'
                )
            );
        }

        // Redirect ke halaman khusus success update
        return view('sales.riwayat.success-update', compact('faktur'));
    }
}
