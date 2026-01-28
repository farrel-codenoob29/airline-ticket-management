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

            <!-- Custom Payment Method Selection -->
            <div id="payment-selection" class="space-y-6">
                @if ($booking->payment_status == 'waiting_payment')
                    <!-- Tabs or Accordion Style -->
                    <div class="bg-white rounded-xl shadow-sm border overflow-hidden">
                        <div class="p-4 bg-gray-50 border-b">
                            <h3 class="font-bold text-gray-800">Pilih Metode Pembayaran</h3>
                        </div>

                        <!-- GoPay / E-Wallet -->
                        <div class="p-4 border-b">
                            <label class="flex items-center space-x-3 cursor-pointer">
                                <input type="radio" name="payment_method" value="gopay"
                                    class="form-radio text-indigo-600 h-5 w-5" checked
                                    onchange="togglePaymentDetails('gopay')">
                                <div class="flex-1">
                                    <span class="font-bold text-gray-800">GoPay / QRIS</span>
                                    <p class="text-xs text-gray-500">Scan QR Code dengan aplikasi Gojek atau e-wallet
                                        lain.</p>
                                </div>
                                <img src="https://upload.wikimedia.org/wikipedia/commons/8/86/Gopay_logo.svg"
                                    class="h-6" alt="GoPay">
                            </label>

                            <!-- GoPay Details (Initially Visible) -->
                            <div id="details-gopay" class="mt-4 pl-8 block">
                                <button onclick="processPayment('gopay')"
                                    class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-3 rounded-lg shadow transition duration-200">
                                    Bayar dengan GoPay
                                </button>
                            </div>
                        </div>

                        <!-- Virtual Accounts (Placeholder for future) -->
                        <div class="p-4 opacity-50 cursor-not-allowed" title="Coming Soon">
                            <label class="flex items-center space-x-3">
                                <input type="radio" name="payment_method" value="bank_transfer"
                                    class="form-radio text-gray-400 h-5 w-5" disabled>
                                <div class="flex-1">
                                    <span class="font-bold text-gray-500">Virtual Account (Bank Transfer)</span>
                                    <p class="text-xs text-gray-400">BCA, Mandiri, BNI, BRI, Permata</p>
                                </div>
                                <div class="flex space-x-1">
                                    <span class="text-xs font-mono bg-gray-100 px-1 rounded">VA</span>
                                </div>
                            </label>
                        </div>

                    </div>
                @elseif($booking->payment_status == 'paid' || $booking->payment_status == 'confirmed')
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

            <!-- Payment Result Container (Hidden by default) -->
            <div id="payment-result" class="hidden space-y-6">
                <!-- QR Code Display -->
                <div id="qr-container" class="hidden bg-white p-6 rounded-xl shadow-lg border text-center">
                    <h3 class="font-bold text-lg text-gray-800 mb-2">Scan QR Code</h3>
                    <p class="text-sm text-gray-500 mb-4">Buka aplikasi Gojek atau E-Wallet pilihan Anda dan scan kode
                        di bawah ini.</p>

                    <div class="flex justify-center mb-4">
                        <img id="qr-image" src="" alt="QR Code" class="w-64 h-64 border rounded-lg shadow-sm">
                    </div>

                    <div class="bg-yellow-50 border border-yellow-200 p-4 rounded-lg text-left text-sm text-yellow-800">
                        <strong>Simulasi (Dev Only):</strong>
                        <ol class="list-decimal list-inside mt-1 space-y-1">
                            <li>Klik Kanan pada gambar QR Code di atas.</li>
                            <li>Pilih <strong>"Copy image address"</strong> (Salin alamat gambar).</li>
                            <li>Buka simulator di: <a href="https://simulator.sandbox.midtrans.com/v2/qris/index"
                                    target="_blank" class="underline text-blue-600 font-bold">Simulator QRIS
                                    Midtrans</a>.</li>
                            <li>Paste URL gambar di sana untuk simulasi pembayaran sukses.</li>
                        </ol>
                    </div>

                    <div class="mt-6">
                        <a id="check-status-btn" href="{{ route('user.payment.success', $bookingCode) }}"
                            class="text-indigo-600 hover:text-indigo-800 font-semibold">
                            &larr; Cek Status Pembayaran
                        </a>
                    </div>
                </div>

                <!-- Error Display -->
                <div id="error-container" class="hidden bg-red-50 p-4 rounded-lg border border-red-200 text-red-700">
                    <strong class="block mb-1">Terjadi Kesalahan:</strong>
                    <span id="error-message"></span>
                    <button onclick="location.reload()" class="mt-2 text-sm underline">Coba Lagi</button>
                </div>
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

    @push('scripts')
        <script>
            function togglePaymentDetails(method) {
                // If we had multiple methods with details, we would toggle them here.
                // For now, GoPay is default.
            }

            async function processPayment(type) {
                const btn = event.target;
                const originalText = btn.innerText;

                // Loading State
                btn.disabled = true;
                btn.innerText = 'Memproses...';

                try {
                    const response = await fetch("{{ route('user.payment.charge', $bookingCode) }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': "{{ csrf_token() }}"
                        },
                        body: JSON.stringify({
                            payment_type: type
                        })
                    });

                    const data = await response.json();

                    if (!response.ok) {
                        throw new Error(data.error || 'Gagal memproses pembayaran');
                    }

                    // Success - Handle Specific Payment Types
                    document.getElementById('payment-selection').classList.add('hidden');
                    document.getElementById('payment-result').classList.remove('hidden');

                    // Update Check Status Link with Order ID
                    if (data.order_id) {
                        const checkBtn = document.getElementById('check-status-btn');
                        checkBtn.href = "{{ route('user.payment.success', $bookingCode) }}?order_id=" + data.order_id;
                    }

                    if (type === 'gopay') {
                        // Find QR String or URL in Actions
                        // Core API response usually has 'actions' array
                        const actions = data.actions;
                        if (actions && actions.length > 0) {
                            const qrAction = actions.find(a => a.name === 'generate-qr-code');
                            if (qrAction) {
                                document.getElementById('qr-container').classList.remove('hidden');
                                document.getElementById('qr-image').src = qrAction.url;
                            } else {
                                throw new Error('QR Code URL tidak ditemukan dalam respon Midtrans.');
                            }
                        } else {
                            throw new Error('Respon tidak valid dari payment gateway.');
                        }
                    }

                } catch (err) {
                    console.error(err);
                    document.getElementById('payment-selection').classList.add(
                        'hidden'); // Hide selection to show error clearly
                    document.getElementById('payment-result').classList.remove('hidden');
                    document.getElementById('error-container').classList.remove('hidden');
                    document.getElementById('error-message').innerText = err.message;
                }
            }
        </script>
    @endpush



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
        </script>
    @endif
</x-app-layout>
