<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wheels Selection</title>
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
    @vite('resources/css/app.css')
</head>

<body class="bg-gray-50 min-h-screen">

    <!-- Back Button -->
    <div class="p-4 sm:p-6">
        <button onclick="window.history.back()"
            class="flex items-center gap-2 text-gray-700 hover:text-gray-900 transition-colors min-h-[44px]">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
            <span class="text-sm sm:text-base font-medium">Back</span>
        </button>
    </div>

    <!-- Main Content -->
    <div class="container mx-auto px-4 sm:px-6 py-4 sm:py-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-16 items-start">

            <!-- Left Column: Title, Stepper, Size Selection & Description -->
            <div class="space-y-6 sm:space-y-8">
                <!-- Title -->
                <div>
                    <h1 class="text-[44px] sm:text-[60px] lg:text-[80px] font-sans tracking-[-2px] sm:tracking-[-3px] lg:tracking-[-4px] leading-[0.9] mb-4 sm:mb-6">Wheels</h1>

                    <!-- Stepper -->
                    <div class="flex flex-wrap items-center gap-1.5 sm:gap-3 text-xs">
                        <span class="font-semibold text-gray-900">Choose Type</span>
                        <span class="text-gray-300">></span>
                        <span class="font-light text-gray-400">Select Color</span>
                        <span class="text-gray-300">></span>
                        <span class="font-light text-gray-400">Apply Pattern</span>
                        <span class="text-gray-300 hidden sm:inline">></span>
                        <span class="font-light text-gray-400 hidden sm:inline">Add Effects</span>
                        <span class="text-gray-300 hidden sm:inline">></span>
                        <span class="font-light text-gray-400 hidden sm:inline">Complete</span>
                    </div>
                </div>

                <!-- Wheel Hardness Selection Buttons -->
                <div class="grid grid-cols-2 gap-3 sm:gap-4 max-w-xs sm:max-w-md">
                    @foreach($wheels as $wheel)
                    <!-- {{ ucfirst($wheel->hardness_type) }} Button with Tooltip -->
                    <div class="relative inline-block group">
                        <a href="{{ route('wheel.customize', ['hardness' => $wheel->hardness_type]) }}" class="block px-4 sm:px-6 py-3 sm:py-4 text-center border border-gray-300 rounded-full
                           hover:border-gray-900 hover:bg-gray-50 transition-all duration-200">
                            <span class="text-sm sm:text-base font-light text-gray-900">{{ ucfirst($wheel->hardness_type) }}</span>
                        </a>

                        <!-- Tooltip — bottom on mobile, right on desktop -->
                        <div class="absolute z-50
                           left-0 top-full mt-2
                           lg:left-full lg:top-1/2 lg:ml-8 lg:mt-0 lg:-translate-y-1/2
                           w-[260px] sm:w-[280px] bg-white border border-gray-200 rounded-2xl shadow-xl
                           opacity-0 scale-95 pointer-events-none
                           transition-all duration-300 ease-out
                           group-hover:opacity-100 group-hover:scale-100 group-hover:pointer-events-auto">
                            <!-- Arrow Pointer (desktop only) -->
                            <div class="hidden lg:block absolute right-full top-1/2 -translate-y-1/2 mr-[-1px]">
                                <div class="w-0 h-0 border-t-[8px] border-t-transparent
                                       border-r-[10px] border-r-gray-200
                                       border-b-[8px] border-b-transparent"></div>
                                <div class="absolute top-1/2 -translate-y-1/2 right-0 mr-[1px]
                                       w-0 h-0 border-t-[7px] border-t-transparent
                                       border-r-[9px] border-r-white
                                       border-b-[7px] border-b-transparent"></div>
                            </div>

                            <div class="p-4 sm:p-5 space-y-2.5">
                                <!-- Price & Stock -->
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-500 text-sm">Price</span>
                                    <span class="text-gray-900 font-semibold">{{ $wheel->formatted_price }}</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-500 text-sm">Stock</span>
                                    <span class="{{ $wheel->stock <= 5 ? 'text-amber-500' : 'text-emerald-500' }} font-medium">{{ $wheel->stock }} left</span>
                                </div>
                                <!-- Specification -->
                                <div class="border-t border-gray-100 pt-2.5 space-y-2.5">
                                    <div class="flex justify-between items-center">
                                        <span class="text-gray-500 text-sm">Durometer</span>
                                        <span class="text-gray-900 font-semibold">{{ $wheel->durometer }}</span>
                                    </div>
                                    <div class="flex justify-between items-center">
                                        <span class="text-gray-500 text-sm">Grip</span>
                                        <span class="text-gray-900 font-medium">{{ $wheel->grip_level }}</span>
                                    </div>
                                    <div class="flex justify-between items-center">
                                        <span class="text-gray-500 text-sm">Speed</span>
                                        <span class="text-gray-900 font-medium">{{ $wheel->speed_level }}</span>
                                    </div>
                                    <div class="flex justify-between items-center">
                                        <span class="text-gray-500 text-sm">Best For</span>
                                        <span class="text-gray-900 font-medium">{{ $wheel->best_for }}</span>
                                    </div>
                                    <div class="flex justify-between items-center">
                                        <span class="text-gray-500 text-sm">Feel</span>
                                        <span class="text-gray-900 font-medium">{{ $wheel->feel }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                <!-- Description Section -->
                <div class="space-y-3 max-w-md">
                    <h3 class="text-base font-light text-gray-700">Description</h3>
                    <p class="text-lg text-black leading-relaxed">
                        {{ optional($wheels->first())->description ?? 'Precision-poured from high-rebound urethane, tuned for responsive grip and controlled speed. Engineered to absorb impact while maintaining momentum across park transitions and raw street surfaces.' }}
                    </p>
                </div>
            </div>

            <!-- Right Column: Wheels Preview Image -->
            <div class="flex items-center justify-center mt-4 lg:mt-0">
                <div class="w-full max-w-[320px] sm:max-w-[360px] aspect-[9/13] bg-white border border-gray-200 rounded-2xl overflow-hidden flex items-center justify-center">
                    <img src="{{ optional($wheels->first())->image ? asset('storage/'.$wheels->first()->image) : asset('images/wheels.jpg') }}" onerror="this.src='/images/wheels.jpg'" alt="Wheels Preview" class="w-full h-full object-contain p-6">
                </div>
            </div>

        </div>
    </div>

</body>

</html>