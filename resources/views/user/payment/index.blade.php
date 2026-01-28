<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Pembayaran') }} #{{ $bookingCode }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">

            @if (session('error'))
                <div class="bg-red-50 text-red-700 p-4 rounded-lg mb-6 border border-red-200">
                    <strong>Error:</strong> {{ session('error') }}
                </div>
            @endif

            <!-- Order Details Card -->
            <div class="bg-white p-6 rounded-xl shadow-sm border mb-6 relative overflow-hidden">
                <!-- Decorative background circle -->
                <div
                    class="absolute -top-10 -right-10 w-32 h-32 bg-indigo-50 rounded-full opacity-50 pointer-events-none">
                </div>

                <div class="text-center mb-6">
                    <p class="text-sm text-gray-500 mb-1 uppercase tracking-wider">Total Pembayaran</p>
                    <h3 class="text-4xl font-extrabold text-indigo-600 mb-2">
                        Rp {{ number_format($totalPrice, 0, ',', '.') }}
                    </h3>
                    <div
                        class="inline-flex items-center space-x-2 px-3 py-1 rounded-full bg-gray-50 text-sm border border-gray-100">
                        <span class="text-gray-500">Kode Booking:</span>
                        <span class="font-mono font-bold text-gray-700">{{ $bookingCode }}</span>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4 border-t pt-6 text-sm text-left">
                    <div>
                        <p class="text-gray-500">Jumlah Tiket</p>
                        <p class="font-semibold text-gray-800">{{ $bookings->count() }} Penumpang</p>
                    </div>
                    <div class="text-right">
                        <p class="text-gray-500">Status Saat Ini</p>
                        <span
                            class="inline-block px-2 py-0.5 rounded text-xs font-bold 
                            {{ $booking->payment_status == 'paid'
                                ? 'bg-green-100 text-green-700'
                                : ($booking->payment_status == 'pending_verification'
                                    ? 'bg-blue-100 text-blue-700'
                                    : 'bg-yellow-100 text-yellow-700') }}">
                            {{ ucfirst(str_replace('_', ' ', $booking->payment_status)) }}
                        </span>
                    </div>
                </div>

                <!-- Countdown Timer (Only if waiting_payment) -->
                @if ($booking->payment_status == 'waiting_payment')
                    <div class="mt-6 bg-red-50 p-4 rounded-lg border border-red-100">
                        <div class="flex items-center justify-center space-x-2 text-red-600">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span class="font-bold">Sisa Waktu:</span>
                            <span id="countdown" class="font-mono font-bold text-lg">--:--:--</span>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Action Buttons Area -->
            <div class="space-y-4">
                @if ($booking->payment_status == 'waiting_payment')
                    <button id="pay-button"
                        class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-4 rounded-xl shadow-lg hover:shadow-xl transition duration-300 transform hover:-translate-y-1 flex items-center justify-center space-x-2">
                        <span>Bayar Sekarang</span>
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </button>
                    <!-- Fallback for manual or debug if Snap fails -->
                    {{-- <button onclick="document.getElementById('paymentMethodModal').classList.remove('hidden')" ... > --}}
                @elseif($booking->payment_status == 'pending_verification')
                    <button onclick="document.getElementById('verificationModal').classList.remove('hidden')"
                        class="w-full bg-blue-500 hover:bg-blue-600 text-white font-bold py-4 rounded-xl shadow-lg hover:shadow-xl transition duration-300 flex items-center justify-center space-x-2">
                        <svg class="w-6 h-6 animate-pulse" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>Cek Status Verifikasi</span>
                    </button>
                @elseif($booking->payment_status == 'paid' || 'confirmed')
                    <div class="bg-green-50 p-6 rounded-xl text-center border border-green-200">
                        <div
                            class="inline-flex items-center justify-center w-16 h-16 bg-green-100 text-green-600 rounded-full mb-4">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 13l4 4L19 7"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 mb-2">Pembayaran Berhasil!</h3>
                        <p class="text-gray-600 mb-6">Tiket Anda telah terbit. Selamat menikmati perjalanan.</p>
                        <a href="{{ route('user.bookings.index') }}"
                            class="inline-block bg-green-600 text-white px-8 py-3 rounded-lg font-bold hover:bg-green-700 shadow transition">
                            Lihat Tiket Saya
                        </a>
                    </div>
                @endif
            </div>

            {{-- Dev Button for Testing --}}
            @if (config('app.env') == 'local')
                <div class="mt-8 pt-4 border-t border-dashed text-center">
                    <a href="{{ route('user.payment.dev_pay', $bookingCode) }}"
                        class="inline-block px-4 py-2 rounded border border-gray-300 bg-gray-50 text-gray-500 text-xs font-mono hover:bg-gray-100 transition">
                        [DEV] Force Payment Success (Bypass)
                    </a>
                </div>
            @endif

        </div>
    </div>

    <!-- Midtrans Snap Script -->
    @push('scripts')
        <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('midtrans.client_key') }}">
        </script>
        <script type="text/javascript">
            console.log('Payment Page Loaded');
            const payButton = document.getElementById('pay-button');
            const snapToken = '{{ $snapToken }}';

            console.log('Snap Token available:', snapToken ? 'YES' : 'NO');
            if (snapToken) console.log('Token length:', snapToken.length);

            if (payButton) {
                console.log('Pay button element found');
                payButton.addEventListener('click', function(e) {
                    e.preventDefault();
                    console.log('Pay button clicked!');

                    if (!snapToken) {
                        alert("Error: Snap Token is missing. Please refresh the page.");
                        return;
                    }

                    if (typeof snap === 'undefined') {
                        console.error('Snap JS not loaded');
                        alert("Error: Midtrans JS not loaded. Check internet connection.");
                        return;
                    }

                    console.log('Starting Snap...');
                    snap.pay(snapToken, {
                        onSuccess: function(result) {
                            console.log('Success', result);
                            window.location.href =
                                "{{ route('user.payment.success', $bookingCode) }}?order_id=" + result
                                .order_id + "&status_code=" + result.status_code + "&transaction_status=" +
                                result.transaction_status;
                        },
                        onPending: function(result) {
                            console.log('Pending', result);
                            // alert("Pending...");
                        },
                        onError: function(result) {
                            console.log('Error', result);
                            alert("Payment Failed: " + JSON.stringify(result));
                        },
                        onClose: function() {
                            console.log('Popup closed');
                        }
                    });
                });
            } else {
                console.error('CRITICAL: Pay button not found in DOM');
            }
        </script>
    @endpush

    <!-- MODALS -->

    <!-- 1. Payment Method Modal -->
    <div id="paymentMethodModal"
        class="fixed inset-0 bg-black bg-opacity-60 z-50 hidden overflow-y-auto h-full w-full backdrop-blur-sm"
        onclick="if(event.target === this) this.classList.add('hidden')">
        <div
            class="relative top-10 mx-auto p-0 border w-full max-w-lg shadow-2xl rounded-2xl bg-white overflow-hidden animate-fade-in-up">

            <!-- Modal Header -->
            <div class="bg-gray-50 px-6 py-4 border-b flex justify-between items-center">
                <h3 class="text-lg font-bold text-gray-800">Selesaikan Pembayaran</h3>
                <button onclick="document.getElementById('paymentMethodModal').classList.add('hidden')"
                    class="text-gray-400 hover:text-gray-600 transition">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Modal Body -->
            <div class="p-6">
                <!-- Payment Tabs -->
                <div class="flex space-x-2 bg-gray-100 p-1 rounded-lg mb-6">
                    <button onclick="switchTab('retail')" id="tab-retail"
                        class="flex-1 py-2 px-4 rounded-md text-sm font-semibold transition-all duration-200 shadow-sm bg-white text-indigo-600">
                        Gerai Retail
                    </button>
                    <button onclick="switchTab('bank')" id="tab-bank"
                        class="flex-1 py-2 px-4 rounded-md text-sm font-semibold text-gray-500 hover:text-gray-700 transition-all duration-200">
                        Transfer Bank
                    </button>
                </div>

                <!-- Content: Retail -->
                <div id="content-retail" class="space-y-5 animate-fade-in">
                    <div
                        class="flex items-center justify-center space-x-6 mb-2 grayscale opacity-80 hover:grayscale-0 hover:opacity-100 transition duration-300">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/9/9e/Alfamart_logo.svg" class="h-8"
                            alt="Alfamart">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/2/28/Indomaret_Logo.png" class="h-8"
                            alt="Indomaret">
                    </div>

                    <div
                        class="bg-indigo-50 p-5 rounded-xl text-center border border-indigo-100 relative overflow-hidden">
                        <div class="relative z-10">
                            <p class="text-indigo-600 text-xs font-bold uppercase tracking-widest mb-1">Kode Pembayaran
                            </p>
                            <h2 class="text-3xl font-black text-gray-800 tracking-wider font-mono" id="retail-code">
                                PAY-{{ substr(md5($bookingCode), 0, 5) }}
                            </h2>
                        </div>
                    </div>

                    <ol class="list-decimal list-inside text-sm text-gray-600 space-y-2 bg-gray-50 p-4 rounded-lg">
                        <li>Datangi kasir Alfamart/Indomaret.</li>
                        <li>Bilang ingin bayar <strong>"Tiket Pesawat"</strong>.</li>
                        <li>Tunjukkan kode pembayaran di atas.</li>
                        <li>Bayar sebesar <strong class="text-gray-800">Rp
                                {{ number_format($totalPrice, 0, ',', '.') }}</strong>.</li>
                    </ol>
                </div>

                <!-- Content: Bank -->
                <div id="content-bank" class="hidden space-y-4 animate-fade-in">
                    <div class="space-y-3">
                        <!-- BCA -->
                        <div class="group bg-white p-4 rounded-xl border hover:border-blue-400 transition-colors cursor-pointer relative"
                            onclick="copyToClipboard('1234567890')">
                            <div class="flex justify-between items-center">
                                <div>
                                    <p class="text-xs font-bold text-gray-400 uppercase">Bank BCA</p>
                                    <p class="font-mono font-bold text-lg text-gray-800">123-456-7890</p>
                                    <p class="text-xs text-gray-500">a.n PT Tiket Pesawat</p>
                                </div>
                                <span
                                    class="bg-gray-100 text-gray-600 text-xs px-2 py-1 rounded group-hover:bg-blue-100 group-hover:text-blue-600 transition">Salin</span>
                            </div>
                        </div>

                        <!-- Mandiri -->
                        <div class="group bg-white p-4 rounded-xl border hover:border-yellow-400 transition-colors cursor-pointer relative"
                            onclick="copyToClipboard('9876543210')">
                            <div class="flex justify-between items-center">
                                <div>
                                    <p class="text-xs font-bold text-gray-400 uppercase">Bank Mandiri</p>
                                    <p class="font-mono font-bold text-lg text-gray-800">987-654-3210</p>
                                    <p class="text-xs text-gray-500">a.n PT Tiket Pesawat</p>
                                </div>
                                <span
                                    class="bg-gray-100 text-gray-600 text-xs px-2 py-1 rounded group-hover:bg-yellow-100 group-hover:text-yellow-600 transition">Salin</span>
                            </div>
                        </div>
                    </div>

                    <div class="bg-amber-50 p-3 rounded-lg border border-amber-100 flex items-start space-x-3">
                        <svg class="w-5 h-5 text-amber-500 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <p class="text-sm text-amber-800">
                            <strong>PENTING:</strong> Sertakan Kode Unik <strong
                                class="font-mono bg-white px-1 rounded">{{ substr($totalPrice, -3) }}</strong> pada
                            berita transfer.
                        </p>
                    </div>
                </div>

                <!-- Upload Proof Form (Visible for both) -->
                <div class="mt-8 pt-6 border-t">
                    <h4 class="font-bold text-gray-800 mb-3 text-sm">Konfirmasi Pembayaran</h4>
                    <form action="{{ route('user.payment.upload', $bookingCode) }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="payment_method" id="selected_payment_method" value="retail">

                        <div class="mb-4">
                            <div class="relative border-2 border-dashed border-gray-300 rounded-lg p-4 hover:border-indigo-400 transition-colors text-center cursor-pointer"
                                onclick="document.getElementById('file-upload').click()">
                                <input type="file" name="payment_proof" id="file-upload" class="hidden"
                                    onchange="previewFile()">
                                <div id="upload-placeholder">
                                    <svg class="mx-auto h-8 w-8 text-gray-400" stroke="currentColor" fill="none"
                                        viewBox="0 0 48 48" aria-hidden="true">
                                        <path
                                            d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                    <p class="mt-1 text-xs text-gray-500">Klik untuk upload bukti (Foto/Screenshot)</p>
                                </div>
                                <div id="file-name" class="hidden text-sm text-indigo-600 font-semibold truncate">
                                </div>
                            </div>
                        </div>

                        <button type="submit"
                            class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-3 rounded-lg shadow-md transition duration-200">
                            Saya Sudah Bayar
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </div>

    <!-- 2. Verification Modal -->
    <div id="verificationModal"
        class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden flex items-center justify-center backdrop-blur-sm"
        onclick="if(event.target === this) this.classList.add('hidden')">
        <div class="bg-white rounded-2xl shadow-xl max-w-md w-full p-8 text-center relative animate-bounce-in">
            <button onclick="document.getElementById('verificationModal').classList.add('hidden')"
                class="absolute top-4 right-4 text-gray-400 hover:text-gray-600">
                &times;
            </button>

            <div
                class="w-20 h-20 bg-blue-100 text-blue-500 rounded-full flex items-center justify-center mx-auto mb-6">
                <svg class="w-10 h-10 animate-spin" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                        stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor"
                        d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                    </path>
                </svg>
            </div>

            <h3 class="text-2xl font-bold text-gray-800 mb-2">Verifikasi Sedang Diproses</h3>
            <p class="text-gray-500 mb-6 leading-relaxed">
                Kami sedang mengecek bukti pembayaran Anda. Mohon tunggu sebentar, status akan berubah otomatis setelah
                diverifikasi.
            </p>

            <button onclick="document.getElementById('verificationModal').classList.add('hidden')"
                class="bg-gray-100 text-gray-700 px-6 py-2 rounded-lg font-semibold hover:bg-gray-200 transition">
                Tutup
            </button>
        </div>
    </div>

    @if ($booking->payment_status == 'waiting_payment')
        <script>
            // Timer Logic
            const expireTime = new Date("{{ $booking->payment_expires_at }}").getTime();

            const timer = setInterval(function() {
                const now = new Date().getTime();
                const distance = expireTime - now;

                if (distance < 0) {
                    clearInterval(timer);
                    document.getElementById("countdown").innerHTML = "EXPIRED";
                    document.getElementById("countdown").classList.add("text-red-500");
                    return;
                }

                const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                const m = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                const s = Math.floor((distance % (1000 * 60)) / 1000);

                document.getElementById("countdown").innerHTML =
                    (hours < 10 ? "0" + hours : hours) + ":" +
                    (m < 10 ? "0" + m : m) + ":" +
                    (s < 10 ? "0" + s : s);
            }, 1000);

            // Tab Switching
            function switchTab(tab) {
                document.querySelectorAll('[id^="content-"]').forEach(el => el.classList.add('hidden'));

                // Reset styling for all tabs
                document.getElementById('tab-retail').className =
                    "flex-1 py-2 px-4 rounded-md text-sm font-semibold text-gray-500 hover:text-gray-700 transition-all duration-200";
                document.getElementById('tab-bank').className =
                    "flex-1 py-2 px-4 rounded-md text-sm font-semibold text-gray-500 hover:text-gray-700 transition-all duration-200";

                // Active tab styling
                const activeTab = document.getElementById('tab-' + tab);
                activeTab.className =
                    "flex-1 py-2 px-4 rounded-md text-sm font-semibold transition-all duration-200 shadow-sm bg-white text-indigo-600";

                document.getElementById('content-' + tab).classList.remove('hidden');

                // Update hidden input
                const methodMap = {
                    'retail': 'retail',
                    'bank': 'transfer_bank'
                };
                document.getElementById('selected_payment_method').value = methodMap[tab];
            }

            function copyToClipboard(text) {
                navigator.clipboard.writeText(text).then(() => {
                    // Simple toast or alert replacement
                    const btn = event.currentTarget.querySelector('span');
                    const originalText = btn.innerText;
                    btn.innerText = 'Disalin!';
                    btn.classList.add('bg-green-100', 'text-green-600');
                    setTimeout(() => {
                        btn.innerText = originalText;
                        btn.classList.remove('bg-green-100', 'text-green-600');
                    }, 2000);
                });
            }

            function previewFile() {
                const fileInput = document.getElementById('file-upload');
                const fileNameDisplay = document.getElementById('file-name');
                const placeholder = document.getElementById('upload-placeholder');

                if (fileInput.files.length > 0) {
                    placeholder.classList.add('hidden');
                    fileNameDisplay.innerText = fileInput.files[0].name;
                    fileNameDisplay.classList.remove('hidden');
                }
            }
        </script>
        <style>
            .animate-fade-in-up {
                animation: fadeInUp 0.3s ease-out forwards;
            }

            .animate-bounce-in {
                animation: bounceIn 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards;
            }

            @keyframes fadeInUp {
                from {
                    opacity: 0;
                    transform: translateY(20px);
                }

                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            @keyframes bounceIn {
                0% {
                    opacity: 0;
                    transform: scale(0.9);
                }

                100% {
                    opacity: 1;
                    transform: scale(1);
                }
            }
        </style>
    @endif
</x-app-layout>
