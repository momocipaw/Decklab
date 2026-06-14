<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Deck(LaB)</title>
    @vite('resources/css/app.css')
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>

<body class="bg-gray-50 min-h-screen font-sans antialiased">

    {{-- Header --}}
    <header class="bg-white border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-3 text-gray-700 hover:text-gray-900 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
                <span class="text-sm font-medium">Kembali</span>
            </a>
            <a href="{{ route('home') }}">
                <img src="{{ asset('images/decklab_logo.svg') }}" alt="DeckLab" class="h-8 object-contain" />
            </a>
            <div class="w-20"></div>
        </div>
    </header>

    {{-- Main Content --}}
    <div class="max-w-7xl mx-auto px-6 py-8 lg:py-12">

        @if(session('success'))
            <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-700 rounded-lg text-sm">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-700 rounded-lg text-sm">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-700 rounded-lg text-sm">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        @if($cartItems->isEmpty())
            {{-- Empty Cart State --}}
            <div class="flex flex-col items-center justify-center py-24">
                <svg class="w-24 h-24 text-gray-300 mb-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                        d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z">
                    </path>
                </svg>
                <h3 class="text-2xl font-medium text-gray-400 mb-2">Keranjang Kosong</h3>
                <p class="text-gray-500 mb-8">Belum ada produk yang ditambahkan.</p>
                <a href="{{ route('home') }}"
                   class="px-8 py-3 bg-black text-white text-sm font-medium rounded-full hover:bg-gray-800 transition-colors">
                    Mulai Belanja
                </a>
            </div>
        @else
            {{-- Login Banner for Guests --}}
            @if(!Auth::guard('customer')->check())
                <div class="mb-6 p-4 bg-gray-50 border border-gray-200 rounded-xl flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-gray-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <p class="text-sm text-gray-600">
                            <a href="{{ route('customer.login') }}" class="font-semibold text-black hover:underline">Masuk</a>
                            untuk data checkout otomatis terisi, atau lanjutkan sebagai guest.
                        </p>
                    </div>
                    <a href="{{ route('customer.login') }}"
                       class="px-4 py-2 bg-black text-white text-xs font-medium rounded-full hover:bg-gray-800 transition-colors flex-shrink-0">
                        Masuk
                    </a>
                </div>
            @endif

            @php
                $customer = Auth::guard('customer')->user();
            @endphp

            <form action="{{ route('checkout.process') }}" method="POST" x-data="{ selectedBank: 'bca' }">
                @csrf
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-start">

                    {{-- Left Panel: Forms --}}
                    <div class="space-y-8">

                        {{-- Contact Section --}}
                        <div class="bg-white rounded-xl p-6 border border-gray-200">
                            <h2 class="text-lg font-semibold text-gray-900 mb-4">Informasi Kontak</h2>
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                                    <input type="text" name="customer_name" placeholder="Nama lengkap"
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-black focus:border-black outline-none transition text-sm"
                                        value="{{ old('customer_name', $customer->name ?? '') }}" required>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                                    <input type="email" name="customer_email" placeholder="email@contoh.com"
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-black focus:border-black outline-none transition text-sm"
                                        value="{{ old('customer_email', $customer->email ?? '') }}" required>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Nomor Telepon</label>
                                    <input type="tel" name="customer_phone" placeholder="08xxxxxxxxxx"
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-black focus:border-black outline-none transition text-sm"
                                        value="{{ old('customer_phone', $customer->phone ?? '') }}" required>
                                </div>
                            </div>
                        </div>

                        {{-- Delivery Section --}}
                        <div class="bg-white rounded-xl p-6 border border-gray-200">
                            <h2 class="text-lg font-semibold text-gray-900 mb-4">Alamat Pengiriman</h2>
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Zona Pengiriman</label>
                                    <input type="text" name="shipping_zone" placeholder="Kota / Kecamatan"
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-black focus:border-black outline-none transition text-sm"
                                        value="{{ old('shipping_zone', $customer->shipping_zone ?? '') }}" required>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Alamat Lengkap</label>
                                    <textarea name="shipping_address" placeholder="Jalan, RT/RW, Kelurahan, Kecamatan" rows="3"
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-black focus:border-black outline-none transition text-sm resize-none" required>{{ old('shipping_address', $customer->address ?? '') }}</textarea>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Catatan Pengiriman (Opsional)</label>
                                    <textarea name="delivery_notes" placeholder="Catatan untuk kurir..." rows="2"
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-black focus:border-black outline-none transition text-sm resize-none">{{ old('delivery_notes') }}</textarea>
                                </div>
                            </div>
                        </div>

                        {{-- Payment Method Section: Bank Transfer Only --}}
                        <div class="bg-white rounded-xl p-6 border border-gray-200">
                            <h2 class="text-lg font-semibold text-gray-900 mb-2">Metode Pembayaran</h2>
                            <p class="text-sm text-gray-500 mb-6">Transfer bank — pilih rekening tujuan</p>

                            <div class="space-y-3">
                                {{-- Bank Mandiri --}}
                                <label class="flex items-center gap-4 p-4 border rounded-xl cursor-pointer transition-all duration-200"
                                       :class="selectedBank === 'mandiri' ? 'border-black bg-gray-50 ring-1 ring-black' : 'border-gray-200 hover:border-gray-400'">
                                    <input type="radio" name="bank_destination" value="mandiri" class="sr-only" x-model="selectedBank">
                                    <div class="w-5 h-5 rounded-full border-2 flex items-center justify-center flex-shrink-0"
                                         :class="selectedBank === 'mandiri' ? 'border-black' : 'border-gray-300'">
                                        <div class="w-2.5 h-2.5 rounded-full bg-black" x-show="selectedBank === 'mandiri'" x-transition></div>
                                    </div>
                                    <div class="flex-1">
                                        <div class="font-semibold text-gray-900">Bank Mandiri</div>
                                        <div class="text-xs text-gray-500">No. Rekening: 1370-0123-4567-89</div>
                                        <div class="text-xs text-gray-500">a.n. PT. DeckLab Indonesia</div>
                                    </div>
                                </label>

                                {{-- Bank BCA --}}
                                <label class="flex items-center gap-4 p-4 border rounded-xl cursor-pointer transition-all duration-200"
                                       :class="selectedBank === 'bca' ? 'border-black bg-gray-50 ring-1 ring-black' : 'border-gray-200 hover:border-gray-400'">
                                    <input type="radio" name="bank_destination" value="bca" class="sr-only" x-model="selectedBank" checked>
                                    <div class="w-5 h-5 rounded-full border-2 flex items-center justify-center flex-shrink-0"
                                         :class="selectedBank === 'bca' ? 'border-black' : 'border-gray-300'">
                                        <div class="w-2.5 h-2.5 rounded-full bg-black" x-show="selectedBank === 'bca'" x-transition></div>
                                    </div>
                                    <div class="flex-1">
                                        <div class="font-semibold text-gray-900">Bank BCA</div>
                                        <div class="text-xs text-gray-500">No. Rekening: 012-345-6789</div>
                                        <div class="text-xs text-gray-500">a.n. PT. DeckLab Indonesia</div>
                                    </div>
                                </label>

                                {{-- Bank BRI --}}
                                <label class="flex items-center gap-4 p-4 border rounded-xl cursor-pointer transition-all duration-200"
                                       :class="selectedBank === 'bri' ? 'border-black bg-gray-50 ring-1 ring-black' : 'border-gray-200 hover:border-gray-400'">
                                    <input type="radio" name="bank_destination" value="bri" class="sr-only" x-model="selectedBank">
                                    <div class="w-5 h-5 rounded-full border-2 flex items-center justify-center flex-shrink-0"
                                         :class="selectedBank === 'bri' ? 'border-black' : 'border-gray-300'">
                                        <div class="w-2.5 h-2.5 rounded-full bg-black" x-show="selectedBank === 'bri'" x-transition></div>
                                    </div>
                                    <div class="flex-1">
                                        <div class="font-semibold text-gray-900">Bank BRI</div>
                                        <div class="text-xs text-gray-500">No. Rekening: 0987-01-012345-56-7</div>
                                        <div class="text-xs text-gray-500">a.n. PT. DeckLab Indonesia</div>
                                    </div>
                                </label>
                            </div>
                        </div>

                    </div>

                    {{-- Right Panel: Cart Summary --}}
                    <div class="lg:sticky lg:top-6">
                        <div class="bg-[#1a1a2e] rounded-2xl p-6 text-white">

                            <h3 class="text-lg font-semibold mb-6">Ringkasan Pesanan</h3>

                            {{-- Cart Items --}}
                            <div class="space-y-4 mb-6 max-h-[400px] overflow-y-auto pr-1">
                                @foreach($cartItems as $item)
                                    <div class="flex gap-4 p-3 bg-white/5 rounded-xl">
                                        {{-- Product Image --}}
                                        <div class="w-16 h-16 bg-white/10 rounded-lg overflow-hidden flex-shrink-0 flex items-center justify-center">
                                            @if($item->product && $item->product->image)
                                                <img src="{{ asset('storage/'.$item->product->image) }}" alt="{{ $item->product_name }}"
                                                    class="w-full h-full object-contain">
                                            @else
                                                @php
                                                    $fallbackImages = [
                                                        'deck' => 'images/deck_size.jpeg',
                                                        'wheel' => 'images/wheels.jpg',
                                                        'truck' => 'images/trucks.jpg',
                                                        'griptape' => 'images/griptape.jpg',
                                                    ];
                                                    $fallback = $fallbackImages[$item->product_type] ?? 'images/deck_size.jpeg';
                                                @endphp
                                                <img src="{{ asset($fallback) }}" alt="{{ $item->product_name }}"
                                                    class="w-full h-full object-contain">
                                            @endif
                                        </div>

                                        {{-- Product Details --}}
                                        <div class="flex-1 min-w-0">
                                            <h4 class="text-sm font-medium text-white truncate">{{ $item->product_name }}</h4>
                                            <p class="text-xs text-gray-400 capitalize">{{ $item->product_type }} × {{ $item->quantity }}</p>

                                            @if($item->product_type === 'truck' && isset($item->customization['size']))
                                                <span class="inline-block mt-1 px-2 py-0.5 bg-white/10 text-white text-xs rounded-full">
                                                    Size {{ $item->customization['size'] }}
                                                </span>
                                            @endif

                                            @if($item->customization)
                                                @if(isset($item->customization['color']))
                                                    <span class="text-xs text-gray-400">Warna: {{ $item->customization['color'] }}</span>
                                                @endif
                                                @if(isset($item->customization['effect']) && $item->customization['effect'] === 'glossy')
                                                    <span class="text-xs text-amber-400 block">+ Glossy</span>
                                                @endif
                                            @endif

                                            <div class="flex justify-between items-center mt-2">
                                                <span class="text-sm font-medium text-white">Rp {{ number_format($item->total_price, 0, ',', '.') }}</span>
                                                {{-- Remove Button --}}
                                                <button type="button" onclick="removeCartItem({{ $item->index }}, this)"
                                                    class="text-xs text-red-400 hover:text-red-300 transition-colors">Hapus</button>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            {{-- Remove Script --}}
                            <script>
                                function removeCartItem(index, btn) {
                                    if (!confirm('Hapus item ini dari keranjang?')) return;
                                    const token = document.querySelector('meta[name="csrf-token"]').content;
                                    fetch('/cart/' + index, {
                                        method: 'DELETE',
                                        headers: {
                                            'X-CSRF-TOKEN': token,
                                            'Accept': 'application/json',
                                        },
                                    }).then(r => {
                                        if (r.ok || r.status === 302) {
                                            const card = btn.closest('.flex.gap-4');
                                            if (card) {
                                                card.style.transition = 'opacity 0.3s, transform 0.3s';
                                                card.style.opacity = '0';
                                                card.style.transform = 'translateX(20px)';
                                                setTimeout(() => location.reload(), 350);
                                            } else {
                                                location.reload();
                                            }
                                        }
                                    }).catch(() => location.reload());
                                }
                            </script>

                            {{-- Price Summary --}}
                            <div class="border-t border-white/10 pt-4 space-y-3">
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-400">Subtotal</span>
                                    <span class="text-white">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                                </div>
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-400">Ongkos Kirim</span>
                                    <span class="text-white">Rp {{ number_format($shipping, 0, ',', '.') }}</span>
                                </div>
                                <div class="flex justify-between items-center pt-3 border-t border-white/10">
                                    <span class="text-white font-semibold text-lg">Total</span>
                                    <span class="text-white font-bold text-2xl">Rp {{ number_format($total, 0, ',', '.') }}</span>
                                </div>
                            </div>

                            {{-- Place Order Button --}}
                            <button type="submit"
                                class="w-full mt-6 py-4 bg-white text-black font-semibold text-sm rounded-full hover:bg-gray-100 transition-colors flex items-center justify-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7"></path>
                                </svg>
                                Buat Pesanan
                            </button>

                            <p class="text-xs text-gray-500 text-center leading-relaxed mt-4">
                                Dengan membuat pesanan, Anda menyetujui Syarat & Ketentuan kami.
                            </p>

                        </div>
                    </div>

                </div>
            </form>
        @endif

    </div>

    {{-- WhatsApp After Sales Button --}}
    <x-whatsapp-button />

</body>

</html>