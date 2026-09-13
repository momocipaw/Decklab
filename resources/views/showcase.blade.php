<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Showcase - DeckLab</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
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

        html,
        body,
        * {
            font-family: 'TWKEverett', ui-sans-serif, system-ui, sans-serif !important;
        }
    </style>
    @vite('resources/css/app.css')
</head>

<body class="bg-white text-black font-sans antialiased">

    <!-- Navbar -->
    <header class="fixed top-0 w-full border-b border-gray-300 bg-white z-50">
        <nav class="font-everett">
            <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-16">

                    <!-- Left Menu -->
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

                    <!-- Right Icons -->
                    <div class="flex items-center gap-4 sm:gap-6">
                        <a href="{{ route('customer.login') }}" class="hover:opacity-60 transition-opacity">
                            <img src="{{ asset('icons/user.svg') }}" alt="User"
                                class="w-5 h-5 sm:w-6 sm:h-6 object-contain" />
                        </a>
                        <a href="{{ url('/cart') }}" class="hover:opacity-60 transition-opacity">
                            <img src="{{ asset('icons/cart.svg') }}" alt="Cart"
                                class="w-5 h-5 sm:w-6 sm:h-6 object-contain" />
                        </a>
                    </div>

                </div>
            </div>
        </nav>
    </header>

    <!-- Main Content -->
    <main class="pt-2 min-h-screen">

        <section class="w-full py-12 sm:py-16 lg:py-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

                <!-- Header -->
                <div class="flex items-start gap-4 sm:gap-6 mb-5 sm:mb-7">
                    <a href="{{ url('/') }}" class="mt-2 sm:mt-3 lg:mt-4 flex-shrink-0 inline-flex items-center justify-center w-8 h-8 sm:w-10
                    sm:h-10 border-black" aria-label="Back to home">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7">
                            </path>
                        </svg>
                    </a>

                    <div>
                        <h1 class="text-4xl sm:text-5xl lg:text-[64px] font-sans leading-[0.95] tracking-tight">
                            Showcase
                        </h1>
                        <p class="text-base sm:text-lg lg:text-xl text-black">Created by team and community.</p>
                    </div>
                </div>

                <!-- Divider -->
                <div class="border-t border-black mb-5 sm:mb-7"></div>

                <!-- Flash Messages -->
                @if(session('success'))
                    <div
                        class="mb-5 px-4 py-3 bg-green-50 border border-green-200 text-green-800 text-sm font-medium flex items-center gap-2">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        {{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="mb-5 px-4 py-3 bg-red-50 border border-red-200 text-red-800 text-sm font-medium">
                        <ul class="list-disc list-inside space-y-1">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Filters & Upload -->
                <div class="flex items-center justify-between mb-5 sm:mb-7">
                    <!-- Filter Buttons -->
                    <div class="flex items-center gap-2 sm:gap-3">
                        <button onclick="setFilter(this, 'all')"
                            class="filter-btn active px-4 py-1.5 text-sm sm:text-base font-medium border border-black bg-black text-white transition-all duration-200">
                            All
                        </button>
                        <button onclick="setFilter(this, 'team')"
                            class="filter-btn px-4 py-1.5 text-sm sm:text-base font-medium border border-black bg-white text-black hover:bg-black hover:text-white transition-all duration-200">
                            Team
                        </button>
                        <button onclick="setFilter(this, 'community')"
                            class="filter-btn px-4 py-1.5 text-sm sm:text-base font-medium border border-black bg-white text-black hover:bg-black hover:text-white transition-all duration-200">
                            Community
                        </button>
                    </div>

                    <!-- Upload Button -->
                    <button onclick="openUploadModal()"
                        class="inline-flex items-center gap-2 px-4 py-1.5 text-sm sm:text-base font-medium border border-black bg-white text-black hover:bg-black hover:text-white transition-all duration-200">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4">
                            </path>
                        </svg>
                        Upload Design
                    </button>
                </div>

                <!-- Card Grid -->
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-x-3 gap-y-5 sm:gap-x-4 sm:gap-y-7">

                    @forelse($showcases as $showcase)
                        @php
                            $isTeam = $showcase->user_id !== null && $showcase->customer_id === null;
                            $category = $isTeam ? 'team' : 'community';
                            $uploaderLabel = $isTeam ? 'by DECKLAB' : 'by ' . strtoupper($showcase->uploader_name);
                        @endphp
                        <div class="showcase-card group flex flex-col gap-3" data-category="{{ $category }}">
                            <!-- Image wrapper with like button -->
                            <div class="relative aspect-[4/5] w-full bg-[#000000] overflow-hidden">
                                <img src="{{ asset('storage/' . $showcase->image) }}" alt="{{ $showcase->title }}"
                                    class="w-full h-full object-contain p-4 transition-transform duration-500 ease-in-out group-hover:scale-[1.04]"
                                    onerror="this.src='{{ asset('images/' . $showcase->image) }}'">

                                <!-- Like button overlay -->
                                @php $isLiked = in_array($showcase->id, $likedIds); @endphp
                                <button onclick="toggleLike(this)" data-id="{{ $showcase->id }}"
                                    data-liked="{{ $isLiked ? 'true' : 'false' }}"
                                    class="like-btn absolute bottom-3 right-3 z-10 flex items-center gap-1.5 bg-white px-3 py-1.5 text-xs font-medium {{ $isLiked ? 'text-red-500' : 'text-black' }} border border-gray-200 hover:border-gray-400 transition-all duration-200 select-none shadow-sm"
                                    aria-label="Like">
                                    <svg class="like-icon w-4 h-4 transition-all duration-200"
                                        xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                        fill="{{ $isLiked ? 'currentColor' : 'none' }}"
                                        stroke="{{ $isLiked ? 'none' : 'currentColor' }}" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <path
                                            d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z" />
                                    </svg>
                                    <span class="like-count">{{ $showcase->likes }}</span>
                                </button>
                            </div>

                            <!-- Card Info -->
                            <div class="flex flex-col gap-0.5">
                                <p class="text-sm sm:text-base font-medium leading-tight">{{ $showcase->title }}</p>
                                <p class="text-sm sm:text-base text-gray-500 leading-tight">{{ $uploaderLabel }}</p>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full text-center py-16">
                            <p class="text-gray-400 text-lg">Belum ada showcase. Jadilah yang pertama upload!</p>
                        </div>
                    @endforelse

                </div>

            </div>
        </section>
    </main>

    <!-- Upload Modal Overlay -->
    <div id="uploadModal" class="fixed inset-0 z-[100] hidden">
        <!-- Backdrop -->
        <div class="absolute inset-0 bg-black/50 backdrop-blur-sm" onclick="closeUploadModal()"></div>

        <!-- Modal Content -->
        <div class="absolute inset-0 flex items-center justify-center p-4">
            <div class="relative bg-white w-full max-w-lg border border-black shadow-2xl max-h-[90vh] overflow-y-auto">

                <!-- Modal Header -->
                <div class="flex items-center justify-between px-6 py-4 border-b border-black">
                    <h2 class="text-xl sm:text-2xl font-medium">Upload Design</h2>
                    <button onclick="closeUploadModal()" class="p-1 hover:opacity-60 transition-opacity"
                        aria-label="Close">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <!-- Modal Body -->
                <form action="{{ route('showcase.store') }}" method="POST" enctype="multipart/form-data"
                    class="px-6 py-5 space-y-5">
                    @csrf

                    <!-- Name (only for guest) -->
                    @if(!Auth::guard('customer')->check())
                        <div>
                            <label for="submitted_by" class="block text-sm font-medium text-black mb-1.5">Nama Kamu <span
                                    class="text-red-500">*</span></label>
                            <input type="text" name="submitted_by" id="submitted_by" value="{{ old('submitted_by') }}"
                                placeholder="Masukkan nama kamu"
                                class="w-full px-3 py-2.5 border border-gray-300 text-sm focus:border-black focus:ring-0 focus:outline-none transition-colors"
                                required>
                        </div>
                    @else
                        <div class="px-3 py-2.5 bg-gray-50 border border-gray-200 text-sm text-gray-600">
                            Upload sebagai <span
                                class="font-medium text-black">{{ Auth::guard('customer')->user()->name }}</span>
                        </div>
                    @endif

                    <!-- Title -->
                    <div>
                        <label for="title" class="block text-sm font-medium text-black mb-1.5">Judul Desain <span
                                class="text-red-500">*</span></label>
                        <input type="text" name="title" id="title" value="{{ old('title') }}"
                            placeholder="e.g. MIDNIGHT SERPENT"
                            class="w-full px-3 py-2.5 border border-gray-300 text-sm focus:border-black focus:ring-0 focus:outline-none transition-colors uppercase"
                            maxlength="100" required>
                    </div>

                    <!-- Image Upload -->
                    <div>
                        <label class="block text-sm font-medium text-black mb-1.5">Gambar Desain <span
                                class="text-red-500">*</span></label>
                        <div id="dropZone"
                            class="relative border-2 border-dashed border-gray-300 hover:border-black transition-colors cursor-pointer"
                            onclick="document.getElementById('imageInput').click()">

                            <!-- Default state -->
                            <div id="dropZoneDefault" class="flex flex-col items-center justify-center py-10 px-4">
                                <svg class="w-10 h-10 text-gray-400 mb-3" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                    </path>
                                </svg>
                                <p class="text-sm text-gray-500 text-center">
                                    <span class="font-medium text-black">Klik untuk upload</span> atau drag & drop
                                </p>
                                <p class="text-xs text-gray-400 mt-1">JPG, JPEG, PNG (Maks. 2MB)</p>
                            </div>

                            <!-- Preview state -->
                            <div id="dropZonePreview" class="hidden">
                                <img id="imagePreview" src="" alt="Preview"
                                    class="w-full aspect-[4/5] object-contain bg-black p-4">
                                <div
                                    class="px-3 py-2 bg-gray-50 border-t border-gray-200 flex items-center justify-between">
                                    <span id="fileName" class="text-xs text-gray-500 truncate"></span>
                                    <button type="button" onclick="event.stopPropagation(); clearImage()"
                                        class="text-xs text-red-500 hover:text-red-700 font-medium">Hapus</button>
                                </div>
                            </div>

                            <input type="file" name="image" id="imageInput" accept="image/jpeg,image/jpg,image/png"
                                class="hidden" onchange="previewImage(this)" required>
                        </div>
                    </div>

                    <!-- Description -->
                    <div>
                        <label for="description" class="block text-sm font-medium text-black mb-1.5">Deskripsi <span
                                class="text-gray-400">(opsional)</span></label>
                        <textarea name="description" id="description" rows="3"
                            placeholder="Ceritakan tentang desain kamu..."
                            class="w-full px-3 py-2.5 border border-gray-300 text-sm focus:border-black focus:ring-0 focus:outline-none transition-colors resize-none"
                            maxlength="500">{{ old('description') }}</textarea>
                    </div>

                    <!-- Info -->
                    <div class="flex items-start gap-2 px-3 py-2.5 bg-gray-50 border border-gray-200">
                        <svg class="w-4 h-4 text-gray-400 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <p class="text-xs text-gray-500">Desain kamu akan ditinjau oleh tim DeckLab sebelum ditampilkan
                            di galeri showcase.</p>
                    </div>

                    <!-- Submit -->
                    <button type="submit"
                        class="w-full py-3 bg-black text-white text-sm font-medium hover:bg-gray-800 transition-colors">
                        Submit Design
                    </button>
                </form>
            </div>
        </div>
    </div>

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

    <script>
        // === Upload Modal ===
        function openUploadModal() {
            document.getElementById('uploadModal').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function closeUploadModal() {
            document.getElementById('uploadModal').classList.add('hidden');
            document.body.style.overflow = '';
        }

        // Close on Escape key
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') closeUploadModal();
        });

        // === Image Preview ===
        function previewImage(input) {
            if (input.files && input.files[0]) {
                const file = input.files[0];

                // Validate size (2MB)
                if (file.size > 2 * 1024 * 1024) {
                    alert('Ukuran file maksimal 2MB');
                    input.value = '';
                    return;
                }

                const reader = new FileReader();
                reader.onload = function (e) {
                    document.getElementById('imagePreview').src = e.target.result;
                    document.getElementById('fileName').textContent = file.name;
                    document.getElementById('dropZoneDefault').classList.add('hidden');
                    document.getElementById('dropZonePreview').classList.remove('hidden');
                };
                reader.readAsDataURL(file);
            }
        }

        function clearImage() {
            document.getElementById('imageInput').value = '';
            document.getElementById('dropZoneDefault').classList.remove('hidden');
            document.getElementById('dropZonePreview').classList.add('hidden');
        }

        // Drag & Drop support
        const dropZone = document.getElementById('dropZone');
        if (dropZone) {
            ['dragenter', 'dragover'].forEach(event => {
                dropZone.addEventListener(event, (e) => {
                    e.preventDefault();
                    dropZone.classList.add('border-black', 'bg-gray-50');
                });
            });

            ['dragleave', 'drop'].forEach(event => {
                dropZone.addEventListener(event, (e) => {
                    e.preventDefault();
                    dropZone.classList.remove('border-black', 'bg-gray-50');
                });
            });

            dropZone.addEventListener('drop', (e) => {
                const files = e.dataTransfer.files;
                if (files.length > 0) {
                    const input = document.getElementById('imageInput');
                    input.files = files;
                    previewImage(input);
                }
            });
        }

        // === Like Toggle (AJAX) ===
        function toggleLike(btn) {
            if (btn.dataset.loading === 'true') return;
            btn.dataset.loading = 'true';

            const id = btn.dataset.id;
            const icon = btn.querySelector('.like-icon');
            const countEl = btn.querySelector('.like-count');
            const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

            fetch(`/showcase/${id}/like`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                },
            })
                .then(res => res.json())
                .then(data => {
                    countEl.textContent = data.likes;
                    btn.dataset.liked = data.liked ? 'true' : 'false';

                    if (data.liked) {
                        icon.setAttribute('fill', 'currentColor');
                        icon.setAttribute('stroke', 'none');
                        btn.classList.add('text-red-500');
                    } else {
                        icon.setAttribute('fill', 'none');
                        icon.setAttribute('stroke', 'currentColor');
                        btn.classList.remove('text-red-500');
                    }
                })
                .catch(err => console.error('Like error:', err))
                .finally(() => btn.dataset.loading = 'false');
        }

        // === Filter ===
        function setFilter(activeBtn, category) {
            // Toggle active button styling
            document.querySelectorAll('.filter-btn').forEach(btn => {
                btn.classList.remove('bg-black', 'text-white');
                btn.classList.add('bg-white', 'text-black');
            });
            activeBtn.classList.remove('bg-white', 'text-black');
            activeBtn.classList.add('bg-black', 'text-white');

            // Filter cards
            document.querySelectorAll('.showcase-card').forEach(card => {
                if (category === 'all' || card.dataset.category === category) {
                    card.style.display = '';
                } else {
                    card.style.display = 'none';
                }
            });
        }

        // Auto-open modal if there were validation errors
        @if($errors->any())
            openUploadModal();
        @endif
    </script>


</body>

</html>