<x-app-layout>
    <div class="px-6 py-6">
        <!-- Header Section -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">Manajemen Bandara</h2>
                <p class="text-gray-500 text-sm mt-1">Kelola data bandara dan lokasi penerbangan.</p>
            </div>
            <button id="btnOpenCreateModal"
                class="group relative inline-flex items-center justify-center px-6 py-3 text-sm font-bold text-white transition-all duration-200 bg-blue-600 font-pj rounded-xl focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-600 hover:bg-blue-700 active:scale-95 shadow-lg shadow-blue-500/30 overflow-hidden">
                <span
                    class="absolute inset-0 w-full h-full bg-gradient-to-br from-blue-500 to-blue-700 opacity-0 group-hover:opacity-100 transition-opacity duration-200"></span>
                <svg class="relative w-5 h-5 mr-2 transform transition-transform group-hover:rotate-90" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                <span class="relative">Tambah Bandara</span>
            </button>
        </div>

        <!-- Table Card -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-6">
                <table id="airport-table"
                    class="w-full text-sm text-left text-gray-600 hover:text-gray-900 transition-colors">
                    <thead class="text-xs text-gray-500 uppercase bg-gray-50 border-b border-gray-100">
                        <tr>
                            <th class="px-4 py-3 font-semibold rounded-tl-lg">No</th>
                            <th class="px-4 py-3 font-semibold">Nama</th>
                            <th class="px-4 py-3 font-semibold">Kode</th>
                            <th class="px-4 py-3 font-semibold">Negara</th>
                            <th class="px-4 py-3 font-semibold">Kota</th>
                            <th class="px-4 py-3 font-semibold rounded-tr-lg">Aksi</th>
                        </tr>
                    </thead>
                </table>
            </div>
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
                                name: 'code',
                                render: function(data) {
                                    return `<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                        ${data}
                                    </span>`;
                                }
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

                                // Trigger change or init logic if needed for country/city
                                // Assuming initEditCountryCityDropdown handles async loading if needed
                                if (typeof initEditCountryCityDropdown === 'function') {
                                    initEditCountryCityDropdown(data.country, data.city);
                                }
                            }, 100);
                        });
                    });

                    $('#closeEditModalButton').on('click', function() {
                        hideModal('#editAirportModal');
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
                                showSuccessAlert(response.message || 'Data berhasil ditambahkan.');
                            },
                            error: function(xhr) {
                                alert('Gagal menambahkan data. ' + (xhr.responseText || ''));
                            }
                        });
                    });

                    // Edit Submit
                    $('#editAirportForm').submit(function(e) {
                        e.preventDefault();
                        const id = $('#editAirportId').val();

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
                                showSuccessAlert(response.message || 'Data berhasil diupdate.');
                            },
                            error: function(xhr) {
                                alert('Gagal mengupdate data. ' + (xhr.responseText || ''));
                            }
                        });
                    });

                    // Delete Submit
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
                                showSuccessAlert(response.message || 'Data berhasil dihapus.');
                            },
                            error: function(xhr) {
                                alert('Gagal menghapus data! ' + (xhr.responseText || ''));
                            }
                        });
                    });

                    // Show/hide modal with animation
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

                    function showSuccessAlert(message) {
                        // Create a toast notification instead of injecting into a container that might not exist
                        const toast = $(`
                            <div class="fixed top-5 right-5 z-50 flex items-center w-full max-w-xs p-4 space-x-4 text-gray-500 bg-white divide-x divide-gray-200 rounded-lg shadow dark:text-gray-400 dark:divide-gray-700 space-x dark:bg-gray-800" role="alert">
                                <div class="inline-flex items-center justify-center flex-shrink-0 w-8 h-8 text-green-500 bg-green-100 rounded-lg dark:bg-green-800 dark:text-green-200">
                                    <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5Zm3.707 8.207-4 4a1 1 0 0 1-1.414 0l-2-2a1 1 0 0 1 1.414-1.414L9 10.586l3.293-3.293a1 1 0 0 1 1.414 1.414Z"/>
                                    </svg>
                                    <span class="sr-only">Check icon</span>
                                </div>
                                <div class="pl-4 text-sm font-normal">${message}</div>
                            </div>
                        `);

                        $('body').append(toast);

                        setTimeout(() => {
                            toast.fadeOut(500, function() {
                                $(this).remove();
                            });
                        }, 3000);
                    }
                });
            </script>
        @endpush
    </div>
</x-app-layout>
