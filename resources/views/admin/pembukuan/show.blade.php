@use('App\Support\Format')
<!DOCTYPE html>
<html lang="id">
<head>
    <x-head title="Detail Pembukuan - Sales Ledger" />
</head>
<body class="bg-gray-50 text-gray-800 antialiased">

    <div class="min-h-screen flex flex-col max-w-md mx-auto bg-white relative pb-20 shadow-2xl overflow-hidden">
        
        <x-back-header
            title="Detail Pembukuan"
            :back-url="$backUrl ?? route('admin.pembukuan.index')"
            color="text-blue-600"
            border-class="border-b border-gray-50"
        />

        <div class="px-5 pt-4 space-y-4 flex-grow overflow-y-auto no-scrollbar pb-10">
            
            <div class="p-3.5 rounded-xl border {{ $faktur->status == 'lunas' ? 'bg-emerald-50 border-emerald-200 text-emerald-600' : 'bg-orange-50 border-orange-200 text-orange-700' }} text-[12px] font-bold flex items-center space-x-2">
                <div class="w-2 h-2 rounded-full {{ $faktur->status == 'lunas' ? 'bg-emerald-500' : 'bg-orange-500' }}"></div>
                <span>{{ $faktur->status == 'lunas' ? 'Lunas' : 'Belum Lunas' }}</span>
            </div>

            <div class="border border-gray-100 rounded-2xl p-4 shadow-sm bg-white space-y-4">
                <div class="flex items-center space-x-2 text-blue-600 border-b border-gray-50 pb-2">
                    <svg class="w-4 h-4 text-[#2563EB]" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                    <span class="text-[13px] font-bold text-gray-900">Informasi Utama</span>
                </div>
                <div class="space-y-3 text-[13px]">
                    <div class="flex justify-between"><span class="text-gray-500 font-medium">Nama Toko</span><span class="font-bold text-gray-900">{{ $faktur->toko->nama_toko ?? '-' }}</span></div>
                    <div class="flex justify-between"><span class="text-gray-500 font-medium">No. Nota</span><span class="font-semibold text-gray-900">{{ $faktur->nomor_faktur }}</span></div>
                    <div class="flex justify-between"><span class="text-gray-500 font-medium">Sales</span><span class="font-semibold text-gray-900">{{ $faktur->user->full_name ?? '-' }}</span></div>
                    <div class="flex justify-between"><span class="text-gray-500 font-medium">Tanggal Unggah</span><span class="font-medium text-gray-900">{{ \Carbon\Carbon::parse($faktur->created_at)->format('d M Y, H:i') }}</span></div>
                </div>
            </div>

            <div class="border border-gray-100 rounded-2xl p-4 shadow-sm bg-white space-y-4">
                <div class="flex items-center space-x-2 text-blue-600 border-b border-gray-50 pb-2">
                    <svg class="w-4 h-4 text-[#2563EB]" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                    <span class="text-[13px] font-bold text-gray-900">Ringkasan Pembayaran</span>
                </div>
                <div class="space-y-3 text-[13px]">
                    <div class="flex justify-between"><span class="text-gray-500 font-medium">Metode bayar</span><span class="font-semibold text-gray-900">{{ $faktur->metode_bayar ?? 'Transfer' }}</span></div>
                    <div class="flex justify-between"><span class="text-gray-500 font-medium">Total Tagihan</span><span class="font-bold text-gray-900">{{ Format::rupiah($faktur->total_tagihan) }}</span></div>
                    <div class="flex justify-between"><span class="text-gray-500 font-medium">Sudah Dibayar</span><span class="font-bold text-gray-900">{{ Format::rupiah($faktur->total_dibayar) }}</span></div>
                    <div class="flex justify-between border-t border-gray-50 pt-2"><span class="text-gray-500 font-bold">Sisa Tagihan</span><span class="font-bold text-orange-700">{{ Format::rupiah(($faktur->total_tagihan - $faktur->total_dibayar)) }}</span></div>
                </div>
            </div>

            <div class="border border-gray-100 rounded-2xl p-4 shadow-sm bg-white space-y-4">
                <div class="flex items-center space-x-2 text-blue-600 border-b border-gray-50 pb-2">
                    <svg class="w-4 h-4 text-[#2563EB]" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    <span class="text-[13px] font-bold text-gray-900">Tanggal</span>
                </div>
                <div class="space-y-3 text-[13px]">
                    <div class="flex justify-between"><span class="text-gray-500 font-medium">Tanggal Nota</span><span class="font-semibold text-gray-900">{{ \Carbon\Carbon::parse($faktur->tanggal_nota)->format('d M Y') }}</span></div>
                    <div class="flex justify-between"><span class="text-gray-500 font-medium">Tanggal Setor</span><span class="font-semibold text-gray-900">{{ $faktur->tanggal_pembayaran ? \Carbon\Carbon::parse($faktur->tanggal_pembayaran)->format('d M Y') : '-' }}</span></div>
                </div>
            </div>

            @include('partials.payment-history', ['faktur' => $faktur])

        </div>

        <div class="p-4 bg-white border-t border-gray-100 fixed bottom-0 inset-x-0 max-w-md mx-auto z-40">
            <div class="grid grid-cols-2 gap-3">
                <a href="{{ route('admin.pembukuan.invoice', $faktur->id) }}" class="w-full bg-[#2563EB] hover:bg-blue-700 text-white font-bold py-3.5 rounded-xl text-[14px] shadow-md transition duration-150 flex items-center justify-center space-x-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    <span>Lihat Faktur</span>
                </a>
                <a href="{{ $backUrl ?? route('admin.pembukuan.index') }}" class="w-full bg-white border border-gray-200 text-gray-700 font-bold py-3.5 rounded-xl text-[14px] transition duration-150 flex items-center justify-center">Kembali</a>
            </div>
        </div>
    </div>

</body>
</html>