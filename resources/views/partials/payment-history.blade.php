@use('App\Support\Format')

<section aria-labelledby="payment-history-title" class="w-full border border-gray-100 rounded-2xl p-4 sm:p-5 shadow-sm bg-white space-y-4">
    <div class="flex items-center justify-between border-b border-gray-50 pb-2">
        <div class="flex items-center space-x-2">
            <svg class="w-5 h-5 text-[#0F47A1]" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <h2 id="payment-history-title" class="text-[14px] font-bold text-gray-900">Riwayat Pembayaran</h2>
        </div>
        <span class="text-[12px] font-semibold text-gray-500">{{ $faktur->pembayarans->count() }} pembayaran</span>
    </div>

    @if($faktur->pembayarans->isEmpty())
        <p class="text-[13px] text-gray-500">Belum ada pembayaran tercatat untuk faktur ini.</p>
    @else
        @php
            $kumulatif = 0;
        @endphp

        <ol class="space-y-4">
            @foreach($faktur->pembayarans as $pembayaran)
                @php
                    $kumulatif += (float) $pembayaran->nominal;
                    $isPelunasan = $loop->last && $faktur->status === 'lunas' && (float) $faktur->total_dibayar >= (float) $faktur->total_tagihan;
                @endphp

                <li class="flex items-start justify-between gap-3">
                    <div class="flex items-start gap-3 min-w-0">
                        <span class="w-7 h-7 rounded-full bg-[#F0F5FF] text-[#0F47A1] text-[12px] font-bold flex items-center justify-center flex-shrink-0" aria-hidden="true">{{ $loop->iteration }}</span>
                        <div class="min-w-0">
                            <p class="text-[13px] font-bold text-gray-900">
                                {{ $loop->first ? 'Pembayaran Awal' : 'Pembayaran ke-'.$loop->iteration }}
                                @if($isPelunasan)
                                    <span class="inline-block align-middle ml-1 text-[12px] font-bold px-2 py-0.5 rounded bg-[#ECFDF5] text-[#047857]">Lunas</span>
                                @endif
                            </p>
                            <p class="text-[12px] text-gray-500 mt-0.5">
                                <time datetime="{{ \Carbon\Carbon::parse($pembayaran->tanggal_pembayaran)->toDateString() }}">{{ \Carbon\Carbon::parse($pembayaran->tanggal_pembayaran)->translatedFormat('d M Y') }}</time>
                                &bull; {{ $pembayaran->metode_bayar ?: '-' }}
                            </p>
                            <p class="text-[12px] text-gray-500 mt-0.5">Total kumulatif: {{ Format::rupiah($kumulatif) }}</p>
                        </div>
                    </div>
                    <p class="text-[13px] font-bold text-[#047857] whitespace-nowrap">{{ Format::rupiah($pembayaran->nominal) }}</p>
                </li>
            @endforeach
        </ol>

        <div class="flex justify-between border-t border-gray-50 pt-3 text-[13px]">
            <span class="text-gray-500 font-medium">Total sudah dibayar</span>
            <span class="font-bold text-gray-900">{{ Format::rupiah($faktur->total_dibayar) }}</span>
        </div>
    @endif
</section>
