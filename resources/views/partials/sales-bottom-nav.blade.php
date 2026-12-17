<div data-nav-prerender class="fixed bottom-0 max-w-md mx-auto inset-x-0 w-full bg-white border-t border-gray-100 h-[72px] flex justify-between items-center px-10 z-40 rounded-t-[20px] shadow-[0_-4px_15px_rgba(0,0,0,0.03)]">
    
    <a href="{{ route('sales.home') }}" @if(request()->routeIs('sales.home')) aria-current="page" @endif class="flex flex-col items-center justify-center min-h-11 w-16 transition {{ request()->routeIs('sales.home') ? 'text-[#0F47A1]' : 'text-gray-500 hover:text-gray-700' }}">
        <svg class="w-6 h-6 mb-1" aria-hidden="true" fill="currentColor" viewBox="0 0 24 24"><path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"></path></svg>
        <span class="text-[12px] font-bold">Beranda</span>
    </a>

    <div class="relative flex flex-col items-center w-24">
        <button type="button" onclick="toggleUploadModal()" aria-label="Unggah nota baru" aria-haspopup="dialog" aria-controls="upload-modal" class="absolute -top-[45px] bg-[#0F47A1] text-white rounded-full p-[14px] border-[6px] border-white hover:bg-blue-800 transition transform hover:scale-105 shadow-md z-50">
            <svg class="w-7 h-7" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path><circle cx="12" cy="13" r="3"></circle></svg>
        </button>
        <span class="text-[12px] font-bold text-[#0F47A1] absolute top-[20px] whitespace-nowrap" aria-hidden="true">Unggah Nota Baru</span>
    </div>

    <a href="{{ route('sales.riwayat.index') }}" @if(request()->routeIs('sales.riwayat.*')) aria-current="page" @endif class="flex flex-col items-center justify-center min-h-11 w-16 transition {{ request()->routeIs('sales.riwayat.*') ? 'text-[#0F47A1]' : 'text-gray-500 hover:text-gray-700' }}">
        <svg class="w-6 h-6 mb-1" aria-hidden="true" fill="currentColor" viewBox="0 0 24 24"><path d="M14 2H6c-1.1 0-1.99.9-1.99 2L4 20c0 1.1.89 2 1.99 2h12c1.1 0 2-.9 2-2V8l-6-6zm2 16H8v-2h8v2zm0-4H8v-2h8v2zm-3-5V3.5L18.5 9H13z"></path></svg>
        <span class="text-[12px] font-bold">Riwayat</span>
    </a>

</div>

<div id="upload-modal" role="dialog" aria-modal="true" aria-labelledby="upload-modal-title" class="fixed inset-0 z-50 hidden items-end sm:items-center justify-center bg-black/50 backdrop-blur-sm transition-opacity">
    <div class="bg-white w-full max-w-md rounded-t-[30px] sm:rounded-[30px] p-6 pb-10 transform transition-transform animate-slideUp">
        <div class="flex justify-between items-center mb-6">
            <h3 id="upload-modal-title" class="text-lg font-bold text-gray-900">Pilih Metode Input</h3>
            <button type="button" onclick="toggleUploadModal()" aria-label="Tutup pilihan input" class="text-gray-500 hover:text-gray-700 p-2.5">
                <svg class="w-6 h-6" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
        <div class="grid grid-cols-2 gap-2 p-1 bg-gray-100 rounded-xl mb-2">
            <button type="button" id="mode-btn-ai" onclick="setInputMode('ai')" class="rounded-lg py-2.5 text-[13px] font-bold transition bg-white text-[#0F47A1] shadow-sm">Scan AI</button>
            <button type="button" id="mode-btn-manual" onclick="setInputMode('manual')" class="rounded-lg py-2.5 text-[13px] font-bold transition text-gray-500">Isi Manual</button>
        </div>
        <p id="mode-hint" class="text-[11px] text-gray-500 leading-relaxed mb-5">Foto akan dibaca otomatis oleh AI. Jika AI gagal, Anda tetap bisa lanjut mengisi manual.</p>

        <div class="grid grid-cols-2 gap-4">
            <label onclick="return handleCameraLabelClick(event)" class="cursor-pointer bg-[#F0F5FF] border border-[#0F47A1]/20 rounded-2xl p-6 flex flex-col items-center justify-center text-center transition hover:bg-blue-50 active:scale-95">
                <input type="file" id="input-camera-native" accept="image/*" capture="environment" class="hidden" onchange="handleUpload(this)">
                <div class="w-12 h-12 bg-white rounded-full flex items-center justify-center text-[#0F47A1] mb-3 shadow-sm">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path></svg>
                </div>
                <span class="text-[13px] font-bold text-[#0F47A1]">Buka Kamera</span>
            </label>
            <label for="input-gallery-native" class="cursor-pointer bg-white border border-gray-200 rounded-2xl p-6 flex flex-col items-center justify-center text-center transition hover:bg-gray-50 active:scale-95 shadow-sm">
                <div class="w-12 h-12 bg-[#ECFDF5] rounded-full flex items-center justify-center text-[#047857] mb-3">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                </div>
                <span class="text-[13px] font-bold text-gray-700">Pilih Galeri</span>
            </label>
        </div>
    </div>
