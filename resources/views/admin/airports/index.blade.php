<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Manage Bandara') }}
        </h2>
    </x-slot>

    <div class="mt-10 mb-1 mx-2">
        <div id="airport-table_length"></div>
        <button id="btnOpenCreateModal"
            class="inline-block px-4 py-2 bg-blue-600 text-white text-sm font-semibold rounded-lg shadow hover:bg-blue-700 transition">
            + Tambah Bandara
        </button>
    </div>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="container">
                <table class="table table-bordered" id="airport-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Kode</th>
                            <th>Negara</th>
                            <th>Kota</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                </table>
            </div>
            @include('admin.airports.modal.create')
            @include('admin.airports.modal.edit')
            @push('scripts')
                <script>
                    $(function() {
                        // DataTable
                        $('#airport-table').DataTable({
                            processing: true,
                            serverSide: true,
                            ajax: '{{ route('admin.airports.table') }}',
                            columns: [{
                                    data: 'DT_RowIndex',
                                    name: 'DT_RowIndex',
                                    orderable: false,
                                    searchable: false
                                },
                                {
                                    data: 'name',
                                    name: 'name'
                                },
                                {
                                    data: 'code',
                                    name: 'code'
                                },
                                {
                                    data: 'country',
                                    name: 'country'
                                },
                                {
                                    data: 'city',
                                    name: 'city'
                                },
                                {
                                    data: 'action',
                                    name: 'action',
                                    orderable: false,
                                    searchable: false
                                },
                            ]
                        });

                        // Show Create Modal
                        $('#btnOpenCreateModal').on('click', function() {
                            $('#createAirportForm')[0].reset();
                            initCountryCityDropdown();
                            showModal('#createAirportModal');
                        });

                        $('#closeCreateModal').on('click', function() {
                            hideModal('#createAirportModal');
                        });

                        // Show Edit Modal
                        $(document).on('click', '.editAirportModal', function(e) {
                            e.preventDefault();
                            const url = $(this).data('url');

                            $.get(url, function(data) {
                                showModal('#editAirportModal');

                                setTimeout(() => {
                                    $('#editAirportId').val(data.id);
                                    $('#edit_code').val(data.code);
                                    $('#edit_name').val(data.name);

                                    initEditCountryCityDropdown(data.country, data.city);
                                }, 100); // jeda 100ms agar modal dan input sudah ada di DOM
                            });
                        });

                        // Create Submit
                        $('#createAirportForm').submit(function(e) {
                            e.preventDefault();
                            $.ajaxSetup({
                                headers: {
                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                }
                            });
                            $.ajax({
                                url: "{{ route('admin.airports.store') }}",
                                method: 'POST',
                                data: $(this).serialize(),
                                success: function(response) {
                                    hideModal('#createAirportModal');
                                    $('#airport-table').DataTable().ajax.reload(null, false);
                                    if (response.message) {
                                        showSuccessAlert(response.message);
                                    } else {
                                        showSuccessAlert('Data berhasil diupdate.');
                                    }

                                },
                                error: function() {
                                    alert('Gagal menambahkan data.');
                                }
                            });
                        });

                        // Edit Submit
                        $('#editAirportForm').submit(function(e) {
                            e.preventDefault();
                            const id = $('#editAirportId').val(); // perbaiki di sini

                            $.ajaxSetup({
                                headers: {
                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                }
                            });
                            $.ajax({
                                url: `/admin/airports/${id}/update`,
                                method: 'POST',
                                data: $(this).serialize() + '&_method=PUT',
                                success: function(response) {
                                    hideModal('#editAirportModal');
                                    $('#airport-table').DataTable().ajax.reload(null, false);

                                    if (response.message) {
                                        showSuccessAlert(response.message);
                                    } else {
                                        showSuccessAlert('Data berhasil diupdate.');
                                    }
                                },
                                error: function() {
                                    alert('Gagal mengupdate data.');
                                }
                            });
                        });

                        //submit delete
                        $(document).on('click', '.deleteAirportBtn', function(e) {
                            e.preventDefault();

                            if (!confirm('Yakin ingin menghapus data ini?')) return;

                            const id = $(this).data('id');

                            $.ajax({
                                url: `/admin/airports/${id}/destroy`,
                                method: 'DELETE',
                                headers: {
                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                },
                                success: function(response) {
                                    $('#airport-table').DataTable().ajax.reload(null, false);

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


                        // Show/hide modal with animation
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
                            hideModal('#editAirportModal');
                        });
                    });
                </script>
            @endpush
        </div>
    </div>
</x-app-layout>
