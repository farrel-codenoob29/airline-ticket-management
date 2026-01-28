<x-app-layout>
    <div class="bg-gray-50 min-h-screen pb-20 -mt-24">
        <!-- Hero Section (Simplified for My Tickets) -->
        <div class="relative bg-indigo-900 text-white overflow-hidden rounded-b-[3rem] shadow-xl mb-12">
            <div class="absolute inset-0">
                <div class="absolute inset-0 bg-gradient-to-r from-indigo-900 via-indigo-800 to-purple-900 opacity-95">
                </div>
                <div
                    class="absolute top-0 right-0 -tr-40 w-96 h-96 bg-purple-500 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob">
                </div>
                <div
                    class="absolute bottom-0 left-0 -bl-40 w-96 h-96 bg-indigo-500 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob animation-delay-2000">
                </div>
            </div>

            <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-32 pb-16 lg:pt-40 lg:pb-20 text-center">
                <h1 class="text-3xl md:text-5xl font-extrabold tracking-tight mb-4 text-white">
                    Tiket Saya
                </h1>
                <p class="max-w-xl mx-auto text-indigo-100 font-light text-lg">
                    Kelola semua perjalanan dan status tiket Anda dalam satu tempat.
                </p>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-10 relative z-10">
            @if ($bookings->isEmpty())
                <div
                    class="flex flex-col items-center justify-center p-16 bg-white rounded-3xl shadow-lg border border-gray-100 text-center">
                    <div class="bg-indigo-50 p-6 rounded-full mb-6 animate-pulse">
                        <svg class="w-12 h-12 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z">
                            </path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-2">Belum ada booking</h3>
                    <p class="text-gray-500 max-w-md mx-auto mb-8">Anda belum melakukan pemesanan tiket apapun. Yuk cari
                        penerbangan impian Anda sekarang!</p>
                    <a href="{{ route('user.flights.index') }}"
                        class="px-8 py-3 bg-indigo-600 text-white font-bold rounded-xl shadow-lg shadow-indigo-200 hover:bg-indigo-700 transition-all transform hover:-translate-y-1">
                        Cari Penerbangan
                    </a>
                </div>
            @else
                <!-- Carousel Container -->
                <div class="relative group">
                    <!-- Scroll Buttons -->
                    <button onclick="scrollCarousel('left')"
                        class="absolute left-0 top-1/2 -translate-y-1/2 -ml-4 z-20 bg-white text-indigo-600 p-3 rounded-full shadow-lg border border-gray-100 opacity-0 group-hover:opacity-100 transition-opacity hidden md:flex items-center justify-center hover:bg-indigo-50">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                        </svg>
                    </button>
                    <button onclick="scrollCarousel('right')"
                        class="absolute right-0 top-1/2 -translate-y-1/2 -mr-4 z-20 bg-white text-indigo-600 p-3 rounded-full shadow-lg border border-gray-100 opacity-0 group-hover:opacity-100 transition-opacity hidden md:flex items-center justify-center hover:bg-indigo-50">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </button>

                    <!-- Scroll Area -->
                    <div id="booking-carousel"
                        class="flex overflow-x-auto pb-8 gap-6 snap-x snap-mandatory scroll-smooth hide-scrollbar px-2">
                        @foreach ($bookings as $booking)
                            <!-- Ticket Card Item -->
                            <div class="snap-center shrink-0 w-full md:w-[calc(50%-12px)] lg:w-[calc(50%-12px)]">
                                <div
                                    class="bg-white rounded-3xl shadow-md border border-gray-100 overflow-hidden relative flex flex-col h-full hover:shadow-xl transition-shadow duration-300 group/card">
                                    <!-- Status Badge (Floating) -->
                                    <div class="absolute top-4 right-4 z-10">
                                        @if ($booking->status == 'confirmed')
                                            <span
                                                class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-green-100 text-green-700 border border-green-200">
                                                <span class="w-1.5 h-1.5 rounded-full bg-green-500 mr-1.5"></span>
                                                Confirmed
                                            </span>
                                        @elseif($booking->status == 'cancelled')
                                            <span
                                                class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-red-100 text-red-700 border border-red-200">Cancelled</span>
                                        @elseif($booking->payment_status == 'waiting_payment')
                                            <span
                                                class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-orange-100 text-orange-700 border border-orange-200">
                                                <span
                                                    class="w-1.5 h-1.5 rounded-full bg-orange-500 mr-1.5 animate-pulse"></span>
                                                Menunggu Pembayaran
                                            </span>
                                        @else
                                            <span
                                                class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-gray-100 text-gray-700 border border-gray-200">{{ ucfirst($booking->status) }}</span>
                                        @endif
                                    </div>

                                    <!-- Main Ticket Body -->
                                    <div class="p-6 md:p-8 flex-1 bg-white relative">
                                        <!-- Airline Info -->
                                        <div class="flex items-center gap-3 mb-6">
                                            <div
                                                class="w-12 h-12 rounded-xl bg-gray-50 flex items-center justify-center text-indigo-600 font-bold text-sm border border-gray-100 shadow-inner">
                                                {{ substr($booking->flight->airline->name, 0, 2) }}
                                            </div>
                                            <div>
                                                <h3 class="font-bold text-gray-900 text-lg leading-tight">
                                                    {{ $booking->flight->airline->name }}</h3>
                                                <p class="text-xs text-gray-500 font-mono mt-0.5">Kode: <span
                                                        class="text-indigo-600 font-bold">{{ $booking->booking_code }}</span>
                                                </p>
                                            </div>
                                        </div>

                                        <!-- Route Visual -->
                                        <div class="flex items-center justify-between mb-8">
                                            <div class="text-left w-24">
                                                <span
                                                    class="block text-3xl font-black text-gray-800">{{ \Carbon\Carbon::parse($booking->flight->departure_time)->format('H:i') }}</span>
                                                <span
                                                    class="block text-lg font-bold text-gray-500">{{ $booking->flight->fromAirport->code }}</span>
                                                <span
                                                    class="block text-xs text-gray-400 truncate">{{ $booking->flight->fromAirport->city }}</span>
                                            </div>

                                            <div class="flex-1 flex flex-col items-center px-2">
                                                <span class="text-[10px] font-bold text-gray-400 mb-1">
                                                    {{ \Carbon\Carbon::parse($booking->flight->departure_time)->format('d M') }}
                                                </span>
                                                <div class="w-full relative flex items-center justify-center">
                                                    <div class="absolute h-0.5 bg-gray-200 w-full rounded-full"></div>
                                                    <div class="relative z-10 bg-white px-2">
                                                        <svg class="w-5 h-5 text-indigo-400 transform rotate-90"
                                                            fill="currentColor" viewBox="0 0 20 20">
                                                            <path
                                                                d="M10.894 2.553a1 1 0 00-1.788 0l-7 14a1 1 0 001.169 1.409l5-1.429A1 1 0 009 15.571V11a1 1 0 112 0v4.571a1 1 0 00.725.962l5 1.428a1 1 0 001.17-1.408l-7-14z" />
                                                        </svg>
                                                    </div>
                                                </div>
                                                <span
                                                    class="text-[10px] font-bold text-gray-400 mt-1 uppercase">Direct</span>
                                            </div>

                                            <div class="text-right w-24">
                                                <span
                                                    class="block text-3xl font-black text-gray-800">{{ \Carbon\Carbon::parse($booking->flight->arrival_time)->format('H:i') }}</span>
                                                <span
                                                    class="block text-lg font-bold text-gray-500">{{ $booking->flight->toAirport->code }}</span>
                                                <span
                                                    class="block text-xs text-gray-400 truncate">{{ $booking->flight->toAirport->city }}</span>
                                            </div>
                                        </div>

                                        <!-- Passenger Details Mini -->
                                        <div
                                            class="bg-gray-50 rounded-xl p-3 border border-gray-100 flex items-center justify-between text-sm">
                                            <div class="flex items-center gap-2">
                                                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z">
                                                    </path>
                                                </svg>
                                                <span
                                                    class="font-semibold text-gray-700 truncate max-w-[100px]">{{ $booking->passenger_name }}</span>
                                            </div>
                                            <div class="flex items-center gap-2">
                                                <span
                                                    class="text-gray-500">{{ ucfirst($booking->ticket_class) }}</span>
                                                <span
                                                    class="font-mono font-bold text-gray-800 bg-white px-1.5 rounded border border-gray-200">{{ $booking->seat_number ?? 'N/A' }}</span>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Tear-off Divider -->
                                    <div class="relative flex items-center justify-between bg-white">
                                        <div
                                            class="w-4 h-4 rounded-r-full bg-gray-50 ml-0 border-y border-r border-gray-100/50">
                                        </div>
                                        <div class="flex-1 border-t-2 border-dashed border-gray-200 mx-1"></div>
                                        <div
                                            class="w-4 h-4 rounded-l-full bg-gray-50 mr-0 border-y border-l border-gray-100/50">
                                        </div>
                                    </div>

                                    <!-- Action Footer -->
                                    <div class="p-5 bg-gray-50/50 flex flex-col gap-3">
                                        <div class="flex justify-between items-center mb-1">
                                            <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">Total
                                                Pembayaran</span>
                                            <span class="text-lg font-black text-indigo-700">Rp
                                                {{ number_format($booking->total_price, 0, ',', '.') }}</span>
                                        </div>

                                        <div class="grid grid-cols-2 gap-2">
                                            <button onclick="openModal({{ $booking->id }})"
                                                class="w-full py-2.5 px-4 bg-white border border-gray-200 rounded-xl text-sm font-bold text-gray-600 hover:text-indigo-600 hover:border-indigo-200 hover:shadow-sm transition-all">
                                                Detail
                                            </button>

                                            @if ($booking->payment_status == 'waiting_payment')
                                                <a href="{{ route('user.payment.index', $booking->booking_code) }}"
                                                    class="w-full text-center py-2.5 px-4 bg-orange-500 text-white rounded-xl text-sm font-bold shadow-md hover:bg-orange-600 transition-all flex items-center justify-center gap-1">
                                                    Bayar
                                                </a>
                                            @elseif ($booking->status == 'confirmed')
                                                <a href="{{ route('user.bookings.ticket', $booking->id) }}"
                                                    target="_blank"
                                                    class="w-full text-center py-2.5 px-4 bg-indigo-600 text-white rounded-xl text-sm font-bold shadow-md shadow-indigo-200 hover:bg-indigo-700 transition-all flex items-center justify-center gap-1">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                                        </path>
                                                    </svg>
                                                    E-Ticket
                                                </a>
                                            @elseif (in_array($booking->status, ['cancelled', 'expired', 'rejected']))
                                                <form action="{{ route('user.bookings.destroy', $booking->id) }}"
                                                    method="POST" onsubmit="return confirm('Hapus riwayat?')"
                                                    class="w-full">
                                                    @csrf @method('DELETE')
                                                    <button type="submit"
                                                        class="w-full py-2.5 px-4 bg-red-50 text-red-600 border border-red-100 rounded-xl text-sm font-bold hover:bg-red-100 transition-all">
                                                        Hapus
                                                    </button>
                                                </form>
                                            @else
                                                <button disabled
                                                    class="w-full py-2.5 px-4 bg-gray-100 text-gray-400 rounded-xl text-sm font-bold cursor-not-allowed">
                                                    Proses
                                                </button>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Pagination Indicators (Titik Garis) -->
                <div class="flex justify-center mt-6 gap-2" id="pagination-dots">
                    <!-- Dots injected via JS -->
                </div>
            @endif
        </div>
    </div>

    {{-- Modal Container --}}
    <div id="modal-container"></div>

    <script>
        const container = document.getElementById('booking-carousel');
        const dotsContainer = document.getElementById('pagination-dots');
        let cardCount = {{ $bookings->count() }};

        // Configuration
        function getItemsPerPage() {
            // Check tailwind breakpoint: md (768px) usually means 2 items
            return window.innerWidth >= 768 ? 2 : 1;
        }

        function initPagination() {
            if (!dotsContainer) return;

            dotsContainer.innerHTML = '';
            const itemsPerPage = getItemsPerPage();
            const totalPages = Math.ceil(cardCount / itemsPerPage);

            // If only 1 page, we can still show 1 dot to be consistent, or user can hide it.
            // User wants to see "titik garis" matching the "max per items".

            for (let i = 0; i < totalPages; i++) {
                const dot = document.createElement('button');
                dot.className = `h-2 rounded-full transition-all duration-300 bg-gray-300 w-2 hover:bg-indigo-400`;
                dot.onclick = () => scrollToPage(i);
                dotsContainer.appendChild(dot);
            }
            updatePagination();
        }

        function scrollToPage(pageIndex) {
            const pageWidth = container.offsetWidth;
            container.scrollTo({
                left: pageIndex * pageWidth,
                behavior: 'smooth'
            });
        }

        function updatePagination() {
            if (!dotsContainer) return;

            const pageWidth = container.offsetWidth;
            const scrollPos = container.scrollLeft;
            // Use round to find closest page
            const activeIndex = Math.round(scrollPos / pageWidth);

            const dots = dotsContainer.children;
            for (let i = 0; i < dots.length; i++) {
                if (i === activeIndex) {
                    // Active Style (Line / Garis)
                    dots[i].className = `h-2 rounded-full transition-all duration-300 bg-indigo-600 w-8`;
                } else {
                    // Inactive Style (Dot / Titik)
                    dots[i].className = `h-2 rounded-full transition-all duration-300 bg-gray-300 w-2 hover:bg-indigo-400`;
                }
            }
        }

        function scrollCarousel(direction) {
            // Scroll logic: User wants "geser" behavior.
            // Scrolling by "Page" amount or "Item" amount? 
            // "Carousel" usually allows partial scrolling, but "Pagination" implies pages.
            // Let's scroll by ITEM (half page on desktop) for finer control if using arrows,
            // BUT dots will only update when a full page threshold is crossed.
            const scrollAmount = container.offsetWidth / getItemsPerPage();

            if (direction === 'left') {
                container.scrollBy({
                    left: -scrollAmount,
                    behavior: 'smooth'
                });
            } else {
                container.scrollBy({
                    left: scrollAmount,
                    behavior: 'smooth'
                });
            }
        }

        // Event Listeners
        if (container) {
            container.addEventListener('scroll', updatePagination);
            window.addEventListener('resize', initPagination);
            initPagination();
        }

        function openModal(id) {
            const container = document.getElementById('modal-container');
            container.innerHTML = `
                <div class="fixed inset-0 bg-black/60 backdrop-blur-sm z-50 flex items-center justify-center p-4 animate-fade-in">
                    <div class="bg-white rounded-3xl p-8 shadow-2xl flex flex-col items-center animate-scale-up">
                        <svg class="animate-spin h-10 w-10 text-indigo-600 mb-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <p class="text-gray-600 font-medium">Memuat detail...</p>
                    </div>
                </div>
            `;

            fetch(`/user/bookings/${id}/modal`)
                .then(response => response.text())
                .then(html => {
                    container.innerHTML = html;
                    const modal = container.querySelector('[id^="modal-"]');
                    modal.classList.remove('hidden');
                })
                .catch(error => {
                    container.innerHTML = '';
                    alert('Terjadi kesalahan saat memuat data.');
                });
        }
    </script>
    <style>
        .hide-scrollbar::-webkit-scrollbar {
            display: none;
        }

        .hide-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
    </style>
</x-app-layout>
