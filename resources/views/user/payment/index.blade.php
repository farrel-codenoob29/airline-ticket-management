<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Pembayaran') }} #{{ $bookingCode }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                <!-- LEFT: Order Summary -->
                <div class="md:col-span-1 space-y-4">
                    <div class="bg-white p-6 rounded-xl shadow-sm border">
                        <h3 class="font-bold text-lg mb-4 text-gray-800">Detail Pesanan</h3>
                        <p class="text-sm text-gray-500 mb-1">Total Biaya</p>
                        <p class="text-2xl font-bold text-green-600 mb-4">Rp
                            {{ number_format($totalPrice, 0, ',', '.') }}</p>

                        <div class="border-t pt-4 space-y-2 text-sm">
                            <p><strong>Code:</strong> {{ $bookingCode }}</p>
                            <p><strong>Status:</strong>
                                <span
                                    class="px-2 py-1 rounded text-xs font-bold 
                                    {{ $booking->payment_status == 'paid'
                                        ? 'bg-green-100 text-green-700'
                                        : ($booking->payment_status == 'pending_verification'
                                            ? 'bg-blue-100 text-blue-700'
                                            : 'bg-yellow-100 text-yellow-700') }}">
                                    {{ ucfirst(str_replace('_', ' ', $booking->payment_status)) }}
                                </span>
                            </p>
                            <p><strong>Jumlah Tiket:</strong> {{ $bookings->count() }}</p>
                        </div>
                    </div>

                    <!-- Countdown Timer -->
                    @if ($booking->payment_status == 'waiting_payment')
                        <div class="bg-red-50 p-6 rounded-xl shadow-sm border border-red-100 text-center">
                            <p class="text-red-600 font-bold mb-2">Batas Waktu Pembayaran</p>
                            <div id="countdown" class="text-3xl font-mono font-bold text-gray-800">--:--:--</div>
                            <p class="text-xs text-gray-500 mt-2">Segera selesaikan pembayaran sebelum waktu habis.</p>
                        </div>
                    @endif
                </div>

                <!-- RIGHT: Payment Content -->
                <div class="md:col-span-2">

                    @if ($booking->payment_status == 'waiting_payment')
                        <!-- Payment Method Selection -->
                        <div class="bg-white p-6 rounded-xl shadow-sm border mb-6">
                            <h3 class="font-bold text-lg mb-4">Pilih Metode Pembayaran</h3>

                            <!-- Tabs -->
                            <div class="flex space-x-4 border-b mb-6">
                                <button onclick="switchTab('retail')" id="tab-retail"
                                    class="pb-2 border-b-2 border-indigo-600 font-bold text-indigo-600">Gerai
                                    Retail</button>
                                <button onclick="switchTab('bank')" id="tab-bank"
                                    class="pb-2 border-b-2 border-transparent text-gray-500 hover:text-gray-700">Transfer
                                    Bank</button>
                            </div>

                            <!-- Retail Content -->
                            <div id="content-retail" class="space-y-4">
                                <div class="flex items-center space-x-4 mb-4">
                                    <img src="https://upload.wikimedia.org/wikipedia/commons/9/9e/Alfamart_logo.svg"
                                        class="h-8" alt="Alfamart">
                                    <img src="https://upload.wikimedia.org/wikipedia/commons/2/28/Indomaret_Logo.png"
                                        class="h-8" alt="Indomaret">
                                </div>
                                <div class="bg-gray-50 p-4 rounded text-center">
                                    <p class="text-gray-500 mb-1">Kode Pembayaran</p>
                                    <h2 class="text-3xl font-bold tracking-widest text-gray-800" id="retail-code">
                                        PAY-{{ substr(md5($bookingCode), 0, 5) }}</h2>
                                </div>
                                <ol class="list-decimal list-inside text-sm text-gray-600 space-y-2">
                                    <li>Kunjungi gerai Alfamart atau Indomaret terdekat.</li>
                                    <li>Sampaikan ke kasir ingin membayar <strong>"Tiket Pesawat"</strong>.</li>
                                    <li>Tunjukkan Kode Pembayaran di atas.</li>
                                    <li>Bayar sesuai nominal: <strong>Rp
                                            {{ number_format($totalPrice, 0, ',', '.') }}</strong>.</li>
                                    <li>Simpan struk pembayaran sebagai bukti.</li>
                                </ol>
                            </div>

                            <!-- Bank Content -->
                            <div id="content-bank" class="hidden space-y-4">
                                <div
                                    class="bg-blue-50 p-4 rounded border border-blue-100 flex justify-between items-center">
                                    <div>
                                        <p class="text-sm text-gray-600">Bank BCA</p>
                                        <p class="font-bold text-lg">123-456-7890</p>
                                        <p class="text-xs text-gray-500">a.n PT Tiket Pesawat</p>
                                    </div>
                                    <button onclick="copyToClipboard('1234567890')"
                                        class="text-blue-600 text-sm hover:underline">Salin</button>
                                </div>
                                <div
                                    class="bg-blue-50 p-4 rounded border border-blue-100 flex justify-between items-center">
                                    <div>
                                        <p class="text-sm text-gray-600">Bank Mandiri</p>
                                        <p class="font-bold text-lg">987-654-3210</p>
                                        <p class="text-xs text-gray-500">a.n PT Tiket Pesawat</p>
                                    </div>
                                    <button onclick="copyToClipboard('9876543210')"
                                        class="text-blue-600 text-sm hover:underline">Salin</button>
                                </div>
                                <div class="bg-yellow-50 p-4 rounded border border-yellow-100">
                                    <p class="text-sm text-yellow-800">
                                        <strong>PENTING:</strong> Masukkan <strong>Kode Unik:
                                            {{ substr($totalPrice, -3) }}</strong> pada berita transfer untuk memudahkan
                                        verifikasi otomatis.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Upload Proof -->
                        <div class="bg-white p-6 rounded-xl shadow-sm border">
                            <h3 class="font-bold text-lg mb-4">Konfirmasi Pembayaran</h3>
                            <p class="text-sm text-gray-600 mb-4">Sudah melakukan pembayaran? Unggah bukti
                                struk/transfer di sini untuk verifikasi.</p>

                            <form action="{{ route('user.payment.upload', $bookingCode) }}" method="POST"
                                enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" name="payment_method" id="selected_payment_method" value="retail">
                                <div class="mb-4">
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Bukti Bayar
                                        (Foto/Screenshot)</label>
                                    <input type="file" name="payment_proof"
                                        class="block w-full text-sm text-gray-500
                                      file:mr-4 file:py-2 file:px-4
                                      file:rounded-full file:border-0
                                      file:text-sm file:font-semibold
                                      file:bg-indigo-50 file:text-indigo-700
                                      hover:file:bg-indigo-100"
                                        required>
                                </div>
                                <button type="submit"
                                    class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-3 rounded-lg shadow-md transition duration-200">
                                    Saya Sudah Bayar
                                </button>
                            </form>
                        </div>
                    @elseif($booking->payment_status == 'pending_verification')
                        <div class="bg-blue-50 p-8 rounded-xl text-center border border-blue-100">
                            <div
                                class="inline-flex items-center justify-center w-16 h-16 bg-blue-100 text-blue-600 rounded-full mb-4">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <h3 class="text-xl font-bold text-gray-800 mb-2">Verifikasi Sedang Diproses</h3>
                            <p class="text-gray-600">Terima kasih telah melakukan pembayaran. Admin kami sedang
                                memverifikasi bukti pembayaran Anda. Status akan berubah menjadi
                                <strong>Confirmed</strong> setelah diverifikasi.
                            </p>
                            <a href="{{ route('user.bookings.index') }}"
                                class="inline-block mt-6 text-indigo-600 hover:underline">Kembali ke Tiket Saya</a>
                        </div>
                    @elseif($booking->payment_status == 'paid' || 'confirmed')
                        <div class="bg-green-50 p-8 rounded-xl text-center border border-green-100">
                            <div
                                class="inline-flex items-center justify-center w-16 h-16 bg-green-100 text-green-600 rounded-full mb-4">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7"></path>
                                </svg>
                            </div>
                            <h3 class="text-xl font-bold text-gray-800 mb-2">Pembayaran Berhasil!</h3>
                            <p class="text-gray-600">Tiket Anda telah terbit. Selamat menikmati perjalanan.</p>
                            <a href="{{ route('user.bookings.index') }}"
                                class="inline-block mt-6 bg-green-600 text-white px-6 py-2 rounded hover:bg-green-700">Lihat
                                Tiket</a>
                        </div>
                    @endif

                </div>
            </div>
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
                    // Optional: Reload page to show expired state
                    return;
                }

                const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (100 * 60 *
                    60)); // Logic typo here? 1000 * 60 * 60 is hour
                const h = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                const m = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                const s = Math.floor((distance % (1000 * 60)) / 1000);

                document.getElementById("countdown").innerHTML =
                    (h < 10 ? "0" + h : h) + ":" +
                    (m < 10 ? "0" + m : m) + ":" +
                    (s < 10 ? "0" + s : s);
            }, 1000);

            // Tab Switching
            function switchTab(tab) {
                document.querySelectorAll('[id^="content-"]').forEach(el => el.classList.add('hidden'));
                document.querySelectorAll('[id^="tab-"]').forEach(el => {
                    el.classList.remove('border-indigo-600', 'text-indigo-600');
                    el.classList.add('border-transparent', 'text-gray-500');
                });

                document.getElementById('content-' + tab).classList.remove('hidden');
                const activeTab = document.getElementById('tab-' + tab);
                activeTab.classList.remove('border-transparent', 'text-gray-500');
                activeTab.classList.add('border-indigo-600', 'text-indigo-600');

                // Update hidden input for form submission
                const methodMap = {
                    'retail': 'retail',
                    'bank': 'transfer_bank'
                };
                document.getElementById('selected_payment_method').value = methodMap[tab];
            }

            function copyToClipboard(text) {
                navigator.clipboard.writeText(text).then(() => {
                    alert('Tersalin: ' + text);
                });
            }
        </script>
    @endif
</x-app-layout>
