<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Kuesioner;
use Illuminate\Support\Facades\Auth;

class KuesionerController extends Controller
{
    // daftar pertanyaan kuesioner 
    public function index(Request $request)
    {

        $user = Auth::user();
        $query = Kuesioner::query();

        // Jika bukan super admin, paksa filter hanya menampilkan divisi dia sendiri
        if ($user->role !== 'super_admin') {
            $query->where('kategori', $user->divisi);
        }

        // filter kategori berlaku untuk super admin saja
        if ($request->filled('kategori')) {
            $query->where('kategori', $request->input('kategori'));
        }

        // filter target_user berlaku untuk semua role
        if ($request->filled('target_user')) {
            $query->where('target_user', $request->input('target_user'));
        }

        // ambil data
        $kuesioners = $query->get();

        if ($user->role !== 'super_admin') {

            // jika bukan super admin, hanya tampilkan divisinya sendiri
            $categories = [$user->divisi]; 

        } else {
            
            // ambil semua kategori unik untuk super admin
            $categories = Kuesioner::distinct()->pluck('kategori');

        }

        // ambil semua target_user unik
        $targets = Kuesioner::distinct()->pluck('target_user');

        return view('admin.kuesioner.index', [
            'kuesioners' => $kuesioners,
            'categories' => $categories,
            'targets' => $targets
        ]);
    }

    // menampilkan form tambah pertanyaan
    public function create()
    {
        $user = Auth::user();
    
        // jika super admin, ambil semua kategori 
        // jika bukan, hanya divisinya sendiri
        $existingKategori = ($user->role === 'super_admin')
        ? Kuesioner::distinct()->pluck('kategori')
        : collect([$user->divisi]);

        return view('admin.kuesioner.create', [
            'existingKategori' => $existingKategori
        ]);
    }

    // simpan pertanyaan baru
    public function store(Request $request)
    {

        $user = Auth::user();

        // validasi inputan
        $rules = [
            'pertanyaan' => 'required|string|min:5',
            'target_user' => 'required|in:mahasiswa,dosen,alumni,calon_mahasiswa'
        ];

        // validasi kategori hanya untuk super admin
        if ($user->role === 'super_admin') {
            $rules['kategori'] = 'required|string|max:255';
        }

        // kostum pesan error
        $messages = [
            'required' => ':attribute wajib diisi.',
            'min' => ':attribute harus memiliki minimal :min karakter.',
            'max' => ':attribute tidak boleh lebih dari :max karakter.',
            'in' => ':attribute yang dipilih tidak valid.',
        ];
        
        // kostum nama atribut
        $customAttributes = [
            'pertanyaan' => 'Pertanyaan',
            'kategori' => 'Kategori',
            'target_user' => 'Target Responden',
        ];
        
        // jalankan validasi
        $request->validate($rules, $messages, $customAttributes);

        $kategoriFinal = ($user->role === 'super_admin') ? $request->kategori : $user->divisi;

        // simpan data pertanyaan
        Kuesioner::create([
            'pertanyaan' => $request->pertanyaan,
            'kategori' => $kategoriFinal,
            'target_user' => $request->target_user,
        ]);

        return redirect()->route('admin.kuesioner')->with('success', 'Pertanyaan berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    // form edit pertanyaan
    public function edit(Kuesioner $kuesioner)
    {

        $user = Auth::user();
        
        // jika bukan super admin dan kategori tidak sesuai divisi, tolak akses
        if ($user->role !== 'super_admin' && $kuesioner->kategori !== $user->divisi) {
            return abort(403, 'Anda tidak memiliki akses ke kategori ini.');
        }

        // ambil semua kategori unik
        $existingKategori = Kuesioner::distinct()->pluck('kategori');
        return view('admin.kuesioner.edit', [
            'kuesioner' => $kuesioner,
            'existingKategori' => $existingKategori
        ]);
    }

    // simpan perubahan pertanyaan
    public function update(Request $request, Kuesioner $kuesioner)
    {

        $user = Auth::user();

        // jika bukan super admin dan kategori tidak sesuai divisi, tolak akses
        if($user->role !== 'super_admin' && $kuesioner->kategori !== $user->divisi) {
            return abort(403, 'Akses ditolak.');
        }

        // validasi inputan
        $rules = [
            'pertanyaan' => 'required|string|min:5',
            'target_user' => 'required|in:mahasiswa,dosen,alumni,calon_mahasiswa'
        ];
        
        // validasi kategori hanya untuk super admin
        if ($user->role === 'super_admin') {
            $rules['kategori'] = 'required|string|max:255';
        }

        // kostum pesan error
        $messages = [
            'required' => ':attribute wajib diisi.',
            'min' => ':attribute harus memiliki minimal :min karakter.',
            'max' => ':attribute tidak boleh lebih dari :max karakter.',
            'in' => ':attribute yang dipilih tidak valid.',
        ];

        // kostum nama atribut
        $customAttributes = [
            'pertanyaan' => 'Pertanyaan',
            'kategori' => 'Kategori',
            'target_user' => 'Target Responden',
        ];

        // jalankan validasi
        $request->validate($rules, $messages, $customAttributes);

        // simpan perubahan data pertanyaan
        $kuesioner->pertanyaan = $request->pertanyaan;
        $kuesioner->target_user = $request->target_user;

        // update kategori hanya untuk super admin
        if ($user->role === 'super_admin') {
            $kuesioner->kategori = $request->kategori;
        }

        $kuesioner->save();

        return redirect()->route('admin.kuesioner')->with('success', 'Pertanyaan berhasil diperbarui.');
    }

    
    // hapus pertanyaan
    public function destroy(Kuesioner $kuesioner)
    {
        $user = Auth::user();

        // jika bukan super admin dan kategori tidak sesuai divisi, tolak akses
        if ($user->role !== 'super_admin' && $kuesioner->kategori !== $user->divisi) {
            return abort(403, 'Anda tidak berhak menghapus data ini.');
        }
        
        $kuesioner->delete();

        return redirect()->back()->with('success', 'Pertanyaan berhasil dihapus.');
    }
}
