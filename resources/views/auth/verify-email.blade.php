<!DOCTYPE html>
<html lang="id">
<head>
    <x-head title="Verifikasi Email - Sales Ledger" :csrf="true" />
</head>
<body class="bg-gray-100 antialiased">

    <div class="min-h-screen flex flex-col max-w-md mx-auto bg-white relative shadow-2xl overflow-hidden px-8 pt-16 pb-8 justify-between">
        
        <div class="space-y-6 text-center">
            <div class="flex justify-center">
                <div class="w-16 h-16 bg-[#F0F5FF] rounded-full flex items-center justify-center text-[#0F47A1]">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 19v-8.93a2 2 0 01.89-1.664l8-5.333a2 2 0 012.22 0l8 5.333A2 2 0 0121 10.07V19M3 19a2 2 0 002 2h14a2 2 0 002-2M3 19l6.75-4.5M21 19l-6.75-4.5M3 10l6.75 4.5M21 10l-6.75 4.5m0 0l-2.25 1.5a2 2 0 01-2.22 0l-2.25-1.5"></path></svg>
                </div>
            </div>

            <div class="space-y-2">
                <h2 class="text-[24px] font-bold text-gray-900">Verifikasi Email Anda</h2>
                <p class="text-xs text-gray-500 px-4 leading-relaxed">
                    Masukkan 6 digit kode verifikasi rahasia yang dikirim ke email akun Anda.
                </p>
                <p class="text-xs text-gray-500 px-4 leading-relaxed">
                    Kode dikirim ke <strong class="text-gray-700">{{ auth()->user()->email }}</strong>
                </p>
                <button type="button" onclick="toggleEmailForm()" class="text-xs font-bold text-[#0F47A1] hover:underline">
                    Salah memasukkan email? Ganti email
                </button>
            </div>

            <form id="emailForm" class="hidden space-y-3 text-left bg-gray-50 border border-gray-100 rounded-2xl p-4">
                <label for="new-email" class="block text-[11px] font-bold text-gray-600">Email yang benar</label>
                <input type="email" id="new-email" name="email" placeholder="nama@email.com" required
                       class="w-full bg-white border border-gray-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-[#0F47A1] focus:outline-none transition">
                <div id="email-error" class="hidden text-xs bg-red-50 border border-red-200 text-red-600 px-4 py-2.5 rounded-xl font-medium"></div>
                <div class="flex space-x-2">
                    <button type="button" onclick="toggleEmailForm()" class="flex-1 bg-white border border-gray-200 text-gray-600 font-semibold py-2.5 rounded-xl text-xs">Batal</button>
                    <button type="submit" id="btn-email-submit" class="flex-1 bg-[#0F47A1] hover:bg-blue-900 text-white font-semibold py-2.5 rounded-xl text-xs transition">Simpan & Kirim Kode</button>
                </div>
            </form>

            <form id="otpForm" class="space-y-6 pt-4">
                <div>
                    <input type="text" id="otp-input" name="otp" maxlength="6" inputmode="numeric" autocomplete="one-time-code" pattern="[0-9]*" placeholder="000000" required 
                           class="w-full bg-[#F3F4F6] border-0 rounded-2xl px-4 py-4 text-center text-2xl font-bold tracking-[10px] focus:ring-2 focus:ring-[#0F47A1] focus:outline-none transition placeholder-gray-300">
                </div>

                <div id="error-box" class="hidden text-xs bg-red-50 border border-red-200 text-red-600 px-4 py-2.5 rounded-xl font-medium"></div>

                <div class="text-xs text-gray-500">
                    <span id="timer-text">Kode berlaku selama <strong id="countdown" class="text-red-500">02:00</strong></span>
                    <button type="button" id="btn-resend" onclick="resendOtp()" disabled 
                            class="hidden font-bold text-[#0F47A1] hover:underline disabled:opacity-50 disabled:no-underline">
                        Kirim Ulang Kode
                    </button>
                </div>

                <button type="submit" id="btn-submit" class="w-full bg-[#0F47A1] hover:bg-blue-900 text-white font-semibold py-4 rounded-xl shadow-md transition duration-200 text-sm">
                    <span id="btn-text">Verifikasi & Lanjutkan</span>
                </button>
            </form>
        </div>

        <div class="text-center text-xs text-gray-400">
            Sistem Keamanan Sales Ledger
        </div>
    </div>

    @include('partials.loading')
    @include('partials.api-client')

    <script>
        let timeLeft = 120; // 2 Menit dalam hitungan detik
        let timerInterval;
        const mailFailed = new URLSearchParams(window.location.search).has('mail_failed');

        function startTimer(seconds = 120) {
            clearInterval(timerInterval);
            timeLeft = seconds;
            document.getElementById('timer-text').classList.remove('hidden');
            document.getElementById('btn-resend').classList.add('hidden');
            document.getElementById('btn-resend').disabled = true;
            document.getElementById('otp-input').disabled = false;

            timerInterval = setInterval(() => {
                let minutes = Math.floor(timeLeft / 60);
                let seconds = timeLeft % 60;

                minutes = minutes < 10 ? '0' + minutes : minutes;
                seconds = seconds < 10 ? '0' + seconds : seconds;

                document.getElementById('countdown').innerText = `${minutes}:${seconds}`;

                if (timeLeft <= 0) {
                    clearInterval(timerInterval);
                    document.getElementById('timer-text').classList.add('hidden');
                    document.getElementById('btn-resend').classList.remove('hidden');
                    document.getElementById('btn-resend').disabled = false;
                    // Input tetap aktif; kedaluwarsa OTP tetap divalidasi oleh server.
                }
                timeLeft--;
            }, 1000);
        }

        // Jalankan timer pas halaman kelar di-load
        window.onload = function() {
            if (mailFailed) {
                const errorBox = document.getElementById('error-box');
                errorBox.innerText = 'Kode OTP gagal dikirim ke email. Klik "Kirim Ulang Kode" untuk mencoba lagi.';
                errorBox.classList.remove('hidden');
                startTimer(0);
                return;
            }

            startTimer();
        };

        function toggleEmailForm() {
            const form = document.getElementById('emailForm');
            const otpForm = document.getElementById('otpForm');
            const willShow = form.classList.contains('hidden');

            form.classList.toggle('hidden', !willShow);
            otpForm.classList.toggle('hidden', willShow);

            if (willShow) {
                document.getElementById('new-email').value = '';
                document.getElementById('email-error').classList.add('hidden');
                document.getElementById('new-email').focus();
            }
        }

        // AJAX: Simpan email yang benar lalu kirim ulang OTP
        document.getElementById('emailForm').addEventListener('submit', async function(e) {
            e.preventDefault();

            const errorBox = document.getElementById('email-error');
            const btn = document.getElementById('btn-email-submit');

            errorBox.classList.add('hidden');
            btn.disabled = true;
            btn.innerText = 'Menyimpan...';
            Loading.show('Memperbarui email...');

            let response;

            try {
                response = await fetch('/api/update-email', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    },
                    body: new FormData(e.target)
                });
            } catch (error) {
                errorBox.innerText = 'Tidak dapat terhubung ke server. Periksa koneksi internet Anda lalu coba lagi.';
                errorBox.classList.remove('hidden');
                btn.disabled = false;
                btn.innerText = 'Simpan & Kirim Kode';
                Loading.hide();
                return;
            }

            const result = await ApiClient.read(response);

            if (response.status === 401) {
                window.location.href = '/login';
                return;
            }

            if (result && response.ok && result.success) {
                window.location.href = result.redirect || '/verify-email';
                return;
            }

            if (result && result.errors && result.errors.email) {
                errorBox.innerText = result.errors.email[0];
            } else if (result && result.message) {
                errorBox.innerText = result.message;
            } else {
                errorBox.innerText = ApiClient.message(response.status);
            }

            errorBox.classList.remove('hidden');
            btn.disabled = false;
            btn.innerText = 'Simpan & Kirim Kode';
            Loading.hide();
        });

        // AJAX: Submit OTP
        document.getElementById('otpForm').addEventListener('submit', async function(e) {
            Loading.show('Memverifikasi OTP...');
            e.preventDefault();
            const formData = new FormData(e.target);
            const btnText = document.getElementById('btn-text');
            const btnSubmit = document.getElementById('btn-submit');
            const errorBox = document.getElementById('error-box');

            btnText.innerText = "Memverifikasi...";
            btnSubmit.disabled = true;
            errorBox.classList.add('hidden');

            const showError = function(message) {
                errorBox.innerText = message;
                errorBox.classList.remove('hidden');
            };

            let response;

            try {
                response = await fetch('/api/verify-otp', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    },
                    body: formData
                });
            } catch (error) {
                showError("Tidak dapat terhubung ke server. Periksa koneksi internet Anda lalu coba lagi.");
                btnText.innerText = "Verifikasi & Lanjutkan";
                btnSubmit.disabled = false;
                Loading.hide();
                return;
            }

            const result = await ApiClient.read(response);

            if (response.status === 401) {
                window.location.href = '/login';
                return;
            }

            if (result && response.ok && result.success) {
                window.location.href = result.redirect; // Lanjut ke halaman Pilih Peran
            } else if (result) {
                showError(result.message || "Kode OTP salah.");
            } else if (response.redirected) {
                window.location.href = response.url;
            } else {
                showError(ApiClient.message(response.status));
            }

            btnText.innerText = "Verifikasi & Lanjutkan";
            btnSubmit.disabled = false;
            Loading.hide();
        });

        // AJAX: Resend OTP
        async function resendOtp() {
            const errorBox = document.getElementById('error-box');
            errorBox.classList.add('hidden');

            let response;

            try {
                response = await fetch('/api/resend-otp', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    }
                });
            } catch (error) {
                alert("Tidak dapat terhubung ke server. Periksa koneksi internet Anda lalu coba lagi.");
                return;
            }

            const result = await ApiClient.read(response);

            if (result && response.ok && result.success) {
                alert('Kode baru berhasil dikirim ke email Anda!');
                startTimer(); // Reset countdown biar mulai dari 2 menit lagi
            } else if (result) {
                alert(result.message || 'Gagal mengirim ulang kode.');
            } else {
                alert(ApiClient.message(response.status));
            }
        }
    </script>
</body>
</html>