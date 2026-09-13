<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Pesanan - Deck(LaB)</title>
    @vite('resources/css/app.css')
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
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
            <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-700 rounded-lg text-sm">
                {{ session('success') }}
            </div>
        @endif

        {{-- Success Header --}}
        <div class="text-center mb-6">
            <div class="w-16 h-16 bg-green-100 text-green-600 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
            </div>
            <h1 class="text-2xl font-bold text-gray-900 mb-2">Pesanan Berhasil Dibuat!</h1>
            <p class="text-gray-500">Nomor Pesanan:
                <span class="font-bold text-gray-900 text-lg">#{{ $order->order_number }}</span>
            </p>
        </div>

        {{-- Email Sent Notification --}}
        <div class="flex items-center gap-3 bg-blue-50 border border-blue-200 rounded-xl px-5 py-4 mb-8">
            <div class="flex-shrink-0 w-9 h-9 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
            </div>
            <div>
                <p class="text-sm font-semibold text-blue-800">Invoice telah dikirim ke email Anda</p>
                <p class="text-xs text-blue-600 mt-0.5">
                    Informasi pembayaran dikirimkan ke <strong>{{ $order->customer_email }}</strong>. Periksa juga folder Spam jika tidak ditemukan.
                </p>
            </div>
        </div>

        {{-- Order Summary --}}
        <div class="bg-white rounded-2xl border border-gray-200 p-6 mb-6">
            <h2 class="text-base font-semibold text-gray-900 mb-4">Detail Pesanan</h2>
            <div class="space-y-3 text-sm">
                <div class="flex justify-between">
                    <span class="text-gray-500">Nama</span>
                    <span class="text-gray-900 font-medium">{{ $order->customer_name }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">Email</span>
                    <span class="text-gray-900">{{ $order->customer_email }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">Telepon</span>
                    <span class="text-gray-900">{{ $order->customer_phone }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">Alamat</span>
                    <span class="text-gray-900 text-right max-w-[60%]">{{ $order->shipping_address }}</span>
                </div>
                <div class="flex justify-between pt-3 border-t border-gray-100">
                    <span class="text-gray-500">Subtotal</span>
                    <span class="text-gray-900">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">Ongkos Kirim</span>
                    <span class="text-gray-900">Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between pt-3 border-t border-gray-100">
                    <span class="text-gray-900 font-semibold text-base">Total</span>
                    <span class="text-gray-900 font-bold text-xl">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        {{-- Bank Transfer Info --}}
        @php
            $bankInfo = $order->bank_info;
        @endphp
        <div class="bg-white rounded-2xl border border-gray-200 p-6 mb-6">
            <h2 class="text-base font-semibold text-gray-900 mb-2">Instruksi Pembayaran</h2>
            <p class="text-sm text-gray-500 mb-4">Transfer ke rekening berikut sesuai jumlah total:</p>

            <div class="bg-gray-50 rounded-xl p-5 border border-gray-100 space-y-3">
                <div class="flex justify-between items-center">
                    <span class="text-sm text-gray-500">Bank</span>
                    <span class="font-bold text-gray-900">{{ $bankInfo['name'] }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-sm text-gray-500">No. Rekening</span>
                    <span class="font-bold text-gray-900 text-lg tracking-wider">{{ $bankInfo['account_number'] }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-sm text-gray-500">Atas Nama</span>
                    <span class="font-medium text-gray-900">{{ $bankInfo['account_name'] }}</span>
                </div>
                <div class="flex justify-between items-center pt-3 border-t border-gray-200">
                    <span class="text-sm text-gray-500">Jumlah Transfer</span>
                    <span class="font-bold text-black text-xl">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        {{-- Upload Payment Proof --}}
        @if($order->latestPayment && !$order->latestPayment->proof_image)
            <div class="bg-white rounded-2xl border border-gray-200 p-6 mb-6" x-data="{ preview: null }">
                <h2 class="text-base font-semibold text-gray-900 mb-2">Upload Bukti Pembayaran</h2>
                <p class="text-sm text-gray-500 mb-6">Setelah transfer, unggah bukti pembayaran untuk verifikasi.</p>

                <form action="{{ route('order.uploadProof', $order->order_number) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                    @csrf

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Bank Pengirim</label>
                            <input type="text" name="sender_bank" placeholder="Contoh: BCA, Mandiri, BRI"
                                class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-black focus:border-black outline-none transition text-sm" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Pemilik Rekening</label>
                            <input type="text" name="sender_name" placeholder="Nama di rekening Anda"
                                class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-black focus:border-black outline-none transition text-sm" required>
                        </div>
                    </div>

                    {{-- File Upload with Preview --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Foto Bukti Transfer (JPG/PNG, max 2MB)</label>

                        <div class="relative border-2 border-dashed border-gray-300 rounded-xl p-6 text-center hover:border-gray-400 transition-colors cursor-pointer"
                             onclick="document.getElementById('proofFileInput').click()">

                            {{-- Preview --}}
                            <template x-if="preview">
                                <div class="mb-4">
                                    <img :src="preview" alt="Preview" class="max-h-48 mx-auto rounded-lg shadow-sm">
                                </div>
                            </template>

                            {{-- Upload Icon --}}
                            <div x-show="!preview">
                                <svg class="w-10 h-10 text-gray-400 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                        d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                                </svg>
                                <p class="text-sm text-gray-600">Klik untuk memilih foto</p>
                                <p class="text-xs text-gray-400 mt-1">atau seret file ke sini</p>
                            </div>

                            <p x-show="preview" class="text-xs text-gray-500 mt-2">Klik untuk mengganti foto</p>
                        </div>

                        <input type="file" id="proofFileInput" name="proof_image" accept="image/jpeg,image/png" class="hidden" required
                            @change="const file = $event.target.files[0]; if(file) { const reader = new FileReader(); reader.onload = (e) => preview = e.target.result; reader.readAsDataURL(file); }">
                    </div>

                    @if($errors->any())
                        <div class="p-3 bg-red-50 border border-red-200 rounded-lg">
                            @foreach($errors->all() as $error)
                                <p class="text-red-600 text-sm">{{ $error }}</p>
                            @endforeach
                        </div>
                    @endif

                    <button type="submit"
                        class="w-full py-4 bg-black text-white font-semibold text-sm rounded-full hover:bg-gray-800 transition-colors flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                        </svg>
                        Kirim Bukti Pembayaran
                    </button>
                </form>
            </div>

        @elseif($order->latestPayment && $order->latestPayment->proof_image)
            {{-- Payment Proof Already Uploaded --}}
            <div class="bg-white rounded-2xl border border-gray-200 p-6 mb-6">
                <div class="text-center">
                    <div class="w-14 h-14 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Bukti Pembayaran Terkirim</h3>
                    <p class="text-sm text-gray-500 mb-4">
                        Bukti pembayaran Anda sedang diverifikasi oleh tim kami.
                        Kami akan memperbarui status pesanan Anda segera.
                    </p>

                    {{-- Show uploaded proof --}}
                    <div class="mt-4">
                        <img src="{{ asset('storage/'.$order->latestPayment->proof_image) }}" alt="Bukti Pembayaran"
                            class="max-h-48 mx-auto rounded-lg border border-gray-200 shadow-sm">
                        <p class="text-xs text-gray-400 mt-2">Diunggah pada: {{ $order->latestPayment->paid_at->format('d M Y, H:i') }}</p>
                    </div>
                </div>
            </div>
        @endif

        {{-- Status Badge --}}
        <div class="bg-white rounded-2xl border border-gray-200 p-6 mb-6">
            <h2 class="text-base font-semibold text-gray-900 mb-4">Status Pesanan</h2>
            <div class="flex items-center gap-3">
                @php
                    $statusColors = [
                        'pending' => 'bg-amber-100 text-amber-800',
                        'confirmed' => 'bg-blue-100 text-blue-800',
                        'in_production' => 'bg-purple-100 text-purple-800',
                        'shipped' => 'bg-green-100 text-green-800',
                        'delivered' => 'bg-green-200 text-green-900',
                        'cancelled' => 'bg-red-100 text-red-800',
                    ];
                    $color = $statusColors[$order->status] ?? 'bg-gray-100 text-gray-800';
                @endphp
                <span class="px-4 py-2 rounded-full text-sm font-medium {{ $color }}">
                    {{ $order->status_label }}
                </span>
            </div>
        </div>

        {{-- Back to Home --}}
        <div class="text-center mt-8">
            <a href="{{ route('home') }}"
               class="inline-flex items-center gap-2 text-gray-600 hover:text-gray-900 font-medium text-sm transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
                Kembali ke Beranda
            </a>
        </div>

        {{-- Save Order Number Reminder / Create Account CTA --}}
        @if(Auth::guard('customer')->check())
            {{-- Logged-in: Link to orders dashboard --}}
            <div class="mt-8 bg-green-50 rounded-xl p-5 border border-green-200">
                <div class="flex items-start gap-3">
                    <svg class="w-5 h-5 text-green-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    <div>
                        <p class="text-sm text-green-800 font-medium">Pesanan tercatat di akun Anda!</p>
                        <p class="text-sm text-green-700 mt-1">
                            Anda bisa melacak semua pesanan dari dashboard.
                            <a href="{{ route('customer.orders') }}" class="font-semibold underline hover:no-underline">Lihat Pesanan Saya →</a>
                        </p>
                    </div>
                </div>
            </div>
        @else
            {{-- Guest: CTA to create account --}}
            <div class="mt-8 bg-gray-900 rounded-2xl p-6 text-white">
                <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                    <div>
                        <h3 class="font-semibold text-lg mb-1">Buat akun untuk melacak pesanan</h3>
                        <p class="text-sm text-gray-300">
                            Lacak semua pesanan, checkout lebih cepat, dan simpan alamat pengiriman.
                        </p>
                    </div>
                    <a href="{{ route('customer.register') }}"
                       class="px-6 py-3 bg-white text-black font-semibold text-sm rounded-full hover:bg-gray-100 transition-colors flex-shrink-0">
                        Buat Akun Gratis
                    </a>
                </div>
            </div>

            {{-- Also show order number reminder for guests --}}
            <div class="mt-4 bg-amber-50 rounded-xl p-4 border border-amber-200 text-center">
                <p class="text-sm text-amber-800">
                    <strong>Penting:</strong> Simpan nomor pesanan <strong>#{{ $order->order_number }}</strong> untuk melacak status pesanan Anda.
                </p>
            </div>
        @endif

    </div>

    {{-- WhatsApp After Sales Button --}}
    <x-whatsapp-button />

</body>
</html>
