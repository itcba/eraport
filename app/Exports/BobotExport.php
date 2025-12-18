<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class BobotExport implements FromCollection, WithHeadings, WithMapping, WithEvents, WithStyles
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
        return ['NO', 'LEVEL', 'Sakit','Terlambat','Izin','Alfa', 'Bobot Kehadiran', 
        'SP1', 'SP2', 'SP3', 'Bobot Kedisiplinan',
        'E-Learning','Implementasi', 'Konten', 'Bobot Kompetensi',
        'Pemenuhan Target Produksi','Plan VS Real Value Stok NOK','Komplain','Ketepatan Waktu dan Temuan Audit Closing','Yield Produk Finish Good','Biaya Rp/Kg', 'Nilai 5R', 'Bobot KPI'];
    }

    public function map($penilaian): array
    {
        return [
            $this->counter++,
            $penilaian->level,
            $penilaian->sakit,
            $penilaian->terlambat,
            $penilaian->izin,
            $penilaian->alfa,
            $penilaian->bobot_kehadiran,
            $penilaian->sp1,
            $penilaian->sp2,
            $penilaian->sp3,
            $penilaian->bobot_kedisiplinan,
            $penilaian->elearning,
            $penilaian->implementasi,
            $penilaian->konten,
            $penilaian->bobot_kompetensi,
            $penilaian->pemenuhan_target_produksi,
            $penilaian->plan_vs_real_value_stock_nok,
            $penilaian->komplain,
            $penilaian->ketepatan_waktu_dan_temuan_audit_closing,
            $penilaian->yield_produk_finish_good,
            $penilaian->biaya_rp_per_kg,
            $penilaian->nilai5r,
            $penilaian->bobot_kpi
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();

                // $sheet->getColumnDimension('B')->setWidth(0);
                // $sheet->getColumnDimension('C')->setWidth(0);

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