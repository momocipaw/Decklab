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

        @if($griptapes->count() === 1)
        {{-- Single griptape: tampilkan layout lama dua kolom --}}
        @php $g = $griptapes->first(); @endphp
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-16 items-start">

            <!-- Left Column -->
            <div class="space-y-6 sm:space-y-8">
                <div>
                    <h1 class="text-[44px] sm:text-[60px] lg:text-[80px] font-sans tracking-[-2px] sm:tracking-[-3px] lg:tracking-[-4px] leading-[0.9] mb-4 sm:mb-6">Griptape</h1>
                    <div class="flex flex-wrap items-center gap-1.5 sm:gap-3 text-xs">
                        <span class="font-light text-gray-900">Apply Pattern</span>
                        <span class="text-gray-300">></span>
                        <span class="font-light text-gray-400">Add Effects</span>
                        <span class="text-gray-300 hidden sm:inline">></span>
                        <span class="font-light text-gray-400 hidden sm:inline">Complete</span>
                    </div>
                </div>

                <div class="space-y-2">
                    <div class="flex items-baseline gap-2">
                        <span class="text-[40px] font-sans tracking-[-2px] leading-none text-gray-900">{{ $g->formatted_price }}</span>
                        <span class="text-lg text-gray-400 font-light">/item</span>
                    </div>
                    <p class="text-base text-gray-500">Stock: <span class="{{ $g->stock <= 5 ? 'text-amber-500' : 'text-emerald-600' }} font-medium">{{ $g->stock }} left</span></p>
                </div>

                <div class="flex items-center gap-4 max-w-md">
                    <a href="{{ route('griptape.customize', ['id' => $g->id]) }}" class="flex-1 flex items-center justify-center gap-2 px-8 py-4 bg-[#1a1a2e] text-white text-base font-medium rounded-full hover:bg-[#16162a] transition-all duration-200 hover:scale-[0.98]">
                        Start Building
                    </a>
                    <form action="{{ route('griptape.addToCart') }}" method="POST">
                        @csrf
                        <input type="hidden" name="type" value="plain">
                        <input type="hidden" name="griptape_id" value="{{ $g->id }}">
                        <button type="submit" class="px-8 py-4 border border-gray-300 text-gray-900 text-base font-medium rounded-full hover:border-gray-900 hover:bg-gray-50 transition-all duration-200 hover:scale-[0.98]">
                            Buy Now
                        </button>
                    </form>
                </div>

                <div class="space-y-3 max-w-md">
                    <h3 class="text-base font-light text-gray-700">Description</h3>
                    <p class="text-lg text-black leading-relaxed">
                        {{ $g->description ?? 'The griptape is precision-crafted from premium materials with superior adhesive backing to deliver maximum traction and consistent performance under pressure.' }}
                    </p>
                </div>
            </div>

            <!-- Right Column: Image -->
            <div class="flex items-center justify-center mt-4 lg:mt-0">
                <div class="w-full max-w-[320px] sm:max-w-[360px] aspect-[9/13] bg-white border border-gray-200 rounded-2xl overflow-hidden flex items-center justify-center">
                    <img src="{{ $g->image ? asset('storage/'.$g->image) : asset('images/griptape.jpg') }}"
                         onerror="this.src='/images/griptape.jpg'"
                         alt="{{ $g->name }}"
                         class="w-full h-full object-contain p-6">
                </div>
            </div>

        </div>

        @else
        {{-- Multiple griptapes: tampilkan grid kartu --}}
        <div class="max-w-6xl mx-auto">
            <div class="mb-8 sm:mb-12">
                <h1 class="text-[44px] sm:text-[60px] lg:text-[80px] font-sans tracking-[-2px] sm:tracking-[-3px] lg:tracking-[-4px] leading-[0.9] mb-3 sm:mb-4">Griptape</h1>
                <div class="flex flex-wrap items-center gap-1.5 sm:gap-3 text-xs">
                    <span class="font-light text-gray-900">Choose Type</span>
                    <span class="text-gray-300">></span>
                    <span class="font-light text-gray-400">Apply Pattern</span>
                    <span class="text-gray-300 hidden sm:inline">></span>
                    <span class="font-light text-gray-400 hidden sm:inline">Complete</span>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($griptapes as $g)
                <div class="bg-white border border-gray-200 rounded-2xl overflow-hidden group hover:border-gray-400 hover:shadow-lg transition-all duration-300">

                    <!-- Product Image -->
                    <div class="h-56 flex items-center justify-center bg-gray-50 overflow-hidden">
                        <img src="{{ $g->image ? asset('storage/'.$g->image) : asset('images/griptape.jpg') }}"
                             onerror="this.src='/images/griptape.jpg'"
                             alt="{{ $g->name }}"
                             class="h-full w-full object-contain p-6 transition-transform duration-500 group-hover:scale-105">
                    </div>

                    <!-- Product Info -->
                    <div class="p-5 space-y-3">
                        <div>
                            <h4 class="text-base font-semibold text-gray-900">{{ $g->name }}</h4>
                            @if($g->sku)
                            <p class="text-xs text-gray-400 font-mono mt-0.5">{{ $g->sku }}</p>
                            @endif
                        </div>

                        <div class="flex items-center justify-between">
                            <span class="text-lg font-bold text-gray-900">{{ $g->formatted_price }}</span>
                            <span class="{{ $g->stock <= 5 ? 'text-amber-500' : 'text-emerald-600' }} text-sm font-medium">
                                {{ $g->stock }} left
                            </span>
                        </div>

                        @if($g->description)
                        <p class="text-sm text-gray-500 leading-relaxed line-clamp-2">{{ $g->description }}</p>
                        @endif

                        <!-- Actions -->
                        <div class="flex gap-2 pt-1">
                            <a href="{{ route('griptape.customize', ['id' => $g->id]) }}"
                               class="flex-1 flex items-center justify-center px-4 py-2.5 bg-[#1a1a2e] text-white text-sm font-medium rounded-full hover:bg-[#16162a] transition-all duration-200 hover:scale-[0.98]">
                                Customize
                            </a>
                            <form action="{{ route('griptape.addToCart') }}" method="POST">
                                @csrf
                                <input type="hidden" name="type" value="plain">
                                <input type="hidden" name="griptape_id" value="{{ $g->id }}">
                                <button type="submit"
                                    class="px-4 py-2.5 border border-gray-300 text-gray-900 text-sm font-medium rounded-full hover:border-gray-900 hover:bg-gray-50 transition-all duration-200">
                                    Buy Now
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

    </div>

</body>

</html>