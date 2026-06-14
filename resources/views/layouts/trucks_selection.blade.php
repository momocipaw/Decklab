<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trucks Selection</title>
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
    <div class="container mx-auto px-6 py-2">
        <div class="space-y-6">
            <!-- Title -->
            <div>
                <h1 class="text-[70px] font-sans tracking-[-4px] leading-[0.9] mb-">Trucks</h1>
            </div>

            <!-- Product Cards Grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

                @foreach($trucks as $truck)
                <!-- Card -->
                <a href="{{ route('truck.'.$truck->type) }}" class="group block">
                    <div
                        class="bg-white border border-gray-200 rounded-none p-4 transition-all duration-300 hover:shadow-lg h-full flex flex-col">
                        <div class="aspect-square flex items-center justify-center mb-4 overflow-hidden">
                            <img src="{{ $truck->image ? asset('storage/'.$truck->image) : asset('images/'.$truck->type.'/'.$truck->type.'3.jpeg') }}" onerror="this.src='/images/Independent-trucks.jpg'" alt="{{ ucfirst($truck->type) }}"
                                class="w-full h-full object-contain transition-transform duration-500 group-hover:scale-110">
                        </div>
                        <div class="mt-auto space-y-2">
                            <div class="w-8 border-t-2 border-gray-300 mb-3"></div>
                            <h4 class="text-sm font-bold text-gray-900">{{ ucfirst($truck->type) }}</h4>
                            <p class="text-sm text-gray-600 leading-snug">{{ $truck->name }}</p>
                            <div class="flex items-center gap-1 pt-2">
                                <img src="{{ $truck->brand_image ? asset('storage/'.$truck->brand_image) : asset('images/Independent-trucks.jpg') }}" alt="thumb"
                                    class="w-8 h-8 object-contain border border-gray-200">
                            </div>
                            <div class="flex justify-between items-end pt-4 border-t border-gray-100 mt-4">
                                <span class="text-sm font-bold text-gray-900">{{ $truck->formatted_price }} <span
                                        class="text-xs font-normal text-gray-500">/item</span></span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-gray-500 text-sm">Stock</span>
                                <span class="{{ $truck->stock <= 5 ? 'text-amber-500' : 'text-emerald-500' }} font-medium">{{ $truck->stock }} left</span>
                            </div>
                        </div>
                    </div>
                </a>
                @endforeach

            </div>
        </div>
    </div>

</body>

</html>