<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Griptape - Kustomisasi | DeckLab</title>
    @vite('resources/css/app.css')
    @vite('resources/js/griptape.js')
</head>

<body class="bg-white overflow-hidden">

    <!-- Navigation Header -->
    <div class="fixed top-0 left-0 right-0 z-50 flex justify-between items-center p-3 sm:p-4">

        <!-- Back Button -->
        <button onclick="confirmBack()"
            class="flex items-center gap-1.5 sm:gap-2 px-3 sm:px-4 py-2 text-xs sm:text-sm bg-white text-black rounded-full hover:scale-95 transition min-h-[40px]">

            <!-- Left Arrow -->
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
            </svg>

            Back
        </button>

        <!-- Add Button -->
        <button onclick="confirmAdd()"
            class="flex items-center gap-1.5 sm:gap-2 px-3 sm:px-4 py-2 text-xs sm:text-sm bg-white text-black rounded-full hover:scale-95 transition min-h-[40px]">

            Add

            <!-- Right Arrow -->
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
            </svg>

        </button>

    </div>


    <form id="customForm" action="{{ route('griptape.storeCustomization') }}" method="POST" enctype="multipart/form-data" class="hidden">
        @csrf
        <input type="hidden" name="griptape_id" value="{{ $griptape->id }}">
        <input type="hidden" name="color" id="form_color" value="#8B6F47">
        <input type="hidden" name="effect" id="form_effect" value="matte">
        <input type="hidden" name="text_content" id="form_text_content">
        <input type="hidden" name="font_size" id="form_font_size">
        <input type="hidden" name="text_color" id="form_text_color">
        <input type="hidden" name="offset_x" id="form_offset_x">
        <input type="hidden" name="offset_y" id="form_offset_y">
        <input type="hidden" name="scale" id="form_scale">
        <input type="hidden" name="rotation" id="form_rotation">
        <input type="hidden" name="repeat" id="form_repeat">
        <input type="hidden" name="colors" id="form_colors">
        <input type="hidden" name="has_image" id="form_has_image" value="0">
    </form>


    <!-- ===== Custom Modals (replaces window.confirm blocked by Three.js canvas) ===== -->

    <!-- Modal: Add to Cart -->
    <div id="modal-add" style="display:none; position:fixed; inset:0; z-index:9999; background:rgba(0,0,0,0.55); backdrop-filter:blur(4px); align-items:center; justify-content:center;">
        <div style="background:#fff; border-radius:1rem; padding:1.75rem 2rem; width:22rem; max-width:90vw; box-shadow:0 20px 60px rgba(0,0,0,0.3); animation:slideUp .2s ease;">
            <div style="display:flex; align-items:center; gap:.75rem; margin-bottom:1rem;">
                <div style="width:2.25rem; height:2.25rem; background:#f0fdf4; border-radius:50%; display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="#16a34a" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                </div>
                <div>
                    <p style="font-weight:700; font-size:.9rem; color:#0f172a;">Tambah ke Keranjang?</p>
                    <p style="font-size:.75rem; color:#64748b; margin-top:.15rem;">Item dengan kustomisasi ini akan ditambahkan.</p>
                </div>
            </div>
            <div style="display:flex; gap:.75rem; justify-content:flex-end; margin-top:1.25rem;">
                <button onclick="closeModal('modal-add')" style="padding:.5rem 1.25rem; border-radius:.5rem; border:1px solid #e2e8f0; background:#f8fafc; font-size:.8rem; font-weight:600; color:#475569; cursor:pointer;">Batal</button>
                <button onclick="doAdd()" style="padding:.5rem 1.25rem; border-radius:.5rem; border:none; background:#0f172a; color:#fff; font-size:.8rem; font-weight:600; cursor:pointer;">Ya, Tambahkan</button>
            </div>
        </div>
    </div>

    <!-- Modal: Back Confirmation -->
    <div id="modal-back" style="display:none; position:fixed; inset:0; z-index:9999; background:rgba(0,0,0,0.55); backdrop-filter:blur(4px); align-items:center; justify-content:center;">
        <div style="background:#fff; border-radius:1rem; padding:1.75rem 2rem; width:22rem; max-width:90vw; box-shadow:0 20px 60px rgba(0,0,0,0.3); animation:slideUp .2s ease;">
            <div style="display:flex; align-items:center; gap:.75rem; margin-bottom:1rem;">
                <div style="width:2.25rem; height:2.25rem; background:#fff7ed; border-radius:50%; display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="#d97706" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                </div>
                <div>
                    <p style="font-weight:700; font-size:.9rem; color:#0f172a;">Tinggalkan Halaman?</p>
                    <p style="font-size:.75rem; color:#64748b; margin-top:.15rem;">Perubahan kustomisasi tidak akan tersimpan.</p>
                </div>
            </div>
            <div style="display:flex; gap:.75rem; justify-content:flex-end; margin-top:1.25rem;">
                <button onclick="closeModal('modal-back')" style="padding:.5rem 1.25rem; border-radius:.5rem; border:1px solid #e2e8f0; background:#f8fafc; font-size:.8rem; font-weight:600; color:#475569; cursor:pointer;">Tetap Disini</button>
                <button onclick="doBack()" style="padding:.5rem 1.25rem; border-radius:.5rem; border:none; background:#0f172a; color:#fff; font-size:.8rem; font-weight:600; cursor:pointer;">Tinggalkan</button>
            </div>
        </div>
    </div>

    <style>
        @keyframes slideUp { from { opacity:0; transform:translateY(12px); } to { opacity:1; transform:translateY(0); } }
    </style>

    <script>
        /* ---- Modal helpers ---- */
        function showModal(id) {
            document.getElementById(id).style.display = 'flex';
        }
        function closeModal(id) {
            document.getElementById(id).style.display = 'none';
        }
        // Close modal if clicking backdrop
        ['modal-add','modal-back'].forEach(function(id){
            document.getElementById(id).addEventListener('click', function(e){
                if (e.target === this) closeModal(id);
            });
        });

        /* ---- Back ---- */
        function confirmBack() { showModal('modal-back'); }
        function doBack() { window.history.back(); }

        /* ---- Add ---- */
        function confirmAdd() { showModal('modal-add'); }

        function doAdd() {
            closeModal('modal-add');
            try {
                document.getElementById('form_color').value = document.getElementById('colorInput').value;
                const activeEffect = document.querySelector('.effect-card.active');
                if (activeEffect) {
                    document.getElementById('form_effect').value = activeEffect.getAttribute('data-effect');
                }

                const textInput = document.getElementById('gripTextInput');
                const fontSize = document.getElementById('gripFontSizeSlider');
                const textColor = document.getElementById('gripTextColorInput');

                if(textInput) document.getElementById('form_text_content').value = textInput.value;
                if(fontSize) document.getElementById('form_font_size').value = fontSize.value;
                if(textColor) document.getElementById('form_text_color').value = textColor.value;

                // Image upload — use preserved File object (file input is cleared by Three.js)
                const storedFile = window._uploadedFile || null;
                const hasImage = !!storedFile;
                document.getElementById('form_has_image').value = hasImage ? 1 : 0;

                const offsetX = document.getElementById('offsetX');
                const offsetY = document.getElementById('offsetY');
                const textureScale = document.getElementById('textureScale');
                const textureRotation = document.getElementById('textureRotation');
                const toggleRepeat = document.getElementById('toggleRepeat');

                document.getElementById('form_offset_x').value = offsetX ? parseInt(offsetX.value) : 0;
                document.getElementById('form_offset_y').value = offsetY ? parseInt(offsetY.value) : 0;
                document.getElementById('form_scale').value    = textureScale ? (textureScale.value / 100).toFixed(2) : '1.00';
                document.getElementById('form_rotation').value = textureRotation ? parseInt(textureRotation.value) : 0;
                document.getElementById('form_repeat').value   = toggleRepeat && toggleRepeat.getAttribute('data-active') === 'true' ? 1 : 0;

                // Colors array
                const baseColor = document.getElementById('colorInput').value;
                document.getElementById('form_colors').value = JSON.stringify([baseColor]);

                // Re-create file input with stored File and attach to form
                if (hasImage) {
                    const dt = new DataTransfer();
                    dt.items.add(storedFile);
                    const fileInput = document.createElement('input');
                    fileInput.type = 'file';
                    fileInput.name = 'uploaded_image';
                    fileInput.files = dt.files;
                    fileInput.style.display = 'none';
                    document.getElementById("customForm").appendChild(fileInput);
                }

                document.getElementById("customForm").submit();

            } catch(e) {
                console.error('Add error:', e);
                alert('Terjadi kesalahan: ' + e.message);
            }
        }
    </script>

    <!-- 3D Canvas -->
    <div id="deck-canvas" class="w-full"
        style="position: relative; z-index: 1; height: 100vh; background: radial-gradient(circle, #575a5d 0, #0e0e10 90%);"></div>

    <!-- Customization Panel -->
    <div class="customization-panel mt-6">

        <!-- Color Section -->
        <div class="customization-section">
            <h3 class="section-label">Color</h3>

            <!-- Color Preview Circle -->
            <div class="color-preview-wrapper">
                <div id="colorPreview" class="color-preview" onclick="document.getElementById('colorInput').click()"
                    style="background-color: #8B6F47;"></div>
            </div>

            <!-- Hidden Color Input -->
            <input type="color" id="colorInput" class="hidden" value="#8B6F47">
        </div>

        <!-- Add Image Button -->
        <button class="add-image-btn"
            onclick="document.getElementById('uploadGuidelinesModal').classList.remove('hidden')">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z">
                </path>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M15 13a3 3 0 11-6 0 3 3 0 016 0z">
                </path>
            </svg>
            Upload Image
        </button>

        <!-- Add Text Section -->
        <div class="customization-section">
            <h3 class="section-label">Add Text</h3>

            <!-- Text Input -->
            <div class="text-input-wrapper">
                <input type="text" id="gripTextInput" class="deck-text-input" placeholder="Type your text..."
                    maxlength="30">
            </div>

            <!-- Font Size Slider -->
            <div class="wrap-slider-group">
                <div class="wrap-slider-header">
                    <label>Font Size</label>
                    <span id="gripFontSizeValue">48</span>
                </div>
                <input type="range" id="gripFontSizeSlider" class="wrap-slider" min="16" max="120" value="48" step="2">
            </div>

            <!-- Text Color -->
            <div class="text-color-row">
                <label class="text-color-label">Text Color</label>
                <div class="text-color-picker-wrapper">
                    <div id="gripTextColorPreview" class="text-color-preview" style="background-color: #FFFFFF;"
                        onclick="document.getElementById('gripTextColorInput').click()"></div>
                    <input type="color" id="gripTextColorInput" class="hidden" value="#FFFFFF">
                </div>
            </div>

            <!-- Apply / Remove Text Buttons -->
            <button id="gripApplyTextBtn" class="add-image-btn" style="margin-bottom: 8px;">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                </svg>
                Apply Text
            </button>

            <button id="gripRemoveTextBtn" class="wrap-remove-btn">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                </svg>
                Remove Text
            </button>
        </div>

        <!-- Wrap Controls (hidden until image uploaded) -->
        <div id="wrapControls" class="wrap-controls hidden">
            <h3 class="section-label">Wrap Position</h3>

            <!-- Image Preview Thumbnail -->
            <div class="wrap-preview-wrapper">
                <div id="wrapPreview" class="wrap-preview">
                    <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </div>
            </div>

            <!-- Offset X -->
            <div class="wrap-slider-group">
                <div class="wrap-slider-header">
                    <label>Offset X</label>
                    <span id="offsetXValue">0</span>
                </div>
                <input type="range" id="offsetX" class="wrap-slider" min="-100" max="100" value="0" step="1">
            </div>

            <!-- Offset Y -->
            <div class="wrap-slider-group">
                <div class="wrap-slider-header">
                    <label>Offset Y</label>
                    <span id="offsetYValue">0</span>
                </div>
                <input type="range" id="offsetY" class="wrap-slider" min="-100" max="100" value="0" step="1">
            </div>

            <!-- Scale -->
            <div class="wrap-slider-group">
                <div class="wrap-slider-header">
                    <label>Scale</label>
                    <span id="scaleValue">1.0</span>
                </div>
                <input type="range" id="textureScale" class="wrap-slider" min="10" max="500" value="100" step="5">
            </div>

            <!-- Rotation -->
            <div class="wrap-slider-group">
                <div class="wrap-slider-header">
                    <label>Rotation</label>
                    <span id="rotationValue">0°</span>
                </div>
                <input type="range" id="textureRotation" class="wrap-slider" min="0" max="360" value="0" step="1">
            </div>

            <!-- Tiling Toggle -->
            <div class="wrap-toggle-group">
                <label>Repeat / Tile</label>
                <button id="toggleRepeat" class="wrap-toggle-btn" data-active="false">
                    <span class="toggle-knob"></span>
                </button>
            </div>

            <!-- Reset Button -->
            <button id="resetWrap" class="wrap-reset-btn">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                </svg>
                Reset Position
            </button>

            <!-- Remove Image Button -->
            <button id="removeImage" class="wrap-remove-btn">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                </svg>
                Remove Image
            </button>
        </div>

        <!-- Effect Section -->
        <div class="customization-section">
            <h3 class="section-label">Effect</h3>

            <!-- Effect Preview Circle -->
            <div class="color-preview-wrapper">
                <div id="effectPreview" class="effect-preview"></div>
            </div>

            <!-- Effect Cards -->
            <div class="effect-cards">
                <button class="effect-card active" data-effect="matte">
                    <div class="effect-indicator matte-indicator"></div>
                    <span>Matte</span>
                </button>
                <button class="effect-card" data-effect="glossy">
                    <div class="effect-indicator glossy-indicator"></div>
                    <span>Glossy<br>+ Rp. 50.000</span>
                </button>
            </div>
        </div>

    </div>

    <!-- Hidden File Input for Image Upload -->
    <input type="file" id="imageUpload" accept=".jpg,.jpeg,.png" class="hidden">

    <!-- Drag & Drop Overlay -->
    <div id="dropOverlay" class="drop-overlay hidden">
        <div class="drop-zone">
            <svg class="w-16 h-16 mb-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
            </svg>
            <p class="text-xl font-medium text-gray-700">Drop your image here</p>
            <p class="text-sm text-gray-500 mt-2">PNG, JPG, or SVG</p>
        </div>
    </div>

    <!-- Upload Guidelines Modal -->
    <div id="uploadGuidelinesModal" class="upload-modal-overlay hidden">
        <div class="upload-modal">
            <button class="upload-modal-close"
                onclick="document.getElementById('uploadGuidelinesModal').classList.add('hidden')">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
            <h2 class="upload-modal-title">Upload Guidelines</h2>
            <div class="upload-modal-rules">
                <div class="upload-rule">
                    <div class="upload-rule-dot"></div>
                    <span>Use JPG or PNG format</span>
                </div>
                <div class="upload-rule">
                    <div class="upload-rule-dot"></div>
                    <span>Maximum file size 2 MB</span>
                </div>
                <div class="upload-rule">
                    <div class="upload-rule-dot"></div>
                    <span>You can adjust position, scale, and rotation after upload</span>
                </div>
            </div>
            <button class="upload-modal-btn"
                onclick="document.getElementById('imageUpload').click(); document.getElementById('uploadGuidelinesModal').classList.add('hidden')">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                </svg>
                Choose File
            </button>
        </div>
    </div>

    <!-- Error Toast -->
    <div id="uploadErrorToast" class="upload-error-toast hidden">
        <div class="upload-error-content">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4.832c-.77-.833-2.694-.833-3.464 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z" />
            </svg>
            <span id="uploadErrorMessage"></span>
        </div>
    </div>

</body>

</html>