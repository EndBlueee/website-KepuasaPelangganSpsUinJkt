<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Responden;
use App\Models\Jawaban;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // setup waktu 
        $bulanIni = Carbon::now()->month;
        $tahunIni = Carbon::now()->year;
        $namaBulan = Carbon::now()->translatedFormat('F Y');

        // 
        $queryPribadi = DB::table('jawabans')
            ->join('kuesioners', 'jawabans.kuesioner_id', '=', 'kuesioners.id')
            ->whereMonth('jawabans.created_at', $bulanIni)
            ->whereYear('jawabans.created_at', $tahunIni);

        // jika bukan super admin, menampilkan data sesuai divisi user
        if ($user->role !== 'super_admin') {
            $queryPribadi->where('kuesioners.kategori', $user->divisi);
        }

        // hitung indeks kepuasan
        $indeksKepuasan = (clone $queryPribadi)->avg('jawabans.skor') ?? 0;

        // hitung total responden 
        $totalResponden = (clone $queryPribadi)
            ->distinct('jawabans.responden_id')
            ->count('jawabans.responden_id');

        // hitung rata-rata per kategori secara global
        $queryGlobal = DB::table('jawabans')
            ->join('kuesioners', 'jawabans.kuesioner_id', '=', 'kuesioners.id')
            ->whereMonth('jawabans.created_at', $bulanIni)
            ->whereYear('jawabans.created_at', $tahunIni);

        // ambil data rata-rata per kategori
        $results = (clone $queryGlobal)
            ->select(
                'kuesioners.kategori as nama_kategori',
                DB::raw('AVG(jawabans.skor) as rata_rata_skor')
            )
            ->groupBy('kuesioners.kategori')
            ->get();

        // proses data rata-rata kategori
        $rataRataKategori = $results->map(function ($item) {
            return [
                'nama' => ucfirst($item->nama_kategori),
                'skor' => (float)number_format($item->rata_rata_skor, 2),
            ];
        });

        // tentukan peringkat tertinggi dan terendah    
        $peringkatTertinggi = $rataRataKategori->sortByDesc('skor')->first();
        $peringkatTerendah = $rataRataKategori->sortBy('skor')->first();

        // siapkan data untuk chart
        $barLabels = $rataRataKategori->pluck('nama')->toArray();
        $barSeries = $rataRataKategori->pluck('skor')->toArray();

        // siapkan data pie chart
        $pieDataRaw = (clone $queryPribadi)
            ->select('jawabans.jawaban as jawaban', DB::raw('COUNT(*) as total'))
            ->groupBy('jawabans.jawaban')
            ->pluck('total', 'jawaban')
            ->toArray();

        // urutan jawaban untuk pie chart
        $urutanJawaban = ['Sangat Baik', 'Baik', 'Buruk', 'Sangat buruk'];
        $pieSeries = [];


        foreach ($urutanJawaban as $label) {
            $pieSeries[] = $pieDataRaw[$label] ?? 0;
        }

        // render view dengan data
        return view('admin.dashboard.index', [
            'namaBulan' => $namaBulan,
            'totalResponden' => $totalResponden,
            'indeksKepuasan' => $indeksKepuasan,
            'peringkatTertinggi' => $peringkatTertinggi,
            'peringkatTerendah' => $peringkatTerendah,

            'pieLabels' => $urutanJawaban,
            'pieSeries' => $pieSeries,

            'barLabels' => $barLabels,
            'barSeries' => $barSeries,
        ]);
    }
}
