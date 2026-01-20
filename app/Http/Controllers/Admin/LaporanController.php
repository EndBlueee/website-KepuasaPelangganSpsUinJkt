<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Jawaban;
use App\Models\Kuesioner;
use App\Models\Responden;
use Illuminate\Support\Facades\DB;
use App\Exports\LaporanTabelExport;
use Maatwebsite\Excel\Facades\Excel;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Composer\Pcre\Preg;

class LaporanController extends Controller
{
    // fungsi menampilkan halaman laporan
    public function index(Request $request)
    {

        $user = Auth::user();

        // menentukan tab aktif berdasarkan kategori
        $activeTab = $request->input('tab', 'mahasiswa');
        $targetUserDb = str_replace('-', ' ', $activeTab);

        // jika super admin, bisa filter berdasarkan kategori
        if ($user->role === 'super_admin') {
            $filterKategori = $request->input('kategori');
        } else {

            // jika bukan super admin, filter berdasarkan divisi user
            $filterKategori = $user->divisi;
        }

        //setup waktu bulan dan tahun sekarang
        $bulanDipilih = $request->input('bulan') ?: Carbon::now()->month;
        $tahunDipilih = $request->input('tahun') ?: Carbon::now()->year;


        $tanggalKini = Carbon::createFromDate($tahunDipilih, $bulanDipilih, 1);
        $tanggalLalu = $tanggalKini->copy()->subMonth();

        // query jawaban untuk bulan ini dan bulan lalu
        $queryJawaban = function ($bulan, $tahun) use ($targetUserDb, $filterKategori) {
            $q = DB::table('jawabans')
                ->join('kuesioners', 'jawabans.kuesioner_id', '=', 'kuesioners.id')
                ->join('respondens', 'jawabans.responden_id', '=', 'respondens.id')
                ->where('respondens.kategori_user', $targetUserDb)
                ->whereMonth('jawabans.created_at', $bulan)
                ->whereYear('jawabans.created_at', $tahun);

            if ($filterKategori) {
                $q->where('kuesioners.kategori', $filterKategori);
            }
            return $q;
        };

        // hitung rata-rata skor untuk bulan ini dan bulan lalu
        $avgIni = $queryJawaban($tanggalKini->month, $tanggalKini->year)->avg('jawabans.skor');
        $avgLalu = $queryJawaban($tanggalLalu->month, $tanggalLalu->year)->avg('jawabans.skor');

        // set nilai rata-rata, jika null set ke 0
        $rataRataBulanIni = $avgIni ? round($avgIni, 2) : 0;
        $rataRataBulanLalu = $avgLalu ? round($avgLalu, 2) : 0;

        // hitung selisih dan status tren
        $selisih = $rataRataBulanIni - $rataRataBulanLalu;
        $statusTren = $selisih >= 0 ? 'naik' : 'turun';

        // hitung persen perubahan
        $persenPerubahan = 0;
        if ($rataRataBulanLalu > 0) {
            
            $persenPerubahan = abs(($selisih / $rataRataBulanLalu) * 100);
        } else {
            
            $persenPerubahan = $rataRataBulanIni > 0 ? 100 : 0;
        }

        // hitung total responden bulan ini
        $totalResponden = Responden::whereMonth('created_at', $tanggalKini->month)
            ->whereYear('created_at', $tanggalKini->year)
            ->where('kategori_user', $targetUserDb)
            ->whereHas('jawabans.kuesioner', function ($q) use ($filterKategori) {
                if ($filterKategori) {
                    $q->where('kategori', $filterKategori);
                }
            })
            ->count();

        $quesionerQuery = Kuesioner::Query()->where('target_user', $targetUserDb);
        if ($filterKategori) {
            $quesionerQuery->where('kategori', $filterKategori);
        }

        $questions = $quesionerQuery->with(['jawabans' => function ($query) use ($tanggalKini, $targetUserDb, $filterKategori) {
            $query->whereMonth('created_at', $tanggalKini->month)
                ->whereYear('created_at', $tanggalKini->year)
                ->whereHas('responden', function ($q) use ($targetUserDb) {
                    $q->where('kategori_user', $targetUserDb);
                });
                if ($filterKategori) {
                    $query->whereHas('kuesioner', function ($q) use ($filterKategori) {
                        $q->where('kategori', $filterKategori);
                    });
                }
        }])->orderBy('id', 'asc')->get();

        $laporanTabel = [];
        $totalSemuaSkor = 0;
        $totalSemuaJawaban = 0;

        foreach ($questions as $question) {
            $rataRata = $question->jawabans->avg('skor') ?? 0;
            $jumlahResponden = $question->jawabans->count();

            $laporanTabel[] = [
                'pertanyaan' => $question->pertanyaan,
                'kategori' => $question->kategori,
                'rata_rata' => $rataRata,
                'jumlah_responden' => $jumlahResponden,
            ];

            if ($jumlahResponden > 0) {
                $totalSemuaSkor += $question->jawabans->sum('skor');
                $totalSemuaJawaban += $jumlahResponden;
            }
        }

        // hitung index kategori kepuasan berdasarkan tab aktif mahasiswa/dosen/alumni/maba
        $rataRataKepuasanKategori = ($totalSemuaJawaban > 0) ? ($totalSemuaSkor / $totalSemuaJawaban) : 0;

        $semuaKategori = ($user->role === 'super_admin')
            ? Kuesioner::distinct()->pluck('kategori')
            : [];

        $tabs = [
            'mahasiswa' => 'Mahasiswa',
            'dosen' => 'Dosen',
            'alumni' => 'Alumni',
            'calon_mahasiswa' => 'Calon Mahasiswa Baru',
        ];

        return view('admin.laporan.index', [

            'tabs' => $tabs,
            'activeTab' => $activeTab,
            'laporanTabel' => $laporanTabel,
            'rataRataKepuasanKategori' => $rataRataKepuasanKategori,
            'totalResponden' => $totalResponden,
            'rataRataBulanIni' => $rataRataBulanIni,
            'rataRataBulanLalu' => $rataRataBulanLalu,
            'statusTren' => $statusTren,
            'persenPerubahan' => $persenPerubahan,
            'semuaKategori' => $semuaKategori,
            'filterKategori' => $filterKategori,
            'bulanDipilih' => $tanggalKini->month,
            'tahunDipilih' => $tanggalKini->year,

        ]);
    }

