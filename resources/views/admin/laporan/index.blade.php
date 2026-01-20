@extends('layouts.admin')
@section('title', 'Laporan')
@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <div class="mb-8 w-full">


        <div class="bg-white p-1.5 rounded-xl flex w-full gap-2 shadow-sm border border-gray-200/50 overflow-x-auto">

            @foreach($tabs as $key => $label)
            <a href="{{ request()->fullUrlWithQuery(['tab' => $key]) }}"
                class="flex-1 text-center px-4 py-3 sm:py-4 rounded-lg text-xs sm:text-sm font-medium transition-all duration-200 whitespace-nowrap focus:outline-none min-w-[100px]
                {{$activeTab == $key ? 'bg-blue-400 text-white shadow-md ring-1 ring-black/5'
                    : 'text-gray-500 hover:text-gray-700 hover:bg-gray-200/60' }}">
                {{ $label }}
            </a>
            @endforeach

        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white h-auto sm:h-56 p-4 sm:p-6 rounded-md shadow-sm flex flex-col justify-between border border-gray-200">
            <h1 class="text-xl lg:text-2xl font-bold p-3 uppercase tracking-wider">Indeks kepuasan</h1>
            <div class="text-right">
                <div class="flex items-baseline justify-end">
                    <span class="text-3xl font-bold text-gray-900">
                        {{ number_format($rataRataKepuasanKategori, 1) }}
                    </span>
                    <span class="ml-1 text-xl text-gray-400 font-medium">/ 4.0</span>
                </div>
                <div class="mt-2">
                    <span class="capitalize text-blue-600 font-semibold text-sm">
                        {{ $tabs[$activeTab] ?? 'Mahasiswa' }}
                    </span>
                </div>
            </div>
        </div>
        <div class="bg-white h-auto sm:h-56 p-4 sm:p-6 rounded-md shadow-sm flex flex-col justify-between border border-gray-200">
            <h1 class="text-xl lg:text-2xl font-bold p-3 uppercase tracking-wider">Total Responden</h1>
            <div class="text-right">
                <div class="flex items-baseline justify-end pr-6">
                    <span class="text-3xl font-bold text-gray-900">{{ $totalResponden }}</span>
                </div>
                <div class="mt-2">
                    <span class="text-gray-400 text-sm mr-1">Partisipan</span>
                    <span class="capitalize text-blue-600 font-semibold text-sm">
                        {{ $tabs[$activeTab] ?? 'Mahasiswa' }}
                    </span>
                </div>
            </div>
        </div>

        <div class="bg-white h-auto sm:h-56 p-4 sm:p-6 rounded-md shadow-sm flex flex-col justify-between border border-gray-200">
            <h1 class="text-2xl p-3 font-bold uppercase tracking-wider ">
                Tren <br> Bulan Ini
            </h1>

            <div class="text-right">
                @if($rataRataBulanIni > 0)
                <div class="flex items-baseline justify-end pr-3">
                    <span class="text-3xl font-bold text-gray-900">
                        {{ number_format($rataRataBulanIni, 2) }}
                    </span>
                    <span class="ml-2 text-xl text-gray-400 font-medium">/ 4.0</span>
                </div>

                <div class="mt-2 flex flex-col items-start">
                    <div class="flex items-center gap-1 px-3">
                        @if($statusTren == 'naik')
                        <div class="bg-green-100 text-green-600 p-1 rounded-full flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-4">
                                <path fill-rule="evenodd" d="M10 17a.75.75 0 0 1-.75-.75V5.612L5.29 9.77a.75.75 0 0 1-1.08-1.04l5.25-5.5a.75.75 0 0 1 1.08 0l5.25 5.5a.75.75 0 1 1-1.08 1.04l-3.96-4.158V16.25A.75.75 0 0 1 10 17Z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <span class="text-sm font-bold text-green-600">
                            +{{ fmod($persenPerubahan, 1) == 0 ? number_format($persenPerubahan, 0) : number_format($persenPerubahan, 1) }}%
                        </span>
                        @else
                        <div class="bg-red-100 text-red-600 p-1 rounded-full flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-4">
                                <path fill-rule="evenodd" d="M10 3a.75.75 0 0 1 .75.75v10.638l3.96-4.158a.75.75 0 1 1 1.08 1.04l-5.25 5.5a.75.75 0 0 1-1.08 0l-5.25-5.5a.75.75 0 1 1 1.08-1.04l3.96 4.158V3.75A.75.75 0 0 1 10 3Z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <span class="text-sm font-bold text-red-600">
                        -{{ fmod($persenPerubahan, 1) == 0 ? number_format($persenPerubahan, 0) : number_format($persenPerubahan, 1) }}%
                        </span>
                        @endif
                    </div>
                    <span class="text-xs text-gray-400 mt-1 px-3">vs bulan lalu</span>
                </div>
                @else
                <div class="flex items-baseline justify-end pr-3">
                    <span class="text-3xl font-bold text-gray-300">-</span>
                    <span class="ml-2 text-xl text-gray-300 font-medium">/ 4.0</span>
                </div>
                <div>
                    <span class="text-sm text-gray-400 italic">Belum ada survei</span>
                </div>
                @endif
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="p-6 border-b border-gray-100 bg-gray-50/50 flex flex-col xl:flex-row xl:items-center justify-between gap-6">
            <div>
                <h2 class="text-lg font-bold text-gray-800">Rincian Pertanyaan</h2>
                <div class="flex items-center gap-2 text-sm text-gray-500 mt-1">
                    <span class="px-2 py-0.5 rounded bg-blue-50 text-blue-700 text-xs font-semibold uppercase">{{ $tabs[$activeTab] ?? 'Mahasiswa' }}</span>
                    <span>&bull;</span>
                    <span>{{ $bulanDipilih ? DateTime::createFromFormat('!m', $bulanDipilih)->format('F') : 'Semua' }} {{ $tahunDipilih }}</span>
                </div>
            </div>

            <form action="{{ route('admin.laporan.index') }}" method="GET" class="flex flex-wrap items-center gap-3 w-full xl:w-auto">

                <input type="hidden" name="tab" value="{{ $activeTab }}">

                <div class="relative group w-full sm:w-auto">
                    <select name="bulan" onchange="this.form.submit()" class="appearance-none pl-3 pr-8 py-2 text-sm bg-white border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-transparent cursor-pointer hover:border-gray-400 transition-colors w-full sm:w-32">
                        @foreach(range(1, 12) as $m)
                        <option value="{{ $m }}" {{ $bulanDipilih == $m ? 'selected' : '' }}>
                            {{ DateTime::createFromFormat('!m', $m)->format('F') }}
                        </option>
                        @endforeach
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-500">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </div>
                </div>
                <div class="relative w-full sm:w-auto">
                    <select name="tahun" onchange="this.form.submit()" class="appearance-none pl-3 pr-8 py-2 text-sm bg-white border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent cursor-pointer hover:border-gray-400 transition-colors w-full sm:w-24">
                        @foreach(range(date('Y'), date('Y')-4) as $year)
                        <option value="{{ $year }}" {{ $tahunDipilih == $year ? 'selected' : '' }}>
                            {{ $year }}
                        </option>
                        @endforeach
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-500">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </div>
                </div>
                @if(Auth::user()->role == 'super_admin')
                <div class="relative w-full sm:w-auto">
                    <select name="kategori" id="kategori" onchange="this.form.submit()" class="appearance-none pl-3 pr-8 py-2 text-sm bg-white border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent cursor-pointer hover:border-gray-400 transition-colors capitalize w-full sm:w-auto sm:min-w-[150px]">
                        <option value="" {{ $filterKategori == '' ? 'selected' : '' }}>Semua Kategori</option>
                        @foreach($semuaKategori as $kategori)
                        <option value="{{ $kategori }}" {{ $filterKategori == $kategori ? 'selected' : '' }} class="capitalize">
                            {{ $kategori }}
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
                <a href="{{ route('admin.laporan.export', request()->all()) }}" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-md text-sm font-medium flex items-center justify-center gap-2 transition-colors shadow-sm w-full sm:w-auto">
                    Ekspor Excel
                </a>
            </form>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50 text-gray-600 text-xs uppercase tracking-wider border-b border-gray-200">
                        <th class="px-6 p-4 font-semibold w-10 sm:w-16 text-center">No</th>

                        <th class="px-3 py-3 sm:px-6 sm:p-4 font-semibold">Pertanyaan</th>

                        <th class="px-3 py-3 sm:px-6 sm:p-4 font-semibold w-32 sm:w-48">Kategori</th>

                        <th class="px-3 py-3 sm:px-6 sm:p-4 font-semibold text-center w-24 sm:w-32">Rata-rata</th>
                        <th class="px-3 py-3 sm:px-6 sm:p-4 font-semibold text-center w-24 sm:w-32">Responden</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-sm">
                    @forelse ($laporanTabel as $laporan)
                    <tr class="hover:bg-gray-50 transition-colors duration-150 group">
                        <td class="px-3 py-3 sm:px-6 sm:py-4 text-center font-medium text-gray-400 group-hover:text-blue-500">{{ $loop->iteration }}</td>
                        <td class="px-3 py-3 sm:px-6 sm:py-4">
                            <p class="font-medium text-gray-800 text-sm sm:text-base mb-1 min-w-[200px]">{{ $laporan['pertanyaan'] }}</p>
                        </td>

                        <td class="px-3 py-3 sm:px-6 sm:py-4">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded text-[10px] sm:text-xs font-medium bg-gray-100 text-gray-600 border border-gray-200">
                                {{ $laporan['kategori'] ?? '-' }}
                            </span>
                        </td>

                        <td class="px-3 py-3 sm:px-6 sm:py-4 text-center">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                            {{ $laporan['rata_rata'] >= 3 ? 'bg-green-100 text-green-800' : ($laporan['rata_rata'] >= 2 ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                {{ number_format($laporan['rata_rata'], 1) }}
                            </span>
                        </td>
                        <td class="px-3 py-3 sm:px-6 sm:py-4 text-center">
                            <div class="text-gray-900 font-semibold">{{ $laporan['jumlah_responden'] }}</div>
                            <div class="text-xs text-gray-400">Orang</div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-16 text-center">
                            <div class="flex flex-col items-center justify-center text-gray-400">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-10 h-10 mb-2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                                </svg>
                                <p class="text-base font-medium">Belum ada data laporan <span class="font-bold capitalize">{{ str_replace('-', ' ', $activeTab) }}</span></p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection