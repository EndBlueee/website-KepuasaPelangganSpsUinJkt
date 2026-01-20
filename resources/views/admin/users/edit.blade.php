@extends('layouts.admin')
@section('title', 'Edit Admin')
@section('content')

<div class="bg-white p-4 lg:p-8 rounded-lg m-1 shadow-sm border border-gray-200">

    <div class="mb-6">
        <h1 class="text-xl lg:text-2xl font-bold text-gray-800">Edit Admin</h1>
        <p class="text-sm font-light text-gray-500 mt-1">Perbarui informasi akun administrator.</p>
    </div>

    <form action="{{ route('admin.users.update', $user->id) }}" method="POST"
        x-data="{ selectedRole: '{{ old('role', $user->role) }}' }">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-6">

            <div class="md:col-span-2">
                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap</label>
                <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}"
                    class="w-full px-4 py-2.5 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors outline-none @error('name') border-red-500 ring-red-200 @enderror">
                @error('name')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Alamat Email</label>
                <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}"
                    class="w-full px-4 py-2.5 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors outline-none @error('email') border-red-500 ring-red-200 @enderror">
                @error('email')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="no_telp" class="block text-sm font-medium text-gray-700 mb-2">No.telp</label>
                <input type="text" name="no_telp" id="no_telp" value="{{ old('no_telp', $user->no_telp) }}"
                    class="w-full px-4 py-2.5 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors outline-none @error('email') border-red-500 ring-red-200 @enderror">
                @error('no_telp')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="role" class="block text-sm font-medium text-gray-700 mb-2">Level Akses</label>
                <select name="role" id="role" x-model="selectedRole"
                    class="w-full px-4 py-2.5 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none bg-white">
                    <option value="admin_kategori">Admin Kategori</option>
                    <option value="super_admin">Super Admin</option>
                </select>
                @error('role') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div x-show="selectedRole === 'admin_kategori'" x-transition class="w-full md:col-span-1">
                <label for="divisi" class="block text-sm font-medium text-gray-700 mb-2">Pilih divisi</label>
                <select name="divisi" id="divisi" class="w-full px-4 py-2.5 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none bg-white @error('divisi') border-red-500 ring-red-200 @enderror">
                    <option value="" disabled {{ is_null($user->divisi) ? 'selected' : '' }}>Pilih Divisi</option>
                    @forelse($divisiList as $divisi)
                    <option value="{{ $divisi }}" {{ (old('divisi', $user->divisi) == $divisi) ? 'selected' : '' }}>
                        {{ ucfirst($divisi) }}
                    </option>
                    @empty
                    <option value="" disabled>Belum ada kategori tersedia</option>
                    @endforelse
                </select>
                @if($divisiList->isEmpty())
                <p class="text-xs text-red-500 mt-1 font-medium">
                    Belum ada Kategori Kuesioner.
                </p>
                @else
                <p class="text-xs text-gray-500 mt-1">*Admin ini hanya bisa mengelola data pada divisi yang dipilih.</p>
                @endif

                @error('divisi') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="md:col-span-2 border-t border-gray-200">
                <p class="text-xs text-gray-500 mb-4 mt-4">*Kosongkan kolom di bawah ini jika Anda tidak ingin mengubah password akun ini.</p>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-6">
                    <div>
                        <label for="password" class="block text-xs font-medium text-gray-600 mb-1">Password Baru</label>
                        <input type="password" name="password" id="password" placeholder="Isi hanya jika ingin mengganti"
                            class="w-full px-4 py-2.5 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors outline-none bg-white">
                        @error('password')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="password_confirmation" class="block text-xs font-medium text-gray-600 mb-1">Konfirmasi Password Baru</label>
                        <input type="password" name="password_confirmation" id="password_confirmation" placeholder="Ulangi password baru"
                            class="w-full px-4 py-2.5 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors outline-none bg-white">
                    </div>
                </div>
            </div>
        </div>

        <div class="flex flex-col-reverse lg:flex-row lg:justify-end gap-3 mt-8 pt-6 border-t border-gray-100">
            <a href="{{ route('admin.users.index') }}" class="w-full lg:w-32 px-4 py-3 bg-gray-100 text-gray-700 font-medium rounded-md hover:bg-gray-200 transition-colors text-center text-sm">
                Batal
            </a>
            <button type="submit" class="w-full lg:w-auto px-6 py-3 bg-blue-600 text-white font-medium rounded-md hover:bg-blue-700 transition-colors shadow-sm flex justify-center items-center gap-2 text-sm">
                Simpan Perubahan
            </button>
        </div>

    </form>
</div>
@endsection