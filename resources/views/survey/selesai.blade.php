@extends('layouts.survey')

@section('title', 'Pasca')

@section('content')

<div class="p-4 flex justify-center items-center min-h-screen w-full pt-[50px] md:pt-[100px] relative z-40">
    <div class="bg-white w-full max-w-md p-6 sm:p-8 rounded-2xl shadow-xl border border-gray-200 text-center relative overflow-hidden ">
        <div class="absolute top-0 left-0 w-full text-center "></div>

        <div class="flex flex-col items-center mb-5 mt-4">
            <div class="flex justify-center items-center bg-green-100 rounded-full w-24 h-24 sm:w-32 sm:h-32 animate-[bounce_2s_infinite] mb-6">
                @if(file_exists(public_path('images/check.webp')))
                <img src="{{ asset('images/check.webp') }} " alt="ico-check" class="w-10 h-10 sm:w-14 sm:h-14 ">
                @else
                <svg class="w-10 h-10 sm:w-14 sm:h-14 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7">sd</path>
                </svg>
                @endif
            </div>

            <h1 class="font-inter font-bold text-2xl sm:text-3xl text-gray-800 ">Terima Kasih!</h1>
            <p class="font-inter text-sm sm:text-base mb-5 text-gray-600">Feedback Anda telah kami terima</p>

            <div class="bg-gray-50 rounded-xl p-5 mb-5 w-full border border-gray-100">
                <div class="flex justify-center flex-wrap gap-4">
                    @forelse($jawabanEmojis as $emojiUrl)
                    <div class="bg-white p-1 rounded-full shadow-sm border border-gray-100">
                        <img src="{{ $emojiUrl }}" alt="emoji jawaban" class="w-8 h-8 sm:w-14 sm:h-14">
                    </div>
                    @empty
                    <p class="text-gray-400 text-sm">Gagal memuat ringkasan jawaban Anda</p>
                    @endforelse
                </div>
            </div>
            <p class="font-inter font-light text-sm sm:text-base text-gray-500 mt-1">Masukan Anda sangat berharga demi peningkatan mutu dan kualitas Sekolah Pascasarjana UIN Jakarta</p>
            <div class="mt-6 sm:mt-8">
                <a href="{{ route('welcome') }}" class="text-blue-600 font-semibold text-sm sm:text-base inline-block px-6 py-3 hover:bg-gray-100  rounded-lg">Kembali ke Beranda</a>
            </div>
        </div>
    </div>
</div>
</div>


@endsection