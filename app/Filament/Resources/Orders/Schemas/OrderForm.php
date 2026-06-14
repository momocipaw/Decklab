<?php

namespace App\Filament\Resources\Orders\Schemas;

use App\Models\Order;
use App\Models\Payment;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\ViewField;
use Filament\Schemas\Schema;
use Illuminate\Support\HtmlString;

class OrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(3)
            ->components([

                // ═══════════════════════════════════════════════════
                // LEFT COLUMN — Main order details (spans 2 of 3)
                // ═══════════════════════════════════════════════════
                Group::make()
                    ->columnSpan(['lg' => 2, 'default' => 'full'])
                    ->schema([

                        // ── Order Info (read-only) ─────────────────
                        Section::make('Informasi Pesanan')
                            ->icon('heroicon-o-document-text')
                            ->description('Nomor pesanan dan tanggal masuk')
                            ->columns(2)
                            ->schema([
                                TextInput::make('order_number')
                                    ->label('No. Pesanan')
                                    ->disabled()
                                    ->columnSpan(1),

                                TextInput::make('created_at')
                                    ->label('Tanggal Masuk')
                                    ->disabled()
                                    ->formatStateUsing(fn ($state) => $state ? \Carbon\Carbon::parse($state)->format('d M Y, H:i') : '-')
                                    ->columnSpan(1),
                            ]),

                        // ── Customer Info ──────────────────────────
                        Section::make('Informasi Pelanggan')
                            ->icon('heroicon-o-user')
                            ->description('Data pelanggan yang melakukan pesanan')
                            ->columns(2)
                            ->schema([
                                TextInput::make('customer_name')
                                    ->label('Nama Pelanggan')
                                    ->required()
                                    ->columnSpan(1),

                                TextInput::make('customer_email')
                                    ->label('Email')
                                    ->email()
                                    ->required()
                                    ->columnSpan(1),

                                TextInput::make('customer_phone')
                                    ->label('Telepon')
                                    ->tel()
                                    ->required()
                                    ->columnSpan(1),

                                TextInput::make('shipping_zone')
                                    ->label('Zona Pengiriman')
                                    ->columnSpan(1),
                            ]),

                        // ── Shipping Address ──────────────────────
                        Section::make('Alamat Pengiriman')
                            ->icon('heroicon-o-map-pin')
                            ->description('Alamat tujuan pengiriman pesanan')
                            ->columns(2)
                            ->schema([
                                Textarea::make('shipping_address')
                                    ->label('Alamat Lengkap')
                                    ->required()
                                    ->rows(3)
                                    ->columnSpanFull(),

                                Textarea::make('delivery_notes')
                                    ->label('Catatan Kurir')
                                    ->rows(2)
                                    ->columnSpanFull(),
                            ]),

                        // ── Order Items ───────────────────────────
                        Section::make('Item Pesanan')
                            ->icon('heroicon-o-shopping-bag')
                            ->description('Daftar produk yang dipesan')
                            ->schema([
                                Placeholder::make('order_items_list')
                                    ->label('')
                                    ->content(function ($record) {
                                        if (! $record) {
                                            return new HtmlString('<p style="color:#6b7280;">Data pesanan belum tersedia.</p>');
                                        }

                                        $items = $record->items()->get();

                                        if ($items->isEmpty()) {
                                            return new HtmlString(
                                                '<div style="text-align:center; padding:1.5rem; background:#f9fafb; border:2px dashed #d1d5db; border-radius:0.75rem;">'
                                                . '<p style="color:#6b7280; font-size:0.875rem;">Belum ada item dalam pesanan ini.</p>'
                                                . '</div>'
                                            );
                                        }

                                        $rows = '';
                                        foreach ($items as $item) {
                                            $productName = $item->product_name;
                                            $type = ucfirst($item->product_type ?? '-');
                                            $qty = $item->quantity;
                                            $unitPrice = 'Rp ' . number_format($item->unit_price, 0, ',', '.');
                                            $custPrice = $item->customization_price > 0
                                                ? 'Rp ' . number_format($item->customization_price, 0, ',', '.')
                                                : '-';
                                            $totalPrice = 'Rp ' . number_format($item->total_price, 0, ',', '.');

                                            $rows .= '<tr>'
                                                . '<td style="padding:0.625rem 0.75rem; border-bottom:1px solid #e5e7eb; font-size:0.8125rem;">' . e($productName) . '</td>'
                                                . '<td style="padding:0.625rem 0.75rem; border-bottom:1px solid #e5e7eb; font-size:0.8125rem; text-align:center;">' . e($type) . '</td>'
                                                . '<td style="padding:0.625rem 0.75rem; border-bottom:1px solid #e5e7eb; font-size:0.8125rem; text-align:center;">' . $qty . '</td>'
                                                . '<td style="padding:0.625rem 0.75rem; border-bottom:1px solid #e5e7eb; font-size:0.8125rem; text-align:right;">' . $unitPrice . '</td>'
                                                . '<td style="padding:0.625rem 0.75rem; border-bottom:1px solid #e5e7eb; font-size:0.8125rem; text-align:right;">' . $custPrice . '</td>'
                                                . '<td style="padding:0.625rem 0.75rem; border-bottom:1px solid #e5e7eb; font-size:0.8125rem; text-align:right; font-weight:600;">' . $totalPrice . '</td>'
                                                . '</tr>';
                                        }

                                        return new HtmlString(
                                            '<div style="overflow-x:auto; border:1px solid #e5e7eb; border-radius:0.75rem;">'
                                            . '<table style="width:100%; border-collapse:collapse;">'
                                            . '<thead>'
                                            . '<tr style="background:#f9fafb;">'
                                            . '<th style="padding:0.625rem 0.75rem; text-align:left; font-size:0.75rem; font-weight:600; color:#6b7280; text-transform:uppercase; letter-spacing:0.05em; border-bottom:2px solid #e5e7eb;">Produk</th>'
                                            . '<th style="padding:0.625rem 0.75rem; text-align:center; font-size:0.75rem; font-weight:600; color:#6b7280; text-transform:uppercase; letter-spacing:0.05em; border-bottom:2px solid #e5e7eb;">Tipe</th>'
                                            . '<th style="padding:0.625rem 0.75rem; text-align:center; font-size:0.75rem; font-weight:600; color:#6b7280; text-transform:uppercase; letter-spacing:0.05em; border-bottom:2px solid #e5e7eb;">Qty</th>'
                                            . '<th style="padding:0.625rem 0.75rem; text-align:right; font-size:0.75rem; font-weight:600; color:#6b7280; text-transform:uppercase; letter-spacing:0.05em; border-bottom:2px solid #e5e7eb;">Harga</th>'
                                            . '<th style="padding:0.625rem 0.75rem; text-align:right; font-size:0.75rem; font-weight:600; color:#6b7280; text-transform:uppercase; letter-spacing:0.05em; border-bottom:2px solid #e5e7eb;">Kustomisasi</th>'
                                            . '<th style="padding:0.625rem 0.75rem; text-align:right; font-size:0.75rem; font-weight:600; color:#6b7280; text-transform:uppercase; letter-spacing:0.05em; border-bottom:2px solid #e5e7eb;">Total</th>'
                                            . '</tr>'
                                            . '</thead>'
                                            . '<tbody>' . $rows . '</tbody>'
                                            . '</table>'
                                            . '</div>'
                                        );
                                    })
                                    ->columnSpanFull(),
                            ]),
                    ]),

                // ═══════════════════════════════════════════════════
                // RIGHT COLUMN — Status, Payment & Summary (1 of 3)
                // ═══════════════════════════════════════════════════
                Group::make()
                    ->columnSpan(['lg' => 1, 'default' => 'full'])
                    ->schema([

                        // ── Order Status ──────────────────────────
                        Section::make('Status Pesanan')
                            ->icon('heroicon-o-arrow-path')
                            ->description('Perbarui status pesanan')
                            ->schema([
                                Select::make('status')
                                    ->label('Status Pesanan')
                                    ->options([
                                        'pending'       => '⏳ Menunggu Pembayaran',
                                        'confirmed'     => '✅ Pembayaran Dikonfirmasi',
                                        'in_production' => '🔧 Dalam Produksi',
                                        'quality_check' => '🔍 Quality Check',
                                        'packing'       => '📦 Packing',
                                        'shipped'       => '🚚 Dikirim',
                                        'delivered'     => '✔️ Selesai',
                                        'cancelled'     => '❌ Dibatalkan',
                                    ])
                                    ->default('pending')
                                    ->required()
                                    ->native(false),
                            ]),

                        // ── Payment ───────────────────────────────
                        Section::make('Pembayaran')
                            ->icon('heroicon-o-credit-card')
                            ->description('Status dan metode pembayaran')
                            ->schema([
                                Select::make('payment_status')
                                    ->label('Status Pembayaran')
                                    ->options([
                                        'unpaid'   => 'Belum Bayar',
                                        'paid'     => 'Lunas',
                                        'failed'   => 'Gagal',
                                        'refunded' => 'Refund',
                                    ])
                                    ->default('unpaid')
                                    ->required()
                                    ->native(false),

                                Select::make('bank_destination')
                                    ->label('Bank Tujuan')
                                    ->options([
                                        'mandiri' => 'Bank Mandiri',
                                        'bca'     => 'Bank BCA',
                                        'bri'     => 'Bank BRI',
                                    ])
                                    ->native(false),
                            ]),

                        // ── Financials ─────────────────────────────
                        Section::make('Rincian Harga')
                            ->icon('heroicon-o-calculator')
                            ->description('Ringkasan biaya pesanan')
                            ->schema([
                                TextInput::make('subtotal')
                                    ->label('Subtotal')
                                    ->numeric()
                                    ->prefix('Rp')
                                    ->disabled(),

                                TextInput::make('shipping_cost')
                                    ->label('Ongkos Kirim')
                                    ->numeric()
                                    ->prefix('Rp')
                                    ->default(25000),

                                TextInput::make('total')
                                    ->label('Total')
                                    ->numeric()
                                    ->prefix('Rp')
                                    ->disabled(),
                            ]),

                        // ── Bukti Transfer ─────────────────────────
                        Section::make('Bukti Transfer')
                            ->icon('heroicon-o-photo')
                            ->description('Bukti pembayaran dari pelanggan')
                            ->collapsible()
                            ->schema([
                                Placeholder::make('proof_image_preview')
                                    ->label('')
                                    ->content(function ($record) {
                                        if (! $record) {
                                            return new HtmlString('<p style="color:#6b7280;">Data pesanan belum tersedia.</p>');
                                        }

                                        $payment = $record->latestPayment;

                                        if (! $payment || ! $payment->proof_image) {
                                            return new HtmlString(
                                                '<div style="text-align:center; padding:1.5rem; background:#f9fafb; border:2px dashed #d1d5db; border-radius:0.75rem;">'
                                                . '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="#9ca3af" style="width:2.5rem;height:2.5rem;margin:0 auto 0.5rem;">'
                                                . '<path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909M3.75 21h16.5A2.25 2.25 0 0022.5 18.75V5.25A2.25 2.25 0 0020.25 3H3.75A2.25 2.25 0 001.5 5.25v13.5A2.25 2.25 0 003.75 21z" />'
                                                . '</svg>'
                                                . '<p style="color:#6b7280; font-size:0.8125rem;">Pelanggan belum mengunggah bukti transfer.</p>'
                                                . '</div>'
                                            );
                                        }

                                        $imageUrl = asset('storage/' . $payment->proof_image);

                                        return new HtmlString(
                                            '<div style="text-align:center;">'
                                            . '<a href="' . $imageUrl . '" target="_blank" rel="noopener noreferrer">'
                                            . '<img src="' . $imageUrl . '" alt="Bukti Transfer" '
                                            . 'style="max-width:100%; max-height:400px; border-radius:0.75rem; border:1px solid #e5e7eb; box-shadow:0 1px 3px rgba(0,0,0,0.1); cursor:zoom-in;" />'
                                            . '</a>'
                                            . '<p style="margin-top:0.5rem; font-size:0.6875rem; color:#6b7280;">Klik gambar untuk ukuran penuh</p>'
                                            . '</div>'
                                        );
                                    })
                                    ->columnSpanFull(),
                            ]),
                    ]),

            ]);
    }
}
