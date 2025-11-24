@extends('layouts.admin')

@section('title', 'Import Data')
@section('subtitle', 'Import data Guru dan Kelas')

@section('content')
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <!-- Include Alerts Component -->
        @include('components.alerts')

        <!-- Import Guru -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 p-6 mb-6">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100">Import Data Guru</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Upload file Excel berisi data guru</p>
                </div>
                <div class="w-12 h-12 rounded-xl bg-blue-100 dark:bg-blue-900/30 flex items-center justify-center">
                    <i class="fas fa-chalkboard-teacher text-blue-600 dark:text-blue-400 text-xl"></i>
                </div>
            </div>

            <form method="POST" action="{{ route('admin.import.teachers') }}" enctype="multipart/form-data"
                id="import-teachers-form">
                @csrf

                <!-- File Input -->
                <div class="mb-6">
                    <label for="teachers-file" class="block mb-3 text-sm font-medium text-gray-700 dark:text-gray-300">
                        Pilih File Excel
                    </label>

                    <div class="flex items-center gap-4">
                        <label for="teachers-file" class="flex-1 cursor-pointer">
                            <div id="teachers-drop-zone"
                                class="border-2 border-dashed border-gray-300 dark:border-gray-600 rounded-xl p-6 text-center hover:border-primary-400 dark:hover:border-primary-500 transition-colors bg-gray-50/50 dark:bg-gray-900/50">
                                <i class="fas fa-file-excel text-3xl text-green-600 dark:text-green-400 mb-3"></i>
                                <p class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Klik untuk memilih file
                                </p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">Format: .xlsx, .xls, .csv</p>
                                <p class="text-xs text-gray-400 dark:text-gray-500 mt-2">Maksimal: 5MB</p>
                            </div>
                            <input type="file" id="teachers-file" name="file" class="hidden" accept=".xlsx,.xls,.csv"
                                required>
                        </label>
                    </div>

                    <!-- File Info -->
                    <div id="teachers-file-info" class="mt-3 hidden">
                        <div
                            class="flex items-center gap-2 p-3 bg-primary-50 dark:bg-primary-900/20 rounded-lg border border-primary-200 dark:border-primary-700">
                            <i class="fas fa-file text-primary-600 dark:text-primary-400"></i>
                            <span id="teachers-file-name"
                                class="text-sm font-medium text-primary-700 dark:text-primary-300"></span>
                            <button type="button" onclick="clearTeachersFile()"
                                class="ml-auto text-primary-500 hover:text-primary-700">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Error Message -->
                    @error('file')
                        <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Template Download -->
                <div
                    class="mb-6 p-4 bg-amber-50 dark:bg-amber-900/20 rounded-lg border border-amber-200 dark:border-amber-700">
                    <div class="flex items-start gap-3">
                        <i class="fas fa-info-circle text-amber-600 dark:text-amber-400 mt-0.5"></i>
                        <div class="flex-1">
                            <p class="text-sm font-medium text-amber-800 dark:text-amber-300 mb-1">
                                Format Data yang Diperlukan
                            </p>
                            <p class="text-xs text-amber-600 dark:text-amber-400 mb-3">
                                Pastikan file Excel memiliki kolom: <strong>NAMA, TELEPON, STATUS, ALAMAT</strong>
                            </p>
                            <a href="{{ route('admin.import.template.teachers') }}"
                                class="inline-flex items-center gap-2 px-4 py-2 bg-amber-100 dark:bg-amber-800/30 text-amber-700 dark:text-amber-300 rounded-lg text-sm font-medium hover:bg-amber-200 dark:hover:bg-amber-700/50 transition">
                                <i class="fas fa-file-download"></i>
                                Download Template Excel
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Action Button -->
                <button type="button" onclick="confirmImport('teachers')"
                    class="w-full inline-flex items-center justify-center gap-2 px-6 py-3 bg-primary-600 hover:bg-primary-700 text-white rounded-lg font-medium transition focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 dark:focus:ring-offset-gray-900">
                    <i class="fas fa-upload"></i>
                    Import Data Guru
                </button>
            </form>
        </div>

        <!-- Import Kelas -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100">Import Data Kelas</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Upload file Excel berisi data kelas</p>
                </div>
                <div class="w-12 h-12 rounded-xl bg-green-100 dark:bg-green-900/30 flex items-center justify-center">
                    <i class="fas fa-school text-green-600 dark:text-green-400 text-xl"></i>
                </div>
            </div>

            <form method="POST" action="{{ route('admin.import.classrooms') }}" enctype="multipart/form-data"
                id="import-classrooms-form">
                @csrf

                <!-- File Input -->
                <div class="mb-6">
                    <label for="classrooms-file" class="block mb-3 text-sm font-medium text-gray-700 dark:text-gray-300">
                        Pilih File Excel
                    </label>

                    <div class="flex items-center gap-4">
                        <label for="classrooms-file" class="flex-1 cursor-pointer">
                            <div id="classrooms-drop-zone"
                                class="border-2 border-dashed border-gray-300 dark:border-gray-600 rounded-xl p-6 text-center hover:border-green-400 dark:hover:border-green-500 transition-colors bg-gray-50/50 dark:bg-gray-900/50">
                                <i class="fas fa-file-excel text-3xl text-green-600 dark:text-green-400 mb-3"></i>
                                <p class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Klik untuk memilih file
                                </p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">Format: .xlsx, .xls, .csv</p>
                                <p class="text-xs text-gray-400 dark:text-gray-500 mt-2">Maksimal: 5MB</p>
                            </div>
                            <input type="file" id="classrooms-file" name="file" class="hidden"
                                accept=".xlsx,.xls,.csv" required>
                        </label>
                    </div>

                    <!-- File Info -->
                    <div id="classrooms-file-info" class="mt-3 hidden">
                        <div
                            class="flex items-center gap-2 p-3 bg-green-50 dark:bg-green-900/20 rounded-lg border border-green-200 dark:border-green-700">
                            <i class="fas fa-file text-green-600 dark:text-green-400"></i>
                            <span id="classrooms-file-name"
                                class="text-sm font-medium text-green-700 dark:text-green-300"></span>
                            <button type="button" onclick="clearClassroomsFile()"
                                class="ml-auto text-green-500 hover:text-green-700">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Error Message -->
                    @error('file')
                        <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Template Download -->
                <div class="mb-6 p-4 bg-blue-50 dark:bg-blue-900/20 rounded-lg border border-blue-200 dark:border-blue-700">
                    <div class="flex items-start gap-3">
                        <i class="fas fa-info-circle text-blue-600 dark:text-blue-400 mt-0.5"></i>
                        <div class="flex-1">
                            <p class="text-sm font-medium text-blue-800 dark:text-blue-300 mb-1">
                                Format Data yang Diperlukan
                            </p>
                            <p class="text-xs text-blue-600 dark:text-blue-400 mb-3">
                                Pastikan file Excel memiliki kolom: <strong>NAMA_KELAS</strong>
                            </p>
                            <a href="{{ route('admin.import.template.classrooms') }}"
                                class="inline-flex items-center gap-2 px-4 py-2 bg-blue-100 dark:bg-blue-800/30 text-blue-700 dark:text-blue-300 rounded-lg text-sm font-medium hover:bg-blue-200 dark:hover:bg-blue-700/50 transition">
                                <i class="fas fa-file-download"></i>
                                Download Template Excel
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Action Button -->
                <button type="button" onclick="confirmImport('classrooms')"
                    class="w-full inline-flex items-center justify-center gap-2 px-6 py-3 bg-green-600 hover:bg-green-700 text-white rounded-lg font-medium transition focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 dark:focus:ring-offset-gray-900">
                    <i class="fas fa-upload"></i>
                    Import Data Kelas
                </button>
            </form>
        </div>
    </div>

    <script>
        // File input handlers for teachers
        document.getElementById('teachers-file').addEventListener('change', function(e) {
            handleFileSelect(this, 'teachers');
        });

        // File input handlers for classrooms
        document.getElementById('classrooms-file').addEventListener('change', function(e) {
            handleFileSelect(this, 'classrooms');
        });

        function handleFileSelect(input, type) {
            const fileInfo = document.getElementById(`${type}-file-info`);
            const fileName = document.getElementById(`${type}-file-name`);
            const dropZone = document.getElementById(`${type}-drop-zone`);

            if (input.files.length > 0) {
                const file = input.files[0];
                fileName.textContent = file.name;
                fileInfo.classList.remove('hidden');

                // Update drop zone appearance
                dropZone.classList.add('border-primary-400', 'dark:border-primary-500');
                dropZone.classList.remove('border-gray-300', 'dark:border-gray-600');
            } else {
                fileInfo.classList.add('hidden');
                dropZone.classList.remove('border-primary-400', 'dark:border-primary-500');
                dropZone.classList.add('border-gray-300', 'dark:border-gray-600');
            }
        }

        function clearTeachersFile() {
            document.getElementById('teachers-file').value = '';
            handleFileSelect(document.getElementById('teachers-file'), 'teachers');
        }

        function clearClassroomsFile() {
            document.getElementById('classrooms-file').value = '';
            handleFileSelect(document.getElementById('classrooms-file'), 'classrooms');
        }

        // SweetAlert confirmation for import
        function confirmImport(type) {
            const formId = type === 'teachers' ? 'import-teachers-form' : 'import-classrooms-form';
            const form = document.getElementById(formId);
            const fileInput = type === 'teachers' ? document.getElementById('teachers-file') : document.getElementById(
                'classrooms-file');
            const title = type === 'teachers' ? 'Import Data Guru' : 'Import Data Kelas';
            const color = type === 'teachers' ? '#4F46E5' : '#10B981';

            if (!fileInput.files.length) {
                showErrorAlert('Silakan pilih file terlebih dahulu!', 'File Belum Dipilih');
                return;
            }

            const fileName = fileInput.files[0].name;

            swalWithBootstrapButtons.fire({
                title: title,
                html: `Apakah Anda yakin ingin mengimport data dari file <strong>${fileName}</strong>?`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Ya, Import!',
                cancelButtonText: 'Batal',
                confirmButtonColor: color,
                reverseButtons: true,
                background: 'var(--swal-bg)',
                color: 'var(--swal-color)',
                showLoaderOnConfirm: true,
                preConfirm: () => {
                    return new Promise((resolve) => {
                        form.submit();
                        resolve();
                    });
                }
            });
        }

        // Show success message if session exists
        document.addEventListener('DOMContentLoaded', function() {
            @if (session('import_success'))
                showSuccessAlert('{{ session('import_success') }}', 'Import Berhasil!');
            @endif

            @if (session('import_error'))
                showErrorAlert('{{ session('import_error') }}', 'Import Gagal!');
            @endif

            @if (session('import_warning'))
                showWarningAlert('{{ session('import_warning') }}', 'Peringatan Import');
            @endif
        });

        // Drag and drop functionality
        ['teachers', 'classrooms'].forEach(type => {
            const dropZone = document.getElementById(`${type}-drop-zone`);
            const fileInput = document.getElementById(`${type}-file`);

            dropZone.addEventListener('dragover', (e) => {
                e.preventDefault();
                dropZone.classList.add('border-primary-400', 'dark:border-primary-500', 'bg-primary-50',
                    'dark:bg-primary-900/20');
            });

            dropZone.addEventListener('dragleave', (e) => {
                e.preventDefault();
                dropZone.classList.remove('border-primary-400', 'dark:border-primary-500', 'bg-primary-50',
                    'dark:bg-primary-900/20');
            });

            dropZone.addEventListener('drop', (e) => {
                e.preventDefault();
                dropZone.classList.remove('border-primary-400', 'dark:border-primary-500', 'bg-primary-50',
                    'dark:bg-primary-900/20');

                if (e.dataTransfer.files.length) {
                    fileInput.files = e.dataTransfer.files;
                    handleFileSelect(fileInput, type);
                }
            });
        });
    </script>
@endsection
