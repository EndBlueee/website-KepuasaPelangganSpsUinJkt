@extends('layouts.admin')
@section('title', 'Responden')
@section('content')
<div class="bg-white p-4 lg:p-8 rounded-lg m-1 shadow-sm border border-gray-200">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-6 gap-4">
        <div>
            <h1 class="text-xl lg:text-2xl font-bold text-gray-800">Daftar Responden</h1>
            <p class="text-sm font-light text-gray-500 mt-1">Daftar riwayat responden yang telah mengisi survei</p>
        </div>
        <div class="w-full sm:w-auto">
            <form action="{{ route('admin.responden') }}" method="GET" class="flex flex-col sm:flex-row gap-3">

                <input type="hidden" name="kategori" value="{{ $activeTab }}" id="">

                
                <div class="relative min-w-[160px] w-full sm:w-auto">
                    <select name="program" onchange="this.form.submit()"
                        class="block w-full pl-3 pr-8 py-2 text-sm bg-white border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500 cursor-pointer appearance-none">

                        <option value="">
                            {{ $activeTab == 'dosen' ? 'Status' : 'Program' }}
                        </option>

                        @if($activeTab == 'dosen')
                        <option value="Anggota" {{ request('program') == 'Anggota' ? 'selected' : '' }}>Anggota</option>
                        <option value="GBPMK" {{ request('program') == 'GBPMK' ? 'selected' : '' }}>GBPMK</option>
                        @else
                        <option value="S2" {{ request('program') == 'S2' ? 'selected' : '' }}>Magister (S2)</option>
                        <option value="S3" {{ request('program') == 'S3' ? 'selected' : '' }}>Doktor (S3)</option>
                        @endif
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-500">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </div>
                </div>
                

                <div class="relative w-full sm:w-72">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <div class="relative w-full sm:w-72">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                        <input type="search" name="search" id="searchInput"
                            class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-md leading-5 bg-white placeholder-gray-500 focus:outline-none focus:placeholder-gray-400 focus:ring-1 focus:ring-blue-500 focus:border-blue-500 sm:text-sm transition duration-150 ease-in-out"
                            placeholder="Cari Nama atau NIM..." value="{{ request('search') }}" oninput="debounceSearch(this)">
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="bg-white shadow-sm mb-6 rounded-lg overflow-hidden p-1.5 border border-gray-50 overflow-x-auto">
        <nav class="-mb-px flex sm:justify-around w-full space-x-2" aria-label="Tabs">
            <a href="{{ route('admin.responden', ['kategori' => 'mahasiswa']) }}"
                class="flex-1 whitespace-nowrap py-3 px-3 sm:py-4 sm:px-4 font-medium text-xs sm:text-sm transition-colors duration-200 w-full text-center rounded-lg min-w-[100px]
                {{ $activeTab == 'mahasiswa' ? 'bg-blue-400 text-white shadow-md ring-1 ring-black/5' : 'text-gray-500 hover:text-gray-700 hover:bg-gray-200/60' }}">
                Mahasiswa
            </a>
            <a href="{{ route('admin.responden', ['kategori' => 'dosen']) }}"
                class="flex-1 whitespace-nowrap py-3 px-3 sm:py-4 sm:px-4 font-medium text-xs sm:text-sm transition-colors duration-200 w-full text-center rounded-lg 
                {{ $activeTab == 'dosen' ? 'bg-blue-400 text-white shadow-md ring-1 ring-black/5' : 'text-gray-500 hover:text-gray-700 hover:bg-gray-200/60' }}">
                Dosen
            </a>
            <a href="{{ route('admin.responden', ['kategori' => 'alumni']) }}"
                class="flex-1 whitespace-nowrap py-3 px-3 sm:py-4 sm:px-4 font-medium text-xs sm:text-sm transition-colors duration-200 w-full text-center rounded-lg
                {{ $activeTab == 'alumni' ? 'bg-blue-400 text-white shadow-md ring-1 ring-black/5' : 'text-gray-500 hover:text-gray-700 hover:bg-gray-200/60' }}">
                Alumni
            </a>
            <a href="{{ route('admin.responden', ['kategori' => 'calon_mahasiswa']) }}"
                class="flex-1 whitespace-nowrap py-3 px-3 sm:py-4 sm:px-4 font-medium text-xs sm:text-sm transition-colors duration-200 w-full text-center rounded-lg
                {{ $activeTab == 'calon_mahasiswa' ? 'bg-blue-400 text-white shadow-md ring-1 ring-black/5' : 'text-gray-500 hover:text-gray-700 hover:bg-gray-200/60' }}">
                Calon Mahasiswa Baru
            </a>
        </nav>
    </div>

    <div class="w-full border border-gray-200 rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">

            <table class="w-full whitespace-nowrap">
                <thead>
                    <tr class="bg-gray-50 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider border-b border-gray-200">

                        @if($activeTab == 'mahasiswa')
                        <th class="px-3 py-3 sm:px-6 sm:py-4">NIM</th>
                        @endif

                        <th class="px-3 py-3 sm:px-6 sm:py-4">Nama</th>

                        @if($activeTab == 'dosen')
                        <th class=px-3 py-3 sm:px-6 sm:py-4">Status Pengampu</th>
                        @else
                        <th class="px-3 py-3 sm:px-6 sm:py-4">Program</th>
                        @endif

                        <th class="px-3 py-3 sm:px-6 sm:py-4 w-1/3">Masukan</th>
                        <th class="px-3 py-3 sm:px-6 sm:py-4">Tanggal</th>
                        <th class="px-3 py-3 sm:px-6 sm:py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-100">
                    @forelse($respondens as $responden)
                    <tr class="hover:bg-gray-50 transition-colors duration-150">

                        @if($activeTab == 'mahasiswa')
                        <td class="px-3 py-3 sm:px-6 sm:py-4 text-sm text-gray-900 font-medium">{{ $responden->nim }}</td>
                        @endif

                        <td class="px-3 py-3 sm:px-6 sm:py-4 text-sm text-gray-700 capitalize">{{ $responden->nama }}</td>

                        <td class="px-3 py-3 sm:px-6 sm:py-4 text-sm text-gray-500">
                            @if($activeTab == 'dosen')
                            <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full {{ $responden->program == 'GBPMK' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                {{ $responden->program ?? 'N/A' }}
                            </span>
                            @else
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $responden->program == 'S2' ? 'bg-green-100 text-green-800' : 'bg-blue-100 text-blue-800' }}">
                                {{ $responden->program ?? 'N/A' }}
                            </span>
                            @endif
                        </td>
                        <td class="px-3 py-3 sm:px-6 sm:py-4 text-sm text-gray-500 truncate max-w-xs" title="{{ $responden->masukan }}">{{ Str::limit($responden->masukan, 40) ?: '_' }}</td>
                        <td class="px-3 py-3 sm:px-6 sm:py-4 text-sm text-gray-500">{{ $responden->created_at->format('d M, Y | H:i')}}</td>

                        <td class="px-3 py-3 sm:px-6 sm:py-4 text-right text-sm font-medium">
                            <div x-data="{ open: false }" @click.outside="open = false" class="relative inline-block text-left">
                                <button @click="open = !open" class="p-2 text-gray-400 hover:text-gray-600 rounded-full hover:bg-gray-100 transition-colors focus:outline-none">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" class="size-4">
                                        <path d="M8 2a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3ZM8 6.5a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3ZM9.5 12.5a1.5 1.5 0 1 0-3 0 1.5 1.5 0 0 0 3 0Z" />
                                    </svg>
                                </button>
                                <div x-show="open"
                                    x-transition:enter="transition ease-out duration-100"
                                    x-transition:enter-start="transform opacity-0 scale-95"
                                    x-transition:enter-end="transform opacity-100 scale-100"
                                    x-transition:leave="transition ease-in duration-75"
                                    x-transition:leave-start="transform opacity-100 scale-100"
                                    x-transition:leave-end="transform opacity-0 scale-95"
                                    class="absolute right-0 z-50 mt-2 w-40 origin-top-right rounded-md bg-white shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none" style="display: none;" x-cloak>
                                    <div class="py-1">

                                        <a href="{{ route('admin.responden.show', $responden->id) }}" class="group flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 hover:text-gray-900">Detail</a>
                                        @if(Auth::user()->role == 'super_admin')
                                        <form action="{{ route('admin.responden.destroy', $responden->id) }}" method="POST" class="form-delete">
                                            @csrf
                                            @method('DELETE')
                                            <button class="group flex w-full items-center px-4 py-2 text-sm text-red-600 hover:bg-red-100">delete</button>
                                        </form>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="p-8 text-center text-gray-500 bg-gray-50 italic">
                            Belum ada data {{ strtolower($judulKategori) }} ditemukan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-4 px-2">
        {{ $respondens->appends(request()->query())->links() }}
    </div>
</div>

@endsection
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
    #searchInput::-webkit-search-cancel-button {
        -webkit-appearance: none;
        appearance: none;
        display: none;
    }
</style>
<script>
    let searchTimer;

    function debounceSearch(inputElement) {
        clearTimeout(searchTimer);


        searchTimer = setTimeout(() => {

            inputElement.form.submit();
        }, 500);
    }
    document.addEventListener('DOMContentLoaded', function() {


        const searchInput = document.getElementById('searchInput');

        if (searchInput && searchInput.value.length > 0) {


            searchInput.focus();

            const queryLength = searchInput.value.length;
            searchInput.setSelectionRange(queryLength, queryLength);
        }
    });
</script>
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