    public function export(Request $request)
    {

        $user = Auth::user();
        $activeTab = $request->input('tab', 'mahasiswa');
        $targetUserDb = str_replace('-', ' ', $activeTab);

        if ($user->role === 'super_admin') {
            $filterKategori = $request->input('kategori');
        } else {
            $filterKategori = $user->divisi;
        }

        $bulanDipilih = $request->input('bulan') ?: Carbon::now()->month;
        $tahunDipilih = $request->input('tahun') ?: Carbon::now()->year;

        $quesionerQuery = Kuesioner::query()->where('target_user', $targetUserDb);
        if ($filterKategori) {
            $quesionerQuery->where('kategori', $filterKategori);
        }

        $questions = $quesionerQuery->with(['jawabans' => function ($query) use ($bulanDipilih, $tahunDipilih, $targetUserDb, $filterKategori) {
            $query->whereMonth('created_at', $bulanDipilih)
                ->whereYear('created_at', $tahunDipilih)
                ->whereHas('responden', function ($q) use ($targetUserDb) {
                    $q->where('kategori_user', $targetUserDb);
                });

                if ($filterKategori) {
                    $query->whereHas('kuesioner', function ($q) use ($filterKategori) {
                        $q->where('kategori', $filterKategori);
                    });
                }
        }])->orderBy('id', 'asc')->get();

        $laporanTabel = [];
        $nomorUrut = 1;
        foreach ($questions as $question) {
            $rataRata = $question->jawabans->avg('skor') ?? 0;
            $jumlahResponden = $question->jawabans->count();

            $laporanTabel[] = [
                'kode' => 'Q' . $nomorUrut,
                'pertanyaan' => $question->pertanyaan,
                'kategori' => $question->kategori,
                'rata_rata' => $rataRata,
                'jumlah_responden' => $jumlahResponden,
            ];
        $nomorUrut++;
        }


        $respondents = Responden::whereMonth('created_at', $bulanDipilih)
            ->whereYear('created_at', $tahunDipilih)
            ->where('kategori_user', $targetUserDb)
            ->whereHas('jawabans.kuesioner', function ($q) use ($filterKategori) {
                if ($filterKategori) {
                    $q->where('kategori', $filterKategori);
                }
            })
            ->with(['jawabans' => function ($query) use ($filterKategori) {
                if ($filterKategori) {
                    $query->whereHas('kuesioner', function ($q) use ($filterKategori) {
                        $q->where('kategori', $filterKategori);
                    });
                }
            }])
            ->get();

        $totalResponden = $respondents->count();

        $roleCheck = strtolower($targetUserDb);
        $customHeaders = match (true) {
            str_contains($roleCheck, 'mahasiswa') && !str_contains($roleCheck, 'calon') => ['NIM', 'program'],
            str_contains($roleCheck, 'dosen') => ['Mata Pengampu'],
            default => ['Program']
        };

        $matrixHeadings = array_merge(['No', 'Nama'], $customHeaders, ['Masukan']);

        $nomorUrut = 1;
        foreach ($questions as $q) {
            $matrixHeadings[] = 'Q' . $nomorUrut . ' (' . substr($q->kategori, 0, 3) . ')';
            $nomorUrut++;
        }
        $matrixHeadings[] = 'Rata-rata Responden';

        $matrixBody = [];
        $totalSkorKeseluruhan = 0;
        $totalJawabanKeseluruhan = 0;

        foreach ($respondents as $index => $responden) {
            $row = [$index + 1, $responden->nama];

            if (str_contains($roleCheck, 'mahasiswa') && !str_contains($roleCheck, 'calon')) {
                $row[] = $responden->nim;
                $row[] = $responden->program ?? '';
            } elseif (str_contains($roleCheck, 'dosen')) {
                $row[] = $responden->program ?? '';
            } else {
                $row[] = $responden->program ?? '-';
            }
            $row[] = $responden->masukan ?? '-';

            $totalSkorResponden = 0;
            $jumlahJawabanResponden = 0;

            $jawabanMap = $responden->jawabans->keyBy('kuesioner_id');

            // perhitungan skor per pertanyaan
            foreach ($questions as $q) {
                if (isset($jawabanMap[$q->id])) {
                    $skor = $jawabanMap[$q->id]->skor;
                    $row[] = $skor;

                    $totalSkorResponden += $skor;
                    $jumlahJawabanResponden++;
                } else {
                    $row[] = '';
                }
            }

            // hitung rata-rata per responden
            $rataRataResponden = ($jumlahJawabanResponden > 0)
                ? ($totalSkorResponden / $jumlahJawabanResponden)
                : 0;
            $row[] = number_format($rataRataResponden, 2);

            $matrixBody[] = $row;

            $totalSkorKeseluruhan += $totalSkorResponden;
            $totalJawabanKeseluruhan += $jumlahJawabanResponden;
        }

        $rataRataKeseluruhan = ($totalJawabanKeseluruhan > 0) ? ($totalSkorKeseluruhan / $totalJawabanKeseluruhan) : 0;

        $colCount = count($matrixHeadings);
        $totalRow = array_fill(0, $colCount, '');
        $totalRow[0] = 'TOTAL RATA-RATA';
        $totalRow[$colCount - 1] = number_format($rataRataKeseluruhan, 2);

        $matrixBody[] = $totalRow;

        $namaBulan = Carbon::createFromDate($tahunDipilih, $bulanDipilih, 1)->format('F_Y');
        $cleanTabName = preg_replace('/[^A-Za-z0-9\-]/', '_', $targetUserDb);
        $kategoriLabel = $filterKategori ? '_' . preg_replace('/[^A-Za-z0-9\-]/', '_', $filterKategori) : '_Semua';
        $fileName = 'Laporan_' . $cleanTabName . $kategoriLabel . '_' . $namaBulan . '.xlsx';

        return Excel::download(
            new LaporanTabelExport(
                $laporanTabel,
                $rataRataKeseluruhan,
                $totalResponden,
                $matrixHeadings,
                $matrixBody
            ),
            $fileName
        );
    }
}
