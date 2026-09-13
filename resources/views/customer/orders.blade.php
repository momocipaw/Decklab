<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Saya - DeckLab</title>
    <meta name="description" content="Lihat riwayat dan status semua pesanan Anda di DeckLab.">
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-50 text-black font-sans antialiased min-h-screen">

    {{-- Header --}}
    <header class="bg-white border-b border-gray-200">
        <div class="max-w-5xl mx-auto px-6 py-4 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-2 text-gray-600 hover:text-gray-900 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
                <span class="text-sm font-medium">Beranda</span>
            </a>
            <a href="{{ route('home') }}">
                <img src="{{ asset('images/decklab_logo.svg') }}" alt="DeckLab" class="h-8 object-contain" />
            </a>
            <div class="flex items-center gap-4">
                <a href="{{ route('customer.profile') }}" class="text-sm text-gray-600 hover:text-gray-900 transition-colors">Profil</a>
                <form action="{{ route('customer.logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="text-sm text-gray-600 hover:text-red-600 transition-colors">Keluar</button>
                </form>
            </div>
        </div>
    </header>

    {{-- Main Content --}}
    <div class="max-w-5xl mx-auto px-6 py-8">

        @if(session('success'))
            <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-700 rounded-xl text-sm">
                {{ session('success') }}
            </div>
        @endif

        {{-- Page Header --}}
        <div class="mb-8">
            <h1 class="text-2xl font-bold text-gray-900">Pesanan Saya</h1>
            <p class="text-gray-500 mt-1">Halo, {{ $customer->name }}! Berikut riwayat pesanan Anda.</p>
        </div>

        {{-- Quick Nav --}}
        <div class="flex gap-3 mb-6 overflow-x-auto pb-1">
            <a href="{{ route('customer.orders') }}"
               class="px-4 py-2 bg-black text-white text-sm font-medium rounded-full whitespace-nowrap">
                Pesanan
            </a>
            <a href="{{ route('customer.profile') }}"
               class="px-4 py-2 bg-white text-gray-700 text-sm font-medium rounded-full border border-gray-300 hover:border-black transition-colors whitespace-nowrap">
                Profil
            </a>
            <a href="{{ route('customer.complaints') }}"
               class="px-4 py-2 bg-white text-gray-700 text-sm font-medium rounded-full border border-gray-300 hover:border-black transition-colors whitespace-nowrap">
                Komplain
            </a>
        </div>

        @if($orders->isEmpty())
            {{-- Empty State --}}
            <div class="flex flex-col items-center justify-center py-20 bg-white rounded-2xl border border-gray-200">
                <svg class="w-20 h-20 text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                </svg>
                <h3 class="text-lg font-medium text-gray-400 mb-2">Belum Ada Pesanan</h3>
                <p class="text-gray-500 mb-6 text-sm">Mulai belanja dan pesanan Anda akan muncul di sini.</p>
                <a href="{{ route('home') }}"
                   class="px-8 py-3 bg-black text-white text-sm font-medium rounded-full hover:bg-gray-800 transition-colors">
                    Mulai Belanja
                </a>
            </div>
        @else
            {{-- Orders List --}}
            <div class="space-y-4">
                @foreach($orders as $order)
                    @php
                        $statusColors = [
                            'pending'       => 'bg-amber-100 text-amber-800',
                            'confirmed'     => 'bg-blue-100 text-blue-800',
                            'in_production' => 'bg-purple-100 text-purple-800',
                            'quality_check' => 'bg-indigo-100 text-indigo-800',
                            'packing'       => 'bg-cyan-100 text-cyan-800',
                            'shipped'       => 'bg-green-100 text-green-800',
                            'delivered'     => 'bg-green-200 text-green-900',
                            'cancelled'     => 'bg-red-100 text-red-800',
                        ];
                        $color = $statusColors[$order->status] ?? 'bg-gray-100 text-gray-800';

                        $paymentStatusColors = [
                            'unpaid'   => 'bg-amber-100 text-amber-800',
                            'paid'     => 'bg-blue-100 text-blue-800',
                            'failed'   => 'bg-red-100 text-red-800',
                            'refunded' => 'bg-gray-100 text-gray-800',
                        ];
                        $paymentColor = $paymentStatusColors[$order->payment_status] ?? 'bg-gray-100 text-gray-800';
                    @endphp

                    <a href="{{ route('order.confirmation', $order->order_number) }}"
                       class="block bg-white rounded-2xl border border-gray-200 p-5 hover:border-gray-400 hover:shadow-sm transition-all group">
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                            {{-- Left Info --}}
                            <div class="flex-1">
                                <div class="flex items-center gap-3 mb-2">
                                    <h3 class="font-bold text-gray-900">#{{ $order->order_number }}</h3>
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-medium {{ $color }}">
                                        {{ $order->status_label }}
                                    </span>
                                </div>
                                <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-sm text-gray-500">
                                    <span>{{ $order->created_at->format('d M Y, H:i') }}</span>
                                    <span>•</span>
                                    <span class="font-medium text-gray-700">{{ $order->formatted_total }}</span>
                                    <span>•</span>
                                    <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $paymentColor }}">
                                        {{ ucfirst($order->payment_status) }}
                                    </span>
                                </div>
                            </div>

                            {{-- Arrow --}}
                            <div class="hidden sm:flex items-center">
                                <svg class="w-5 h-5 text-gray-400 group-hover:text-gray-700 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>

            {{-- Pagination --}}
            <div class="mt-8">
                {{ $orders->links() }}
            </div>
        @endif

    </div>

</body>
</html>
