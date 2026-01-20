@extends('layouts.admin')
@section('title', 'Kuesioner')
@section('content')
<div class="bg-white p-4 lg:p-8 rounded-md m-1 shadow-sm border border-gray-200">

    <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between mb-6 gap-4">
        <div>
            <h1 class="text-xl lg:text-2xl font-bold text-gray-800">Daftar Kuesioner</h1>
            <p class="text-sm font-normal text-gray-500 mt-1">Kelola semua pertanyaan dan kategori survei yang aktif</p>
        </div>
        <div class="flex flex-col sm:flex-row gap-3 w-full lg:w-auto">
            <form action="{{ route('admin.kuesioner') }}" method="GET" class="flex items-center w-full sm:w-auto order-2 lg:order-1 gap-2">
                <div class="relative w-full sm:w-40">
                    <select name="target_user" onchange="this.form.submit()"
                        class="w-full pl-3 pr-8 py-2 text-sm bg-gray-50 border border-gray-300 rounded-md focus:ring-blue-500/50 focus:ring-2 focus:outline-none focus:border-blue-400 cursor-pointer appearance-none capitalize">
                        <option value="">Semua Target</option>
                        <option value="mahasiswa" {{ request('target_user') == 'mahasiswa' ? 'selected' : '' }}>Mahasiswa</option>
                        <option value="dosen" {{ request('target_user') == 'dosen' ? 'selected' : '' }}>Dosen</option>
                        <option value="alumni" {{ request('target_user') == 'alumni' ? 'selected' : '' }}>Alumni</option>
                        <option value="calon_mahasiswa" {{ request('target_user') == 'calon_mahasiswa' ? 'selected' : '' }}>Calon Mahasiswa Baru</option>
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-500">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </div>
                </div>
                @if(Auth::user()->role == 'super_admin')
                <div class="relative w-full sm:w-48">
                    <select name="kategori" onchange="this.form.submit()"
                        class="w-full pl-3 pr-8 py-2 text-sm bg-gray-50 border border-gray-300 rounded-md focus:ring-blue-500/50 focus:ring-2 focus:outline-none focus:border-blue-400 cursor-pointer appearance-none capitalize">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $cat)
                        <option value="{{ $cat }}" {{ request('kategori') == $cat ? 'selected' : '' }}>
                            {{ $cat }}
                        </option>
                        @endforeach
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-500">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </div>
                </div>
                @endif
            </form>
            <a href="{{ route('admin.kuesioner.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-md text-sm font-medium hover:bg-blue-700 flex items-center justify-center gap-2 transition-colors whitespace-nowrap order-1 lg:order-2">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5">
                    <path d="M10.75 4.75a.75.75 0 0 0-1.5 0v4.5h-4.5a.75.75 0 0 0 0 1.5h4.5v4.5a.75.75 0 0 0 1.5 0v-4.5h4.5a.75.75 0 0 0 0-1.5h-4.5v-4.5Z" />
                </svg>
                Tambah
            </a>
        </div>
    </div>
    <div class="space-y-4">
        @forelse ($kuesioners as $item)
        <div class="bg-white mt-2 p-4 lg:p-6 rounded-md border border-gray-200 shadow-sm hover:shadow-md transition-shadow">
            <div class="flex justify-between items-start">
                <h1 class="text-lg font-semibold text-gray-700">Kuesioner {{ $loop->iteration }}</h1>
                <div>
                    @if($item->target_user == 'mahasiswa')
                    <span class="text-xs font-bold px-2 py-1 rounded bg-indigo-100 text-indigo-700 border border-indigo-200">Mahasiswa</span>
                    @elseif($item->target_user == 'dosen')
                    <span class="text-xs font-bold px-2 py-1 rounded bg-emerald-100 text-emerald-700 border border-emerald-200">Dosen</span>
                    @elseif($item->target_user == 'alumni')
                    <span class="text-xs font-bold px-2 py-1 rounded bg-purple-100 text-purple-700 border border-purple-200">Alumni</span>
                    @else
                    <span class="text-xs font-bold px-2 py-1 rounded bg-orange-100 text-orange-700 border border-orange-200">Calon Mahasiswa Baru</span>
                    @endif
                </div>
            </div>


            <span class="text-xs font-medium px-2.5 py-0.5 rounded bg-blue-100 text-blue-800 capitalize">{{ $item->kategori ?? 'Tanpa Kategori' }}</span>

            <p class="text-gray-600 text-sm lg:text-base leading-relaxed mb-2 mt-4 p-2">{{ $item->pertanyaan }}</p>

            <div class="p-1 flex justify-end gap-2">
                <a href="{{ route('admin.kuesioner.edit', $item->id) }}" class="bg-yellow-500 p-2 rounded-md text-sm text-white hover:bg-yellow-600 flex items-center">
                    <span>Edit</span>
                </a>
                <form action="{{ route('admin.kuesioner.destroy', $item->id) }}" method="POST" class="inline form-delete">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-red-500 p-2 rounded-md text-sm text-white hover:bg-red-600 flex items-center">
                        <span>Hapus</span>
                    </button>
                </form>
            </div>
        </div>
        @empty
        <div class="text-center py-12 bg-gray-50 rounded-lg border-2 border-dashed border-gray-300">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="mx-auto h-12 w-12 text-gray-400">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
            </svg>
            <h3 class="mt-2 text-sm font-semibold text-gray-900">Belum ada pertanyaan</h3>
        </div>
        @endforelse
    </div>
</div>
@endsection
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const deleteForms = document.querySelectorAll('.form-delete');

        deleteForms.forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();

                Swal.fire({
                    title: 'Apakah Anda yakin?',
                    text: 'Data kuesioner ini akan di hapus permanen!',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#EF4444',
                    cancelButtonColor: '#6B7280',
                    confirmButtonText: 'Ya, hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });
    });
</script>