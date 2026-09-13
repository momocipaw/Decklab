<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice Pesanan #{{ $order->order_number }} - DeckLab</title>
    <style>
        /* Reset & Base */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background-color: #f0f0f0;
            color: #111111;
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
        }

        /* Wrapper */
        .email-wrapper {
            max-width: 600px;
            margin: 32px auto;
            background: #ffffff;
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid #cccccc;
        }

        /* Header */
        .header {
            background: #111111;
            padding: 28px 40px;
            text-align: center;
        }
        .header-logo {
            font-size: 26px;
            font-weight: 800;
            color: #ffffff;
            letter-spacing: -0.5px;
        }
        .header-logo span {
            color: #999999;
        }
        .header-tagline {
            font-size: 12px;
            color: #888888;
            margin-top: 4px;
        }

        /* Hero Banner */
        .hero {
            background: #222222;
            padding: 36px 40px 32px;
            text-align: center;
        }
        .hero-icon {
            width: 56px;
            height: 56px;
            background: #ffffff;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 14px;
        }
        .hero-icon svg {
            width: 28px;
            height: 28px;
        }
        .hero-title {
            font-size: 20px;
            font-weight: 700;
            color: #ffffff;
        }
        .hero-subtitle {
            font-size: 13px;
            color: #aaaaaa;
            margin-top: 6px;
        }
        .order-badge {
            display: inline-block;
            background: #333333;
            border: 1px solid #555555;
            color: #dddddd;
            font-size: 12px;
            font-weight: 600;
            padding: 5px 14px;
            border-radius: 999px;
            margin-top: 12px;
        }

        /* Content Area */
        .content {
            padding: 32px 40px;
        }

        /* Section Title */
        .section-title {
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            color: #888888;
            margin-bottom: 10px;
        }

        /* Info Card */
        .info-card {
            background: #fafafa;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            padding: 18px;
            margin-bottom: 24px;
        }
        .info-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            padding: 7px 0;
        }
        .info-row + .info-row {
            border-top: 1px solid #eeeeee;
        }
        .info-label {
            font-size: 12px;
            color: #888888;
            flex-shrink: 0;
            min-width: 130px;
        }
        .info-value {
            font-size: 12px;
            color: #111111;
            font-weight: 500;
            text-align: right;
        }

        /* Items Table */
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 24px;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            overflow: hidden;
        }
        .items-table thead tr {
            background: #111111;
        }
        .items-table thead th {
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: #aaaaaa;
            padding: 11px 14px;
            text-align: left;
        }
        .items-table thead th:last-child {
            text-align: right;
        }
        .items-table tbody tr {
            border-bottom: 1px solid #eeeeee;
        }
        .items-table tbody tr:last-child {
            border-bottom: none;
        }
        .items-table tbody td {
            padding: 12px 14px;
            font-size: 12px;
            color: #111111;
            vertical-align: top;
        }
        .items-table tbody td:last-child {
            text-align: right;
            font-weight: 600;
        }
        .item-type-badge {
            display: inline-block;
            font-size: 9px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 2px 7px;
            border-radius: 999px;
            background: #eeeeee;
            color: #666666;
            margin-top: 3px;
        }
        .item-custom-note {
            font-size: 11px;
            color: #555555;
            margin-top: 3px;
        }

        /* Summary */
        .summary-card {
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            overflow: hidden;
            margin-bottom: 24px;
        }
        .summary-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 11px 18px;
            font-size: 12px;
        }
        .summary-row + .summary-row {
            border-top: 1px solid #eeeeee;
        }
        .summary-row .label { color: #888888; }
        .summary-row .value { color: #111111; font-weight: 500; }
        .summary-row.total {
            background: #111111;
        }
        .summary-row.total .label {
            color: #aaaaaa;
            font-weight: 600;
            font-size: 12px;
        }
        .summary-row.total .value {
            color: #ffffff;
            font-weight: 800;
            font-size: 18px;
        }

        /* Bank Transfer Card */
        .bank-card {
            background: #111111;
            border-radius: 8px;
            padding: 22px;
            margin-bottom: 24px;
            color: white;
        }
        .bank-card-title {
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #888888;
            margin-bottom: 14px;
        }
        .bank-detail-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 8px 0;
        }
        .bank-detail-row + .bank-detail-row {
            border-top: 1px solid #333333;
        }
        .bank-detail-label {
            font-size: 12px;
            color: #888888;
        }
        .bank-detail-value {
            font-size: 13px;
            font-weight: 700;
            color: #ffffff;
        }
        .bank-amount-row {
            background: #333333;
            border-radius: 6px;
            padding: 12px 16px;
            margin-top: 14px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .bank-amount-label {
            font-size: 11px;
            color: #aaaaaa;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .bank-amount-value {
            font-size: 20px;
            font-weight: 800;
            color: #ffffff;
        }

        /* Warning Note */
        .note-box {
            background: #f8f8f8;
            border: 1px solid #dddddd;
            border-left: 3px solid #111111;
            border-radius: 6px;
            padding: 14px 18px;
            margin-bottom: 24px;
        }
        .note-box-title {
            font-size: 12px;
            font-weight: 700;
            color: #111111;
            margin-bottom: 5px;
        }
        .note-box-text {
            font-size: 12px;
            color: #555555;
            line-height: 1.6;
        }

        /* Divider */
        .divider {
            border: none;
            border-top: 1px solid #e0e0e0;
            margin: 8px 0 24px;
        }

        /* Footer */
        .footer {
            background: #f5f5f5;
            border-top: 1px solid #e0e0e0;
            padding: 22px 40px;
            text-align: center;
        }
        .footer-brand {
            font-size: 14px;
            font-weight: 800;
            color: #111111;
            margin-bottom: 6px;
        }
        .footer-text {
            font-size: 11px;
            color: #888888;
            line-height: 1.7;
        }

        /* Responsive */
        @media screen and (max-width: 600px) {
            .email-wrapper { margin: 0; border-radius: 0; }
            .header, .hero, .content, .footer { padding-left: 24px; padding-right: 24px; }
            .info-row, .summary-row, .bank-detail-row { flex-direction: column; gap: 4px; }
            .info-value, .summary-row .value { text-align: left; }
            .bank-amount-row { flex-direction: column; gap: 6px; }
        }
    </style>
</head>
<body>
    <div class="email-wrapper">

        {{-- ===== HEADER ===== --}}
        <div class="header">
            <div class="header-logo">Deck<span>(LaB)</span></div>
            <div class="header-tagline">Custom Skateboard Indonesia</div>
        </div>

        {{-- ===== HERO ===== --}}
        <div class="hero">
            <div class="hero-icon">
                <svg fill="none" stroke="#111111" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div class="hero-title">Pesanan Berhasil Dibuat!</div>
            <div class="hero-subtitle">Halo {{ $order->customer_name }}, terima kasih telah berbelanja di DeckLab.</div>
            <div class="order-badge">Nomor Pesanan: #{{ $order->order_number }}</div>
        </div>

        {{-- ===== CONTENT ===== --}}
        <div class="content">

            {{-- Order Info --}}
            <div class="section-title">Informasi Pesanan</div>
            <div class="info-card">
                <div class="info-row">
                    <span class="info-label">Nomor Pesanan</span>
                    <span class="info-value">#{{ $order->order_number }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Tanggal Pesanan</span>
                    <span class="info-value">{{ $order->created_at->format('d F Y, H:i') }} WIB</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Nama Pemesan</span>
                    <span class="info-value">{{ $order->customer_name }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Email</span>
                    <span class="info-value">{{ $order->customer_email }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Nomor HP</span>
                    <span class="info-value">{{ $order->customer_phone }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Alamat Pengiriman</span>
                    <span class="info-value" style="max-width: 300px;">{{ $order->shipping_address }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Kota Tujuan</span>
                    <span class="info-value">{{ $order->shipping_zone }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Kurir</span>
                    <span class="info-value">{{ $order->courier }} {{ $order->shipping_service }}
                        @if($order->shipping_etd && $order->shipping_etd !== '-')
                            (Est. {{ $order->shipping_etd }} hari)
                        @endif
                    </span>
                </div>
                @if($order->delivery_notes)
                <div class="info-row">
                    <span class="info-label">Catatan</span>
                    <span class="info-value">{{ $order->delivery_notes }}</span>
                </div>
                @endif
            </div>

            {{-- Items --}}
            <div class="section-title">Produk yang Dipesan</div>
            <table class="items-table">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Qty</th>
                        <th>Harga Satuan</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->items as $item)
                    <tr>
                        <td>
                            <div style="font-weight: 600;">{{ $item->product_name }}</div>
                            <div class="item-type-badge">{{ ucfirst($item->product_type) }}</div>
                            @if($item->customization_price > 0)
                                <div class="item-custom-note">
                                    + Customisasi: Rp {{ number_format($item->customization_price, 0, ',', '.') }}
                                </div>
                            @endif
                        </td>
                        <td style="text-align: center; font-weight: 600;">{{ $item->quantity }}</td>
                        <td>Rp {{ number_format($item->unit_price + $item->customization_price, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($item->total_price, 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            {{-- Summary --}}
            <div class="section-title">Ringkasan Pembayaran</div>
            <div class="summary-card">
                <div class="summary-row">
                    <span class="label">Subtotal Produk</span>
                    <span class="value">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
                </div>
                <div class="summary-row">
                    <span class="label">Ongkos Kirim ({{ $order->courier }} {{ $order->shipping_service }})</span>
                    <span class="value">Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</span>
                </div>
                <div class="summary-row total">
                    <span class="label">TOTAL YANG HARUS DIBAYAR</span>
                    <span class="value">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                </div>
            </div>

            {{-- Bank Transfer --}}
            @php $bankInfo = $order->bank_info; @endphp
            <div class="section-title">Instruksi Pembayaran</div>
            <div class="bank-card">
                <div class="bank-card-title">Transfer Bank</div>

                <div class="bank-detail-row">
                    <span class="bank-detail-label">Bank Tujuan</span>
                    <span class="bank-detail-value">{{ $bankInfo['name'] }}</span>
                </div>
                <div class="bank-detail-row">
                    <span class="bank-detail-label">Nomor Rekening</span>
                    <span class="bank-detail-value" style="font-size: 16px; letter-spacing: 2px;">{{ $bankInfo['account_number'] }}</span>
                </div>
                <div class="bank-detail-row">
                    <span class="bank-detail-label">Atas Nama</span>
                    <span class="bank-detail-value">{{ $bankInfo['account_name'] }}</span>
                </div>

                <div class="bank-amount-row">
                    <span class="bank-amount-label">Jumlah Transfer</span>
                    <span class="bank-amount-value">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                </div>
            </div>

            {{-- Warning Note --}}
            <div class="note-box">
                <div class="note-box-title">Penting: Perhatikan jumlah transfer</div>
                <div class="note-box-text">
                    Transfer sesuai dengan jumlah yang tertera (Rp {{ number_format($order->total, 0, ',', '.') }}) untuk mempermudah proses verifikasi pembayaran.
                    Setelah transfer, unggah bukti pembayaran melalui halaman konfirmasi pesanan Anda.
                    Pesanan yang tidak dibayarkan dalam <strong>1×24 jam</strong> dapat dibatalkan secara otomatis.
                </div>
            </div>

        </div>

        {{-- ===== FOOTER ===== --}}
        <div class="footer">
            <div class="footer-brand">Deck(LaB)</div>
            <div class="footer-text">
                Email ini dikirim secara otomatis. Harap tidak membalas email ini.<br>
                Jika ada pertanyaan, hubungi kami via WhatsApp.<br><br>
                &copy; {{ date('Y') }} DeckLab — Custom Skateboard Indonesia.<br>
                Semua hak dilindungi.
            </div>
        </div>

    </div>
</body>
</html>
