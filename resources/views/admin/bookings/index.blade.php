<x-app-layout>
    <div class="px-6 py-6">
        <!-- Header Section -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">Manajemen Booking</h2>
                <p class="text-gray-500 text-sm mt-1">Pantau transaksi dan verifikasi pembayaran tiket.</p>
            </div>
            <!-- Optional: Add filters or export buttons here if needed -->
        </div>

        <!-- Table Card -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-6">
                <table class="w-full text-sm text-left text-gray-600 hover:text-gray-900 transition-colors"
                    id="booking-table">
                    <thead class="text-xs text-gray-500 uppercase bg-gray-50 border-b border-gray-100">
                        <tr>
                            <th class="px-4 py-3 font-semibold rounded-tl-lg">Akun</th>
                            <th class="px-4 py-3 font-semibold">Nama Penumpang</th>
                            <th class="px-4 py-3 font-semibold">Rute</th>
                            <th class="px-4 py-3 font-semibold">Tipe Tiket</th>
                            <th class="px-4 py-3 font-semibold">Total Harga</th>
                            <th class="px-4 py-3 font-semibold">Bukti Bayar</th>
                            <th class="px-4 py-3 font-semibold">Status</th>
                            <th class="px-4 py-3 font-semibold rounded-tr-lg">Aksi</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>

        @include('admin.bookings.modal.detail')

        <!-- Modal Refund / Cancel -->
        <div id="cancelModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title"
            role="dialog" aria-modal="true">
            <!-- Backdrop -->
            <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity opacity-0"
                id="cancelBackdrop">
            </div>

            <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
                <div id="cancelContent"
                    class="modal-content relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-lg opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95">

                    <!-- Modal Header -->
                    <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4 border-b border-gray-100">
                        <div class="sm:flex sm:items-center">
                            <div
                                class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                                <svg class="h-6 w-6 text-red-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                                </svg>
                            </div>
                            <div class="mt-3 text-center sm:ml-4 sm:mt-0 sm:text-left">
                                <h3 class="text-xl font-semibold leading-6 text-gray-900" id="modal-title">Tolak &
                                    Batalkan
                                    Booking
                                </h3>
                                <div class="mt-2">
                                    <p class="text-sm text-gray-500">Silakan berikan alasan pembatalan.</p>
                                </div>
                            </div>
                            <button type="button" onclick="closeCancelModal()"
                                class="absolute top-4 right-4 text-gray-400 hover:text-gray-500 transition-colors">
                                <span class="sr-only">Close</span>
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Modal Body -->
                    <div class="bg-white px-4 pb-4 pt-5 sm:p-6">
                        <form id="cancelForm" method="POST">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="cancelled">
                            <div class="space-y-4">
                                <div>
                                    <label for="cancellation_reason"
                                        class="block text-sm font-medium text-gray-700 mb-1">Alasan Pembatalan</label>
                                    <textarea name="cancellation_reason" id="cancellation_reason" rows="3" required
                                        class="block w-full rounded-xl border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500 sm:text-sm py-2.5"
                                        placeholder="Contoh: Bukti pembayaran tidak valid / Buram"></textarea>
                                </div>
                                <div class="flex items-center">
                                    <input id="is_refunded" name="is_refunded" type="checkbox"
                                        class="h-4 w-4 text-red-600 focus:ring-red-500 border-gray-300 rounded">
                                    <label for="is_refunded" class="ml-2 block text-sm text-gray-900">
                                        Refund Uang (Tandai sebagai sudah dikembalikan)
                                    </label>
                                </div>
                            </div>

                            <div class="mt-8 flex justify-end space-x-3">
                                <button type="button" onclick="closeCancelModal()"
                                    class="px-4 py-2 bg-white text-gray-700 border border-gray-300 rounded-xl hover:bg-gray-50 font-medium transition-colors shadow-sm">
                                    Batal
                                </button>
                                <button type="submit"
                                    class="px-6 py-2 bg-red-600 text-white rounded-xl hover:bg-red-700 font-medium shadow-lg shadow-red-600/30 transition-all hover:-translate-y-0.5">
                                    Tolak Booking
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <script>
                document.getElementById('cancelBackdrop').addEventListener('click', function() {
                    closeCancelModal();
                });
            </script>
        </div>


        @push('scripts')
            <script>
                function closeCancelModal() {
                    const modal = $('#cancelModal');
                    const content = modal.find('.modal-content');
                    content.removeClass('opacity-100 translate-y-0').addClass('opacity-0 -translate-y-20');
                    setTimeout(() => {
                        modal.addClass('hidden');
                        $('#cancelForm')[0].reset();
                    }, 300);
                }

                $(function() {
                    $('#booking-table').DataTable({
                        processing: true,
                        serverSide: true,
                        ajax: '{{ route('admin.bookings.table') }}',
                        columns: [{
                                data: 'user',
                                name: 'user',
                                render: function(data) {
                                    return `<span class="font-medium text-gray-900">${data}</span>`;
                                }
                            },
                            {
                                data: 'passenger_name',
                                name: 'passenger_name'
                            },
                            {
                                data: 'from', // We might need to combine from/to in controller for "Rute" or keep separate
                                name: 'from',
                                render: function(data, type, row) {
                                    return `<div class="flex items-center space-x-1 text-xs">
                                        <span class="font-bold text-gray-700">${row.from}</span>
                                        <span class="text-gray-400">➜</span>
                                        <span class="font-bold text-gray-700">${row.to}</span>
                                    </div>`;
                                }
                            },
                            {
                                data: 'ticket_class',
                                name: 'ticket_class',
                                render: function(data) {
                                    return `<span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-gray-100 text-gray-800">
                                        ${data}
                                    </span>`;
                                }
                            },
                            {
                                data: 'total_price',
                                name: 'total_price',
                                render: function(data) {
                                    return `<span class="font-semibold text-gray-900">${data}</span>`;
                                }
                            },
                            {
                                data: 'payment_proof',
                                name: 'payment_proof',
                                orderable: false,
                                searchable: false
                            },
                            {
                                data: 'status',
                                name: 'status'
                            },
                            {
                                data: 'status_action',
                                name: 'status_action',
                                orderable: false,
                                searchable: false
                            },
                        ]
                    });

                    // View Detail
                    $(document).on('click', '.viewDetailBtn', function() {
                        const id = $(this).data('id');
                        // Show loading state or similar if needed
                        $.get(`/admin/bookings/${id}/show`, function(data) {
                            $('#detail_passenger_name').text(data.passenger_name);
                            $('#detail_airline').text(data.airline);
                            $('#detail_flight_code').text(data.flight_code);
                            $('#detail_class').text(data.class);
                            $('#detail_seat_number').text(data.seat_number || 'Belum pilih');

                            // New Fields
                            $('#detail_route').text(data.route);
                            $('#detail_departure').text(data.departure_time);
                            $('#detail_total_price').text(data.total_price);

                            // Payment Info
                            $('#detail_payment_method').text(data.payment_method);
                            $('#detail_paid_at').text(data.paid_at);

                            // Status Badge in Modal
                            let statusClass = 'bg-gray-100 text-gray-800';
                            let statusLabel = data.status;

                            if (statusLabel === 'Confirmed') statusClass =
                                'bg-emerald-100 text-emerald-800 border-emerald-200';
                            else if (statusLabel === 'Cancelled') statusClass =
                                'bg-red-100 text-red-800 border-red-200';
                            else if (statusLabel === 'Waiting Payment') statusClass =
                                'bg-amber-100 text-amber-800 border-amber-200';
                            else if (statusLabel === 'Pending Verification') statusClass =
                                'bg-blue-100 text-blue-800 border-blue-200';

                            $('#detail_status').html(
                                `<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium border ${statusClass}">${statusLabel}</span>`
                            );

                            showModal('#bookingDetailModal');
                        });
                    });

                    // Reject/Cancel Button Click
                    $(document).on('click', '.rejectBtn', function() {
                        const url = $(this).data('url');
                        $('#cancelForm').attr('action', url);
                        showModal('#cancelModal');
                    });

                    $('#closeDetailModal').on('click', function() {
                        hideModal('#bookingDetailModal');
                    });

                    function showModal(selector) {
                        const modal = $(selector);
                        modal.removeClass('hidden');
                        const content = modal.find('.modal-content');
                        setTimeout(() => {
                            content.removeClass('opacity-0 -translate-y-20').addClass(
                                'opacity-100 translate-y-0');
                        }, 10);
                    }

                    function hideModal(selector) {
                        const modal = $(selector);
                        const content = modal.find('.modal-content');
                        content.removeClass('opacity-100 translate-y-0').addClass(
                            'opacity-0 -translate-y-20');
                        setTimeout(() => {
                            modal.addClass('hidden');
                        }, 300);
                    }
                });
            </script>
        @endpush
    </div>
</x-app-layout>
