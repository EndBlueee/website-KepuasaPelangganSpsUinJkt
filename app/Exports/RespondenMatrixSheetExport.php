<?php

namespace App\Exports;

use Illuminate\Contracts\Queue\ShouldQueue;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class RespondenMatrixSheetExport implements FromArray, WithTitle, WithStyles, WithHeadings, ShouldAutoSize, WithCustomStartCell, WithColumnWidths
{

    protected $headings;
    protected $body;
    protected $rataRataKepuasanKategori;
    protected $totalResponden;

    /**
     * @return \Illuminate\Support\Collection
     */
    public function __construct(array $headings, array $body, $rataRataKepuasanKategori, $totalResponden)
    {
        $this->headings = $headings;
        $this->body = $body;
        $this->rataRataKepuasanKategori = $rataRataKepuasanKategori;
        $this->totalResponden = $totalResponden;
    }

    public function headings(): array
    {
        return $this->headings;
    }

    public function array(): array
    {
        return $this->body;
    }

    public function title(): string
    {
        return 'W3 - Data Mentah Responden';
    }

    public function startCell(): string
    {
        return 'A7';
    }

    public function columnWidths(): array
    {
        return [
            'A' => 5,
            'B' => 15,
            'C' => 20,
            'D' => 30,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        $colCount = count($this->headings);
        $lastCol = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colCount);

        $sheet->setCellValue('A1', 'LAPORAN HASIL SURVEI KEPUASAN');
        $sheet->mergeCells('A1:' . $lastCol . '1');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $sheet->setCellValue('A2', 'Tanggal Ekspor: ' . date('d F Y H:i'));
        $sheet->mergeCells('A2:' . $lastCol . '2');
        $sheet->getStyle('A2')->getFont()->setItalic(true);
        $sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $sheet->setCellValue('A4', 'Indeks Kepuasan (Rata-rata)');
        $sheet->mergeCells('A4:C4');
        $sheet->setCellValue('D4', number_format($this->rataRataKepuasanKategori, 2) . ' / 4.0');

        $sheet->setCellValue('A5', 'Total Responden');
        $sheet->mergeCells('A5:C5');
        $sheet->setCellValue('D5', $this->totalResponden . ' Orang');

        $sheet->getStyle('A4:D5')->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
        $sheet->getStyle('A4:A5')->getFont()->setBold(true);
        $sheet->getStyle('A4:D5')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);

        $headerRow = 7;
        $firstDataRow = $headerRow + 1;
        $totalDataRows = count($this->body);
        $lastRow = $headerRow + $totalDataRows;
        $lastDataRow = $lastRow - 1;
        $mergeEndCol = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colCount - 1);

        $sheet->mergeCells('A' . $lastRow . ':' . $mergeEndCol . $lastRow);

        return [
            'A' . $headerRow . ':' . $lastCol . $headerRow => [
                'font' => ['bold' => true],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
                'fill' => ['fillType' => fill::FILL_SOLID, 'startColor' => ['argb' => 'FF8FABD4']]
            ],
            'A' . $firstDataRow . ':A' . $lastDataRow => [
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_TOP],
            ],

            'B' . $firstDataRow . ':B' . $lastDataRow => [
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_TOP],
            ],

            'C' . $firstDataRow .  ':C' . $lastRow => [
                'alignment' => ['wrapText' => true, 'horizontal' => Alignment::HORIZONTAL_LEFT, 'vertical' => Alignment::VERTICAL_TOP],
            ],
            'D' . $firstDataRow . ':D' . $lastRow => [
                'alignment' => ['wrapText' => true, 'horizontal' => Alignment::HORIZONTAL_LEFT, 'vertical' => Alignment::VERTICAL_TOP],
            ],
            'E' . $firstDataRow . ':' . $lastCol . $lastDataRow => [
                'alignment' =>['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_TOP],
            ],

            'A' . $headerRow . ':' . $lastCol . $lastRow => [
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN]],
            ],

            'A' . $lastRow . ':' . $lastCol . $lastRow => [
                'font' => ['bold' => true],
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                    ],
                ]
            ],
            'A' . $lastRow => [
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                'padding' => ['right' => 10],
            ],

            $lastCol . $lastRow => [
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            ],
        ];
    }
}
