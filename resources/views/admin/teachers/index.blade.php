@extends('layouts.admin')

@section('title', 'Daftar Guru')

@section('content')
    <div class="max-w-7xl mx-auto">

        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Daftar Guru</h1>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Kelola informasi seluruh guru</p>
            </div>
            <a href="{{ route('admin.teachers.create') }}"
                class="inline-flex items-center gap-2 px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 dark:focus:ring-offset-gray-900 transition">
                <i class="fas fa-plus"></i>
                Tambah Guru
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
                                Nama</th>
                            <th
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                Telepon</th>
                            <th
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                Status</th>
                            <th
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                Alamat</th>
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
                        @forelse($teachers as $teacher)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                                <td class="px-6 py-4 whitespace-nowrap text-gray-900 dark:text-white">
                                    {{ ($teachers->currentPage() - 1) * $teachers->perPage() + $loop->iteration }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-gray-900 dark:text-white font-medium">
                                    {{ $teacher->name }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-gray-600 dark:text-gray-400">
                                    {{ $teacher->phone ?? '-' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span
                                        class="px-2 py-1 text-xs rounded-md
                                            @if ($teacher->status === 'kepala sekolah') bg-purple-100 text-purple-700 dark:bg-purple-900/30 dark:text-purple-300
                                            @elseif($teacher->status === 'guru') bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-300
                                            @else bg-orange-100 text-orange-700 dark:bg-orange-900/30 dark:text-orange-300 @endif">
                                        {{ ucfirst($teacher->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-gray-600 dark:text-gray-400">
                                    {{ $teacher->alamat ?? '-' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-xs text-gray-600 dark:text-gray-400"
                                    title="{{ $teacher->created_at->format('d-m-Y H:i') }}">
                                    {{ $teacher->created_at->diffForHumans() }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-xs text-gray-600 dark:text-gray-400"
                                    title="{{ $teacher->updated_at->format('d-m-Y H:i') }}">
                                    {{ $teacher->updated_at->diffForHumans() }}
                                </td>

                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-left justify-left gap-2">
                                        <a href="{{ route('admin.teachers.show', $teacher) }}"
                                            class="inline-flex items-left gap-1 px-2.5 py-1.5 text-xs font-medium rounded-md bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400 hover:bg-blue-100 dark:hover:bg-blue-800">
                                            <i class="fas fa-eye"></i> Lihat
                                        </a>
                                        <a href="{{ route('admin.teachers.edit', $teacher) }}"
                                            class="inline-flex items-left gap-1 px-2.5 py-1.5 text-xs font-medium rounded-md bg-amber-50 dark:bg-amber-900/30 text-amber-700 dark:text-amber-400 hover:bg-amber-100 dark:hover:bg-amber-800">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <form action="{{ route('admin.teachers.destroy', $teacher) }}" method="POST"
                                            id="delete-form-desktop-{{ $teacher->id }}" class="inline">
                                            @csrf @method('DELETE')
                                            <button type="button"
                                                onclick="confirmDelete('{{ $teacher->name }}', 'delete-form-desktop-{{ $teacher->id }}')"
                                                class="inline-flex items-left gap-1 px-2.5 py-1.5 text-xs font-medium rounded-md bg-red-50 dark:bg-red-900/30 text-red-700 dark:text-red-400 hover:bg-red-100 dark:hover:bg-red-800">
                                                <i class="fas fa-trash"></i> Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-10 text-center text-gray-500 dark:text-gray-400">
                                    <i class="fas fa-user-slash text-4xl mb-3 text-gray-300 dark:text-gray-600"></i>
                                    <p>Belum ada data guru.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($teachers->hasPages())
                <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-700">
                    {{ $teachers->links('components.pagination') }}
                </div>
            @endif
        </div>

        <!-- Mobile: Card List -->
        <div class="md:hidden space-y-4">
            @forelse($teachers as $teacher)
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-4">

                    <!-- Header + Info -->
                    <div class="flex items-start justify-between mb-4">
                        <div class="space-y-1">
                            <p class="text-base font-semibold text-gray-900 dark:text-white">
                                {{ $teacher->name }}
                            </p>

                            <p class="text-sm text-gray-600 dark:text-gray-400">
                                {{ $teacher->phone ?? '-' }}
                            </p>

                            <!-- Status -->
                            <p class="text-xs text-gray-700 dark:text-gray-300 mt-1">
                                Status:
                                <span class="font-semibold">
                                    {{ ucfirst($teacher->status) }}
                                </span>
                            </p>

                            <!-- Alamat -->
                            <p class="text-xs text-gray-700 dark:text-gray-300">
                                Alamat:
                                <span class="font-semibold">
                                    {{ $teacher->address ?? '-' }}
                                </span>
                            </p>

                            <!-- Info tanggal mobile -->
                            <div class="pt-2 space-y-0.5 text-xs text-gray-500 dark:text-gray-400">
                                <p>Dibuat:
                                    <span class="text-gray-700 dark:text-gray-300">
                                        {{ $teacher->created_at?->format('d/m/Y H:i') }}
                                    </span>
                                </p>

                                <p>Diperbarui:
                                    <span class="text-gray-700 dark:text-gray-300">
                                        {{ $teacher->updated_at?->format('d/m/Y H:i') }}
                                    </span>
                                </p>

                                @if ($teacher->deleted_at)
                                    <p>Dihapus:
                                        <span class="text-red-600 dark:text-red-400">
                                            {{ $teacher->deleted_at->format('d/m/Y H:i') }}
                                        </span>
                                    </p>
                                @endif
                            </div>
                        </div>

                        <!-- Badge -->
                        <span
                            class="inline-flex items-center px-2 py-1 rounded text-[10px] font-medium
                            {{ $teacher->deleted_at
                                ? 'bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-400'
                                : 'bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-300' }}">
                            {{ $teacher->deleted_at ? 'Dihapus' : ucfirst($teacher->status) }}
                        </span>
                    </div>

                    <!-- Actions -->
                    @if (!$teacher->deleted_at)
                        <div class="grid grid-cols-3 gap-2">

                            <a href="{{ route('admin.teachers.show', $teacher) }}"
                                class="flex items-center justify-center gap-1.5 px-3 py-2 text-xs font-medium rounded-md 
                        bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400 
                        hover:bg-blue-100 dark:hover:bg-blue-800 transition">
                                <i class="fas fa-eye"></i> Lihat
                            </a>

                            <a href="{{ route('admin.teachers.edit', $teacher) }}"
                                class="flex items-center justify-center gap-1.5 px-3 py-2 text-xs font-medium rounded-md 
                        bg-amber-50 dark:bg-amber-900/30 text-amber-700 dark:text-amber-400 
                        hover:bg-amber-100 dark:hover:bg-amber-800 transition">
                                <i class="fas fa-edit"></i> Edit
                            </a>

                            <form action="{{ route('admin.teachers.destroy', $teacher) }}" method="POST"
                                id="delete-form-mobile-{{ $teacher->id }}">
                                @csrf
                                @method('DELETE')
                                <button type="button"
                                    onclick="confirmDelete('{{ $teacher->name }}', 'delete-form-mobile-{{ $teacher->id }}')"
                                    class="w-full flex items-center justify-center gap-1.5 px-3 py-2 text-xs font-medium rounded-md 
                            bg-red-50 dark:bg-red-900/30 text-red-700 dark:text-red-400 
                            hover:bg-red-100 dark:hover:bg-red-800 transition">
                                    <i class="fas fa-trash"></i> Hapus
                                </button>
                            </form>
                        </div>
                    @else
                        <div class="text-xs text-red-500 text-center mt-2">
                            Data ini telah dihapus.
                        </div>
                    @endif
                </div>
            @empty
                <div
                    class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-8 text-center text-gray-500 dark:text-gray-400">
                    <i class="fas fa-user-slash text-4xl mb-3 text-gray-300 dark:text-gray-600"></i>
                    <p>Belum ada data guru.</p>
                </div>
            @endforelse
            @if ($teachers->hasPages())
                <div class="mt-6">
                    {{ $teachers->links('components.pagination') }}
                </div>
            @endif
        </div>
    </div>
@endsection
