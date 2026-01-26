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
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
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
                });
            </script>
        @endpush
</x-app-layout>
