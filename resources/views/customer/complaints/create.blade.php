<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajukan Komplain - DeckLab</title>
    <meta name="description" content="Ajukan komplain atau pertanyaan after-sales kepada tim DeckLab.">
    @vite('resources/css/app.css')
    <style>
        textarea { resize: vertical; }
        .char-counter { transition: color 0.2s; }
    </style>
</head>
<body class="bg-gray-50 text-black font-sans antialiased min-h-screen">

    {{-- Header --}}
    <header class="bg-white border-b border-gray-200">
        <div class="max-w-5xl mx-auto px-6 py-4 flex items-center justify-between">
            <a href="{{ route('customer.complaints') }}" class="flex items-center gap-2 text-gray-600 hover:text-gray-900 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
                <span class="text-sm font-medium">Kembali</span>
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

        {{-- Page Header --}}
        <div class="mb-8">
            <h1 class="text-2xl font-bold text-gray-900">Ajukan Komplain</h1>
            <p class="text-gray-500 mt-1 text-sm">Deskripsikan masalah Anda dan tim kami akan segera merespons dalam 1×24 jam.</p>
        </div>

        {{-- Error Messages --}}
        @if($errors->any())
            <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-700 rounded-xl text-sm">
                <p class="font-semibold mb-1">Terdapat kesalahan pada form:</p>
                @foreach($errors->all() as $error)
                    <p>• {{ $error }}</p>
                @endforeach
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            {{-- Form Column --}}
            <div class="lg:col-span-2">
                <form action="{{ route('customer.complaints.store') }}" method="POST" id="complaint-form" class="space-y-5">
                    @csrf

                    {{-- Order Number --}}
                    <div class="bg-white rounded-2xl border border-gray-200 p-6">
                        <h2 class="text-sm font-semibold text-gray-900 mb-4 flex items-center gap-2">
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                            </svg>
                            Pesanan Terkait <span class="text-gray-400 font-normal">(opsional)</span>
                        </h2>

                        @if($orders->isNotEmpty())
                            <div class="mb-3">
                                <label for="order_select" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">
                                    Pilih dari pesanan Anda
                                </label>
                                <select id="order_select" onchange="fillOrderNumber(this.value)"
                                    class="w-full px-4 py-3 border border-gray-200 rounded-xl bg-gray-50 focus:bg-white focus:ring-2 focus:ring-black focus:border-transparent outline-none transition text-sm">
                                    <option value="">— Pilih pesanan —</option>
                                    @foreach($orders as $order)
                                        <option value="{{ $order->order_number }}">
                                            #{{ $order->order_number }} — {{ $order->status_label }} — {{ $order->formatted_total }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="flex items-center gap-3 my-3">
                                <div class="flex-1 h-px bg-gray-100"></div>
                                <span class="text-xs text-gray-400">atau ketik manual</span>
                                <div class="flex-1 h-px bg-gray-100"></div>
                            </div>
                        @endif

                        <div>
                            <label for="order_number" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">
                                Nomor Pesanan
                            </label>
                            <input type="text" id="order_number" name="order_number"
                                value="{{ old('order_number') }}"
                                placeholder="Contoh: DL-20260708-0001"
                                class="w-full px-4 py-3 border border-gray-200 rounded-xl bg-gray-50 focus:bg-white focus:ring-2 focus:ring-black focus:border-transparent outline-none transition text-sm font-mono">
                        </div>
                    </div>

                    {{-- Subject & Message --}}
                    <div class="bg-white rounded-2xl border border-gray-200 p-6 space-y-5">
                        <h2 class="text-sm font-semibold text-gray-900 flex items-center gap-2">
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            </svg>
                            Detail Komplain
                        </h2>

                        <div>
                            <label for="subject" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">
                                Judul Komplain <span class="text-red-400">*</span>
                            </label>
                            <input type="text" id="subject" name="subject"
                                value="{{ old('subject') }}" required
                                placeholder="Ringkasan masalah Anda"
                                maxlength="255"
                                class="w-full px-4 py-3 border border-gray-200 rounded-xl bg-gray-50 focus:bg-white focus:ring-2 focus:ring-black focus:border-transparent outline-none transition text-sm">
                        </div>

                        <div>
                            <div class="flex items-center justify-between mb-1.5">
                                <label for="message" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                    Deskripsi Masalah <span class="text-red-400">*</span>
                                </label>
                                <span id="char-count" class="char-counter text-xs text-gray-400">0 / 5000</span>
                            </div>
                            <textarea id="message" name="message" rows="6" required
                                minlength="20" maxlength="5000"
                                oninput="updateCharCount(this)"
                                placeholder="Jelaskan masalah Anda secara detail: apa yang terjadi, kapan, dan apa yang Anda harapkan sebagai solusi..."
                                class="w-full px-4 py-3 border border-gray-200 rounded-xl bg-gray-50 focus:bg-white focus:ring-2 focus:ring-black focus:border-transparent outline-none transition text-sm">{{ old('message') }}</textarea>
                            <p class="text-xs text-gray-400 mt-1.5">Minimal 20 karakter. Semakin detail, semakin cepat kami bisa membantu.</p>
                        </div>
                    </div>

                    {{-- Submit --}}
                    <button type="submit" id="btn-submit-complaint"
                        class="w-full py-4 bg-black text-white font-bold text-sm rounded-full hover:bg-gray-800 transition-all hover:shadow-lg hover:-translate-y-0.5 active:translate-y-0 flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                        </svg>
                        Kirim Komplain
                    </button>
                </form>
            </div>

            {{-- Sidebar Info --}}
            <div class="lg:col-span-1 space-y-4">

                {{-- SLA Info --}}
                <div class="bg-white rounded-2xl border border-gray-200 p-5">
                    <h3 class="text-sm font-semibold text-gray-900 mb-3">Proses Penanganan</h3>
                    <div class="space-y-3">
                        <div class="flex items-start gap-3">
                            <div class="w-6 h-6 rounded-full bg-amber-100 flex items-center justify-center flex-shrink-0 mt-0.5">
                                <span class="text-xs font-bold text-amber-700">1</span>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-800">Menunggu Tinjauan</p>
                                <p class="text-xs text-gray-500">Komplain masuk ke sistem kami</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="w-6 h-6 rounded-full bg-blue-100 flex items-center justify-center flex-shrink-0 mt-0.5">
                                <span class="text-xs font-bold text-blue-700">2</span>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-800">Sedang Ditinjau</p>
                                <p class="text-xs text-gray-500">Tim kami memproses komplain Anda</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="w-6 h-6 rounded-full bg-green-100 flex items-center justify-center flex-shrink-0 mt-0.5">
                                <span class="text-xs font-bold text-green-700">3</span>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-800">Terselesaikan</p>
                                <p class="text-xs text-gray-500">Komplain berhasil diselesaikan</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Tips --}}
                <div class="bg-amber-50 border border-amber-200 rounded-2xl p-5">
                    <h3 class="text-sm font-semibold text-amber-900 mb-2 flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                        </svg>
                        Tips Komplain Efektif
                    </h3>
                    <ul class="space-y-1.5 text-xs text-amber-800">
                        <li class="flex items-start gap-1.5">
                            <span class="text-amber-500 mt-0.5">•</span>
                            Sertakan nomor pesanan untuk penanganan lebih cepat
                        </li>
                        <li class="flex items-start gap-1.5">
                            <span class="text-amber-500 mt-0.5">•</span>
                            Jelaskan masalah secara detail dan spesifik
                        </li>
                        <li class="flex items-start gap-1.5">
                            <span class="text-amber-500 mt-0.5">•</span>
                            Sebutkan solusi yang Anda harapkan
                        </li>
                    </ul>
                </div>

            </div>
        </div>
    </div>

    <script>
        function fillOrderNumber(value) {
            document.getElementById('order_number').value = value;
        }

        function updateCharCount(textarea) {
            const count = textarea.value.length;
            const counter = document.getElementById('char-count');
            counter.textContent = count + ' / 5000';
            counter.classList.toggle('text-red-500', count > 4500);
            counter.classList.toggle('text-gray-400', count <= 4500);
        }

        // Init char count
        const msgEl = document.getElementById('message');
        if (msgEl && msgEl.value) updateCharCount(msgEl);
    </script>

</body>
</html>
