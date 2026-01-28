<div id="createAirlineModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog"
    aria-modal="true">
    <!-- Backdrop -->
    <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity opacity-0" id="createAirlineBackdrop">
    </div>

    <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
        <div id="createAirlineContent"
            class="modal-content relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-2xl opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95">

            <!-- Modal Header -->
            <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4 border-b border-gray-100">
                <div class="sm:flex sm:items-center">
                    <div
                        class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-blue-100 sm:mx-0 sm:h-10 sm:w-10">
                        <svg class="h-6 w-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                        </svg>
                    </div>
                    <div class="mt-3 text-center sm:ml-4 sm:mt-0 sm:text-left">
                        <h3 class="text-xl font-semibold leading-6 text-gray-900" id="modal-title">Tambah Maskapai Baru
                        </h3>
                        <div class="mt-2">
                            <p class="text-sm text-gray-500">Silakan isi detail maskapai di bawah ini. Pastikan data
                                yang
                                dimasukkan benar.</p>
                        </div>
                    </div>
                    <button type="button" id="closeCreateAirlineHeader"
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
                <form id="createAirlineForm">
                    @csrf
                    <div class="grid grid-cols-1 gap-6">
                        <!-- Airline Details -->
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Kode Maskapai <span
                                        class="text-gray-400 text-xs">(Misal: GA)</span></label>
                                <input type="text" name="code" placeholder="GA"
                                    class="block w-full rounded-xl border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm py-2.5"
                                    required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Maskapai</label>
                                <input type="text" name="name" placeholder="Garuda Indonesia"
                                    class="block w-full rounded-xl border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm py-2.5"
                                    required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Negara Asal</label>
                                <input type="text" name="country" placeholder="Indonesia"
                                    class="block w-full rounded-xl border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm py-2.5"
                                    required>
                            </div>
                        </div>

                        <div class="border-t border-gray-100 pt-5">
                            <h3 class="text-sm font-semibold text-gray-900 mb-3 uppercase tracking-wider">Kapasitas
                                Kursi
                            </h3>
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                <div>
                                    <label class="block text-xs font-medium text-gray-500 mb-1">Ekonomi</label>
                                    <input type="number" name="capacity_economy" min="0" placeholder="0"
                                        class="block w-full rounded-xl border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-gray-500 mb-1">Bisnis</label>
                                    <input type="number" name="capacity_business" min="0" placeholder="0"
                                        class="block w-full rounded-xl border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-gray-500 mb-1">First Class</label>
                                    <input type="number" name="capacity_first_class" min="0" placeholder="0"
                                        class="block w-full rounded-xl border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-8 flex justify-end space-x-3">
                        <button type="button" id="closeCreateAirlineModal"
                            class="px-4 py-2 bg-white text-gray-700 border border-gray-300 rounded-xl hover:bg-gray-50 font-medium transition-colors shadow-sm">
                            Batal
                        </button>
                        <button type="submit"
                            class="px-6 py-2 bg-blue-600 text-white rounded-xl hover:bg-blue-700 font-medium shadow-lg shadow-blue-600/30 transition-all hover:-translate-y-0.5">
                            Simpan Maskapai
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script>
        // Close modal on backdrop click
        document.getElementById('createAirlineBackdrop').addEventListener('click', function() {
            document.getElementById('closeCreateAirlineModal').click();
        });
        // Close modal on header close button click
        document.getElementById('closeCreateAirlineHeader').addEventListener('click', function() {
            document.getElementById('closeCreateAirlineModal').click();
        });
    </script>
</div>
