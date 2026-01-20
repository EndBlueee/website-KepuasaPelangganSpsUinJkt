<?php

namespace App\Http\Controllers;

use App\Models\Kuesioner;
use Illuminate\Http\Request;
use App\Models\Responden;
use App\Models\Jawaban;
use Illuminate\Support\Facades\DB;

class SurveyController extends Controller
{

    // fungsi Halaman pertama //
    public function index(Request $request)
    {
        $tempData = null;

        if (session('edit_mode')) { 
            $tempData = session('temp_responden');
        }

        return view('survey.welcome', [
            'tempData' => $tempData,
        ]);
    }

    /**
     *  fungsi kembali ke form
     *  menangani tombol kembali dari halaman kuesioner ke halaman awal
     */

    public function backToForm()
    {
        return redirect()->route('welcome')->with('edit_mode', true);
    }

    /**
     * Memproses data diri awal (nim, nama, prodi, kategori)
     */

    public function store(Request $request)
    {
        // validasi inputan data diri awal //
        $rules = [
            'kategori_user' => 'required|string|in:mahasiswa,dosen,alumni,calon_mahasiswa',
            'nama' => 'nullable|string|max:255',
            'program' => 'required|string',
        ];

        // validasi jika user adalah mahasiswa, nim wajib diisi //
        if ($request->kategori_user === 'mahasiswa') {
            $rules['nim'] = 'nullable|string|max:20';
        }

        // kostum pesan error bahasa indonesia //
        $message = [
            'kategori_user.required' => 'Kategori user wajib diisi.',
            'kategori_user.in' => 'Kategori user tidak valid.',
            'program.required' => 'Program studi wajib diisi.',
        ];

        // jalankan validasi //
        $validated = $request->validate($rules, $message);

        // simpan data diri ke session sementara //
        session([
            'temp_responden' => [
                'kategori_user' => $validated['kategori_user'],
                'nama' => $validated['nama'],
                'program' => $validated['program'],
                'nim' => $validated['nim'] ?? null,
            ]
        ]);

        // mengarahkan ke halaman kuesioner //
        return redirect()->route('survey.kuesioner');
    }


    // function hhalaman kuesioner //
    public function kuesioner(Request $request)
    {
        // jika session data diri tidak ada,kembali ke halaman awal form //
        if (!$request->session()->has('temp_responden')) {
            return redirect()->route('welcome')->withErrors('sesi anda telah berakhir, silakan login kembali.');
        }

        // ambil data diri dari session //
        $dataDiri = session('temp_responden');
        $targetUser = $dataDiri['kategori_user'];

        // ambil semua pertanyaan kuesioner sesuai target user //
        $allQuestions = Kuesioner::where('target_user', $targetUser)->get();

        // kelompokkan pertanyaan berdasarkan kategori //
        $groupedQuestions = $allQuestions->groupBy('kategori');

        return view('survey.kuesioner', [
            'groupedQuestions' => $groupedQuestions,
            'judulHalaman' => 'Kuesioner Kepuasan Pascasarjana' 
        ]);
    }

    // fungsi menyimpan jawaban kuesioner //
    public function storeQuesioner(Request $request)
    {
        // validasi inputan kuesioner //
        $validated = $request->validate([
            'masukan' => 'required|string|min:5',
            'ratings.*' => 'required|string',
            'ratings' => 'required|array',
        ], [
            'masukan.required' => 'Kritik dan saran wajib diisi.',
            'masukan.min' => 'Kritik dan saran minimal harus 5 karakter.',
            'ratings.required' => 'Mohon isi semua pertanyaan kuesioner',
            'ratings.*.required' => 'Mohon berikan rating untuk pertanyaan ini.',
        ]);

        // ambil data diri dari session //
        $dataDiri = session('temp_responden');

        // jika data diri tidak ada di session, kembalikan ke halaman awal //
        if (!$dataDiri) {
            return redirect()->route('welcome')->withErrors('Sesi habis.');
        }

        // simpan data responden dan jawaban dalam transaksi database //
        DB::transaction((function () use ($dataDiri, $validated) {

            // siapkan nilai default untuk nama dan nim //
            $namaFinal = empty($dataDiri['nama']) ? 'Anonim' : $dataDiri['nama'];
            $nimFinal = empty($dataDiri['nim']) ? '-' : $dataDiri['nim'];

            // simpan data responden //
            $responden = Responden::create([
                'kategori_user' => $dataDiri['kategori_user'],
                'nama' => $namaFinal,
                'program' => $dataDiri['program'],
                'nim' => $nimFinal,
                'masukan' => $validated['masukan'],
            ]);

            // simpan jawaban kuesioner teks ke angka //
            $skorMap = [
                'Sangat Baik'  => 4,
                'Baik'         => 3,
                'Buruk'        => 2,
                'Sangat buruk' => 1,
            ];

            // simpan jawaban per pertanyaan //
            foreach ($validated['ratings'] as $questionId => $jawabanText) {
                $nilaiSkor = $skorMap[$jawabanText] ?? 0;

                Jawaban::create([
                    'responden_id' => $responden->id,
                    'kuesioner_id' => $questionId,
                    'jawaban' => $jawabanText,
                    'skor' => $nilaiSkor,
                ]);
            }
        }));

        // ambil jawaban teks //
        $jawabanTeks = array_values($validated['ratings']);

        // map jawaban teks ke URL emoji //
        $emojiMap = [
            'Sangat Baik'  => 'https://cdn.jsdelivr.net/gh/twitter/twemoji@14.0.2/assets/svg/1f60d.svg',
            'Baik'         => 'https://cdn.jsdelivr.net/gh/twitter/twemoji@14.0.2/assets/svg/1f642.svg',
            'Buruk'        => 'https://cdn.jsdelivr.net/gh/twitter/twemoji@14.0.2/assets/svg/1f641.svg',
            'Sangat buruk' => 'https://cdn.jsdelivr.net/gh/twitter/twemoji@14.0.2/assets/svg/1f621.svg',
        ];

        $jawabanEmojis = [];
        foreach ($jawabanTeks as $teks) {
            if (isset($emojiMap[$teks])) {
                $jawabanEmojis[] = $emojiMap[$teks];
            }
        }

        // ambil 4 emoji unik secara acak //
        $jawabanEmojis = array_unique($jawabanEmojis);
        shuffle($jawabanEmojis);
        $jawabanEmojis = array_slice($jawabanEmojis, 0, 4);

        // hapus data diri sementara dari session //
        $request->session()->forget(['temp_responden']);

        // simpan emoji jawaban ke session untuk ditampilkan di halaman selesai //
        $request->session()->flash('jawabanEmojis', $jawabanEmojis);
        return redirect()->route('save');
    }

    // fungsi halaman selesai //
    public function save(Request $request)
    {
        // ambil emoji jawaban dari session //  
        $jawabanEmojis = $request->session()->get('jawabanEmojis', []);

        return view('survey.selesai', [
            'jawabanEmojis' => $jawabanEmojis,
        ]);
    }
}