</div>

<input type="file" id="input-gallery-native" accept="image/*" class="hidden" onchange="handleUpload(this)">

<div id="camera-modal" role="dialog" aria-modal="true" aria-label="Kamera pengambil foto nota" class="fixed inset-0 z-[80] hidden flex-col bg-black">
    <div class="relative flex-grow flex items-center justify-center overflow-hidden">
        <video id="camera-preview" autoplay playsinline muted class="w-full h-full object-contain"></video>
        <div id="camera-status" role="status" class="absolute inset-0 hidden items-center justify-center bg-black/70 px-8 text-center text-[14px] font-medium text-white"></div>
    </div>
    <div class="bg-black px-8 pt-5 pb-10 flex items-center justify-between">
        <button type="button" onclick="closeCamera()" class="text-white/80 hover:text-white font-semibold text-[14px] px-3 py-2 min-h-11">Batal</button>
        <button type="button" id="btn-capture-camera" onclick="captureCamera()" disabled class="w-16 h-16 rounded-full bg-white border-4 border-white/40 shadow-lg disabled:opacity-40 disabled:cursor-not-allowed" aria-label="Ambil foto"></button>
        <button type="button" onclick="openGalleryFromCamera()" class="text-white/80 hover:text-white font-semibold text-[14px] px-3 py-2 min-h-11">Galeri</button>
    </div>
</div>

<div id="loading-overlay" role="status" aria-live="polite" class="fixed inset-0 bg-white/90 backdrop-blur-sm z-[60] hidden flex-col items-center justify-center">
    <svg class="animate-spin h-10 w-10 text-[#0F47A1] mb-4" aria-hidden="true" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
    <p class="text-sm text-gray-800 font-bold animate-pulse">Faktur sedang diproses, mohon tunggu...</p>
</div>

<div id="ocr-fail-modal" role="dialog" aria-modal="true" aria-labelledby="ocr-fail-title" class="fixed inset-0 z-[70] hidden items-center justify-center bg-black/50 backdrop-blur-sm px-4">
    <div class="bg-white w-full max-w-sm rounded-[24px] p-6 text-center shadow-2xl transform transition-all animate-slideUp">
        <div class="w-12 h-12 bg-red-50 text-red-600 rounded-full flex items-center justify-center mx-auto mb-4 border border-red-100">
            <svg class="w-6 h-6" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
        </div>
        <h3 id="ocr-fail-title" class="text-[16px] font-bold text-gray-900 mb-1">Gagal Membaca Faktur</h3>
        <p class="text-[13px] text-gray-500 mb-6 leading-relaxed">AI sedang sibuk atau foto kurang jelas. Anda tetap bisa melanjutkan proses dengan mengisi data faktur secara manual.</p>
        <div class="flex space-x-3">
            <button type="button" onclick="closeOcrFailModal()" class="w-1/2 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold py-3 rounded-xl text-[13px] transition">Kembali</button>
            <button type="button" id="btn-lanjut-manual" class="w-1/2 bg-[#0F47A1] hover:bg-blue-900 text-white font-semibold py-3 rounded-xl text-[13px] shadow-md transition">Lanjut Manual</button>
        </div>
    </div>
