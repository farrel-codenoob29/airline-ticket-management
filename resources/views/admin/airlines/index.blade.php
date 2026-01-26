<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Manage Maskapai') }}
        </h2>
    </x-slot>

    <div class="mt-10 mb-1 mx-2">
        <button id="OpenCreateAirlineModal"
            class="inline-block px-4 py-2 bg-blue-600 text-white text-sm font-semibold rounded-lg shadow hover:bg-blue-700 transition">
            + Tambah Maskapai
        </button>
    </div>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="container">
                <table id="airlines-table" class="min-w-full text-sm text-left text-black-600">
                    <thead class="text-xs text-gray-700 uppercase bg-gray-100">
                        <tr>
                            <th>No</th>
                            <th>Kode</th>
                            <th>Nama Maskapai</th>
                            <th>Negara</th>
                            <th>Total Kapasitas</th>
                            <th>Ekonomi</th>
                            <th>Bisnis</th>
                            <th>First Class</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                </table>
            </div>

            @include('admin.airlines.modal.create')
            @include('admin.airlines.modal.edit')

            @push('scripts')
                <script>
                    $(document).ready(function() {
                        $('#airlines-table').DataTable({
                            processing: true,
                            serverSide: true,
                            ajax: "{{ route('admin.airlines.table') }}",
                            columns: [{
                                    data: 'DT_RowIndex',
                                    name: 'DT_RowIndex',
                                    orderable: false,
                                    searchable: false
                                },
                                {
                                    data: 'code',
                                    name: 'code'
                                },
                                {
                                    data: 'name',
                                    name: 'name'
                                },
                                {
                                    data: 'country',
                                    name: 'country'
                                },
                                {
                                    data: 'total_capacity',
                                    name: 'total_capacity'
                                },
                                {
                                    data: 'capacity_economy',
                                    name: 'capacity_economy'
                                },
                                {
                                    data: 'capacity_business',
                                    name: 'capacity_business'
                                },
                                {
                                    data: 'capacity_first_class',
                                    name: 'capacity_first_class'
                                },
                                {
                                    data: 'action',
                                    name: 'action',
                                    orderable: false,
                                    searchable: false
                                }
                            ]
                        });

                        // Show Create Modal
                        $('#OpenCreateAirlineModal').on('click', function() {
                            $('#createAirlineForm')[0].reset();
                            showModal('#createAirlineModal');
                        });

                        $('#closeCreateAirlineModal').on('click', function() {
                            hideModal('#createAirlineModal');
                        });

                        // Show Edit Modal
                        $(document).on('click', '.editAirlineBtn', function() {
                            const id = $(this).data('id');
                            $.get(`/admin/airlines/${id}/edit`, function(data) {
                                $('#editAirlineId').val(data.id);
                                $('#edit_airline_code').val(data.code);
                                $('#edit_airline_name').val(data.name);
                                $('#edit_airline_country').val(data.country);
                                $('#edit_capacity_economy').val(data.capacity_economy);
                                $('#edit_capacity_business').val(data.capacity_business);
                                $('#edit_capacity_first_class').val(data.capacity_first_class);
                                showModal('#editAirlineModal');
                            });
                        });

                        $('#closeEditAirlineModal').on('click', function() {
                            hideModal('#editAirlineModal');
                        });

                        // Submit Create Form
                        $('#createAirlineForm').submit(function(e) {
                            e.preventDefault();
                            $.ajax({
                                url: "{{ route('admin.airlines.store') }}",
                                method: 'POST',
                                data: $(this).serialize(),
                                headers: {
                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                },
                                success: function(response) {
                                    hideModal('#createAirlineModal');
                                    $('#airlines-table').DataTable().ajax.reload();
                                    alert(response.message);
                                },
                                error: function(xhr) {
                                    alert('Error: ' + xhr.responseText);
                                }
                            });
                        });

                        // Submit Edit Form
                        $('#editAirlineForm').submit(function(e) {
                            e.preventDefault();
                            const id = $('#editAirlineId').val();
                            $.ajax({
                                url: `/admin/airlines/${id}/update`,
                                method: 'PUT',
                                data: $(this).serialize(),
                                headers: {
                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                },
                                success: function(response) {
                                    hideModal('#editAirlineModal');
                                    $('#airlines-table').DataTable().ajax.reload();
                                    alert(response.message);
                                },
                                error: function(xhr) {
                                    alert('Error: ' + xhr.responseText);
                                }
                            });
                        });

                        // Delete Airline
                        $(document).on('click', '.deleteAirlineBtn', function() {
                            if (!confirm('Are you sure?')) return;
                            const id = $(this).data('id');
                            $.ajax({
                                url: `/admin/airlines/${id}/destroy`,
                                method: 'DELETE',
                                headers: {
                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                },
                                success: function(response) {
                                    $('#airlines-table').DataTable().ajax.reload();
                                    alert(response.message);
                                },
                                error: function(xhr) {
                                    alert('Error: ' + xhr.responseText);
                                }
                            });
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
        </div>
    </div>
</x-app-layout>
