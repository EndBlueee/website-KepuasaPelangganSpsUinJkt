@extends('layouts.survey')

@section('layout-style', 'full-bleed')
@section('title', 'Pasca Feedback')

@section('content')

<!-- Bagian Welcome -->
<div x-data="{ view: '{{ $errors->any() || $tempData ? 'login' : 'welcome'}}',
formData: {
    nama: '{{ old('nama', $tempData['nama'] ?? '') }}',
    nim: '{{ old('nim', $tempData['nim'] ?? '') }}',
    program: '{{ old('program', $tempData['program'] ?? '') }}'
},

kategori: '{{ old('kategori_user', $tempData['kategori_user'] ?? '') }}',
oldKategori: '{{ old('kategori_user', $tempData['kategori_user'] ?? '') }}',

step: {{ $errors->has('program') || $errors->has('nama') || $errors->has('nim') || $tempData ? 2 : 1 }} }"

    x-init="$watch('kategori', (value) => {
    formData.nama = '';
    formData.nim = '';
    formData.program = '';
}) "
    class="flex justify-center items-center relative min-h-screen w-full overflow-x-hidden"
    :class="{ 'lg:justify-start bg-center': view === 'welcome', 
              'lg:justify-center bg-left': view === 'login' }">

    <div class="absolute top-0 left-0 w-full h-full pointer-events-none z-0 overflow-hidden">
        <div class="w-full h-full">
            <img src="{{ asset('images/poto.webp') }}" alt="" class="w-full h-full object-cover transition-all duration-300 scale-105" :class="{ 'blur-md': view === 'login' }">
        </div>
        <div class="absolute inset-0 bg-gradient-to-br from-black/20 via-black/50 to-black/20"></div>
    </div>

    <div x-show="view === 'welcome'" class="px-5 lg:px-8 w-full flex flex-col justify-end pb-20 md:justify-center md:pb-0 md:pt-52 h-screen z-10 relative" x-cloak>
        <div class="pt-6 ">
            <h1 class="text-5xl lg:text-7xl text-white font-bold leading-tight drop-shadow-lg tracking-tight">
                SPs Feedback
            </h1>
            <p class="text-gray-200 text-lg lg:text-xl font-light max-w-lg leading-relaxed drop-shadow-md">
                Berikan Penilaian untuk Meningkatkan Kualitas Layanan Akademik dan Fasilitas Sekolah Pascasarjana
            </p>
            <button @click="view = 'login'" class="bg-[#9A3324]  p-3 lg:p-4 mt-3 text-sm lg:text-base text-white rounded-md font-inter font-semibold hover:bg-rose-600 transition shadow-md">
                Beri Penilaian
            </button>
        </div>
    </div>

    <div x-show="view === 'login'" class="w-full h-full lg:h-auto max-w-md lg:w-auto px-4 py-10 z-30 flex items-center justify-center relative" x-cloak>
        <div class="p-6 lg:p-8 w-full lg:w-[28rem] gap-2">

            <!-- Judul Form --->
            <div class="flex flex-col justify-start items-start lg:items-center mb-3 lg:mb-5">
                <h1 class="text-3xl lg:text-4xl font-bold font-inter text-white">SPs Feedback</h1>
                <p class="font-inter text-sm lg:text-base font-light text-white">Masukkan informasi Anda terlebih dahulu</p>
            </div>

            <div x-show="view === 'login'" x-transition:enter="transition ease-out duration-500" x-transition:enter-start="opacity-0 translate-x-full" x-transition:enter-end="opacity-100 translate-x-0">

                <form action="{{ route('survey.store') }}" method="POST">
                    @csrf
                    <!--dropdown kategori user-->
                    <div x-show="step === 1"
                        x-transition:enter="transition ease-out duration-500"
                        x-transition:enter-start="opacity-0 translate-x-full"
                        x-transition:enter-end="opacity-100 translate-x-0">

                        <label for="kategori_user" class="block text-sm font-semibold text-white mb-2">Saya sebagai:</label>
                        <div class="relative">
                            <select id="kategori_user" name="kategori_user" x-model="kategori"
                                class="appearance-none block w-full pl-4 pr-10 py-3 text-base border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-lg bg-gray-50 cursor-pointer transition-colors hover:bg-gray-100 text-gray-800">
                                <option value="" disabled selected> Pilih Kategori </option>
                                <option value="mahasiswa">Mahasiswa</option>
                                <option value="dosen">Dosen</option>
                                <option value="alumni">Alumni</option>
                                <option value="calon_mahasiswa">Calon Mahasiswa Baru</option>
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-gray-500">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </div>
                        </div>

                        <!-- tombol kembali dan lanjut -->
                        <div class="flex justify-between gap-2 mt-5">
                            <button type="button"
                                @click="view = 'welcome'; kategori = ''"
                                class="w-full lg:w-52 bg-blue-500 text-white p-3 rounded-md text-sm lg:text-base font-inter hover:bg-blue-400 transition-colors font-semibold shadow-lg">
                                Kembali
                            </button>

                            <button type="button"
                                @click="if(kategori !== '') step = 2"
                                :class="{'opacity-50 cursor-not-allowed': kategori === ''}"
                                class="w-full lg:w-52 bg-blue-500 text-white p-3 rounded-md text-sm lg:text-base font-inter hover:bg-blue-400 transition-colors font-semibold shadow-lg">
                                Lanjut
                            </button>
                        </div>

                    </div>

                    <div x-show="step === 2"
                        x-transition:enter="transition ease-out duration-500"
                        x-transition:enter-start="opacity-0 translate-x-full"
                        x-transition:enter-end="opacity-100 translate-x-0"
                        class="space-y-4">

                        <!--form nama & nim mahasiswa-->
                        <template x-if="kategori === 'mahasiswa'">
                            <div class="space-y-3">
                                <div>
                                    <label class="block mx-auto mb-1 text-sm lg:text-base font-inter font-semibold text-white">Nama</label>
                                    <input type="text" name="nama" x-model="formData.nama" placeholder="Masukkan Nama"
                                        class="block bg-white w-full px-3 lg:px-5 py-2.5 text-sm lg:text-base font-inter border border-white/50 rounded-md focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-400/50 transition-colors">
                                    @error('nama') <p x-show="kategori === oldKategori" class="text-red-500 text-xs mt-1">{{($message)}}</p> @enderror
                                </div>

                                <div>
                                    <label class="block mx-auto mb-1 text-sm lg:text-base font-inter font-semibold text-white">NIM (Nomor Induk Mahasiswa)</label>
                                    <input type="text" name="nim" x-model="formData.nim" placeholder="Masukkan NIM"
                                        class="block bg-white w-full px-3 lg:px-5 py-2.5 text-sm lg:text-base font-inter border border-white/50 rounded-md focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-400/50 transition-colors">
                                    @error('nim') <p x-show="kategori === oldKategori" class="text-red-500 text-xs mt-1">{{($message)}}</p> @enderror
                                </div>

                                <div class="flex flex-col justify-center gap-2 pt-1">
                                    <label class="font-semibold text-sm lg:text-base font-inter text-white">Jenjang</label>
                                    <label class="bg-white flex items-center w-full px-3 lg:px-5 py-2.5 rounded-md cursor-pointer hover:bg-gray-100 transition-colors">
                                        <input type="radio" name="program" value="S2" x-model="formData.program" class="form-radio text-blue-600 focus:ring-blue-500 shrink-0">
                                        <span class="font-inter font-light text-sm lg:text-base text-gray-500 ml-2">Magister (S2)</span>
                                    </label>

                                    <label class="bg-white flex items-center w-full px-3 lg:px-5 py-2.5 rounded-md cursor-pointer hover:bg-gray-100 transition-colors">
                                        <input type="radio" name="program" value="S3" x-model="formData.program" class=" form-radio text-blue-600 focus:ring-blue-500 shrink-0">
                                        <span class="font-inter font-light text-sm lg:text-base text-gray-500 ml-2">Doktor (S3)</span>
                                </div>
                                @error('program') <p x-show="kategori === oldKategori" class="text-red-500 text-xs mt-1">{{($message)}}</p> @enderror
                            </div>
                    </div>
                    </template>

                    <!--form nama & jenjang dosen-->
                    <template x-if="kategori === 'dosen'">
                        <div class="space-y-3">
                            <div>
                                <label class="block mx-auto mb-1 text-sm lg:text-base font-inter font-semibold text-white">Nama</label>
                                <input type="text" name="nama" x-model="formData.nama" placeholder="Masukkan Nama"
                                    class="block bg-white w-full px-3 lg:px-5 py-2.5 text-sm lg:text-base font-inter border border-white/50 rounded-md focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-400/50 transition-colors">
                                @error('nama') <p x-show="kategori === oldKategori" class="text-red-500 text-xs mt-1">{{($message)}}</p> @enderror
                            </div>
                            <div class="flex flex-col justify-center gap-2 pt-1">
                                <label class="font-semibold text-sm lg:text-base font-inter text-white">Mata Kuliah Pengampu</label>
                                <label class="bg-white flex items-center w-full px-3 lg:px-5 py-2.5 rounded-md cursor-pointer hover:bg-gray-100 transition-colors">
                                    <input type="radio" name="program" value="Anggota" x-model="formData.program" class="form-radio text-blue-600 focus:ring-blue-500 shrink-0">
                                    <span class="font-inter font-light text-sm lg:text-base text-gray-500 ml-2">
                                        Anggota
                                    </span>
                                </label>
                                <label class="bg-white flex items-center w-full px-3 lg:px-5 py-2.5 rounded-md cursor-pointer hover:bg-gray-100 transition-colors">
                                    <input type="radio" name="program" value="GBPMK" x-model="formData.program" class="form-radio hover:bg-gray-100 transition-colors shrink-0">
                                    <span class="font-inter font-light text-sm lg:text-base text-gray-500 ml-2">
                                        Guru Besar Penanggung Jawab Mata Kuliah (GBPMK)
                                    </span>
                                </label>

                                @error('program') <p x-show="kategori === oldKategori" class="text-red-500 text-xs mt-1 ">{{($message)}}</p> @enderror
                            </div>
                        </div>

                    </template>

                    <!--form nama & jenjang alumni-->
                    <template x-if="kategori === 'alumni'">
                        <div class="space-y-3">
                            <div>
                                <label class="block mx-auto mb-1 text-sm lg:text-base font-inter font-semibold text-white">Nama</label>
                                <input type="text" name="nama" x-model="formData.nama" placeholder="Masukkan Nama"
                                    class="block bg-white w-full px-3 lg:px-5 py-2.5 text-sm lg:text-base font-inter border border-white/50 rounded-md focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-400/50 transition-colors">
                                @error('nama') <p x-show="kategori === oldKategori" class="text-red-500 text-xs mt-1">{{($message)}}</p> @enderror
                            </div>
                            <div class="flex flex-col justify-center gap-2 pt-1">
                                <label class="font-semibold text-sm lg:text-base font-inter text-white">Jenjang</label>
                                <label class="bg-white flex items-center w-full px-3 lg:px-5 py-2.5 rounded-md cursor-pointer hover:bg-gray-100 transition-colors">
                                    <input type="radio" name="program" value="S2" x-model="formData.program" class="form-radio hover:bg-gray-100 transition-colors shrink-0">
                                    <span class="font-inter font-light text-sm lg:text-base text-gray-500 ml-2">
                                        Magister (S2)
                                    </span>
                                </label>
                                <label class="bg-white flex items-center w-full px-3 lg:px-5 py-2.5 rounded-md cursor-pointer hover:bg-gray-100 transition-colors">
                                    <input type="radio" name="program" value="S3" x-model="formData.program" class="form-radio hover:bg-gray-100 transition-colors shrink-0">
                                    <span class="font-inter font-light text-sm lg:text-base text-gray-500 ml-2">
                                        Doktor (S3)
                                    </span>
                                </label>
                                @error('program') <p x-show="kategori === oldKategori" class="text-red-500 text-xs mt-1 ">{{($message)}}</p> @enderror
                            </div>
                        </div>
                    </template>

                    <!--form nama & jenjang calon mahasiswa-->
                    <template x-if="kategori === 'calon_mahasiswa'">
                        <div class="space-y-3">
                            <div>
                                <label class="block mx-auto mb-1 text-sm lg:text-base font-inter font-semibold text-white">Nama</label>
                                <input type="text" name="nama" x-model="formData.nama" placeholder="Masukkan Nama"
                                    class="block bg-white w-full px-3 lg:px-5 py-2.5 text-sm lg:text-base font-inter border border-white/50 rounded-md focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-400/50 transition-colors">
                                @error('nama') <p x-show="kategori === oldKategori" class="text-red-500 text-xs mt-1">{{($message)}}</p> @enderror
                            </div>
                            <div class="flex flex-col justify-center gap-2 pt-1">
                                <label class="font-semibold text-sm lg:text-base font-inter text-white">Jenjang yang akan diikuti</label>
                                <label class="bg-white flex items-center w-full px-3 lg:px-5 py-2.5 rounded-md cursor-pointer hover:bg-gray-100 transition-colors">
                                    <input type="radio" name="program" value="S2" x-model="formData.program" class="form-radio hover:bg-gray-100 transition-colors shrink-0">
                                    <span class="font-inter font-light text-sm lg:text-base text-gray-500 ml-2">
                                        Magister (S2)
                                    </span>
                                </label>
                                <label class="bg-white flex items-center w-full px-3 lg:px-5 py-2.5 rounded-md cursor-pointer hover:bg-gray-100 transition-colors">
                                    <input type="radio" name="program" value="S3" x-model="formData.program" class="form-radio hover:bg-gray-100 transition-colors shrink-0">
                                    <span class="font-inter font-light text-sm lg:text-base text-gray-500 ml-2">
                                        Doktor (S3)
                                    </span>
                                </label>

                                @error('program') <p x-show="kategori === oldKategori" class="text-red-500 text-xs mt-1 ">{{($message)}}</p> @enderror
                            </div>
                        </div>
                    </template>

                    <!-- tombol kembali dan mulai survei -->
                    <div class="flex justify-between mt-6 gap-3">
                        <button type="button" @click="step = 1" class="flex-1 bg-blue-500 text-white p-3 rounded-md text-sm lg:text-base font-inter hover:bg-blue-400 transition-colors font-semibold shadow-lg">
                            Kembali
                        </button>
                        <button type="submit" class="flex-1 bg-blue-500 text-white p-3 rounded-md text-sm lg:text-base font-inter hover:bg-blue-400 transition-colors font-semibold shadow-lg">
                            Mulai Survei
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>

@endsection