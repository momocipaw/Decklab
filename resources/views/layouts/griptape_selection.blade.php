<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Griptape Selection - DeckLab</title>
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
    <div class="p-6">
        <button onclick="window.history.back()"
            class="flex items-center gap-2 text-gray-700 hover:text-gray-900 transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
            <span class="text-base font-medium">Back</span>
        </button>
    </div>

    <!-- Main Content -->
    <div class="container mx-auto px-6 py-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-start">

            <!-- Left Column: Title, Stepper, Options & Description -->
            <div class="space-y-8">
                <!-- Title -->
                <div>
                    <h1 class="text-[80px] font-sans tracking-[-4px] leading-[0.9] mb-6">Griptape</h1>

                    <!-- Stepper -->
                    <div class="flex items-center gap-3 text-xs">
                        <span class="font-light text-gray-900">Apply Pattern</span>
                        <span class="text-gray-300">></span>
                        <span class="font-light text-gray-400">Add Effects</span>
                        <span class="text-gray-300">></span>
                        <span class="font-light text-gray-400">Complete</span>
                    </div>
                </div>

                <!-- Price & Stock -->
                <div class="space-y-2">
                    <div class="flex items-baseline gap-2">
                        <span class="text-[40px] font-sans tracking-[-2px] leading-none text-gray-900">{{ $griptapes->first()->formatted_price ?? 'Rp.150.000' }}</span>
                        <span class="text-lg text-gray-400 font-light">/item</span>
                    </div>
                    <p class="text-base text-gray-500">Stock: <span class="{{ ($griptapes->first()->stock ?? 0) <= 5 ? 'text-amber-500' : 'text-emerald-600' }} font-medium">{{ $griptapes->first()->stock ?? 0 }} left</span>
                    </p>
                </div>

                <!-- Action Buttons: Start Building + Buy Now -->
                <div class="flex items-center gap-4 max-w-md">
                    <!-- Start Building (custom) -->
                    <a href="{{ route('griptape.customize') }}" class="flex-1 flex items-center justify-center gap-2 px-8 py-4 bg-[#1a1a2e] text-white text-base font-medium
                               rounded-full hover:bg-[#16162a] transition-all duration-200 hover:scale-[0.98]">
                        Start Building
                    </a>

                    <!-- Buy Now (plain) -->
                    <form action="{{ route('griptape.addToCart') }}" method="POST">
                        @csrf
                        <input type="hidden" name="type" value="plain">
                        <input type="hidden" name="griptape_id" value="{{ $griptapes->first()->id ?? 1 }}">
                        <button type="submit"
                            class="px-8 py-4 border border-gray-300 text-gray-900 text-base font-medium
                                   rounded-full hover:border-gray-900 hover:bg-gray-50 transition-all duration-200 hover:scale-[0.98]">
                            Buy Now
                        </button>
                    </form>
                </div>

                <!-- Description Section -->
                <div class="space-y-3 max-w-md">
                    <h3 class="text-base font-light text-gray-700">Description</h3>
                    <p class="text-lg text-black leading-relaxed">
                        {{ $griptapes->first()->description ?? 'The griptape is precision-crafted from premium materials with superior adhesive backing to deliver maximum traction and consistent performance under pressure. Features bubble-free application and long-lasting durability for all skating styles.' }}
                    </p>
                </div>



            </div>

            <!-- Right Column: Griptape Preview Image -->
            <div class="flex items-center justify-center">
                <div
                    class="w-[360px] h-[520px] bg-white border border-gray-200 rounded-2xl overflow-hidden flex items-center justify-center">
                    <img src="{{ optional($griptapes->first())->image ? asset('storage/'.$griptapes->first()->image) : asset('images/griptape.jpg') }}" onerror="this.src='/images/griptape.jpg'" alt="Griptape Preview" class="w-full h-full object-contain p-6">
                </div>
            </div>

        </div>
    </div>

</body>

</html>