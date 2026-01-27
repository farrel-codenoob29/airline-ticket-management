<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Manage Semua Tiket') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-4 shadow rounded">
                <table class="table-auto w-full" id="booking-table">
                    <thead>
                        <tr>
                            <th>Akun</th>
                            <th>Nama Penumpang</th>
                            <th>Dari</th>
                            <th>Ke</th>
                            <th>Tipe Tiket</th>
                            <th>Harga Tiket</th>
                            <th>Bukti Bayar</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>

    @include('admin.bookings.modal.detail')

    <!-- Modal Refund / Cancel -->
    <div id="cancelModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog"
        aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"
                onclick="closeCancelModal()"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            <div
                class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                <form id="cancelForm" method="POST">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="cancelled">

                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start">
                            <div
                                class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                                <svg class="h-6 w-6 text-red-600" xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                </svg>
                            </div>
                            <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
                                <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">
                                    Tolak & Batalkan Booking
                                </h3>
                                <div class="mt-2">
                                    <p class="text-sm text-gray-500 mb-4">
                                        Silakan berikan alasan pembatalan. Jika perlu, tandai booking ini sebagai
                                        "Refunded" jika uang telah dikembalikan.
                                    </p>

                                    <div class="mb-4">
                                        <label for="cancellation_reason"
                                            class="block text-sm font-medium text-gray-700">Alasan Pembatalan</label>
                                        <textarea name="cancellation_reason" id="cancellation_reason" rows="3" required
                                            class="mt-1 focus:ring-red-500 focus:border-red-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md"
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
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                        <button type="submit"
                            class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 sm:ml-3 sm:w-auto sm:text-sm">
                            Tolak Booking
                        </button>
                        <button type="button" onclick="closeCancelModal()"
                            class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                            Batal
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>


    @push('scripts')
        <script>
            function closeCancelModal() {
                $('#cancelModal').addClass('hidden');
                $('#cancelForm')[0].reset();
            }

            $(function() {
                // ... Existing DataTable code ...
                $('#booking-table').DataTable({
                    processing: true,
                    serverSide: true,
                    ajax: '{{ route('admin.bookings.table') }}',
                    columns: [{
                            data: 'user',
                            name: 'user'
                        },
                        {
                            data: 'passenger_name',
                            name: 'passenger_name'
                        },
                        {
                            data: 'from',
                            name: 'from'
                        },
                        {
                            data: 'to',
                            name: 'to'
                        },
                        {
                            data: 'ticket_class',
                            name: 'ticket_class'
                        },
                        {
                            data: 'total_price',
                            name: 'total_price'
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
                    $.get(`/admin/bookings/${id}/show`, function(data) {
                        $('#detail_passenger_name').text(data.passenger_name);
                        $('#detail_airline').text(data.airline);
                        $('#detail_flight_code').text(data.flight_code);
                        $('#detail_class').text(data.class);
                        $('#detail_seat_number').text(data.seat_number || '-');
                        $('#detail_status').text(data.status);

                        showModal('#bookingDetailModal');
                    });
                });

                // Reject/Cancel Button Click
                $(document).on('click', '.rejectBtn', function() {
                    const url = $(this).data('url');
                    $('#cancelForm').attr('action', url);
                    $('#cancelModal').removeClass('hidden');
                });

                $('#closeDetailModal').on('click', function() {
                    hideModal('#bookingDetailModal');
                });

                function showModal(selector) {
                    const modal = $(selector);
                    modal.removeClass('hidden');
                    setTimeout(() => {
                        modal.find('.modal-content').removeClass('opacity-0 -translate-y-20').addClass(
                            'opacity-100 translate-y-0');
                    }, 10);
                }

                function hideModal(selector) {
                    const modal = $(selector);
                    modal.find('.modal-content').removeClass('opacity-100 translate-y-0').addClass(
                        'opacity-0 -translate-y-20');
                    setTimeout(() => {
                        modal.addClass('hidden');
                    }, 300);
                }
            });
        </script>
    @endpush

</x-app-layout>
