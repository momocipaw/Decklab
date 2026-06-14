<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Standard</title>
    @vite('resources/css/app.css')
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        /* Hide scrollbar for Chrome, Safari and Opera */
        .scrollbar-hide::-webkit-scrollbar {
            display: none;
        }

        /* Hide scrollbar for IE, Edge and Firefox */
        .scrollbar-hide {
            -ms-overflow-style: none;
            /* IE and Edge */
            scrollbar-width: none;
            /* Firefox */
        }
    </style>
</head>

<body class="bg-white h-screen w-screen overflow-hidden relative">

    <!-- Navigation / Close -->
    <button onclick="window.history.back()" class="absolute top-8 left-8 z-50 group flex items-center gap-3">
        <div
            class="w-12 h-12 rounded-full border border-gray-200 flex items-center justify-center bg-white group-hover:border-black transition-colors">
            <svg class="w-5 h-5 text-gray-900" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10 19l-7-7m0 0l7-7m-7 7h18">
                </path>
            </svg>
        </div>
        <span
            class="text-sm font-medium text-gray-900 opacity-0 group-hover:opacity-100 -translate-x-2 group-hover:translate-x-0 transition-all duration-300">Back</span>
    </button>

    <!-- Main Container -->
    <div class="h-full w-full flex items-start justify-between px-16 pt-24">

        <!-- Left Side: Typography -->
        <div class="flex-1 z-10">
            <h1 class="text-[7rem] font-bold text-gray-900 tracking-tighter leading-[0.9] capitalize">
                {{ $truck->type }}
            </h1>
            <div class="mt-16">
                <h3 class="text-sm font-semibold text-gray-900 uppercase tracking-wider mb-3">Description</h3>
                <p class="text-gray-600 text-base max-w-md leading-relaxed">
                    {{ $truck->description ?? 'The ' . ucfirst($truck->type) . ' Skateboard Truck is built for reliable all-around performance, featuring a solid construction that delivers consistent stability, smooth turning response, and dependable durability for everyday street and park riding.' }}
                </p>
            </div>
        </div>

        <!-- Right Side: Product Image with Vertical Thumbnail Slider -->
        <div class="flex-1 flex items-center justify-end gap-6 pr-8" x-data="{ currentImage: 0, images: [
            '{{ $truck->image ? asset('storage/'.$truck->image) : asset('images/'.$truck->type.'/'.$truck->type.'1.jpeg') }}',
            '{{ asset('images/'.$truck->type.'/'.$truck->type.'2.jpeg') }}',
            '{{ asset('images/'.$truck->type.'/'.$truck->type.'3.jpeg') }}',
        ] }">
            <!-- Main Image Display -->
            <div class="relative">
                <template x-for="(image, index) in images" :key="index">
                    <img :src="image" alt="{{ ucfirst($truck->type) }} Truck" x-show="currentImage === index"
                        x-transition:enter="transition ease-out duration-300"
                        x-transition:enter-start="opacity-0 transform scale-95"
                        x-transition:enter-end="opacity-100 transform scale-100"
                        x-transition:leave="transition ease-in duration-200"
                        x-transition:leave-start="opacity-100 transform scale-100"
                        x-transition:leave-end="opacity-0 transform scale-95"
                        onerror="this.src='/images/Independent-trucks.jpg'"
                        class="h-[70vh] w-auto object-contain drop-shadow-2xl">
                </template>
            </div>

            <!-- Vertical Thumbnail Slider -->
            <div class="flex flex-col gap-3 max-h-[70vh] overflow-y-auto scrollbar-hide">
                <template x-for="(image, index) in images" :key="index">
                    <button @click="currentImage = index"
                        :class="currentImage === index ? 'border-black ring-2 ring-black' : 'border-gray-200 hover:border-gray-400'"
                        class="w-24 h-24 rounded-lg border-2 overflow-hidden transition-all duration-200 flex-shrink-0">
                        <img :src="image" alt="Thumbnail" onerror="this.src='/images/Independent-trucks.jpg'" class="w-full h-full object-cover">
                    </button>
                </template>
            </div>
        </div>

    </div>

    <!-- Bottom Action Bar -->
    <form action="{{ route('truck.addToCart') }}" method="POST"
        class="absolute bottom-8 left-1/2 -translate-x-1/2 z-50 flex items-center gap-6 bg-white/95 backdrop-blur-md px-8 py-4 rounded-full shadow-2xl border border-gray-200">
        @csrf
        <input type="hidden" name="truck_id" value="{{ $truck->id }}">

        <!-- Price -->
        <div class="flex items-baseline gap-1 pr-6 border-r border-gray-300">
            <span class="text-lg font-bold text-gray-900">{{ $truck->formatted_price }}</span>
        </div>

        <!-- Size Selector -->
        <div class="flex items-center gap-2 px-4" x-data="{ selectedSize: '144' }">
            <input type="hidden" name="size" x-model="selectedSize">
            <span class="text-sm font-medium text-gray-500 mr-2">Size:</span>
            <button type="button" @click="selectedSize = '139'"
                :class="selectedSize === '139' ? 'bg-black text-white shadow-md' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'"
                class="px-4 py-2 rounded-full text-sm font-medium transition-all">139</button>
            <button type="button" @click="selectedSize = '144'"
                :class="selectedSize === '144' ? 'bg-black text-white shadow-md' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'"
                class="px-4 py-2 rounded-full text-sm font-medium transition-all">144</button>
            <button type="button" @click="selectedSize = '149'"
                :class="selectedSize === '149' ? 'bg-black text-white shadow-md' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'"
                class="px-4 py-2 rounded-full text-sm font-medium transition-all">149</button>
        </div>

        <!-- Divider -->
        <div class="h-8 w-px bg-gray-300"></div>

        <!-- Select Button -->
        <button type="submit"
            class="px-10 py-3 bg-black text-white text-sm font-semibold uppercase tracking-wider rounded-full hover:bg-gray-800 transition-all duration-300 shadow-lg hover:shadow-xl">
            Add
        </button>
    </form>

</body>

</html>