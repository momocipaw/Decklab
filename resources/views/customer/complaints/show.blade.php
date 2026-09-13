<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Komplain - DeckLab</title>
    <meta name="description" content="Detail komplain dan respons tim DeckLab.">
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-50 text-black font-sans antialiased min-h-screen">

    {{-- Header --}}
    <header class="bg-white border-b border-gray-200">
        <div class="max-w-5xl mx-auto px-6 py-4 flex items-center justify-between">
            <a href="{{ route('customer.complaints') }}" class="flex items-center gap-2 text-gray-600 hover:text-gray-900 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
                <span class="text-sm font-medium">Semua Komplain</span>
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
    <div class="max-w-3xl mx-auto px-6 py-10">

        @if(session('success'))
            <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-700 rounded-xl text-sm flex items-start gap-2">
                <svg class="w-4 h-4 mt-0.5 flex-shrink-0 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                {{ session('success') }}
            </div>
        @endif

        {{-- Status Header --}}
        <div class="bg-white rounded-2xl border border-gray-200 p-6 mb-5">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div>
                    <div class="flex items-center gap-2 mb-2">
                        <span class="px-3 py-1 rounded-full text-xs font-bold {{ $complaint->status_color }}">
                            {{ $complaint->status_label }}
                        </span>
                        @if($complaint->order_number)
                            <span class="px-3 py-1 rounded-full text-xs font-mono bg-gray-100 text-gray-700">
                                #{{ $complaint->order_number }}
                            </span>
                        @endif
                    </div>
                    <h1 class="text-xl font-bold text-gray-900">{{ $complaint->subject }}</h1>
                    <p class="text-xs text-gray-400 mt-1">Diajukan {{ $complaint->created_at->format('d M Y, H:i') }}</p>
                </div>
                @if($complaint->order_number)
                    <a href="{{ route('order.status', $complaint->order_number) }}"
                        class="flex-shrink-0 flex items-center gap-1.5 text-sm text-gray-500 hover:text-black transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                        </svg>
                        Lihat Pesanan
                    </a>
                @endif
            </div>

            {{-- Status Timeline --}}
            <div class="mt-5 pt-5 border-t border-gray-100">
                <div class="flex items-center gap-0">
                    @php
                        $steps = [
                            ['key' => 'open',      'label' => 'Dikirim'],
                            ['key' => 'in_review', 'label' => 'Ditinjau'],
                            ['key' => 'resolved',  'label' => 'Selesai'],
                        ];
                        $statusOrder = ['open' => 0, 'in_review' => 1, 'resolved' => 2, 'closed' => 2];
                        $currentStep = $statusOrder[$complaint->status] ?? 0;
                    @endphp
                    @foreach($steps as $i => $step)
                        <div class="flex items-center {{ $i < count($steps) - 1 ? 'flex-1' : '' }}">
                            <div class="flex flex-col items-center">
                                <div class="w-7 h-7 rounded-full flex items-center justify-center text-xs font-bold
                                    {{ $i <= $currentStep ? 'bg-black text-white' : 'bg-gray-200 text-gray-400' }}">
                                    @if($i < $currentStep)
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                        </svg>
                                    @else
                                        {{ $i + 1 }}
                                    @endif
                                </div>
                                <span class="text-xs mt-1.5 font-medium
                                    {{ $i <= $currentStep ? 'text-gray-800' : 'text-gray-400' }}">
                                    {{ $step['label'] }}
                                </span>
                            </div>
                            @if($i < count($steps) - 1)
                                <div class="flex-1 h-0.5 mx-1 mb-4 {{ $i < $currentStep ? 'bg-black' : 'bg-gray-200' }}"></div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Conversation Thread --}}
        <div class="space-y-4">

            {{-- Customer Message --}}
            <div class="flex gap-3">
                <div class="w-9 h-9 rounded-full bg-black text-white flex items-center justify-center flex-shrink-0 text-sm font-bold">
                    {{ strtoupper(substr($complaint->customer->name, 0, 1)) }}
                </div>
                <div class="flex-1">
                    <div class="flex items-center gap-2 mb-1.5">
                        <span class="text-sm font-semibold text-gray-900">{{ $complaint->customer->name }}</span>
                        <span class="text-xs text-gray-400">{{ $complaint->created_at->diffForHumans() }}</span>
                        <span class="text-xs px-2 py-0.5 bg-gray-100 rounded-full text-gray-500">Pelanggan</span>
                    </div>
                    <div class="bg-white rounded-2xl rounded-tl-sm border border-gray-200 p-4">
                        <p class="text-sm text-gray-800 whitespace-pre-line leading-relaxed">{{ $complaint->message }}</p>
                    </div>
                </div>
            </div>

            {{-- Admin Reply --}}
            @if($complaint->admin_notes)
                <div class="flex gap-3 flex-row-reverse">
                    <div class="w-9 h-9 rounded-full bg-blue-600 text-white flex items-center justify-center flex-shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                    </div>
                    <div class="flex-1">
                        <div class="flex items-center justify-end gap-2 mb-1.5">
                            <span class="text-xs text-gray-400">{{ $complaint->updated_at->diffForHumans() }}</span>
                            <span class="text-sm font-semibold text-gray-900">Tim DeckLab</span>
                            <span class="text-xs px-2 py-0.5 bg-blue-100 rounded-full text-blue-700">Admin</span>
                        </div>
                        <div class="bg-blue-50 border border-blue-200 rounded-2xl rounded-tr-sm p-4">
                            <p class="text-sm text-gray-800 whitespace-pre-line leading-relaxed">{{ $complaint->admin_notes }}</p>
                        </div>
                    </div>
                </div>
            @else
                {{-- Awaiting reply state --}}
                <div class="flex items-center justify-center py-8">
                    <div class="text-center">
                        <div class="w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-3">
                            <svg class="w-5 h-5 text-gray-400 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                            </svg>
                        </div>
                        <p class="text-sm font-medium text-gray-600">Menunggu respons tim kami</p>
                        <p class="text-xs text-gray-400 mt-1">Kami akan merespons dalam 1×24 jam</p>
                    </div>
                </div>
            @endif

        </div>

        {{-- Action Buttons --}}
        <div class="mt-8 flex flex-wrap gap-3 justify-between">
            <a href="{{ route('customer.complaints') }}"
                class="flex items-center gap-2 px-5 py-2.5 border border-gray-300 text-gray-700 text-sm font-medium rounded-full hover:border-black transition-colors">
                ← Kembali ke Daftar
            </a>
            @if(!in_array($complaint->status, ['resolved', 'closed']))
                <a href="{{ route('customer.complaints.create') }}"
                    class="flex items-center gap-2 px-5 py-2.5 bg-black text-white text-sm font-semibold rounded-full hover:bg-gray-800 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Ajukan Komplain Lain
                </a>
            @endif
        </div>

    </div>

</body>
</html>
