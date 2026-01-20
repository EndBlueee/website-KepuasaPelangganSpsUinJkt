@extends('layouts.admin')
@section('title', 'Edit Kuesioner')
@section('content')
<div class="bg-white p-4 lg:p-8 rounded-lg m-1 shadow-sm border border-gray-200">
    <div class="mb-6">
        <h1 class="text-xl lg:text-2xl font-bold text-gray-800">Edit Pertanyaan</h1>
        <p class="text-sm font-light text-gray-500 mt-1">Perbarui detail pertanyaan dan kategori survei ini</p>
    </div>
    <form action="{{ route('admin.kuesioner.update', $kuesioner->id) }}" method="POST" x-data="{ tipeInput: 'pilih' }">
        @csrf
        @method('PUT')
        <div class="grid grid-cols-1 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Kategori</label>
                @if(Auth::user()->role == 'super_admin')
                <div class="flex flex-col md:flex-row gap-3">
                    <div class="relative w-full" x-show="tipeInput === 'pilih'">
                        <select name="kategori_pilih" @change="$refs.inputKategori.value = $el.value"
                            class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 outline-none bg-white appearance-none">
                            <option value="" disabled>-- Pilih Kategori --</option>
                            @foreach($existingKategori as $kategori)
                            <option value="{{ $kategori }}" {{ old('kategori', $kuesioner->kategori) == $kategori ? 'selected' : '' }}>
                                {{ ucfirst($kategori) }}
                            </option>
                            @endforeach
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-gray-500">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </div>
                    </div>
                    <button type="button"
                        @click="tipeInput = (tipeInput === 'pilih' ? 'baru' : 'pilih')"
                        class="whitespace-nowrap px-4 py-2 bg-gray-100 text-blue-600 rounded-md hover:bg-gray-200 text-sm font-medium">
                        <span x-text="tipeInput === 'pilih' ? '+ Ubah Nama Kategori' : 'Kembali Pilih'"></span>
                    </button>
                </div>
                <input type="text" name="kategori" x-ref="inputKategori" x-show="tipeInput === 'baru'" value="{{ old('kategori', $kuesioner->kategori) }}" placeholder="Masukkan nama kategori baru..."
                    class="w-full mt-2 px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 outline-none transition-all"
                    :class="tipeInput === 'baru' ? 'block' : 'hidden'">

                <p class="text-xs text-gray-500 mt-1" x-show="tipeInput === 'baru'">*Ketik nama kategori baru di atas jika ingin mengubah.</p>
                @else
                <div class="relative">
                    <input type="text"
                        value="{{ $kuesioner->kategori }}"
                        readonly
                        class="w-full px-4 py-2 bg-gray-100 border border-gray-300 rounded-md text-gray-500 cursor-not-allowed outline-none">
                </div>
                <p class="text-xs text-blue-600 mt-1">*Anda tidak memiliki akses untuk mengubah kategori ini.</p>

                @endif

                @error('kategori')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="target_user" class="block text-sm font-medium text-gray-700 mb-2">Target Responden</label>
                <div class="relative">
                    <select name="target_user" id="target_user"
                        class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 outline-none bg-white appearance-none">
                        <option value="" disabled>-- Pilih Target --</option>
                        
                        <option value="mahasiswa" {{ old('target_user', $kuesioner->target_user) == 'mahasiswa' ? 'selected' : '' }}>Mahasiswa</option>
                        <option value="dosen" {{ old('target_user', $kuesioner->target_user) == 'dosen' ? 'selected' : '' }}>Dosen</option>
                        <option value="alumni" {{ old('target_user', $kuesioner->target_user) == 'alumni' ? 'selected' : '' }}>Alumni</option>
                        <option value="calon_mahasiswa" {{ old('target_user', $kuesioner->target_user) == 'calon_mahasiswa' ? 'selected' : '' }}>Calon Mahasiswa</option>
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-gray-500">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </div>
                </div>

                @error('target_user')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="pertanyaan" class="block text-sm font-medium text-gray-700 mb-2">Pertanyaan</label>
                <textarea name="pertanyaan" id="pertanyaan" rows="4" placeholder="Tulis pertanyaan survei di sini..."
                    class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 outline-none @error('pertanyaan') border-red-500 ring-red-200 @enderror">{{ old('pertanyaan', $kuesioner->pertanyaan) }}</textarea>
                @error('pertanyaan')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>
        <div class="flex flex-col-reverse lg:flex-row lg:justify-end gap-3 mt-8">
            <a href="{{ route('admin.kuesioner') }}" class="w-full lg:w-32 px-4 py-2.5 bg-gray-100 text-gray-700 font-medium rounded-md hover:bg-gray-200 transition-colors text-center">
                Batal
            </a>
            <button type="submit" class="w-full lg:w-auto px-6 py-2.5 bg-blue-600 text-white font-medium rounded-md hover:bg-blue-700 transition-colors shadow-sm flex justify-center items-center gap-2">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection