<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class PenilaianExport implements FromCollection, WithHeadings, WithMapping, WithEvents, WithStyles
{
    protected $data;
    protected $counter;

    public function __construct($data)
    {
        $this->data = $data;
        $this->counter = 1;
    }

    public function collection()
    {
        return $this->data;
    }

    public function headings(): array
    {
        return ['NO','ID', 'ID', 'NAMA', 'LEVEL','DEVISI', 'Sakit','Terlambar','Izin','Alfa','SP1', 'SP2', 'SP3','e-learning','Training','Konten','Target Produksi','Komplain','Value Stok NOK', 'Closing Oracle','Yield','Rp/Kg', 'Nilai 5R', 'KINERJA'];
    }

    public function map($penilaian): array
    {
        return [
            $this->counter++,
            $penilaian->id_karyawan,
            $penilaian->id_level,
            $penilaian->name_karyawan,
            $penilaian->level,
            $penilaian->name_devisi
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();

                $sheet->getColumnDimension('B')->setWidth(0);
                $sheet->getColumnDimension('C')->setWidth(0);

                $sheet->getStyle('A:A')->applyFromArray([
                    'alignment' => [
                        'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                        'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                    ],
                ]);

                $highestRow = $sheet->getHighestRow();
                $highestColumn = $sheet->getHighestColumn();
                $cellRange = "A1:{$highestColumn}{$highestRow}";

                $sheet->getStyle($cellRange)->applyFromArray([
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                            'color' => ['rgb' => '000000'], // Warna hitam
                        ],
                    ],
                ]);
            },
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'alignment' => [
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                    'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                ],
                'font' => [
                    'bold' => true,
                ],
            ],
        ];
    }
}