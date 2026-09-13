<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Pesanan {{ $order->order_number }} - DeckLab</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-50 min-h-screen font-sans antialiased">

    {{-- Header --}}
    <header class="bg-white border-b border-gray-200 py-5">
        <div class="max-w-3xl mx-auto px-6 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-2 text-gray-600 hover:text-gray-900 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
                <span class="text-sm">Kembali ke Beranda</span>
            </a>
            <a href="{{ route('home') }}">
                <img src="{{ asset('images/decklab_logo.svg') }}" alt="DeckLab" class="h-8 object-contain" />
            </a>
        </div>
    </header>

    {{-- Main Content --}}
    <div class="max-w-3xl mx-auto px-6 py-10">

        @if(session('success'))
            <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-xl text-green-700 text-sm">
                {{ session('success') }}
            </div>
        @endif

        {{-- Order Header --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-8 mb-6">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h1 class="text-2xl font-semibold text-gray-900">Status Pesanan</h1>
                    <p class="text-gray-500 text-sm mt-1">{{ $order->order_number }}</p>
                </div>
                {{-- Status Badge --}}
                <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-medium
                    @if($order->status === 'pending') bg-yellow-100 text-yellow-800
                    @elseif($order->status === 'confirmed') bg-blue-100 text-blue-800
                    @elseif(in_array($order->status, ['in_production', 'quality_check', 'packing'])) bg-indigo-100 text-indigo-800
                    @elseif(in_array($order->status, ['shipped', 'delivered'])) bg-green-100 text-green-800
                    @elseif($order->status === 'cancelled') bg-red-100 text-red-800
                    @else bg-gray-100 text-gray-700 @endif">
                    {{ $order->status_label }}
                </span>
            </div>

            {{-- Progress Tracker --}}
            <div class="space-y-3">
                @php
                    $steps = [
                        'pending'        => ['label' => 'Menunggu Pembayaran', 'icon' => '💳'],
                        'confirmed'      => ['label' => 'Pembayaran Dikonfirmasi', 'icon' => '✅'],
                        'in_production'  => ['label' => 'Dalam Produksi', 'icon' => '🛠️'],
                        'quality_check'  => ['label' => 'Quality Check', 'icon' => '🔍'],
                        'packing'        => ['label' => 'Packing', 'icon' => '📦'],
                        'shipped'        => ['label' => 'Dikirim', 'icon' => '🚚'],
                        'delivered'      => ['label' => 'Selesai', 'icon' => '🎉'],
                    ];
                    $statusOrder = array_keys($steps);
                    $currentIndex = array_search($order->status, $statusOrder);
                @endphp

                @foreach($steps as $key => $step)
                    @php
                        $stepIndex = array_search($key, $statusOrder);
                        $isDone = $currentIndex !== false && $stepIndex <= $currentIndex;
                        $isCurrent = $order->status === $key;
                    @endphp
                    <div class="flex items-center gap-4 {{ $isCurrent ? 'font-semibold' : '' }}">
                        <div class="w-8 h-8 rounded-full flex items-center justify-center text-base
                            {{ $isDone ? 'bg-green-100' : 'bg-gray-100' }}">
                            {{ $step['icon'] }}
                        </div>
                        <span class="{{ $isDone ? 'text-gray-900' : 'text-gray-400' }} text-sm">
                            {{ $step['label'] }}
                            @if($isCurrent)
                                <span class="ml-2 text-xs text-indigo-600 font-medium">(Saat ini)</span>
                            @endif
                        </span>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Order Details --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-8 mb-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Detail Pesanan</h2>

            <div class="space-y-3 text-sm">
                <div class="flex justify-between text-gray-600">
                    <span>Nama Pemesan</span>
                    <span class="text-gray-900">{{ $order->customer_name }}</span>
                </div>
                <div class="flex justify-between text-gray-600">
                    <span>Email</span>
                    <span class="text-gray-900">{{ $order->customer_email }}</span>
                </div>
                <div class="flex justify-between text-gray-600">
                    <span>Nomor Order</span>
                    <span class="text-gray-900 font-mono">{{ $order->order_number }}</span>
                </div>
                <div class="flex justify-between text-gray-600">
                    <span>Tanggal Pesan</span>
                    <span class="text-gray-900">{{ $order->created_at->format('d M Y, H:i') }}</span>
                </div>
                <div class="border-t border-gray-100 pt-3 flex justify-between font-semibold text-gray-900">
                    <span>Total Pembayaran</span>
                    <span>Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        {{-- Items --}}
        @if($order->items->isNotEmpty())
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-8 mb-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Item Pesanan</h2>
            <div class="space-y-3">
                @foreach($order->items as $item)
                <div class="flex justify-between items-center text-sm py-2 border-b border-gray-50 last:border-0">
                    <div>
                        <p class="text-gray-900 font-medium capitalize">{{ $item->product_type }} #{{ $item->product_id }}</p>
                        <p class="text-gray-400 text-xs">Qty: {{ $item->quantity }}</p>
                    </div>
                    <span class="text-gray-900">Rp {{ number_format($item->total_price, 0, ',', '.') }}</span>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        {{-- Payment Status --}}
        @if($order->latestPayment)
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-8">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Status Pembayaran</h2>
            <div class="flex items-center gap-3">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium
                    {{ $order->latestPayment->status === 'verified' ? 'bg-green-100 text-green-800' :
                       ($order->latestPayment->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-gray-100 text-gray-600') }}">
                    {{ ucfirst($order->latestPayment->status) }}
                </span>
                <span class="text-sm text-gray-500">via {{ ucfirst($order->latestPayment->method) }}</span>
            </div>
        </div>
        @endif

        {{-- Action Buttons --}}
        <div class="mt-8 flex gap-4">
            <a href="{{ route('home') }}"
               class="flex-1 text-center py-3 px-6 bg-black text-white rounded-xl text-sm font-medium hover:bg-gray-800 transition-colors">
                Belanja Lagi
            </a>
            <a href="{{ route('order.confirmation', $order->order_number) }}"
               class="flex-1 text-center py-3 px-6 bg-white border border-gray-200 text-gray-700 rounded-xl text-sm font-medium hover:bg-gray-50 transition-colors">
                Lihat Konfirmasi
            </a>
        </div>
    </div>

</body>
</html>
