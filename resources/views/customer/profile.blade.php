<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - DeckLab</title>
    <meta name="description" content="Edit profil dan informasi pengiriman Anda di DeckLab.">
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
                <a href="{{ route('customer.orders') }}" class="text-sm text-gray-600 hover:text-gray-900 transition-colors">Pesanan</a>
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

        @if($errors->any())
            <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-700 rounded-xl text-sm">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        {{-- Page Header --}}
        <div class="mb-8">
            <h1 class="text-2xl font-bold text-gray-900">Profil Saya</h1>
            <p class="text-gray-500 mt-1">Kelola informasi pribadi dan alamat pengiriman Anda.</p>
        </div>

        {{-- Quick Nav --}}
        <div class="flex gap-3 mb-6 overflow-x-auto pb-1">
            <a href="{{ route('customer.orders') }}"
               class="px-4 py-2 bg-white text-gray-700 text-sm font-medium rounded-full border border-gray-300 hover:border-black transition-colors whitespace-nowrap">
                Pesanan
            </a>
            <a href="{{ route('customer.profile') }}"
               class="px-4 py-2 bg-black text-white text-sm font-medium rounded-full whitespace-nowrap">
                Profil
            </a>
            <a href="{{ route('customer.complaints') }}"
               class="px-4 py-2 bg-white text-gray-700 text-sm font-medium rounded-full border border-gray-300 hover:border-black transition-colors whitespace-nowrap">
                Komplain
            </a>
        </div>

        {{-- Profile Form --}}
        <form action="{{ route('customer.profile.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                {{-- Personal Info --}}
                <div class="bg-white rounded-2xl border border-gray-200 p-6">
                    <h2 class="text-lg font-semibold text-gray-900 mb-5">Informasi Pribadi</h2>
                    <div class="space-y-4">
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                            <input type="text" id="name" name="name" value="{{ old('name', $customer->name) }}" required
                                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-black focus:border-black outline-none transition text-sm">
                        </div>

                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                            <input type="email" id="email" name="email" value="{{ old('email', $customer->email) }}" required
                                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-black focus:border-black outline-none transition text-sm">
                        </div>

                        <div>
                            <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">Nomor Telepon</label>
                            <input type="tel" id="phone" name="phone" value="{{ old('phone', $customer->phone) }}"
                                placeholder="08xxxxxxxxxx"
                                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-black focus:border-black outline-none transition text-sm">
                        </div>
                    </div>
                </div>

                {{-- Shipping Info --}}
                <div class="bg-white rounded-2xl border border-gray-200 p-6">
                    <h2 class="text-lg font-semibold text-gray-900 mb-2">Alamat Pengiriman Default</h2>
                    <p class="text-sm text-gray-500 mb-5">Data ini akan otomatis terisi saat checkout.</p>
                    <div class="space-y-4">
                        <div>
                            <label for="shipping_zone" class="block text-sm font-medium text-gray-700 mb-1">Zona Pengiriman</label>
                            <input type="text" id="shipping_zone" name="shipping_zone" value="{{ old('shipping_zone', $customer->shipping_zone) }}"
                                placeholder="Kota / Kecamatan"
                                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-black focus:border-black outline-none transition text-sm">
                        </div>

                        <div>
                            <label for="address" class="block text-sm font-medium text-gray-700 mb-1">Alamat Lengkap</label>
                            <textarea id="address" name="address" rows="4" placeholder="Jalan, RT/RW, Kelurahan, Kecamatan"
                                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-black focus:border-black outline-none transition text-sm resize-none">{{ old('address', $customer->address) }}</textarea>
                        </div>
                    </div>
                </div>

            </div>

            {{-- Submit --}}
            <div class="mt-6 flex justify-end">
                <button type="submit"
                    class="px-8 py-3 bg-black text-white font-semibold text-sm rounded-full hover:bg-gray-800 transition-colors">
                    Simpan Perubahan
                </button>
            </div>
        </form>

        {{-- Account Info --}}
        <div class="mt-8 bg-white rounded-2xl border border-gray-200 p-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-3">Informasi Akun</h2>
            <div class="flex flex-wrap gap-x-8 gap-y-2 text-sm text-gray-500">
                <span>Terdaftar sejak: <strong class="text-gray-700">{{ $customer->created_at->format('d M Y') }}</strong></span>
                <span>Total pesanan: <strong class="text-gray-700">{{ $customer->orders()->count() }}</strong></span>
            </div>
        </div>

    </div>

</body>
</html>
