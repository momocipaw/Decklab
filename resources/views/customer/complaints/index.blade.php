<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Komplain Saya - DeckLab</title>
    <meta name="description" content="Lihat dan kelola komplain after-sales Anda di DeckLab.">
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
                <form action="{{ route('customer.logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="text-sm text-gray-600 hover:text-red-600 transition-colors">Keluar</button>
                </form>
            </div>
        </div>
    </header>

    {{-- Main --}}
    <div class="max-w-5xl mx-auto px-6 py-8">

        @if(session('success'))
            <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-700 rounded-xl text-sm flex items-start gap-2">
                <svg class="w-4 h-4 mt-0.5 flex-shrink-0 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                {{ session('success') }}
            </div>
        @endif

        {{-- Page Header --}}
        <div class="flex items-start justify-between mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Komplain Saya</h1>
                <p class="text-gray-500 mt-1 text-sm">Halo, {{ $customer->name }}! Kelola pengaduan dan after-sales service.</p>
            </div>
            <a href="{{ route('customer.complaints.create') }}" id="btn-new-complaint"
                class="flex items-center gap-2 px-5 py-2.5 bg-black text-white text-sm font-semibold rounded-full hover:bg-gray-800 transition-all hover:-translate-y-0.5 hover:shadow-md active:translate-y-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Ajukan Komplain
            </a>
        </div>

        {{-- Quick Nav --}}
        <div class="flex gap-3 mb-6 overflow-x-auto pb-1">
            <a href="{{ route('customer.orders') }}"
               class="px-4 py-2 bg-white text-gray-700 text-sm font-medium rounded-full border border-gray-300 hover:border-black transition-colors whitespace-nowrap">
                Pesanan
            </a>
            <a href="{{ route('customer.profile') }}"
               class="px-4 py-2 bg-white text-gray-700 text-sm font-medium rounded-full border border-gray-300 hover:border-black transition-colors whitespace-nowrap">
                Profil
            </a>
            <a href="{{ route('customer.complaints') }}"
               class="px-4 py-2 bg-black text-white text-sm font-medium rounded-full whitespace-nowrap">
                Komplain
            </a>
        </div>

        {{-- Info Banner --}}
        <div class="mb-6 p-4 bg-blue-50 border border-blue-200 rounded-xl flex items-start gap-3">
            <svg class="w-5 h-5 text-blue-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <div class="text-sm text-blue-800">
                <strong class="font-semibold">Layanan After Sales DeckLab.</strong>
                Komplain akan ditinjau tim kami dalam 1×24 jam. Pastikan Anda menyertakan nomor pesanan untuk penanganan lebih cepat.
            </div>
        </div>

        @if($complaints->isEmpty())
            {{-- Empty State --}}
            <div class="flex flex-col items-center justify-center py-20 bg-white rounded-2xl border border-gray-200">
                <div class="w-16 h-16 bg-gray-100 rounded-2xl flex items-center justify-center mb-4">
                    <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                    </svg>
                </div>
                <h3 class="text-lg font-semibold text-gray-700 mb-2">Belum Ada Komplain</h3>
                <p class="text-gray-500 text-sm mb-6 text-center max-w-xs">Jika ada masalah dengan pesanan Anda, jangan ragu untuk mengajukan komplain.</p>
                <a href="{{ route('customer.complaints.create') }}"
                   class="px-8 py-3 bg-black text-white text-sm font-semibold rounded-full hover:bg-gray-800 transition-colors">
                    Ajukan Komplain Pertama
                </a>
            </div>

        @else
            {{-- Complaint List --}}
            <div class="space-y-3">
                @foreach($complaints as $complaint)
                    <a href="{{ route('customer.complaints.show', $complaint->id) }}"
                       class="block bg-white rounded-2xl border border-gray-200 p-5 hover:border-gray-400 hover:shadow-sm transition-all group">
                        <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3">
                            <div class="flex-1 min-w-0">
                                <div class="flex flex-wrap items-center gap-2 mb-1.5">
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $complaint->status_color }}">
                                        {{ $complaint->status_label }}
                                    </span>
                                    @if($complaint->order_number)
                                        <span class="text-xs text-gray-400 font-mono">#{{ $complaint->order_number }}</span>
                                    @endif
                                </div>
                                <h3 class="font-semibold text-gray-900 truncate">{{ $complaint->subject }}</h3>
                                <p class="text-sm text-gray-500 mt-1 line-clamp-2">{{ $complaint->message }}</p>
                                <p class="text-xs text-gray-400 mt-2">{{ $complaint->created_at->format('d M Y, H:i') }}</p>
                            </div>
                            <div class="hidden sm:flex items-center flex-shrink-0">
                                <svg class="w-5 h-5 text-gray-400 group-hover:text-gray-700 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </div>
                        </div>
                        @if($complaint->admin_notes && $complaint->status !== 'open')
                            <div class="mt-3 pt-3 border-t border-gray-100">
                                <p class="text-xs text-gray-500">
                                    <span class="font-semibold text-gray-700">Balasan Admin:</span>
                                    {{ Str::limit($complaint->admin_notes, 100) }}
                                </p>
                            </div>
                        @endif
                    </a>
                @endforeach
            </div>

            {{-- Pagination --}}
            <div class="mt-8">
                {{ $complaints->links() }}
            </div>
        @endif

    </div>

</body>
</html>
