@extends('layouts.admin')
@section('title', 'Detail Responden')

@php
$emojiMap = [
'Sangat Baik' => 'https://cdn.jsdelivr.net/gh/twitter/twemoji@14.0.2/assets/svg/1f60d.svg',
'Baik' => 'https://cdn.jsdelivr.net/gh/twitter/twemoji@14.0.2/assets/svg/1f642.svg',
'Biasa saja' => 'https://cdn.jsdelivr.net/gh/twitter/twemoji@14.0.2/assets/svg/1f610.svg',
'Buruk' => 'https://cdn.jsdelivr.net/gh/twitter/twemoji@14.0.2/assets/svg/1f641.svg',
'Sangat buruk' => 'https://cdn.jsdelivr.net/gh/twitter/twemoji@14.0.2/assets/svg/1f621.svg',
];
@endphp

@section('content')
<div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden mb-6">
    <div class="p-6 lg:p-8">
        <div class="flex flex-col md:flex-row items-start gap-5">
            <a href="{{ route('admin.responden') }}" class="group flex items-center justify-center w-10 h-10 rounded-full bg-gray-100 text-gray-500 hover:bg-blue-400 hover:text-white transition-all duration-200 shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="w-5 h-5 ">
                    <path fill-rule="evenodd" d="M17 10a.75.75 0 0 1-.75.75H5.612l4.158 3.96a.75.75 0 1 1-1.04 1.08l-5.5-5.25a.75.75 0 0 1 0-1.08l5.5-5.25a.75.75 0 1 1 1.04 1.08L5.612 9.25H16.25A.75.75 0 0 1 17 10Z" clip-rule="evenodd" />
                </svg>
            </a>
            <div class="flex-1 w-full">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div>
                        <h1 class="text-xl sm:text-2xl font-bold text-gray-900 ">{{ $responden->nama }}</h1>
                        <span class="inline-flex items-center px-2.5 py-0.5 mt-2 rounded-md text-xs font-medium bg-blue-50 text-blue-700 border border-blue-100">
                        Responden {{ $responden->kategori_user == 'calon_mahasiswa' ? 'Calon Mahasiswa Baru' : ucwords(str_replace('_', ' ', $responden->kategori_user ?? 'Mahasiswa')) }}
                        </span>
                    </div>
                    <div class="text-left md:text-right mt-2 md:mt-0">
                        <p class="text-xs text-gray-400 uppercase tracking-wider font-semibold">Waktu pengisian</p>
                        <p class="text-sm font-medium text-gray-700 mt-1">
                            {{ $responden->created_at->translatedFormat('l, d F Y') }}
                        </p>
                        <p class="text-xs text-gray-500">{{ $responden->created_at->format('H:i') }} WIB</p>
                    </div>
                </div>
                <div class="grid grid-cols-2 sm:grid-cols-2 gap-x-4 gap-y-4 mt-6 p-4 bg-gray-50 rounded-lg border border-gray-100">
                    <div>
                        <p class="text-xs text-gray-500 uppercase font-semibold">
                            @if($responden->kategori_user == 'dosen')
                            Status
                            @else
                            NIM
                            @endif
                        </p>
                        <p class="text-base text-gray-900 mt-0.5">
                            @if($responden->kategori_user == 'dosen')
                            {{ $responden->program }}
                            @else
                            {{ $responden->nim }}
                            @endif
                        </p>
                    </div>
                    <div>
                        @if($responden->kategori_user != 'dosen')
                        <p class="text-xs text-gray-500 uppercase font-semibold">Program </p>
                        <p class="text-base font-medium text-gray-900 mt-0.5">{{ $responden->program }}</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        @if($responden->masukan)
        <div class="mt-8">
            <h3 class="text-sm font-bold text-gray-800 uppercase tracking-wide mb-3 flex items-center gap-2">Kritik & Saran</h3>
            <div class="relative pl-4 sm:pl-6 py-2">
                <div class="absolute left-0 top-0 w-1 bg-yellow-400 rounded-full"></div>
                <p class="text-gray-600 italic leading-relaxed">"{{ $responden->masukan }}"</p>
            </div>
        </div>
        @endif
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-6">
    @foreach($responden->jawabans->groupBy('kuesioner.kategori') as $kategoriNama => $jawabans)
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden flex flex-col h-full">
        <div class="px-4 py-3 sm:px-6 sm:py-4 border-b border-gray-100 bg-gray-50/50 flex justify-between items-center">
            <h2 class="text-base sm:text-lg font-bold text-gray-800 capitalize flex items-center gap-2">
                <span class="w-2 h-6 bg-blue-500 rounded-full">
                </span>
                Kategori: {{ $kategoriNama }}
            </h2>
            <span class="text-xs font-medium px-2.5 py-1 bg-white border border-gray-200 rounded-full text-gray-500 whitespace-nowrap shrink-0">
                {{ count($jawabans) }} Pertanyaan
            </span>

        </div>
        <div class="divide-y divide-gray-100">
            @foreach($jawabans as $jawaban)
            <div class="p-4 sm:p-5 hover:bg-gray-50 transition-colors duration-150">
                <p class="text-sm text-gray-600 font-medium mb-2 sm:mb-3 leading-relaxed">{{ $jawaban->kuesioner->pertanyaan }}</p>
                <div class="flex items-center gap-3">
                    @if(isset($emojiMap[$jawaban->jawaban]))
                    <div class="shrink-0 transition-transform hover:scale-110">
                        <img src="{{ $emojiMap[$jawaban->jawaban] }}" alt="{{ $jawaban->jawaban }}" class="w-8 h-8 drop-shadow-sm">
                    </div>
                    @endif
                    <div class="flex flex-col">
                        <span class="text-base font-bold {{ $jawaban->skor >= 3 ? 'text-green-600' : ($jawaban->skor >= 2 ? 'text-yellow-600' : 'text-red-600') }}">
                            {{ $jawaban->jawaban }}
                        </span>
                        <span class="text-[10px] text-gray-400 uppercase font-bold tracking-wider">
                            Skor: {{ $jawaban->skor }}
                        </span>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endforeach
</div>
@endsection