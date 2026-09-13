<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Home - DeckLab</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description"
        content="DeckLab - Custom skateboard builder. Design your deck, wheels, trucks, and griptape piece by piece.">
    <style>
        @@font-face {
            font-family: 'TWKEverett';
            src: url('{{ asset('fonts/TWKEverett-Light.otf') }}') format('opentype');
            font-weight: 300;
            font-style: normal;
            font-display: swap;
        }
        @@font-face {
            font-family: 'TWKEverett';
            src: url('{{ asset('fonts/TWKEverett-Regular.otf') }}') format('opentype');
            font-weight: 400;
            font-style: normal;
            font-display: swap;
        }
        html, body, * {
            font-family: 'TWKEverett', ui-sans-serif, system-ui, sans-serif !important;
        }
    </style>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-white text-black font-sans antialiased">

    <!-- Navbar -->
    <header class="fixed top-0 w-full border-b border-gray-300 bg-white z-50">
        <nav class="w-full bg-white">
            <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-16">

                    <!-- Left Menu - Hidden on mobile -->
                    <div class="hidden md:flex items-center gap-4 lg:gap-8 text-sm font-medium text-black">
                        <a href="{{ url('/deck-selection') }}"
                            class="text-black text-base lg:text-[20px] hover:opacity-70 transition-opacity">Decks</a>
                        <a href="{{ url('/wheels-selection') }}"
                            class="text-black text-base lg:text-[20px] hover:opacity-70 transition-opacity">Wheels</a>
                        <a href="{{ url('/griptape-selection') }}"
                            class="text-black text-base lg:text-[20px] hover:opacity-70 transition-opacity">Griptape</a>
                        <a href="{{ url('/trucks-selection') }}"
                            class="text-black text-base lg:text-[20px] hover:opacity-70 transition-opacity">Trucks</a>
                    </div>

                    <!-- Center Logo -->
                    <div class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2">
                        <a href="{{ url('/') }}" class="block">
                            <img src="{{ asset('images/decklab_logo.svg') }}" alt="DeckLab"
                                class="w-20 h-10 sm:w-[105px] sm:h-[56px] object-contain" />
                        </a>
                    </div>

                    <!-- Right: User & Cart -->
                    <div class="flex items-center gap-4 sm:gap-6">
                        <!-- Mobile Menu Toggle -->
                        <button class="md:hidden hover:opacity-60 transition-opacity"
                            onclick="document.getElementById('mobileMenu').classList.toggle('hidden')">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 6h16M4 12h16M4 18h16"></path>
                            </svg>
                        </button>

                        <!-- User / Account -->
                        @if(Auth::guard('customer')->check())
                            {{-- Logged-in Customer: Dropdown --}}
                            <div class="relative" id="accountDropdownContainer">
                                <button onclick="document.getElementById('accountDropdown').classList.toggle('hidden'); document.getElementById('accountDropdown').classList.toggle('opacity-0'); document.getElementById('accountDropdown').classList.toggle('scale-95');"
                                    class="flex items-center gap-1.5 sm:gap-2 hover:opacity-70 transition-opacity text-sm font-medium text-black">
                                    <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                            d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    <span class="hidden sm:inline max-w-[100px] truncate">{{ Auth::guard('customer')->user()->name }}</span>
                                    <svg class="w-3 h-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                    </svg>
                                </button>

                                {{-- Dropdown Menu --}}
                                <div id="accountDropdown" class="hidden opacity-0 scale-95 absolute right-[-10px] sm:right-0 mt-3 w-48 bg-white border border-gray-100 rounded-2xl shadow-xl z-50 py-2 origin-top-right transition-all duration-200">
                                    <div class="px-4 py-2 mb-1 border-b border-gray-50 sm:hidden">
                                        <p class="text-sm font-medium text-gray-900 truncate">{{ Auth::guard('customer')->user()->name }}</p>
                                    </div>
                                    <a href="{{ route('customer.orders') }}" class="block px-4 py-2.5 text-sm text-gray-700 hover:text-black hover:bg-gray-50 transition-colors">
                                        Pesanan Saya
                                    </a>
                                    <a href="{{ route('customer.profile') }}" class="block px-4 py-2.5 text-sm text-gray-700 hover:text-black hover:bg-gray-50 transition-colors">
                                        Profil
                                    </a>
                                    <div class="border-t border-gray-100 my-1"></div>
                                    <form action="{{ route('customer.logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="block w-full text-left px-4 py-2.5 text-sm text-red-500 hover:text-red-600 hover:bg-red-50 transition-colors">
                                            Keluar
                                        </button>
                                    </form>
                                </div>
                            </div>

                            <script>
                                // Close dropdown when clicking outside
                                document.addEventListener('click', function(e) {
                                    const container = document.getElementById('accountDropdownContainer');
                                    const dropdown = document.getElementById('accountDropdown');
                                    if (container && dropdown && !container.contains(e.target)) {
                                        dropdown.classList.add('hidden');
                                    }
                                });
                            </script>
                        @else
                            {{-- Guest: Link to login --}}
                            <a href="{{ route('customer.login') }}" class="hover:opacity-60 transition-opacity" title="Masuk / Daftar">
                                <img src="{{ asset('icons/user.svg') }}" alt="Login"
                                    class="w-5 h-5 sm:w-6 sm:h-6 object-contain" />
                            </a>
                        @endif

                        <!-- Cart Icon -->
                        <a href="{{ url('/cart') }}" class="hover:opacity-60 transition-opacity relative">
                            <img src="{{ asset('icons/cart.svg') }}" alt="Cart"
                                class="w-5 h-5 sm:w-6 sm:h-6 object-contain" />
                            @php
                                $cartCount = count(session('cart', []));
                            @endphp
                            @if($cartCount > 0)
                                <span
                                    class="absolute -top-2 -right-2 bg-black text-white text-[10px] font-bold w-4 h-4 flex items-center justify-center rounded-full">{{ $cartCount }}</span>
                            @endif
                        </a>
                    </div>


                </div>
            </div>

            <!-- Mobile Menu -->
            <div id="mobileMenu" class="hidden md:hidden border-t border-gray-200 bg-white">
                <div class="px-4 py-4 space-y-3">
                    <a href="{{ url('/deck-selection') }}" class="block text-base text-black hover:opacity-70">Decks</a>
                    <a href="{{ url('/wheels-selection') }}"
                        class="block text-base text-black hover:opacity-70">Wheels</a>
                    <a href="{{ url('/griptape-selection') }}"
                        class="block text-base text-black hover:opacity-70">Griptape</a>
                    <a href="{{ url('/trucks-selection') }}"
                        class="block text-base text-black hover:opacity-70">Trucks</a>
                </div>
            </div>
        </nav>
    </header>

    <!-- Hero Section -->
    <section class="w-full pt-16">
        <div class="w-full h-[50vh] sm:h-[70vh] lg:h-[85vh] overflow-hidden relative">
            <img src="{{ asset('images/DeckLab billboard.png') }}" class="w-full h-full object-cover object-center"
                alt="DeckLab Billboard">
        </div>
    </section>

    <!-- Design It Your Way Section -->
    <section class="w-full py-12 sm:py-16 lg:py-24 bg-[#F9F9F9]">
        <div
            class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-2 gap-8 lg:gap-16 items-center">

            <!-- Left Content -->
            <div class="space-y-4 sm:space-y-6 lg:space-y-8">
                <h2
                    class="text-4xl sm:text-5xl lg:text-[80px] font-sans tracking-tight lg:tracking-[-6px] leading-[0.9]">
                    Design it <br> your way
                </h2>
                <p class="text-base sm:text-lg lg:text-2xl text-black max-w-md leading-snug">
                    Build your setup piece by piece. <br>
                    Mix components to match how you ride.
                </p>
                <a href="{{ url('/deck-selection') }}"
                    class="inline-flex items-center text-base sm:text-lg lg:text-xl font-medium border-b border-black pb-1 hover:opacity-60 transition-opacity">
                    Start Building
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                        stroke="currentColor" class="w-4 h-4 sm:w-5 sm:h-5 ml-2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                    </svg>
                </a>
            </div>

            <!-- Right Grid -->
            <div class="grid grid-cols-2 gap-3 sm:gap-4 lg:gap-6">
                <!-- Deck Detail -->
                <div class="aspect-square border border-black bg-white flex items-center justify-center p-2 sm:p-4">
                    <img src="{{ asset('images/Decks.jpg') }}" alt="Decks" class="w-full h-full object-cover">
                </div>
                <!-- Truck -->
                <div class="aspect-square border border-black bg-white flex items-center justify-center p-2 sm:p-4">
                    <img src="{{ asset('images/trucks.jpg') }}" alt="Trucks" class="w-full h-full object-contain">
                </div>
                <!-- Wheel -->
                <div class="aspect-square border border-black bg-white flex items-center justify-center p-2 sm:p-4">
                    <img src="{{ asset('images/wheels.jpg') }}" alt="Wheels" class="w-full h-full object-contain">
                </div>
                <!-- Griptape -->
                <div class="aspect-square border border-black bg-white flex items-center justify-center p-2 sm:p-4">
                    <img src="{{ asset('images/griptape.jpg') }}" alt="Griptape" class="w-full h-full object-contain">
                </div>
            </div>

        </div>
    </section>

    <!-- Stats Section -->
    <section class="w-full bg-[#000000] py-12 sm:py-16 lg:py-20 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div
                class="grid grid-cols-2 lg:grid-cols-4 border border-white/20 divide-x divide-y lg:divide-y-0 divide-white/20">

                <!-- Decks -->
                <a href="{{ url('/deck-selection') }}"
                    class="py-8 sm:py-10 lg:py-12 text-center hover:bg-white/5 transition-colors">
                    <h3 class="text-3xl sm:text-4xl lg:text-[56px] font-medium leading-none mb-2">Decks</h3>
                    <p class="text-sm sm:text-base lg:text-xl text-gray-300 font-light">{{ $deckCount }} options</p>
                </a>

                <!-- Wheels -->
                <a href="{{ url('/wheels-selection') }}"
                    class="py-8 sm:py-10 lg:py-12 text-center hover:bg-white/5 transition-colors">
                    <h3 class="text-3xl sm:text-4xl lg:text-[56px] font-medium leading-none mb-2">Wheels</h3>
                    <p class="text-sm sm:text-base lg:text-xl text-gray-300 font-light">{{ $wheelCount }} options</p>
                </a>

                <!-- Trucks -->
                <a href="{{ url('/trucks-selection') }}"
                    class="py-8 sm:py-10 lg:py-12 text-center hover:bg-white/5 transition-colors">
                    <h3 class="text-3xl sm:text-4xl lg:text-[56px] font-medium leading-none mb-2">Trucks</h3>
                    <p class="text-sm sm:text-base lg:text-xl text-gray-300 font-light">{{ $truckCount }} options</p>
                </a>

                <!-- Griptapes -->
                <a href="{{ url('/griptape-selection') }}"
                    class="py-8 sm:py-10 lg:py-12 text-center hover:bg-white/5 transition-colors">
                    <h3 class="text-3xl sm:text-4xl lg:text-[56px] font-medium leading-none mb-2">Griptapes</h3>
                    <p class="text-sm sm:text-base lg:text-xl text-gray-300 font-light">{{ $griptapeCount }} option</p>
                </a>

            </div>
        </div>
    </section>

    <!-- Showcase Section -->
    <section class="w-full py-12 sm:py-16 lg:py-24 bg-[#F9F9F9]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="mb-8 sm:mb-10 lg:mb-12">
                <h2 class="text-3xl sm:text-4xl lg:text-[56px] font-sans tracking-tight leading-none mb-3 sm:mb-4">
                    Showcase</h2>
                <p class="text-base sm:text-lg lg:text-xl text-black">Created by team and community.</p>
                <br>
                <a href="{{ url('/showcase') }}"
                    class="inline-flex items-center text-base sm:text-lg lg:text-xl font-medium border-b border-black pb-1 hover:opacity-60 transition-opacity">
                    Explore
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                        stroke="currentColor" class="w-4 h-4 sm:w-5 sm:h-5 ml-2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                    </svg>
                </a>
            </div>

            <div class="grid grid-cols-2 lg:grid-cols-4 gap-2 sm:gap-3 w-full">
                <!-- Card 1 -->
                <a href="{{ url('/showcase') }}" class="w-full group cursor-pointer block">
                    <div class="aspect-square w-full overflow-hidden bg-white border border-gray-200">
                        <img src="{{ asset('images/JPN.jpeg') }}" alt="Showcase 1"
                            class="w-full h-full object-cover grayscale transition-all duration-500 ease-in-out group-hover:grayscale-0 group-hover:scale-105">
                    </div>
                </a>

                <!-- Card 2 -->
                <a href="{{ url('/showcase') }}" class="w-full group cursor-pointer block">
                    <div class="aspect-square w-full overflow-hidden bg-white border border-gray-200">
                        <img src="{{ asset('images/Butt3rfly.jpeg') }}" alt="Showcase 2"
                            class="w-full h-full object-cover grayscale transition-all duration-500 ease-in-out group-hover:grayscale-0 group-hover:scale-105">
                    </div>
                </a>

                <!-- Card 3 -->
                <a href="{{ url('/showcase') }}" class="w-full group cursor-pointer block">
                    <div class="aspect-square w-full overflow-hidden bg-white border border-gray-200">
                        <img src="{{ asset('images/NUMB3R.jpeg') }}" alt="Showcase 3"
                            class="w-full h-full object-cover grayscale transition-all duration-500 ease-in-out group-hover:grayscale-0 group-hover:scale-105">
                    </div>
                </a>

                <!-- Card 4 -->
                <a href="{{ url('/showcase') }}" class="w-full group cursor-pointer block">
                    <div class="aspect-square w-full overflow-hidden bg-white border border-gray-200">
                        <img src="{{ asset('images/S0RA.jpeg') }}" alt="Showcase 4"
                            class="w-full h-full object-cover grayscale transition-all duration-500 ease-in-out group-hover:grayscale-0 group-hover:scale-105">
                    </div>
                </a>
            </div>

        </div>
    </section>

    <!-- Footer -->
    <footer class="w-full bg-[#000000] text-white pt-12 sm:pt-16 lg:pt-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-16 sm:mb-24 lg:mb-32">
            <h2
                class="text-5xl sm:text-7xl lg:text-[130px] font-sans tracking-tight lg:tracking-[-6px] leading-none mb-8 sm:mb-10 lg:mb-12">
                Deck(Lab)</h2>

            <div class="max-w-2xl text-base sm:text-lg lg:text-2xl font-light leading-snug space-y-1">
                <p>Deck(Lab) blends skateboarding with experimentation.</p>
                <p>Built on a laboratory mindset of testing, refining, and precision.</p>
            </div>

            <div class="mt-4 sm:mt-6 max-w-2xl text-base sm:text-lg lg:text-2xl font-light leading-snug space-y-1">
                <p>Not just selecting components,</p>
                <p>but crafting a setup that mirrors how you move,</p>
                <p>how you ride, and how you express who you are.</p>
            </div>

        </div>

        <!-- Copyright -->
        <div class="w-full border-t border-white/20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8">
                <p class="text-sm sm:text-base lg:text-lg">©Deck(Lab) 2026</p>
            </div>
        </div>
    </footer>

</body>

</html>