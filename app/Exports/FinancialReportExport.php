<?php

namespace App\Exports;

use App\Models\Order;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class FinancialReportExport implements FromCollection, WithHeadings, WithMapping, WithStyles, ShouldAutoSize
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
        return Order::whereBetween('created_at', [$this->startDate, $this->endDate])
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function headings(): array
    {
        return [
            'No. Order',
            'Tanggal',
            'Customer',
            'Email',
            'Telepon',
            'Subtotal',
            'Ongkir',
            'Total',
            'Status Pembayaran',
            'Status Order',
            'Bank Tujuan',
            'Zona Pengiriman',
        ];
    }

    /**
     * @param  Order  $order
     */
    public function map($order): array
    {
        return [
            $order->order_number,
            $order->created_at->format('d/m/Y H:i'),
            $order->customer_name,
            $order->customer_email,
            $order->customer_phone,
            $order->subtotal,
            $order->shipping_cost,
            $order->total,
            match ($order->payment_status) {
                'paid' => 'Lunas',
                'unpaid' => 'Belum Bayar',
                'failed' => 'Gagal',
                'refunded' => 'Refund',
                default => ucfirst($order->payment_status),
            },
            match ($order->status) {
                'pending' => 'Menunggu',
                'confirmed' => 'Dikonfirmasi',
                'in_production' => 'Produksi',
                'quality_check' => 'QC',
                'packing' => 'Packing',
                'shipped' => 'Dikirim',
                'delivered' => 'Selesai',
                'cancelled' => 'Dibatalkan',
                default => ucfirst($order->status),
            },
            match ($order->bank_destination) {
                'mandiri' => 'Bank Mandiri',
                'bca' => 'Bank BCA',
                'bri' => 'Bank BRI',
                default => '-',
            },
            $order->shipping_zone ?? '-',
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
