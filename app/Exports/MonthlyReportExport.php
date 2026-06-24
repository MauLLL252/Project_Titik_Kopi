<?php

namespace App\Exports;

use App\Models\Order;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use Carbon\Carbon;

class MonthlyReportExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles, WithTitle, WithEvents
{
    protected $startOfMonth;
    protected $endOfMonth;
    protected $monthName;

    public function __construct($month = null)
    {
        $date = $month ? Carbon::parse($month . '-01') : Carbon::today()->startOfMonth();
        $this->startOfMonth = $date->copy()->startOfMonth();
        $this->endOfMonth = $date->copy()->endOfMonth();
        $this->monthName = $date->translatedFormat('F Y');
    }

    public function title(): string
    {
        return 'Laporan ' . $this->monthName;
    }

    public function collection()
    {
        return Order::whereBetween('created_at', [$this->startOfMonth->startOfDay(), $this->endOfMonth->endOfDay()])
            ->orderBy('created_at', 'asc')
            ->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'Order ID',
            'Waktu',
            'Nama Pelanggan',
            'Tipe Pesanan',
            'Meja',
            'Metode Bayar',
            'Status',
            'Total (Rp)',
        ];
    }

    public function map($order): array
    {
        static $no = 0;
        $no++;

        return [
            $no,
            $order->order_number,
            $order->created_at->format('H:i'),
            $order->customer_name ?? '-',
            $order->order_type == 'dine_in' ? 'Dine In' : 'Takeaway',
            $order->table_number ?? '-',
            strtoupper($order->payment_method ?? '-'),
            strtoupper($order->status),
            $order->total_amount,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        // Header row styling
        $sheet->getStyle('A1:I1')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
                'size' => 11,
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '3E2723'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => '5D4037'],
                ],
            ],
        ]);

        // Set header row height
        $sheet->getRowDimension(1)->setRowHeight(28);

        return [];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $lastRow = $sheet->getHighestRow();

                // Apply thin borders to all data cells
                if ($lastRow > 1) {
                    $sheet->getStyle("A2:I{$lastRow}")->applyFromArray([
                        'borders' => [
                            'allBorders' => [
                                'borderStyle' => Border::BORDER_THIN,
                                'color' => ['rgb' => 'D7CCC8'],
                            ],
                        ],
                        'alignment' => [
                            'vertical' => Alignment::VERTICAL_CENTER,
                        ],
                    ]);

                    // Alternate row coloring for readability
                    for ($row = 2; $row <= $lastRow; $row++) {
                        if ($row % 2 == 0) {
                            $sheet->getStyle("A{$row}:I{$row}")->applyFromArray([
                                'fill' => [
                                    'fillType' => Fill::FILL_SOLID,
                                    'startColor' => ['rgb' => 'EFEBE9'],
                                ],
                            ]);
                        }
                    }
                }

                // Total row
                $totalRow = $lastRow + 2;
                $sheet->setCellValue("H{$totalRow}", 'TOTAL PENDAPATAN:');
                $sheet->setCellValue("I{$totalRow}", "=SUM(I2:I{$lastRow})");
                $sheet->getStyle("H{$totalRow}:I{$totalRow}")->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'size' => 12,
                        'color' => ['rgb' => '3E2723'],
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_RIGHT,
                    ],
                    'borders' => [
                        'top' => [
                            'borderStyle' => Border::BORDER_DOUBLE,
                            'color' => ['rgb' => '3E2723'],
                        ],
                    ],
                ]);

                // Format currency column
                $sheet->getStyle("I2:I{$totalRow}")->getNumberFormat()->setFormatCode('#,##0');

                // Center align No column
                $sheet->getStyle("A2:A{$lastRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                // Title row above everything - insert 2 rows at top
                $sheet->insertNewRowBefore(1, 3);
                $sheet->mergeCells('A1:I1');
                $sheet->setCellValue('A1', 'LAPORAN PENJUALAN BULANAN - WARKOP TITIK KOPI');
                $sheet->getStyle('A1')->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'size' => 14,
                        'color' => ['rgb' => '3E2723'],
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                    ],
                ]);

                $sheet->mergeCells('A2:I2');
                $sheet->setCellValue('A2', 'Bulan: ' . $this->monthName);
                $sheet->getStyle('A2')->applyFromArray([
                    'font' => [
                        'italic' => true,
                        'size' => 11,
                        'color' => ['rgb' => '795548'],
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                    ],
                ]);

                $sheet->getRowDimension(1)->setRowHeight(30);
                $sheet->getRowDimension(2)->setRowHeight(22);
                $sheet->getRowDimension(3)->setRowHeight(5);
            },
        ];
    }
}
