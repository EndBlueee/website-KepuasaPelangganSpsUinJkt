<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Responden;
use Illuminate\Support\Facades\Auth;

class RespondenController extends Controller
{
    
    // daftar responden
    public function index(Request $request)
    {

        // menentukan tab aktif berdasarkan kategori
        $activeTab = $request->input('kategori', 'mahasiswa');
        
        $query = Responden::query();

        // filter hanya berdasarkan kategori tab aktif
        $query->where('kategori_user', $activeTab);

        // filter pencarian
        if ($request->filled('search')) {
            $search = $request->input('search');

            // pencarian berdasarkan nama atau nim
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('nim', 'like', "%{$search}%");
            });
        }

        // filter berdasarkan program studi
        if ($request->filled('program')) {
            $query->where('program', $request->input('program'));
        }

        // ambil data dengan paginasi
        $respondens = $query->latest()->paginate(10)->withQueryString();

        // daftar judul kategori target user
        $listJudul = [
            'mahasiswa' => 'Mahasiswa',
            'dosen' => 'Dosen',
            'alumni' => 'Alumni',
            'calon_mahasiswa' => 'Maba',
        ];

        $juduKategori = $listJudul[$activeTab] ?? 'Mahasiswa';

        return view('admin.responden.index', [
            'respondens' => $respondens,
            'activeTab' => $activeTab,
            'judulKategori' => $juduKategori,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    // form detail responden
    public function show(Responden $responden)
    {
        // muat relasi jawaban dan kuesioner
        $responden->load('jawabans.kuesioner');

        return view('admin.responden.show', [
            'responden' => $responden
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    // hapus data responden
    public function destroy(Responden $responden)
    {
        $user = Auth::user();

        // jika bukan super admin, tidak boleh menghapus data responden
        if ($user->role !== 'super_admin') {
            return redirect()->back()
            ->with('error', 'Anda tidak memiliki izin untuk menghapus data responden.');
        }
        
        $responden->delete();

        // redirect kembali ke halaman responden dengan tab kategori yang sesuai
        return redirect()->route('admin.responden', ['kategori' => $responden->kategori_user])
        ->with('success', 'Data responden berhasil dihapus.');
    }
}
