<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use App\Exports\DetailTabelSheetExport;
use App\Exports\RespondenMatrixSheetExport;

class LaporanTabelExport implements WithMultipleSheets
{
    protected $laporanTabel;
    protected $rataRataKepuasanKategori;
    protected $totalResponden;
    protected $matrixHeadings;
    protected $matrixBody;

    public function __construct(array $laporanTabel, $rataRataKepuasanKategori, $totalResponden, array $matrixHeadings, array $matrixBody)
    {
        $this->laporanTabel = $laporanTabel;
        $this->rataRataKepuasanKategori = $rataRataKepuasanKategori;
        $this->totalResponden = $totalResponden;
        $this->matrixHeadings = $matrixHeadings;
        $this->matrixBody = $matrixBody;
    }

    public function sheets(): array
    {
        $sheets = [];
        
        $sheets[] = new RespondenMatrixSheetExport(
            $this->matrixHeadings,
            $this->matrixBody,
            $this->rataRataKepuasanKategori,
            $this->totalResponden
        );
        $sheets[] = new DetailTabelSheetExport(
            $this->laporanTabel
        );

        return $sheets;
    }
}
