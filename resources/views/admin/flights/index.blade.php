<x-app-layout>
    <div class="px-6 py-6">
        <!-- Header Section -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">Manajemen Penerbangan</h2>
                <p class="text-gray-500 text-sm mt-1">Kelola jadwal, harga, dan kapasitas penerbangan.</p>
            </div>
            <button id="OpenCreateModal"
                class="group relative inline-flex items-center justify-center px-6 py-3 text-sm font-bold text-white transition-all duration-200 bg-blue-600 font-pj rounded-xl focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-600 hover:bg-blue-700 active:scale-95 shadow-lg shadow-blue-500/30 overflow-hidden">
                <span
                    class="absolute inset-0 w-full h-full bg-gradient-to-br from-blue-500 to-blue-700 opacity-0 group-hover:opacity-100 transition-opacity duration-200"></span>
                <svg class="relative w-5 h-5 mr-2 transform transition-transform group-hover:rotate-90" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                <span class="relative">Tambah Penerbangan</span>
            </button>
        </div>

        <!-- Table Card -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-6">
                <table id="flights-table"
                    class="w-full text-sm text-left text-gray-600 hover:text-gray-900 transition-colors">
                    <thead class="text-xs text-gray-500 uppercase bg-gray-50 border-b border-gray-100">
                        <tr>
                            <th class="px-4 py-3 font-semibold rounded-tl-lg">No</th>
                            <th class="px-4 py-3 font-semibold">Kode</th>
                            <th class="px-4 py-3 font-semibold">Maskapai</th>
                            <th class="px-4 py-3 font-semibold">Asal</th>
                            <th class="px-4 py-3 font-semibold">Tujuan</th>
                            <th class="px-4 py-3 font-semibold">Berangkat</th>
                            <th class="px-4 py-3 font-semibold">Tiba</th>
                            <th class="px-4 py-3 font-semibold">Kapasitas</th>
                            <th class="px-4 py-3 font-semibold">Harga (E)</th>
                            <th class="px-4 py-3 font-semibold">Harga (B)</th>
                            <th class="px-4 py-3 font-semibold">Harga (F)</th>
                            <th class="px-4 py-3 font-semibold">Status</th>
                            <th class="px-4 py-3 font-semibold rounded-tr-lg">Aksi</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>

    @include('admin.flights.modal.create')
    @include('admin.flights.modal.edit')

    @push('scripts')
        <script>
            $(document).ready(function() {
                $('#flights-table').DataTable({
                    processing: true,
                    serverSide: true,
                    ajax: "{{ route('admin.flights.table') }}",
                    columns: [{
                            data: 'DT_RowIndex',
                            name: 'DT_RowIndex',
                            orderable: false,
                            searchable: false
                        },
                        {
                            data: 'flight_code',
                            name: 'flight_code'
                        },
                        {
                            data: 'airline',
                            name: 'airline'
                        },
                        {
                            data: 'from_airport',
                            name: 'from_airport'
                        },
                        {
                            data: 'to_airport',
                            name: 'to_airport'
                        },
                        {
                            data: 'departure_time',
                            name: 'departure_time'
                        },
                        {
                            data: 'arrival_time',
                            name: 'arrival_time'
                        },
                        {
                            data: 'capacity',
                            name: 'capacity'
                        },
                        {
                            data: 'price_economy',
                            name: 'price_economy'
                        },
                        {
                            data: 'price_business',
                            name: 'price_business'
                        },
                        {
                            data: 'price_first_class',
                            name: 'price_first_class'
                        },
                        {
                            data: 'status',
                            name: 'status'
                        },
                        {
                            data: 'aksi',
                            name: 'aksi',
                            orderable: false,
                            searchable: false
                        }
                    ]
                });

                // Show Create Modal
                $('#OpenCreateModal').on('click', function() {
                    $('#createFlightForm')[0].reset();
                    showModal('#createFlightModal');
                });

                $('#closeCreateModal').on('click', function() {
                    hideModal('#createFlightModal');
                });

                //show edit modal
                $(document).on('click', '.editFlightModal', function() {
                    var url = $(this).data('url');

                    $.get(url, function(data) {
                        showModal('#editFlightModal');

                        setTimeout(() => {
                            $('#editFlightId').val(data.id);
                            $('#edit_flight_code').val(data.flight_code);
                            $('#edit_airline_id').val(data
                                .airline_id
                            ); // Assuming controller returns airline_id on fetching single flight? Controller `show` returns airline name currently. I need `edit` method in controller to return raw data or include airline_id. 
                            // Checking controller edit: `return response()->json($flight);`. Flight model has airline_id. So data.airline_id is available.
                            $('#edit_from_airport_id').val(data.from_airport_id);
                            $('#edit_to_airport_id').val(data.to_airport_id);
                            $('#edit_departure_time').val(data.departure_time);
                            $('#edit_arrival_time').val(data.arrival_time);
                            // $('#edit_capacity').val(data.capacity); // Capacity is determined by airline
                            $('#edit_price_economy').val(data.price_economy);
                            $('#edit_price_business').val(data.price_business);
                            $('#edit_price_first_class').val(data.price_first_class);
                        }, 100);
                    });
                });



                //submit create modal
                $('#createFlightForm').submit(function(e) {
                    e.preventDefault();
                    $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    });
                    $.ajax({
                        url: "{{ route('admin.flights.store') }}",
                        method: 'POST',
                        data: $(this).serialize(),
                        success: function(response) {
                            hideModal('#createFlightModal');
                            $('#flights-table').DataTable().ajax.reload(null, false);
                            if (response.message) {
                                showSuccessAlert(response.message);
                            } else {
                                showSuccessAlert('Data berhasil diupdate.');
                            }

                        },
                        error: function(xhr) {
                            console.log(xhr.responseText); // tampilkan error detail ke console
                            alert('Gagal menambahkan data. Silakan cek console.');
                        }
                    });
                });

                //submit edit modal
                $('#editFlightForm').submit(function(e) {
                    e.preventDefault();
                    const id = $('#editFlightId').val(); // perbaiki di sini

                    $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    });
                    $.ajax({
                        url: `/admin/flights/${id}/update`,
                        method: 'POST',
                        data: $(this).serialize() + '&_method=PUT',
                        success: function(response) {
                            hideModal('#editFlightModal');
                            $('#flights-table').DataTable().ajax.reload(null, false);

                            if (response.message) {
                                showSuccessAlert(response.message);
                            } else {
                                showSuccessAlert('Data berhasil diupdate.');
                            }
                        },
                        error: function(xhr) {
                            console.error(xhr.responseJSON);
                            alert("Gagal mengupdate data. Periksa input.");
                        }
                    });
                });



                $(document).on('click', '.deleteFlightBtn', function(e) {
                    e.preventDefault();

                    if (!confirm('Yakin ingin menghapus data ini?')) return;

                    const id = $(this).data('id');

                    $.ajax({
                        url: `/admin/flights/${id}/destroy`,
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(response) {
                            $('#flights-table').DataTable().ajax.reload(null, false);

                            if (response.message) {
                                showSuccessAlert(response.message);
                            } else {
                                showSuccessAlert('Data berhasil dihapus.');
                            }
                        },
                        error: function(xhr) {
                            alert('Gagal menghapus data!');
                            console.error(xhr.responseText);
                        }
                    });
                });


                function showModal(modalId) {
                    const modal = $(modalId);
                    modal.removeClass('hidden');

                    const content = modal.find('.modal-content');
                    setTimeout(() => {
                        content.removeClass('opacity-0 -translate-y-20')
                            .addClass('opacity-100 translate-y-0');
                    }, 10);
                }

                function hideModal(modalId) {
                    const modal = $(modalId);
                    const content = modal.find('.modal-content');

                    content.removeClass('opacity-100 translate-y-0')
                        .addClass('opacity-0 -translate-y-20');

                    setTimeout(() => {
                        modal.addClass('hidden');
                    }, 300);
                }

                function showSuccessAlert(message) {
                    const alertHtml = `
                                <div id="success-alert" class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                                    <strong class="font-bold">Sukses!</strong>
                                    <span class="block sm:inline">${message}</span>
                                </div>`;

                    $('#alert-container').html(alertHtml);

                    setTimeout(() => {
                        $('#success-alert').fadeOut(500, function() {
                            $(this).remove();
                        });
                    }, 3000);
                }

                $('#closeEditModalButton').on('click', function() {
                    hideModal('#editFlightModal');
                });
            });
        </script>
    @endpush
    </div>
    </div>
</x-app-layout>
