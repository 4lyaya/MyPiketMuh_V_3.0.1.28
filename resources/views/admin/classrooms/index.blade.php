@extends('layouts.admin')

@section('title', 'Daftar Kelas')

@section('content')
    <div class="max-w-7xl mx-auto">

        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-gray-100">Daftar Kelas</h1>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Kelola data kelas yang tersedia</p>
            </div>
            <a href="{{ route('admin.classrooms.create') }}"
                class="inline-flex items-center gap-2 px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 dark:focus:ring-offset-gray-900 transition">
                <i class="fas fa-plus"></i>
                Tambah Kelas
            </a>
        </div>

        <!-- Desktop: Table Card -->
        <div
            class="hidden md:block bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700 text-sm">
                    <thead class="bg-gray-50 dark:bg-gray-900/50">
                        <tr>
                            <th
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                No</th>
                            <th
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                Nama Kelas</th>
                            <!-- Kolom baru -->
                            <th
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                Dibuat</th>
                            <th
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                Diperbarui</th>
                            <th
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-100 dark:divide-gray-700">
                        @forelse($classrooms as $classroom)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition">
                                <td class="px-6 py-4 whitespace-nowrap text-gray-900 dark:text-gray-100 font-medium">
                                    {{ ($classrooms->currentPage() - 1) * $classrooms->perPage() + $loop->iteration }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-gray-900 dark:text-gray-100 font-medium">
                                    {{ $classroom->name }}
                                </td>
                                <!-- Tanggal dibuat -->
                                <td class="px-6 py-4 whitespace-nowrap text-gray-600 dark:text-gray-400 text-xs"
                                    title="{{ $classroom->created_at->format('d-m-Y H:i') }}">
                                    {{ $classroom->created_at->diffForHumans() }}
                                </td>
                                <!-- Tanggal diperbarui -->
                                <td class="px-6 py-4 whitespace-nowrap text-gray-600 dark:text-gray-400 text-xs"
                                    title="{{ $classroom->updated_at->format('d-m-Y H:i') }}">
                                    {{ $classroom->updated_at->diffForHumans() }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-left gap-2">
                                        <a href="{{ route('admin.classrooms.show', $classroom) }}"
                                            class="inline-flex items-left gap-1 px-2.5 py-1.5 text-xs font-medium rounded-md bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300 hover:bg-blue-100 dark:hover:bg-blue-900/50">
                                            <i class="fas fa-eye"></i> Lihat
                                        </a>
                                        <a href="{{ route('admin.classrooms.edit', $classroom) }}"
                                            class="inline-flex items-left gap-1 px-2.5 py-1.5 text-xs font-medium rounded-md bg-amber-50 dark:bg-amber-900/30 text-amber-700 dark:text-amber-300 hover:bg-amber-100 dark:hover:bg-amber-900/50">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <form action="{{ route('admin.classrooms.destroy', $classroom) }}" method="POST"
                                            id="delete-form-desktop-{{ $classroom->id }}" class="inline">
                                            @csrf @method('DELETE')
                                            <button type="button"
                                                onclick="confirmDelete('{{ $classroom->name }}', 'delete-form-desktop-{{ $classroom->id }}')"
                                                class="inline-flex items-left gap-1 px-2.5 py-1.5 text-xs font-medium rounded-md bg-red-50 dark:bg-red-900/30 text-red-700 dark:text-red-300 hover:bg-red-100 dark:hover:bg-red-900/50">
                                                <i class="fas fa-trash"></i> Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-10 text-center text-gray-500 dark:text-gray-400">
                                    <i class="fas fa-school text-4xl mb-3 text-gray-300 dark:text-gray-600"></i>
                                    <p>Belum ada data kelas.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($classrooms->hasPages())
                <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-700">
                    {{ $classrooms->links('components.pagination') }}
                </div>
            @endif
        </div>

        <!-- Mobile: Card List -->
        <div class="md:hidden space-y-4">
            @forelse($classrooms as $classroom)
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-4">
                    <div class="flex items-center justify-between mb-2">
                        <p class="text-sm font-semibold text-gray-900 dark:text-gray-100">{{ $classroom->name }}</p>
                        <span
                            class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-200">
                            Kelas
                        </span>
                    </div>

                    <!-- Info tanggal mobile -->
                    <div class="text-xs text-gray-500 dark:text-gray-400 mb-3 space-y-1">
                        <p>Dibuat: <span
                                class="text-gray-700 dark:text-gray-300">{{ $classroom->created_at->format('d/m/Y H:i') }}</span>
                        </p>
                        <p>Diperbarui: <span
                                class="text-gray-700 dark:text-gray-300">{{ $classroom->updated_at->format('d/m/Y H:i') }}</span>
                        </p>
                    </div>

                    <div class="flex items-center gap-2">
                        <a href="{{ route('admin.classrooms.show', $classroom) }}"
                            class="flex-1 inline-flex items-center justify-center gap-2 px-3 py-2 text-xs font-medium rounded-md bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300 hover:bg-blue-100 dark:hover:bg-blue-900/50">
                            <i class="fas fa-eye"></i> Lihat
                        </a>
                        <a href="{{ route('admin.classrooms.edit', $classroom) }}"
                            class="flex-1 inline-flex items-center justify-center gap-2 px-3 py-2 text-xs font-medium rounded-md bg-amber-50 dark:bg-amber-900/30 text-amber-700 dark:text-amber-300 hover:bg-amber-100 dark:hover:bg-amber-900/50">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <form action="{{ route('admin.classrooms.destroy', $classroom) }}" method="POST"
                            id="delete-form-mobile-{{ $classroom->id }}" class="flex-1">
                            @csrf @method('DELETE')
                            <button type="button"
                                onclick="confirmDelete('{{ $classroom->name }}', 'delete-form-mobile-{{ $classroom->id }}')"
                                class="w-full inline-flex items-center justify-center gap-2 px-3 py-2 text-xs font-medium rounded-md bg-red-50 dark:bg-red-900/30 text-red-700 dark:text-red-300 hover:bg-red-100 dark:hover:bg-red-900/50">
                                <i class="fas fa-trash"></i> Hapus
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div
                    class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-8 text-center text-gray-500 dark:text-gray-400">
                    <i class="fas fa-school text-4xl mb-3 text-gray-300 dark:text-gray-600"></i>
                    <p>Belum ada data kelas.</p>
                </div>
            @endforelse

            @if ($classrooms->hasPages())
                <div class="mt-6">
                    {{ $classrooms->links('components.pagination') }}
                </div>
            @endif
        </div>
    </div>
@endsection
