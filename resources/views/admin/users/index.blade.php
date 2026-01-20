@extends('layouts.admin')
@section('title', 'Manajemen User')
@section('content')
<div class="bg-white p-4 lg:p-8 rounded-lg m-1 shadow-sm border border-gray-200">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-6 gap-4">
        <div>
            <h1 class="text-xl lg:text-2xl font-bold text-gray-800">Manajemen Admin</h1>
            <p class="text-sm font-light text-gray-500 mt-1">Kelola akun administrator yang memiliki akses ke panel ini</p>
        </div>
        @if(Auth::user()->role == 'super_admin')
        <a href="{{ route('admin.users.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-medium flex items-center justify-center gap-2 transition-colors shadow-sm w-full sm:w-auto">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5">
                <path d="M10.75 4.75a.75.75 0 0 0-1.5 0v4.5h-4.5a.75.75 0 0 0 0 1.5h4.5v4.5a.75.75 0 0 0 1.5 0v-4.5h4.5a.75.75 0 0 0 0-1.5h-4.5v-4.5Z" />
            </svg>
            Tambah
        </a>
        @endif
    </div>
    <div class="w-full border border-gray-200 rounded-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full whitespace-nowrap text-left">
                <thead>
                    <tr class="bg-gray-50 text-xs font-bold text-gray-500 uppercase tracking-wider border-b border-gray-200">
                        <th class="px-4 py-3 sm:px-6 sm:py-4 w-16 text-center">No</th>
                        <th class="px-4 py-3 sm:px-6 sm:py-4 ">Nama</th>
                        <th class="px-4 py-3 sm:px-6 sm:py-4 ">Email</th>
                        <th class="px-4 py-3 sm:px-6 sm:py-4 ">Role</th>
                        <th class="px-4 py-3 sm:px-6 sm:py-4 ">Bergabung Sejak</th>
                        <th class="px-4 py-3 sm:px-6 sm:py-4 text-center w-32">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-100">
                    @forelse($users as $user)
                    <tr class="hover:bg-gray-50 transition-colors duration-150 group">
                        <td class="px-4 py-3 sm:px-6 sm:py-4 text-center text-sm text-gray-500 align-middle">{{ $loop->iteration }}</td>
                        <td class="px-4 py-3 sm:px-6 sm:py-4 align-middle">
                            <div class="flex flex-col">
                                <span class="text-sm font-medium text-gray-900">{{ $user->name }}</span>
                                @if(auth()->id() == $user->id)
                                <span class="text-[10px] text-green-600 font-medium mt-0.5">● Akun Anda</span>
                                @endif
                            </div>
                        </td>
                        <td class="px-4 py-3 sm:px-6 sm:py-4 text-sm text-gray-600 align-middle">{{ $user->email }}</td>
                        <td class="px-4 py-3 sm:px-6 sm:py-4 text-sm text-gray-600 align-middle">
                            @if($user->role == 'super_admin')
                            <span class="px-2.5 py-1 inline-flex text-xs leading-4 font-semibold rounded-full bg-red-100 text-red-700">
                                Super Admin
                            </span>
                            @else
                            <span class="px-2.5 py-1 inline-flex text-xs leading-4 font-semibold rounded-full bg-blue-100 text-blue-700">
                                Admin {{ ucfirst($user->divisi) }}
                            </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500 align-middle">{{ $user->created_at->format('d M Y') }}</td>
                        
                        <td class="px-6 py-4 text-right text-sm font-medium align-middle">
                            <div class="flex justify-end items-center gap-2">
                                @if(Auth::user()->role == 'super_admin' || Auth::id() == $user->id)
                                <a href="{{ route('admin.users.edit', $user->id) }}" class="bg-yellow-500 p-2 rounded-md text-xs text-white hover:bg-yellow-600 flex items-center">
                                    Edit
                                </a>
                                @endif

                                @if(Auth::user()->role == 'super_admin' && Auth::id() != $user->id)
                                <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" class="form-delete inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-500 p-2 rounded-md text-xs text-white hover:bg-red-600 flex items-center">
                                        
                                        <span>Hapus</span>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                        
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                            Tidak ada data admin.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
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
                    title: 'Hapus Admin?',
                    text: "Akun ini akan dihapus permanen dan tidak bisa login lagi!",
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
@endpush