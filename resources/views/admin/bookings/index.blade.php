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
    @push('scripts')
        <script>
            $(function() {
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
