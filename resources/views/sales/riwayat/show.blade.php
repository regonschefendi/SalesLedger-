@use('App\Support\Format')
<!DOCTYPE html>
<html lang="id">
<head>
    <x-head title="Detail Faktur - Sales Ledger" />
</head>
<body class="bg-gray-50 text-gray-800 antialiased">

    <div class="min-h-screen flex flex-col max-w-md mx-auto bg-white relative {{ $faktur->status === 'belum_lunas' ? 'pb-40' : 'pb-24' }} shadow-2xl overflow-hidden">
        
        <main class="px-5 pt-8 flex-grow overflow-y-auto no-scrollbar pb-10">
            
            <div class="flex flex-col items-center pt-4">
                @php 
                    $isLunas = $faktur->status === 'lunas'; 
                    $colorClass = $isLunas ? 'emerald' : 'emerald'; // Kita pakai ikon checklist sukses hijau untuk keduanya sesuai gambar Anda
                @endphp
                <div class="mb-6">
                    <x-success-icon />
                </div>
                
                <h1 class="text-[20px] font-bold text-gray-900 mb-1">Detail Faktur</h1>
                <p class="text-[13px] text-gray-500 mb-6">Data tagihan yang terekam di sistem.</p>
                
                <div class="w-full border border-gray-100 rounded-2xl p-5 bg-white shadow-sm space-y-4">
                    <div class="flex justify-between items-center border-b border-gray-50 pb-3">
                        <div class="flex items-center space-x-3 text-gray-600"><svg class="w-5 h-5 text-[#047857]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M20 4H4v2h16V4zm1 10v-2l-1-5H4l-1 5v2h1v6h10v-6h4v6h2v-6h1zm-9 4H6v-4h6v4z"></path></svg><span class="text-[13px] font-medium">Nama Toko</span></div>
                        <span class="text-[13px] font-bold text-gray-900">{{ $faktur->toko->nama_toko ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between items-center border-b border-gray-50 pb-3">
                        <div class="flex items-center space-x-3 text-gray-600"><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M14 2H6c-1.1 0-1.99.9-1.99 2L4 20c0 1.1.89 2 1.99 2h12c1.1 0 2-.9 2-2V8l-6-6zm2 16H8v-2h8v2zm0-4H8v-2h8v2zm-3-5V3.5L18.5 9H13z"></path></svg><span class="text-[13px] font-medium">Nomor Faktur</span></div>
                        <span class="text-[13px] font-semibold text-gray-900">{{ $faktur->nomor_faktur }}</span>
                    </div>
                    <div class="flex justify-between items-center border-b border-gray-50 pb-3">
                        <div class="flex items-center space-x-3 text-gray-600"><svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg><span class="text-[13px] font-medium">Tanggal Faktur</span></div>
                        <span class="text-[13px] font-semibold text-gray-900">{{ \Carbon\Carbon::parse($faktur->tanggal_nota)->translatedFormat('d M Y') }}</span>
                    </div>
                    @if(!($faktur->status === 'lunas' && is_null($faktur->tanggal_pembayaran)))
                    <div class="flex justify-between items-center border-b border-gray-50 pb-3">
                        <div class="flex items-center space-x-3 text-gray-600"><svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg><span class="text-[13px] font-medium">Tanggal Pembayaran</span></div>
                        <span class="text-[13px] font-semibold text-gray-900">
                            {{ $faktur->tanggal_pembayaran ? \Carbon\Carbon::parse($faktur->tanggal_pembayaran)->translatedFormat('d M Y') : '-' }}
                        </span>
                    </div>
                    @endif
                    <div class="flex justify-between items-center border-b border-gray-50 pb-3">
                        <div class="flex items-center space-x-3 text-gray-600"><svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg><span class="text-[13px] font-medium">Metode Pembayaran</span></div>
                        <span class="text-[13px] font-semibold text-gray-900">{{ $faktur->metode_bayar }}</span>
                    </div>
                    <div class="flex justify-between items-center border-b border-gray-50 pb-3">
                        <div class="flex items-center space-x-3 text-gray-600"><svg class="w-5 h-5 text-[#0F47A1]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg><span class="text-[13px] font-medium">Total Tagihan</span></div>
                        <span class="text-[14px] font-bold text-[#0F47A1]">{{ Format::rupiah($faktur->total_tagihan) }}</span>
                    </div>
                    <div class="flex justify-between items-center border-b border-gray-50 pb-3">
                        <div class="flex items-center space-x-3 text-gray-600"><svg class="w-5 h-5 text-[#047857]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg><span class="text-[13px] font-medium">Sudah Dibayar</span></div>
                        <span class="text-[14px] font-bold text-[#047857]">{{ Format::rupiah($faktur->total_dibayar) }}</span>
                    </div>
                    <div class="flex justify-between items-center border-b border-gray-50 pb-3">
                        <div class="flex items-center space-x-3 text-gray-600"><svg class="w-5 h-5 text-[#B45309]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 022 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg><span class="text-[13px] font-medium">Sisa Tagihan</span></div>
                        <span class="text-[14px] font-bold text-[#B45309]">{{ Format::rupiah(max(0, $faktur->total_tagihan - $faktur->total_dibayar)) }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <div class="flex items-center space-x-3 text-gray-600"><svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg><span class="text-[13px] font-medium">Status</span></div>
                        <span class="text-[12px] font-bold px-3 py-1 rounded {{ $isLunas ? 'bg-[#ECFDF5] text-[#047857]' : 'bg-[#FFF7ED] text-[#B45309]' }}">
                            {{ $isLunas ? 'Lunas' : 'Belum Lunas' }}
                        </span>
                    </div>
                </div>

                <div class="w-full mt-4">
                    @include('partials.payment-history', ['faktur' => $faktur])
                </div>
            </div>
        </main>

        <div class="fixed bottom-0 max-w-md mx-auto inset-x-0 bg-white border-t border-gray-100 p-5 z-20 space-y-3">
            @if($faktur->status === 'belum_lunas')
                <a href="{{ route('sales.riwayat.edit', $faktur->id) }}" class="w-full bg-white border-2 border-[#0F47A1] text-[#0F47A1] hover:bg-blue-50 font-bold py-3.5 rounded-full transition text-[14px] flex items-center justify-center">Catat Pembayaran</a>
            @endif
            <div class="grid grid-cols-2 gap-3">
                <a href="{{ route('sales.riwayat.invoice', $faktur->id) }}" class="w-full bg-[#0F47A1] hover:bg-blue-900 text-white font-bold py-3.5 rounded-full shadow-md transition text-[14px] flex items-center justify-center space-x-2">
                    <svg class="w-4 h-4" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    <span>Lihat Faktur</span>
                </a>
                <a href="{{ route('sales.riwayat.index') }}" class="w-full bg-white border border-gray-200 text-gray-700 font-bold py-3.5 rounded-full transition text-[14px] flex items-center justify-center">Kembali</a>
            </div>
        </div>
    </div>

</body>
</html>