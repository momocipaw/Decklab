<?php

namespace App\Exports;

use App\Models\Purchase;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class PurchaseReportExport implements FromCollection, WithHeadings, WithMapping, WithStyles, ShouldAutoSize
{
    protected Carbon $startDate;
    protected Carbon $endDate;

    public function __construct(Carbon $startDate, Carbon $endDate)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
    }

    public function collection()
    {
        return Purchase::with('supplier')
            ->whereBetween('purchase_date', [$this->startDate, $this->endDate])
            ->orderBy('purchase_date', 'desc')
            ->get();
    }

    public function headings(): array
    {
        return [
            'No. Pembelian',
            'Tanggal',
            'Supplier',
            'Total Biaya',
            'Status',
            'Catatan',
        ];
    }

    /**
     * @param  Purchase  $purchase
     */
    public function map($purchase): array
    {
        return [
            $purchase->purchase_number,
            $purchase->purchase_date->format('d/m/Y'),
            $purchase->supplier->name ?? '-',
            $purchase->total_cost,
            match ($purchase->status) {
                'pending'   => 'Menunggu',
                'received'  => 'Diterima',
                'cancelled' => 'Dibatalkan',
                default     => ucfirst($purchase->status),
            },
            $purchase->notes ?? '-',
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            // Header row: bold, dark background
            1 => [
                'font' => [
                    'bold' => true,
                    'color' => ['rgb' => 'FFFFFF'],
                ],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '1e293b'],
                ],
            ],
        ];
    }
}
