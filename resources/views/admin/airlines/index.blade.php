<x-app-layout>
    <div class="px-6 py-6">
        <!-- Header Section -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">Manajemen Maskapai</h2>
                <p class="text-gray-500 text-sm mt-1">Kelola data maskapai dan kapasitas pesawat.</p>
            </div>
            <button id="OpenCreateAirlineModal"
                class="group relative inline-flex items-center justify-center px-6 py-3 text-sm font-bold text-white transition-all duration-200 bg-blue-600 font-pj rounded-xl focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-600 hover:bg-blue-700 active:scale-95 shadow-lg shadow-blue-500/30 overflow-hidden">
                <span
                    class="absolute inset-0 w-full h-full bg-gradient-to-br from-blue-500 to-blue-700 opacity-0 group-hover:opacity-100 transition-opacity duration-200"></span>
                <svg class="relative w-5 h-5 mr-2 transform transition-transform group-hover:rotate-90" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                <span class="relative">Tambah Maskapai</span>
            </button>
        </div>

        <!-- Table Card -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-6">
                <table id="airlines-table"
                    class="w-full text-sm text-left text-gray-600 hover:text-gray-900 transition-colors">
                    <thead class="text-xs text-gray-500 uppercase bg-gray-50 border-b border-gray-100">
                        <tr>
                            <th class="px-4 py-3 font-semibold rounded-tl-lg">No</th>
                            <th class="px-4 py-3 font-semibold">Kode</th>
                            <th class="px-4 py-3 font-semibold">Nama Maskapai</th>
                            <th class="px-4 py-3 font-semibold">Negara</th>
                            <th class="px-4 py-3 font-semibold">Total Kapasitas</th>
                            <th class="px-4 py-3 font-semibold cursor-help" title="Ekonomi">EKO</th>
                            <th class="px-4 py-3 font-semibold cursor-help" title="Bisnis">BIS</th>
                            <th class="px-4 py-3 font-semibold cursor-help" title="First Class">FIRST</th>
                            <th class="px-4 py-3 font-semibold rounded-tr-lg">Aksi</th>
                        </tr>
                    </thead>
                </table>
            </div>

            @include('admin.airlines.modal.create')
            @include('admin.airlines.modal.edit')

            @push('scripts')
                <script>
                    $(document).ready(function() {
                        const formatCapacity = (data) => {
                            if (data === null || data === undefined || data == 0) {
                                return '<span class="text-gray-300 font-bold text-lg">-</span>';
                            }
                            return `<span class="font-medium text-gray-700">${data}</span>`;
                        };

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
                                    name: 'total_capacity',
                                    render: function(data) {
                                        return `<span class="font-bold text-blue-600">${data}</span>`;
                                    }
                                },
                                {
                                    data: 'capacity_economy',
                                    name: 'capacity_economy',
                                    render: formatCapacity
                                },
                                {
                                    data: 'capacity_business',
                                    name: 'capacity_business',
                                    render: formatCapacity
                                },
                                {
                                    data: 'capacity_first_class',
                                    name: 'capacity_first_class',
                                    render: formatCapacity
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