</div>

<script>
    const OCR_MAX_DIMENSION = 1600;
    const OCR_TARGET_BYTES = 1.5 * 1024 * 1024;
    const OCR_MIN_QUALITY = 0.45;

    let cameraStream = null;
    let cameraBusy = false;
    let cameraRequestId = 0;
    let inputMode = 'ai';

    function setInputMode(mode) {
        inputMode = mode === 'manual' ? 'manual' : 'ai';

        const aiBtn = document.getElementById('mode-btn-ai');
        const manualBtn = document.getElementById('mode-btn-manual');
        const hint = document.getElementById('mode-hint');

        if (!aiBtn || !manualBtn) return;

        const active = 'rounded-lg py-2.5 text-[13px] font-bold transition bg-white text-[#0F47A1] shadow-sm';
        const inactive = 'rounded-lg py-2.5 text-[13px] font-bold transition text-gray-500';

        aiBtn.className = inputMode === 'ai' ? active : inactive;
        manualBtn.className = inputMode === 'manual' ? active : inactive;

        if (hint) {
            hint.innerText = inputMode === 'manual'
                ? 'Foto tetap dilampirkan sebagai bukti, lalu Anda isi sendiri data fakturnya tanpa menunggu proses AI.'
                : 'Foto akan dibaca otomatis oleh AI. Jika AI gagal, Anda tetap bisa lanjut mengisi manual.';
        }
    }

    function toggleUploadModal() {
        const modal = document.getElementById('upload-modal');
        if(modal.classList.contains('hidden')){ modal.classList.remove('hidden'); modal.classList.add('flex'); } 
        else { modal.classList.add('hidden'); modal.classList.remove('flex'); }
    }

    function closeUploadModal() {
        const modal = document.getElementById('upload-modal');
        if (!modal) return;
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function canUseInAppCamera() {
        return !!(window.isSecureContext
            && navigator.mediaDevices
            && typeof navigator.mediaDevices.getUserMedia === 'function');
    }

    function handleCameraLabelClick(event) {
        // Kalau browser mendukung getUserMedia, jangan tinggalkan aplikasi ke
        // aplikasi kamera bawaan. Perpindahan aplikasi inilah yang membuat
        // sesi login hilang di sebagian HP ketika kamera ditutup.
        if (!canUseInAppCamera()) {
            return true;
        }

        event.preventDefault();
        openCamera();
        return false;
    }

    function showCameraStatus(message) {
        const status = document.getElementById('camera-status');
        if (!status) return;
        status.innerText = message;
        status.classList.remove('hidden');
        status.classList.add('flex');
    }

    function hideCameraStatus() {
        const status = document.getElementById('camera-status');
        if (!status) return;
        status.classList.add('hidden');
        status.classList.remove('flex');
    }

    function stopCameraStream() {
        if (!cameraStream) return;

        cameraStream.getTracks().forEach(function (track) {
            try { track.stop(); } catch (error) {}
        });
        cameraStream = null;
    }

    function closeCamera() {
        // Naikkan request id supaya hasil getUserMedia yang telat datang
        // tidak menyalakan kamera setelah modal ditutup.
        cameraRequestId++;
        cameraBusy = false;
        stopCameraStream();

        const modal = document.getElementById('camera-modal');
        const video = document.getElementById('camera-preview');

        if (video) {
            video.srcObject = null;
        }

        if (modal) {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    }

    function openGalleryFromCamera() {
        closeCamera();

        const input = document.getElementById('input-gallery-native');

        if (input) {
            input.click();
        }
    }

    async function openCamera() {
        if (cameraBusy) return;

        const requestId = ++cameraRequestId;
        cameraBusy = true;
        closeUploadModal();

        const modal = document.getElementById('camera-modal');
        const video = document.getElementById('camera-preview');
        const captureButton = document.getElementById('btn-capture-camera');

        if (modal) {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        showCameraStatus('Menyiapkan kamera...');

        if (captureButton) {
            captureButton.disabled = true;
        }

        try {
            const baseConstraints = {
                audio: false,
                video: {
                    facingMode: { ideal: 'environment' },
                    width: { ideal: 1920 },
                    height: { ideal: 1080 }
                }
            };

            let stream;

            try {
                stream = await navigator.mediaDevices.getUserMedia(baseConstraints);
            } catch (error) {
                // Kamera belakang mungkin tidak tersedia; coba kamera apa pun.
                stream = await navigator.mediaDevices.getUserMedia({ audio: false, video: true });
            }

            // Modal sudah ditutup / permintaan lain sudah dimulai.
            if (requestId !== cameraRequestId) {
                stream.getTracks().forEach(function (track) {
                    try { track.stop(); } catch (error) {}
                });

                return;
            }

            if (!video) {
                throw new Error('Elemen kamera tidak tersedia.');
            }

            cameraStream = stream;
            video.srcObject = cameraStream;
            await video.play().catch(function () {});

            hideCameraStatus();

            if (captureButton) {
                captureButton.disabled = false;
            }
        } catch (error) {
            if (requestId !== cameraRequestId) {
                return;
            }

            console.error('Kamera gagal dibuka:', error);
            stopCameraStream();
            showCameraStatus('Kamera tidak dapat dibuka. Periksa izin kamera, lalu coba lagi atau gunakan Pilih Galeri.');
        } finally {
            if (requestId === cameraRequestId) {
                cameraBusy = false;
            }
        }
    }

    async function captureCamera() {
        const video = document.getElementById('camera-preview');
        const captureButton = document.getElementById('btn-capture-camera');

        if (!video || !video.videoWidth || !video.videoHeight) {
            alert('Kamera belum siap. Tunggu sebentar lalu coba lagi.');
            return;
        }

        if (captureButton) {
            captureButton.disabled = true;
        }

        const width = video.videoWidth;
        const height = video.videoHeight;
        const scale = Math.min(1, OCR_MAX_DIMENSION / Math.max(width, height));
        const canvas = document.createElement('canvas');
        canvas.width = Math.max(1, Math.round(width * scale));
        canvas.height = Math.max(1, Math.round(height * scale));

        const ctx = canvas.getContext('2d');

        if (!ctx) {
            closeCamera();
            alert('Browser tidak mendukung pemrosesan gambar.');
            return;
        }

        ctx.drawImage(video, 0, 0, canvas.width, canvas.height);

        closeCamera();
        showLoadingOverlay(true);

        try {
            let quality = 0.85;
            let blob = await canvasToBlob(canvas, 'image/jpeg', quality);

            while (blob.size > OCR_TARGET_BYTES && quality > OCR_MIN_QUALITY) {
                quality = Math.max(OCR_MIN_QUALITY, quality - 0.1);
                blob = await canvasToBlob(canvas, 'image/jpeg', quality);
            }

            await sendToOcrApi(blob);
        } catch (error) {
            console.error(error);
            showLoadingOverlay(false);
            alert(error.message || 'Gagal memproses foto. Silakan ambil ulang.');
        }
    }

    function showLoadingOverlay(show) {
        const loader = document.getElementById('loading-overlay');
        if (!loader) return;
        loader.classList.toggle('hidden', !show);
        loader.classList.toggle('flex', show);
    }

    function safeSessionSet(key, value) {
        try {
            sessionStorage.setItem(key, value);
            return true;
        } catch (e) {
            console.error('sessionStorage tidak tersedia/penuh:', e);
            return false;
        }
    }

    function showSessionError() {
        alert('Penyimpanan sementara browser penuh atau diblokir. Tutup tab lain atau matikan mode privat, lalu coba lagi.');
    }

    function canvasToBlob(canvas, type, quality) {
        return new Promise((resolve, reject) => {
            if (canvas.toBlob) {
                canvas.toBlob((blob) => {
                    blob ? resolve(blob) : reject(new Error('Gagal mengompres foto.'));
                }, type, quality);
                return;
            }

            // Fallback untuk browser lama yang belum punya canvas.toBlob.
            try {
                resolve(dataUrlToBlob(canvas.toDataURL(type, quality)));
            } catch (e) {
                reject(new Error('Browser tidak mendukung pemrosesan gambar.'));
            }
        });
    }

    /**
     * Kompres foto dari kamera/galeri agar aman untuk semua device:
     * - Membatasi sisi terpanjang ke 1600px (teks nota tetap terbaca).
     * - Menurunkan kualitas bertahap sampai ukuran file <= 2MB.
     * - Hasilnya berupa Blob (dikirim ke server untuk OCR, tidak disimpan).
     */
    function compressImage(file) {
        return new Promise((resolve, reject) => {
            // Sebagian browser HP tidak mengisi file.type (mis. HEIC), jadi
            // biarkan gambar tetap dicoba dibaca selama bukan tipe non-gambar.
            if (!file || (file.type && !file.type.startsWith('image/'))) {
                reject(new Error('File yang dipilih bukan gambar.'));
                return;
            }

            const objectUrl = URL.createObjectURL(file);
            const img = new Image();
            const cleanup = () => URL.revokeObjectURL(objectUrl);

            img.onload = async () => {
                try {
                    let width = img.naturalWidth || img.width;
                    let height = img.naturalHeight || img.height;

                    if (!width || !height) {
                        throw new Error('Foto tidak dapat dibaca. Coba ambil ulang.');
                    }

                    const scale = Math.min(1, OCR_MAX_DIMENSION / Math.max(width, height));
                    width = Math.max(1, Math.round(width * scale));
                    height = Math.max(1, Math.round(height * scale));

                    const canvas = document.createElement('canvas');
                    canvas.width = width;
                    canvas.height = height;

                    const ctx = canvas.getContext('2d');
                    if (!ctx) {
                        throw new Error('Browser tidak mendukung pemrosesan gambar.');
                    }

                    // Latar putih agar PNG transparan tidak menjadi hitam saat dijadikan JPEG.
                    ctx.fillStyle = '#ffffff';
                    ctx.fillRect(0, 0, width, height);
                    ctx.imageSmoothingEnabled = true;
                    ctx.imageSmoothingQuality = 'high';
                    ctx.drawImage(img, 0, 0, width, height);

                    let quality = 0.85;
                    let blob = await canvasToBlob(canvas, 'image/jpeg', quality);

                    while (blob.size > OCR_TARGET_BYTES && quality > OCR_MIN_QUALITY) {
                        quality = Math.max(OCR_MIN_QUALITY, quality - 0.1);
                        blob = await canvasToBlob(canvas, 'image/jpeg', quality);
                    }

                    resolve(blob);
                } catch (e) {
                    reject(e);
                } finally {
                    cleanup();
                }
            };

            img.onerror = () => {
                cleanup();
                reject(new Error('Format foto tidak didukung. Gunakan JPG/PNG atau ambil ulang dari kamera.'));
            };

            img.src = objectUrl;
        });
    }

    async function handleUpload(input) {
        const file = input.files && input.files[0];
        input.value = '';

        if (!file) return;

        closeUploadModal();
        showLoadingOverlay(true);

        try {
            const blob = await compressImage(file);

            // Mode isi manual melewati proses AI sepenuhnya. Foto tidak disimpan.
            if (inputMode === 'manual') {
                saveManualInput();
                return;
            }

            await sendToOcrApi(blob);
        } catch (e) {
            console.error(e);
            showLoadingOverlay(false);
            alert(e.message || 'Gagal memproses gambar. Coba ambil ulang foto.');
        }
    }

    function closeOcrFailModal() {
        const modal = document.getElementById('ocr-fail-modal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function saveManualInput() {
        showLoadingOverlay(false);

        // Buat data kosong dengan flag is_manual agar halaman input langsung
        // membuka form pengisian manual.
        const now = new Date();
        const tanggalHariIni = String(now.getDate()).padStart(2, '0') + '/' + String(now.getMonth() + 1).padStart(2, '0') + '/' + now.getFullYear();
        const fallbackData = {
            nama_toko: '',
            nomor_faktur: 'INV-' + Math.floor(10000 + Math.random() * 90000),
            tanggal_nota: tanggalHariIni,
            total_tagihan: 0,
            is_manual: true
        };

        const dataSaved = safeSessionSet('ocrData', JSON.stringify(fallbackData));

        if (!dataSaved) {
            showSessionError();
            return;
        }

        window.location.href = "{{ route('sales.input') }}";
    }

    function triggerManualFallback() {
        showLoadingOverlay(false);

        const modal = document.getElementById('ocr-fail-modal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');

        const btnManual = document.getElementById('btn-lanjut-manual');
        btnManual.onclick = function() {
            saveManualInput();
        };
    }

    async function sendToOcrApi(imageBlob) {
        const formData = new FormData(); 
        // Kirim hasil kompresi (bukan foto asli) agar tidak kena limit upload
        // server dan lebih cepat di jaringan mobile.
        formData.append('image', imageBlob, 'nota.jpg');

        const controller = typeof AbortController !== 'undefined' ? new AbortController() : null;
        const timeoutId = controller ? setTimeout(() => controller.abort(), 60000) : null;

        try {
            const response = await fetch("{{ route('sales.scan') }}", {
                method: 'POST',
                headers: { 
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, 
                    'Accept': 'application/json' 
                },
                body: formData,
                signal: controller ? controller.signal : undefined
            });

            // Sesi bisa saja berakhir saat pengguna berpindah ke kamera.
            // Jangan lempar ke mode manual; minta halaman dimuat ulang agar
            // sesi bisa dipulihkan lewat cookie "ingat saya" bila ada.
            if (response.status === 401 || response.status === 419 || response.redirected) {
                showLoadingOverlay(false);
                alert('Sesi Anda sudah berakhir. Halaman akan dimuat ulang, silakan coba lagi.');
                window.location.reload();
                return;
            }

            const raw = await response.text();
            let result = null;

            try {
                result = JSON.parse(raw);
            } catch (e) {
                result = null;
            }

            if (response.ok && result && result.success) {
                const dataSaved = safeSessionSet('ocrData', JSON.stringify(result.data));

                if (!dataSaved) {
                    showLoadingOverlay(false);
                    showSessionError();
                    return;
                }

                window.location.href = "{{ route('sales.input') }}";
            } else {
                // JIKA API GEMINI GAGAL/LIMIT, LEMPAR KE MODAL MANUAL
                console.warn('OCR Gagal:', result && result.message ? result.message : raw);
                triggerManualFallback();
            }
        } catch (e) {
            // JIKA ERROR JARINGAN / TIMEOUT / IPHONE MEMORY LIMIT, LEMPAR KE MODAL MANUAL
            console.error('Network/System Error:', e);
            triggerManualFallback();
        } finally {
            clearTimeout(timeoutId);
        }
    }

    // Pastikan kamera benar-benar dimatikan saat pengguna keluar/menyembunyikan
    // halaman supaya baterai dan izin kamera tidak tertahan. Jangan hentikan
    // stream saat kamera masih dalam proses dibuka (mis. dialog izin muncul),
    // karena itu membuat kamera terlihat gagal.
    window.addEventListener('pagehide', function () {
        cameraRequestId++;
        stopCameraStream();
    });
    document.addEventListener('visibilitychange', function () {
        if (document.visibilityState === 'hidden' && !cameraBusy && cameraStream) {
            closeCamera();
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key !== 'Escape') return;

        if (!document.getElementById('camera-modal')?.classList.contains('hidden')) {
            closeCamera();
            return;
        }

        if (!document.getElementById('upload-modal')?.classList.contains('hidden')) {
            closeUploadModal();
            return;
        }

        const failModal = document.getElementById('ocr-fail-modal');
        if (failModal && !failModal.classList.contains('hidden')) {
            closeOcrFailModal();
        }
    });
</script>