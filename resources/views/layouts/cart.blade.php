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

            {{--
                Alpine.js state untuk:
                - provinces / cities list
                - selected province/city/courier/service
                - shipping cost & ETD result
                - loading states
            --}}
            <form action="{{ route('checkout.process') }}" method="POST"
                  x-data="checkoutForm()"
                  x-init="init()"
                  @submit.prevent="submitOrder($el)">

                @csrf

                {{-- Hidden fields yang akan diisi oleh Alpine --}}
                <input type="hidden" name="destination_city_id" x-bind:value="selectedCityId">
                <input type="hidden" name="courier"             x-bind:value="selectedCourier">
                <input type="hidden" name="shipping_service"    x-bind:value="selectedService">
                <input type="hidden" name="shipping_zone"       x-bind:value="selectedCityLabel">

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-start">

                    {{-- ===== LEFT PANEL ===== --}}
                    <div class="space-y-8">

                        {{-- Kontak --}}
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

                        {{-- Alamat Pengiriman --}}
                        <div class="bg-white rounded-xl p-6 border border-gray-200">
                            <h2 class="text-lg font-semibold text-gray-900 mb-4">Alamat Pengiriman</h2>
                            <div class="space-y-4">

                                {{-- Provinsi --}}
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Provinsi</label>
                                    <div class="relative">
                                        <select id="province-select"
                                            x-model="selectedProvinceId"
                                            @change="onProvinceChange()"
                                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-black focus:border-black outline-none transition text-sm appearance-none bg-white"
                                            :disabled="loadingProvinces">
                                            <option value="" x-text="loadingProvinces ? 'Memuat provinsi...' : '-- Pilih Provinsi --'"></option>
                                            <template x-for="prov in provinces" :key="prov.province_id">
                                                <option :value="prov.province_id" x-text="prov.province"></option>
                                            </template>
                                        </select>
                                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3">
                                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                            </svg>
                                        </div>
                                    </div>
                                </div>

                                {{-- Kota/Kabupaten --}}
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Kota / Kabupaten</label>
                                    <div class="relative">
                                        <select id="city-select"
                                            x-model="selectedCityId"
                                            @change="onCityChange()"
                                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-black focus:border-black outline-none transition text-sm appearance-none bg-white"
                                            :disabled="!selectedProvinceId || loadingCities">
                                            <option value="" x-text="!selectedProvinceId ? 'Pilih provinsi dulu' : (loadingCities ? 'Memuat kota...' : '-- Pilih Kota --')"></option>
                                            <template x-for="city in cities" :key="city.city_id">
                                                <option :value="city.city_id" x-text="city.type + ' ' + city.city_name"></option>
                                            </template>
                                        </select>
                                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3">
                                            <svg x-show="loadingCities" class="w-4 h-4 text-gray-400 animate-spin" fill="none" viewBox="0 0 24 24">
                                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                                            </svg>
                                            <svg x-show="!loadingCities" class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                            </svg>
                                        </div>
                                    </div>
                                </div>

                                {{-- Kurir --}}
                                <div x-show="selectedCityId" x-transition>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Pilih Kurir</label>
                                    <div class="relative">
                                        <select id="courier-select"
                                            x-model="selectedCourier"
                                            @change="resetShipping()"
                                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-black focus:border-black outline-none transition text-sm appearance-none bg-white">
                                            <option value="">-- Pilih Kurir --</option>
                                            @foreach($availableCouriers as $code => $label)
                                                <option value="{{ $code }}">{{ $label }}</option>
                                            @endforeach
                                        </select>
                                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3">
                                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                            </svg>
                                        </div>
                                    </div>
                                </div>

                                {{-- Tombol Cek Ongkir --}}
                                <div x-show="selectedCourier && selectedCityId" x-transition>
                                    <button type="button"
                                        @click="checkOngkir()"
                                        :disabled="loadingCost"
                                        class="w-full py-3 bg-black text-white text-sm font-medium rounded-lg hover:bg-gray-800 transition-colors flex items-center justify-center gap-2 disabled:opacity-60">
                                        <svg x-show="loadingCost" class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                                        </svg>
                                        <svg x-show="!loadingCost" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 11h.01M12 11h.01M15 11h.01M4 19h16a2 2 0 002-2V7a2 2 0 00-2-2H4a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                        </svg>
                                        <span x-text="loadingCost ? 'Menghitung...' : 'Cek Ongkir'"></span>
                                    </button>
                                </div>

                                {{-- Error ongkir --}}
                                <div x-show="shippingError" x-transition class="p-3 bg-red-50 border border-red-200 rounded-lg">
                                    <p class="text-sm text-red-600" x-text="shippingError"></p>
                                </div>

                                {{-- Pilih Layanan --}}
                                <div x-show="shippingServices.length > 0" x-transition>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Pilih Layanan</label>
                                    <div class="space-y-2">
                                        <template x-for="svc in shippingServices" :key="svc.service">
                                            <label class="flex items-center gap-4 p-3 border rounded-xl cursor-pointer transition-all duration-200"
                                                   :class="selectedService === svc.service ? 'border-black bg-gray-50 ring-1 ring-black' : 'border-gray-200 hover:border-gray-400'"
                                                   @click="selectService(svc)">
                                                <div class="w-5 h-5 rounded-full border-2 flex items-center justify-center flex-shrink-0"
                                                     :class="selectedService === svc.service ? 'border-black' : 'border-gray-300'">
                                                    <div class="w-2.5 h-2.5 rounded-full bg-black transition-transform duration-150"
                                                         x-show="selectedService === svc.service" x-transition></div>
                                                </div>
                                                <div class="flex-1">
                                                    <div class="flex items-center justify-between">
                                                        <span class="font-semibold text-sm text-gray-900" x-text="svc.service + ' — ' + svc.description"></span>
                                                        <span class="font-bold text-sm text-black" x-text="'Rp ' + svc.cost.toLocaleString('id-ID')"></span>
                                                    </div>
                                                    <p class="text-xs text-gray-500 mt-0.5" x-text="'Estimasi ' + svc.etd + ' hari'"></p>
                                                </div>
                                            </label>
                                        </template>
                                    </div>
                                </div>

                                {{-- Alamat Lengkap --}}
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Alamat Lengkap</label>
                                    <textarea name="shipping_address" placeholder="Jalan, RT/RW, Kelurahan, Kecamatan" rows="3"
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-black focus:border-black outline-none transition text-sm resize-none" required>{{ old('shipping_address', $customer->address ?? '') }}</textarea>
                                </div>

                                {{-- Catatan --}}
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Catatan Pengiriman (Opsional)</label>
                                    <textarea name="delivery_notes" placeholder="Catatan untuk kurir..." rows="2"
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-black focus:border-black outline-none transition text-sm resize-none">{{ old('delivery_notes') }}</textarea>
                                </div>
                            </div>
                        </div>

                        {{-- Metode Pembayaran --}}
                        <div class="bg-white rounded-xl p-6 border border-gray-200" x-data="{ selectedBank: 'bca' }">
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

                    {{-- ===== RIGHT PANEL: Cart Summary ===== --}}
                    <div class="lg:sticky lg:top-6">
                        <div class="bg-[#1a1a2e] rounded-2xl p-6 text-white">

                            <h3 class="text-lg font-semibold mb-6">Ringkasan Pesanan</h3>

                            {{-- Cart Items --}}
                            <div id="cart-items-list" class="space-y-4 mb-6 max-h-[400px] overflow-y-auto pr-1">
                                @foreach($cartItems as $item)
                                    <div class="flex gap-4 p-3 bg-white/5 rounded-xl cart-item-card" data-price="{{ $item->total_price }}">
                                        {{-- Product Image --}}
                                        <div class="w-16 h-16 bg-white/10 rounded-lg overflow-hidden flex-shrink-0 flex items-center justify-center">
                                            @if($item->product && $item->product->image)
                                                <img src="{{ asset('storage/'.$item->product->image) }}" alt="{{ $item->product_name }}"
                                                    class="w-full h-full object-contain">
                                            @else
                                                @php
                                                    $fallbackImages = [
                                                        'deck'     => 'images/deck_size.jpeg',
                                                        'wheel'    => 'images/wheels.jpg',
                                                        'truck'    => 'images/trucks.jpg',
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
                                            <p class="text-xs text-gray-400 capitalize">{{ $item->product_type }}</p>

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

                                            {{-- Quantity Control --}}
                                            <div class="flex items-center justify-between mt-2">
                                                <div class="flex items-center gap-1 bg-white/10 rounded-lg overflow-hidden">
                                                    <button type="button"
                                                        id="qty-dec-{{ $item->index }}"
                                                        onclick="changeQty({{ $item->index }}, -1, this)"
                                                        class="qty-btn w-7 h-7 flex items-center justify-center text-white hover:bg-white/20 transition-colors disabled:opacity-30 disabled:cursor-not-allowed text-base font-bold leading-none"
                                                        {{ $item->quantity <= 1 ? 'disabled' : '' }}>−</button>

                                                    <span id="qty-val-{{ $item->index }}"
                                                        class="text-sm font-semibold text-white w-6 text-center select-none">{{ $item->quantity }}</span>

                                                    <button type="button"
                                                        id="qty-inc-{{ $item->index }}"
                                                        onclick="changeQty({{ $item->index }}, 1, this)"
                                                        class="qty-btn w-7 h-7 flex items-center justify-center text-white hover:bg-white/20 transition-colors disabled:opacity-30 disabled:cursor-not-allowed text-base font-bold leading-none"
                                                        {{ $item->quantity >= 10 ? 'disabled' : '' }}>+</button>
                                                </div>

                                                {{-- Price & Remove --}}
                                                <div class="flex flex-col items-end gap-1">
                                                    <span id="item-price-{{ $item->index }}"
                                                        class="text-sm font-semibold text-white"
                                                        data-unit="{{ $item->unit_price + (isset($item->customization['effect_price']) ? $item->customization['effect_price'] : 0) }}">Rp {{ number_format($item->total_price, 0, ',', '.') }}</span>
                                                    <button type="button" onclick="removeCartItem({{ $item->index }}, this)"
                                                        class="text-xs text-red-400 hover:text-red-300 transition-colors">Hapus</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            {{-- Quantity & Remove Scripts --}}
                            <script>
                                /**
                                 * Ubah kuantitas item di cart via AJAX (PATCH /cart/{index}).
                                 * Langsung update harga item + subtotal di DOM.
                                 */
                                function changeQty(index, delta, btn) {
                                    const qtyEl  = document.getElementById('qty-val-' + index);
                                    const decBtn = document.getElementById('qty-dec-' + index);
                                    const incBtn = document.getElementById('qty-inc-' + index);
                                    const priceEl = document.getElementById('item-price-' + index);
                                    const card    = btn.closest('.cart-item-card');

                                    let currentQty = parseInt(qtyEl.textContent);
                                    let newQty = currentQty + delta;

                                    if (newQty < 1 || newQty > 10) return;

                                    // Optimistic UI update
                                    qtyEl.textContent   = newQty;
                                    decBtn.disabled     = newQty <= 1;
                                    incBtn.disabled     = newQty >= 10;

                                    // Update item price display immediately
                                    const unitPrice = parseFloat(priceEl.dataset.unit || 0);
                                    const newItemTotal = unitPrice * newQty;
                                    priceEl.textContent = 'Rp ' + Math.round(newItemTotal).toLocaleString('id-ID');

                                    // Update card's data-price so subtotal calc works
                                    if (card) card.dataset.price = newItemTotal;

                                    // Recalculate and update subtotal from all remaining items
                                    let subtotal = 0;
                                    document.querySelectorAll('.cart-item-card').forEach(el => {
                                        subtotal += parseFloat(el.dataset.price || 0);
                                    });
                                    const subtotalEl = document.getElementById('cart-subtotal');
                                    if (subtotalEl) subtotalEl.textContent = 'Rp ' + Math.round(subtotal).toLocaleString('id-ID');
                                    window.dispatchEvent(new CustomEvent('cart-subtotal-updated', { detail: { subtotal } }));

                                    // PATCH request to persist the change
                                    const token = document.querySelector('meta[name="csrf-token"]').content;
                                    fetch('/cart/' + index, {
                                        method: 'PATCH',
                                        headers: {
                                            'X-CSRF-TOKEN': token,
                                            'Content-Type': 'application/json',
                                            'Accept': 'application/json',
                                        },
                                        body: JSON.stringify({ quantity: newQty }),
                                    }).catch(err => {
                                        // Rollback on failure
                                        console.error('Gagal update quantity:', err);
                                        qtyEl.textContent = currentQty;
                                        decBtn.disabled   = currentQty <= 1;
                                        incBtn.disabled   = currentQty >= 10;
                                        const rollbackTotal = unitPrice * currentQty;
                                        priceEl.textContent = 'Rp ' + Math.round(rollbackTotal).toLocaleString('id-ID');
                                        if (card) card.dataset.price = rollbackTotal;
                                    });
                                }

                                function removeCartItem(index, btn) {
                                    if (!confirm('Hapus item ini dari keranjang?')) return;

                                    const token = document.querySelector('meta[name="csrf-token"]').content;
                                    const card  = btn.closest('.cart-item-card');

                                    // Optimistic UI: langsung sembunyikan/animasikan keluar
                                    if (card) {
                                        card.style.transition = 'opacity 0.25s ease, transform 0.25s ease';
                                        card.style.opacity   = '0';
                                        card.style.transform = 'translateX(24px)';
                                    }

                                    fetch('/cart/' + index, {
                                        method:  'DELETE',
                                        headers: { 
                                            'X-CSRF-TOKEN': token, 
                                            'Accept': 'application/json',
                                            'Content-Type': 'application/json'
                                        },
                                    })
                                    .then(r => {
                                        if (r.ok) {
                                            return r.json();
                                        }
                                        throw new Error('Gagal menghapus item');
                                    })
                                    .then(json => {
                                        if (json.success) {
                                            // Jika keranjang benar-benar kosong, langsung reload agar Blade merender status kosong asli
                                            if (json.cart_count === 0) {
                                                location.reload();
                                                return;
                                            }

                                            // Hapus elemen dari DOM setelah animasi selesai
                                            setTimeout(() => {
                                                if (card) card.remove();

                                                // Update index onclick pada sisa item
                                                const remaining = document.querySelectorAll('.cart-item-card');
                                                remaining.forEach((itemCard, newIndex) => {
                                                    const removeBtn = itemCard.querySelector('button[onclick^="removeCartItem"]');
                                                    if (removeBtn) {
                                                        removeBtn.setAttribute('onclick', `removeCartItem(${newIndex}, this)`);
                                                    }
                                                });

                                                // Recalculate subtotal dari sisa item
                                                let subtotal = 0;
                                                remaining.forEach(el => {
                                                    subtotal += parseFloat(el.dataset.price || 0);
                                                });

                                                // Update elemen subtotal
                                                const subtotalEl = document.getElementById('cart-subtotal');
                                                const totalEl    = document.getElementById('cart-total-display');
                                                if (subtotalEl) subtotalEl.textContent = 'Rp ' + subtotal.toLocaleString('id-ID');

                                                // Update total (subtotal + shipping jika ada)
                                                if (totalEl) {
                                                    // Alpine manages total — trigger recalc via custom event
                                                    window.dispatchEvent(new CustomEvent('cart-subtotal-updated', { detail: { subtotal } }));
                                                }
                                            }, 250);
                                        } else {
                                            // Rollback animasi jika gagal
                                            if (card) { card.style.opacity = '1'; card.style.transform = ''; }
                                        }
                                    })
                                    .catch(err => {
                                        console.error(err);
                                        if (card) { card.style.opacity = '1'; card.style.transform = ''; }
                                    });
                                }
                            </script>

                            {{-- Price Summary --}}
                            <div class="border-t border-white/10 pt-4 space-y-3">
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-400">Subtotal</span>
                                    <span id="cart-subtotal" class="text-white">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                                </div>

                                {{-- Ongkir Row (reactive) --}}
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-400">Ongkos Kirim</span>
                                    <span class="text-white">
                                        <span x-show="!selectedService" class="text-gray-500 italic text-xs">— Pilih kurir dulu</span>
                                        <span x-show="selectedService && shippingCost === 0" class="text-green-400 font-medium">Gratis</span>
                                        <span x-show="selectedService && shippingCost > 0"
                                              x-text="'Rp ' + shippingCost.toLocaleString('id-ID')"></span>
                                    </span>
                                </div>

                                {{-- ETD --}}
                                <div x-show="selectedService && shippingEtd" x-transition class="flex justify-between text-xs">
                                    <span class="text-gray-500">Estimasi tiba</span>
                                    <span class="text-gray-400" x-text="shippingEtd + ' hari'"></span>
                                </div>

                                <div class="flex justify-between items-center pt-3 border-t border-white/10">
                                    <span class="text-white font-semibold text-lg">Total</span>
                                    <span id="cart-total-display" class="text-white font-bold text-2xl"
                                          x-text="'Rp ' + (cartSubtotal + shippingCost).toLocaleString('id-ID')"></span>
                                </div>
                            </div>

                            {{-- Place Order Button --}}
                            <button type="submit"
                                :disabled="!selectedService || submitting"
                                class="w-full mt-6 py-4 bg-white text-black font-semibold text-sm rounded-full hover:bg-gray-100 transition-colors flex items-center justify-center gap-2 disabled:opacity-50 disabled:cursor-not-allowed">
                                <svg x-show="submitting" class="w-5 h-5 animate-spin" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                                </svg>
                                <svg x-show="!submitting" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                <span x-text="submitting ? 'Memproses...' : (selectedService ? 'Buat Pesanan' : 'Pilih ongkir dulu')"></span>
                            </button>

                            <p class="text-xs text-gray-500 text-center leading-relaxed mt-4">
                                Dengan membuat pesanan, Anda menyetujui Syarat &amp; Ketentuan kami.
                            </p>

                        </div>
                    </div>

                </div>
            </form>
        @endif

    </div>

    {{-- WhatsApp After Sales Button --}}
    <x-whatsapp-button />

    {{-- Alpine.js Logic --}}
    <script>
        function checkoutForm() {
            return {
                // Data
                provinces:        [],
                cities:           [],
                shippingServices: [],

                // Selected values
                selectedProvinceId: '',
                selectedCityId:     '',
                selectedCityLabel:  '',
                selectedCourier:    '',
                selectedService:    '',
                shippingCost:       0,
                shippingEtd:        '',

                // UI states
                loadingProvinces: false,
                loadingCities:    false,
                loadingCost:      false,
                submitting:       false,
                shippingError:    '',

                // Weight from server
                totalWeight: {{ $totalWeight }},

                // Subtotal reaktif (diupdate saat item dihapus tanpa reload)
                cartSubtotal: {{ $subtotal }},

                // CSRF token
                csrfToken: document.querySelector('meta[name="csrf-token"]').content,

                async init() {
                    await this.loadProvinces();

                    // Dengerin event dari removeCartItem saat item dihapus
                    window.addEventListener('cart-subtotal-updated', (e) => {
                        this.cartSubtotal = e.detail.subtotal;
                        // Reset ongkir juga karena berat berubah
                        this.resetShipping();
                    });
                },

                async loadProvinces() {
                    this.loadingProvinces = true;
                    try {
                        const res  = await fetch('{{ route('shipping.provinces') }}');
                        const json = await res.json();
                        if (json.success) {
                            this.provinces = json.data;
                        }
                    } catch (e) {
                        console.error('Gagal memuat provinsi:', e);
                    } finally {
                        this.loadingProvinces = false;
                    }
                },

                async onProvinceChange() {
                    this.cities           = [];
                    this.selectedCityId   = '';
                    this.selectedCityLabel = '';
                    this.shippingServices = [];
                    this.selectedService  = '';
                    this.selectedCourier  = '';
                    this.shippingCost     = 0;
                    this.shippingEtd      = '';
                    this.shippingError    = '';

                    if (!this.selectedProvinceId) return;

                    this.loadingCities = true;
                    try {
                        const res  = await fetch(`{{ route('shipping.cities') }}?province_id=${this.selectedProvinceId}`);
                        const json = await res.json();
                        if (json.success) {
                            this.cities = json.data;
                        }
                    } catch (e) {
                        console.error('Gagal memuat kota:', e);
                    } finally {
                        this.loadingCities = false;
                    }
                },

                onCityChange() {
                    // Simpan label nama kota
                    const city = this.cities.find(c => c.city_id == this.selectedCityId);
                    this.selectedCityLabel = city ? (city.type + ' ' + city.city_name) : '';

                    // Reset ongkir
                    this.resetShipping();
                },

                resetShipping() {
                    this.shippingServices = [];
                    this.selectedService  = '';
                    this.shippingCost     = 0;
                    this.shippingEtd      = '';
                    this.shippingError    = '';
                },

                async checkOngkir() {
                    if (!this.selectedCityId || !this.selectedCourier) return;

                    this.loadingCost   = true;
                    this.shippingError = '';
                    this.shippingServices = [];
                    this.selectedService  = '';
                    this.shippingCost     = 0;
                    this.shippingEtd      = '';

                    try {
                        const res = await fetch('{{ route('shipping.cost') }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': this.csrfToken,
                                'Accept':       'application/json',
                            },
                            body: JSON.stringify({
                                destination_city_id: parseInt(this.selectedCityId),
                                weight:              this.totalWeight,
                                courier:             this.selectedCourier,
                            }),
                        });

                        const json = await res.json();

                        if (json.success && json.data.length > 0) {
                            this.shippingServices = json.data;
                        } else {
                            this.shippingError = json.message || 'Ongkir tidak tersedia untuk tujuan ini.';
                        }
                    } catch (e) {
                        this.shippingError = 'Terjadi kesalahan. Coba lagi beberapa saat.';
                        console.error(e);
                    } finally {
                        this.loadingCost = false;
                    }
                },

                selectService(svc) {
                    this.selectedService = svc.service;
                    this.shippingCost    = svc.cost;
                    this.shippingEtd     = svc.etd;
                },

                submitOrder(form) {
                    if (!this.selectedService) {
                        alert('Silakan pilih layanan pengiriman terlebih dahulu.');
                        return;
                    }
                    this.submitting = true;
                    form.submit();
                },
            };
        }
    </script>

</body>
</html>