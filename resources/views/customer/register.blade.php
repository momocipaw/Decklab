<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - DeckLab</title>
    <meta name="description" content="Buat akun DeckLab untuk melacak pesanan, auto-fill checkout, dan menikmati fitur eksklusif.">
    @vite('resources/css/app.css')
</head>
<body class="bg-white text-black font-sans antialiased min-h-screen flex flex-col">

    {{-- Header --}}
    <header class="border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-2 text-gray-600 hover:text-gray-900 transition-colors">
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
    <div class="flex-1 flex items-center justify-center px-6 py-12">
        <div class="w-full max-w-md">

            {{-- Title --}}
            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold text-gray-900 mb-2">Buat Akun</h1>
                <p class="text-gray-500">Daftar untuk melacak pesanan & checkout lebih cepat</p>
            </div>

            {{-- Error Messages --}}
            @if($errors->any())
                <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-700 rounded-xl text-sm">
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            {{-- Register Form --}}
            <form action="{{ route('customer.register') }}" method="POST" class="space-y-5">
                @csrf

                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus
                        placeholder="Nama lengkap"
                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-black focus:border-black outline-none transition text-sm">
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required
                        placeholder="email@contoh.com"
                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-black focus:border-black outline-none transition text-sm">
                </div>

                <div>
                    <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">
                        Nomor Telepon <span class="text-gray-400 font-normal">(opsional)</span>
                    </label>
                    <input type="tel" id="phone" name="phone" value="{{ old('phone') }}"
                        placeholder="08xxxxxxxxxx"
                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-black focus:border-black outline-none transition text-sm">
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                    <input type="password" id="password" name="password" required
                        placeholder="Minimal 8 karakter"
                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-black focus:border-black outline-none transition text-sm">
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">Konfirmasi Password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required
                        placeholder="Ulangi password"
                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-black focus:border-black outline-none transition text-sm">
                </div>

                <button type="submit"
                    class="w-full py-3.5 bg-black text-white font-semibold text-sm rounded-full hover:bg-gray-800 transition-colors">
                    Daftar
                </button>
            </form>

            {{-- Divider --}}
            <div class="flex items-center gap-4 my-8">
                <div class="flex-1 h-px bg-gray-200"></div>
                <span class="text-sm text-gray-400">atau</span>
                <div class="flex-1 h-px bg-gray-200"></div>
            </div>

            {{-- Login Link --}}
            <div class="text-center space-y-4">
                <p class="text-sm text-gray-500">
                    Sudah punya akun?
                    <a href="{{ route('customer.login') }}" class="font-medium text-black hover:underline">Masuk di sini</a>
                </p>

                <p class="text-sm text-gray-500">
                    Atau lanjutkan belanja
                    <a href="{{ route('home') }}" class="font-medium text-black hover:underline">tanpa login</a>
                </p>
            </div>

            {{-- Benefits --}}
            <div class="mt-10 p-5 bg-gray-50 rounded-2xl border border-gray-200">
                <h3 class="text-sm font-semibold text-gray-900 mb-3">Keuntungan membuat akun:</h3>
                <ul class="space-y-2 text-sm text-gray-600">
                    <li class="flex items-start gap-2">
                        <svg class="w-4 h-4 text-green-500 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        Lacak semua pesanan Anda dalam satu dashboard
                    </li>
                    <li class="flex items-start gap-2">
                        <svg class="w-4 h-4 text-green-500 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        Data checkout otomatis terisi — belanja lebih cepat
                    </li>
                    <li class="flex items-start gap-2">
                        <svg class="w-4 h-4 text-green-500 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        Simpan alamat pengiriman untuk pembelian berikutnya
                    </li>
                </ul>
            </div>

        </div>
    </div>

</body>
</html>
