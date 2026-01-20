@extends('layouts.survey')

@section('title', $judulHalaman)

@section('content')
<div class="flex justify-center items-center min-h-screen p-4 bg-gray-50">
    <div class="w-full max-w-3xl px-0.5 sm:px-6 pt-22 lg:pt-32 pb-10">
        <div class="mb-8 text-left">
            <h1 class="font-inter text-3xl lg:text-5xl font-semibold text-gray-800 mb-3">{{ $judulHalaman }}</h1>
            <p class="font-inter font-light text-sm lg:text-lg mt-2 px-1 text-gray-600">Silakan isi survei berikut untuk memberikan masukan bagi perbaikan Sekolah Pascasarjana UIN Jakarta. Respons Anda sangat berharga bagi kami.</p>
        </div>
        @if($groupedQuestions->isEmpty())
        <div class="bg-yellow-50 border-l-4 border-yellow-400 p-6 rounded-md shadow-sm">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-yellow-400" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                    </svg>
                </div>
                <div class="ml-3">
                    <p class="text-sm text-yellow-700 font-inter">
                        Mohon maaf, saat ini <strong>belum ada pertanyaan kuesioner</strong> yang tersedia di dalam sistem.
                        <br>Silakan hubungi administrator atau kembali lagi nanti.
                    </p>
                    <div class="mt-4">
                        <a href="{{ route('survey.back') }}" class="text-sm font-bold text-blue-700 hover:text-blue-900 hover:underline flex items-center gap-1 transition-colors">
                            <span aria-hidden="true"></span>
                            Kembali ke Data Diri
                        </a>
                    </div>

                </div>
            </div>
        </div>
        @else
        <form action="{{ route('survey.submit') }}" method="POST">
            @csrf
            @foreach ($groupedQuestions as $kategoriNama => $questions)
            <!-- Pertanyaan 1 -->
            <div class="bg-white border border-gray-200 shadow-sm mb-6 p-3 rounded-xl">
                <div class="mb-4 border-b border-gray-100 pb-3">
                    <h2 class="text-lg lg:text-xl font-bold text-gray-800 capitalize flex items-center gap-2">
                        <span class="w-3 h-3 bg-blue-600 rounded-full"></span>
                        {{ $kategoriNama }}
                    </h2>
                </div>
                @forelse ($questions as $question)
                <div class="mb-6">
                    <div class="bg-white p-3 lg:p-6 rounded-lg border
                @error('ratings.'. $question->id)
                border-red-500
                @else
                border-gray-300
                @enderror"
                        x-data="{selectedRating: '{{ old('ratings.'. $question->id, '') }}',
                        ratings: [
                            {emoji: 'https://cdn.jsdelivr.net/gh/twitter/twemoji@14.0.2/assets/svg/1f621.svg', text: 'Sangat buruk' },
                            {emoji: 'https://cdn.jsdelivr.net/gh/twitter/twemoji@14.0.2/assets/svg/1f641.svg', text: 'Buruk' },
                            {emoji: 'https://cdn.jsdelivr.net/gh/twitter/twemoji@14.0.2/assets/svg/1f642.svg', text: 'Baik' },
                            {emoji: 'https://cdn.jsdelivr.net/gh/twitter/twemoji@14.0.2/assets/svg/1f60d.svg', text: 'Sangat Baik' },
                            ]
                        }">


                        <!-- bagian colom -->
                        <div class="relative bg-gray-100 rounded-xl p-4 lg:p-4 mb-2 lg:mb-4 z-20">


                            <div>
                                <p class="font-inter font-normal text-sm lg:text-base text-gray-800">{{ $question->pertanyaan }}</p>
                            </div>
                        </div>
                        <input type="hidden" name="ratings[{{ $question->id }}]" :value="selectedRating">
                        <div class="flex justify-center gap-12 sm:gap-22 items-center mt-4 mb-2 px-2">
                            <template x-for="rating in ratings" :key="rating.text">
                                <button type="button" @click="selectedRating = rating.text" class="text-4xl lg:text-5xl cursor-pointer transition-all duration-200"
                                    :class="{
                                    'scale-125': selectedRating === rating.text,
                                    'opacity-40 hover:opacity-100': selectedRating !== '' && selectedRating !== rating.text,
                                    'hover:scale-110': selectedRating === ''}">
                                    <img :src="rating.emoji" :alt="rating.text" class="w-10 h-10 lg:w-12 lg:h-12">
                                </button>
                            </template>
                        </div>
                        <div x-show="selectedRating !== ''" x-transition class="mt-4 text-center h-6">
                            <span x-text="selectedRating" class="text-blue-600 text-sm lg:text-base font-inter"></span>

                        </div>
                    </div>
                    @error('ratings.'. $question->id)
                    <p class="text-red-500 text-sm mt-2 ml-1">{{ ($message) }}</p>
                    @enderror
                </div>
                @empty
                <p>Belum ada pertanyaan untuk kategori ini.</p>
                @endforelse
            </div>
            @endforeach
            <!-- bagian kritik dan saran -->
            <div class="mt-7 border border-gray-200 p-3 md:p-5 rounded-xl bg-white">
                <div class="mb-2">
                    <label for="masukan" class="font-inter font-semibold text-gray-700 pl-1">Kritik dan Saran</label>
                </div>
                <textarea name="masukan" id="masukan" rows="6"
                    class="bg-gray-50 rounded-xl w-full p-3 border border-gray-300 focus:outline-none focus:border-blue-300 focus:ring-2 focus:ring-blue-400/50 @error('masukan') border-red-500 focus:border-red-500 focus:ring-red-400/50 @enderror" placeholder="Masukkan kritik dan saran Anda...  ">{{old('masukan')}}</textarea>
                @error('masukan')
                <p class="text-red-500 text-sm ml-1 mb-3">{{($message)}}</p>
                @enderror
            </div>

            <!-- tombol submit -->
            <div class="flex flex-col-reverse lg:flex-row justify-between items-center mt-8 gap-3 sm:gap-4">
                <a href="{{ route('survey.back') }}" class="w-full lg:w-auto text-center px-8 py-3 sm:py-4 rounded-xl border border-gray-300 text-gray-600 font-inter font-bold hover:bg-gray-100 hover:text-gray-800 transition-colors">
                    Kembali
                </a>

                <button type="submit" class="w-full lg:w-auto bg-blue-600 text-white font-inter font-bold py-3 sm:py-4 px-12 rounded-xl hover:bg-blue-700 shadow-lg hover:shadow-blue-500/30 transition-all transform active:scale-95">
                    Kirim
                </button>
            </div>
        </form>
        @endif

    </div>
</div>

@if ($errors->has('masukan'))
<script>
    document.addEventListener('DOMContentLoaded', (event) => {
        const errorField = document.getElementById('masukan');
        if (errorField) {
            errorField.scrollIntoView({
                block: 'center'
            });
        }
    });
</script>
@endif
@endsection