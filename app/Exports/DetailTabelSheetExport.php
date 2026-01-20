<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;

class DetailTabelSheetExport implements FromArray, WithTitle, WithStyles, ShouldAutoSize, WithHeadings, WithCustomStartCell
{
    protected $laporanTabel;

    public function __construct(array $laporanTabel)
    {
        $this->laporanTabel = $laporanTabel;
    }

    public function headings(): array
    {
        return [
            'Kode',
            'Kategori',
            'Pertanyaan',
            'Rata-rata Skor',
            'Jumlah Responden',
        ];
    }

    public function array(): array
    {
        $data = [];
        foreach ($this->laporanTabel as $laporan) {
            $data[] = [
                $laporan['kode'],
                $laporan['kategori'],
                $laporan['pertanyaan'],
                round($laporan['rata_rata'], 2),
                $laporan['jumlah_responden'],
            ];
        }
        return $data;
    }

    public function startCell(): string
    {
        return 'A3';
    }

    public function styles(Worksheet $sheet)
    {

        $startRow = 3;
        $headerRow = $startRow;
        $bodyCount = count($this->laporanTabel);
        $firstDataRow = $startRow + 1;
        $lastDataRow = $startRow + $bodyCount;
        $lastCol = 'E';
        
        $sheet->setCellValue('A1', 'Laporan Rata-rata Per Pertanyaan');
        $sheet->mergeCells('A1:' . $lastCol . '1');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->setCellValue('A2', 'Rata-rata skor per pertanyaan');
        $sheet->mergeCells('A2:' . $lastCol . '2');
        $sheet->getStyle('A2')->getFont()->setItalic(true);
        $sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        return [
            'A' . $headerRow . ':' . $lastCol . $headerRow => [
                'font' => ['bold' => true],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['argb' => 'FF8FABD4']
                ]
            ],

            'A' . $firstDataRow . ':B' . $lastDataRow => ['alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER]],
            'C' . $firstDataRow . ':C' . $lastDataRow => ['alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT]],
            'D' . $firstDataRow . ':' . $lastCol . $lastDataRow => ['alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER]],
            'A' . $headerRow . ':' . $lastCol . $lastDataRow => [
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                    ],
                ],
            ]
        ];
    }

    public function title(): string
    {
        return 'Rata-rata per pertanyaan';
    }
}
