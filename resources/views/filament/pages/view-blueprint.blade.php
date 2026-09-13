<x-filament-panels::page>
<style>
    .bp-card { background:#fff; border-radius:1rem; border:1px solid #f1f5f9; overflow:hidden; }
    .bp-label { font-size:.65rem; font-weight:700; letter-spacing:.12em; text-transform:uppercase; color:#94a3b8; display:flex; align-items:center; gap:.25rem; }
    .bp-label svg { width:.75rem !important; height:.75rem !important; flex-shrink:0; }
    .bp-divider { border:none; border-top:1px solid #f1f5f9; margin:0; }

    .bp-info { display:grid; grid-template-columns:repeat(4,1fr); }
    .bp-info-cell { padding:1.25rem 1.5rem; border-right:1px solid #f1f5f9; }
    .bp-info-cell:last-child { border-right:none; }
    .bp-val { font-size:.95rem; font-weight:700; color:#0f172a; margin-top:.25rem; }
    .bp-sub { font-size:.75rem; color:#94a3b8; margin-top:.1rem; }

    .bp-comp { background:#f8fafc; border-radius:.75rem; border:1px solid #e2e8f0; padding:1.25rem; }
    .bp-comp-hdr { display:flex; align-items:center; justify-content:space-between; margin-bottom:1.25rem; }
    .bp-comp-left { display:flex; align-items:center; gap:.75rem; }
    .bp-icon { width:2.25rem; height:2.25rem; background:#fff; border:1px solid #e2e8f0; border-radius:.5rem; display:flex; align-items:center; justify-content:center; }
    .bp-icon svg { width:1rem !important; height:1rem !important; }
    .bp-name { font-size:1rem; font-weight:700; color:#0f172a; }
    .bp-variant { font-size:.75rem; font-weight:500; color:#475569; background:#fff; border:1px solid #e2e8f0; border-radius:2rem; padding:.25rem .875rem; }

    .bp-row-3 { display:grid; grid-template-columns:repeat(3,1fr); gap:1rem; margin-bottom:1rem; }
    .bp-row-4 { display:grid; grid-template-columns:repeat(4,1fr); gap:1rem; }
    .bp-box { background:#fff; border:1px solid #e2e8f0; border-radius:.625rem; padding:.75rem 1rem; min-height:2.75rem; display:flex; align-items:center; }
    .bp-v { font-size:.875rem; color:#0f172a; }
    .bp-empty { font-size:.875rem; color:#cbd5e1; }

    .bp-img-box { background:linear-gradient(135deg,#e8845a 0%,#c05c35 60%,#8b3d1f 100%); border-radius:.625rem; height:7.5rem; display:flex; flex-direction:column; align-items:center; justify-content:center; color:white; gap:.25rem; overflow:hidden; }
    .bp-img-box img { width:100%; height:100%; object-fit:cover; }
    .bp-img-box svg { width:1.5rem !important; height:1.5rem !important; }
    .bp-no-img { display:flex; flex-direction:column; align-items:center; justify-content:center; height:7.5rem; color:#94a3b8; }
    .bp-no-img svg { width:1.5rem !important; height:1.5rem !important; }

    .bp-swatches { display:flex; align-items:center; gap:.625rem; flex-wrap:wrap; }
    .bp-swatch { width:2rem; height:2rem; border-radius:50%; border:2px solid rgba(255,255,255,.8); box-shadow:0 0 0 1px #e2e8f0; }

    .bp-badge { display:inline-flex; align-items:center; padding:.2rem .75rem; border-radius:2rem; font-size:.7rem; font-weight:600; border:1px solid; }
    .bp-badge-ok   { background:#f0fdf4; color:#16a34a; border-color:#bbf7d0; }
    .bp-badge-warn { background:#fffbeb; color:#d97706; border-color:#fde68a; }
    .bp-badge-err  { background:#fef2f2; color:#dc2626; border-color:#fecaca; }
    .bp-badge-info { background:#eff6ff; color:#2563eb; border-color:#bfdbfe; }
    .bp-badge-gray { background:#f8fafc; color:#64748b; border-color:#e2e8f0; }

    .bp-dl-btn {
        display: inline-flex;
        align-items: center;
        gap: .375rem;
        margin-top: .5rem;
        padding: .35rem .875rem;
        background: #0f172a;
        color: #fff;
        font-size: .7rem;
        font-weight: 600;
        letter-spacing: .04em;
        border-radius: 2rem;
        text-decoration: none;
        transition: background .15s, transform .1s;
        width: fit-content;
    }
    .bp-dl-btn:hover { background: #1e3a5f; transform: translateY(-1px); }
    .bp-dl-btn svg { width: .85rem !important; height: .85rem !important; flex-shrink: 0; }
</style>

<div class="bp-card">

    {{-- ① HEADER --}}
    <div style="padding:1.5rem 2rem 1.25rem;">
        <p class="bp-label">Build Blueprint</p>
        <h2 style="font-size:1.875rem; font-weight:800; color:#0f172a; margin-top:.25rem; letter-spacing:-.02em;">
            #{{ $order->order_number }}
        </h2>
    </div>

    <hr class="bp-divider">

    {{-- ② INFO ROW --}}
    <div class="bp-info">
        <div class="bp-info-cell">
            <p class="bp-label">Customer</p>
            <p class="bp-val">{{ $order->customer_name }}</p>
            <p class="bp-sub">{{ $order->customer_email }}</p>
        </div>
        <div class="bp-info-cell">
            <p class="bp-label">Date</p>
            <p class="bp-val">{{ $order->created_at->format('M d, Y') }}</p>
        </div>
        <div class="bp-info-cell">
            <p class="bp-label">Payment</p>
            <div style="margin-top:.4rem;">
                @php $pc = match($order->payment_status){ 'paid'=>'bp-badge-ok','unpaid','pending'=>'bp-badge-warn','failed'=>'bp-badge-err',default=>'bp-badge-gray' }; @endphp
                <span class="bp-badge {{ $pc }}">{{ match($order->payment_status){ 'paid'=>'Completed','unpaid','pending'=>'Pending','failed'=>'Failed',default=>ucfirst($order->payment_status??'-') } }}</span>
            </div>
        </div>
        <div class="bp-info-cell">
            <p class="bp-label">Status</p>
            <div style="margin-top:.4rem;">
                @php $sc = match($order->status){ 'delivered'=>'bp-badge-ok','shipped','in_production','confirmed','quality_check','packing'=>'bp-badge-info','pending'=>'bp-badge-warn','cancelled'=>'bp-badge-err',default=>'bp-badge-gray' }; @endphp
                <span class="bp-badge {{ $sc }}">{{ match($order->status){ 'delivered'=>'Delivered','shipped'=>'Shipped','in_production'=>'In Production','quality_check'=>'Quality Check','packing'=>'Packing','pending'=>'Pending','confirmed'=>'Confirmed','cancelled'=>'Cancelled',default=>ucfirst($order->status??'-') } }}</span>
            </div>
        </div>
    </div>

    <hr class="bp-divider">

    {{-- ② PRODUCTION PROGRESS STEPPER --}}
    @php
        $steps = [
            'confirmed'     => ['label' => 'Dikonfirmasi', 'icon' => '✅'],
            'in_production' => ['label' => 'Produksi',     'icon' => '🔧'],
            'quality_check' => ['label' => 'QC',           'icon' => '🔍'],
            'packing'       => ['label' => 'Packing',      'icon' => '📦'],
            'shipped'       => ['label' => 'Dikirim',      'icon' => '🚚'],
            'delivered'     => ['label' => 'Selesai',      'icon' => '✔️'],
        ];
        $stepKeys  = array_keys($steps);
        $currentIdx = array_search($order->status, $stepKeys);
        if ($currentIdx === false) $currentIdx = -1; // pending or cancelled
    @endphp
    <div style="padding:1.25rem 2rem;">
        <p class="bp-label" style="margin-bottom:.75rem;">Production Progress</p>
        <div style="display:flex; align-items:center; gap:0; position:relative;">
            @foreach($steps as $key => $step)
                @php
                    $idx = array_search($key, $stepKeys);
                    $isDone    = $idx < $currentIdx;
                    $isCurrent = $idx === $currentIdx;
                    $isFuture  = $idx > $currentIdx;

                    if ($isDone)         { $bg = '#10b981'; $fg = '#fff';    $border = '#10b981'; $labelColor = '#10b981'; }
                    elseif ($isCurrent)  { $bg = '#3b82f6'; $fg = '#fff';    $border = '#3b82f6'; $labelColor = '#3b82f6'; }
                    else                 { $bg = '#f1f5f9'; $fg = '#94a3b8'; $border = '#e2e8f0'; $labelColor = '#94a3b8'; }
                @endphp
                <div style="display:flex; flex-direction:column; align-items:center; flex:1; position:relative;">
                    {{-- Connector line (left side) --}}
                    @if(!$loop->first)
                        <div style="position:absolute; top:1rem; right:50%; width:100%; height:2px; background:{{ $isDone || $isCurrent ? '#10b981' : '#e2e8f0' }}; z-index:0;"></div>
                    @endif
                    {{-- Circle --}}
                    <div style="width:2rem; height:2rem; border-radius:50%; background:{{ $bg }}; border:2px solid {{ $border }}; display:flex; align-items:center; justify-content:center; z-index:1; font-size:.7rem; color:{{ $fg }}; font-weight:700; position:relative;">
                        @if($isDone)
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        @elseif($isCurrent)
                            <div style="width:.5rem; height:.5rem; background:#fff; border-radius:50%;"></div>
                        @else
                            <span style="font-size:.6rem;">{{ $idx + 1 }}</span>
                        @endif
                    </div>
                    {{-- Label --}}
                    <span style="font-size:.6rem; font-weight:{{ $isCurrent ? '700' : '600' }}; color:{{ $labelColor }}; margin-top:.35rem; text-align:center; letter-spacing:.02em;">{{ $step['label'] }}</span>
                </div>
            @endforeach
        </div>
    </div>

    <hr class="bp-divider">

    {{-- ③ CUSTOMISATION PARAMETERS --}}
    <div style="padding:1.5rem 2rem;">
        <p class="bp-label" style="margin-bottom:1rem;">Customisation Parameters</p>

        @forelse($order->items as $item)
            @php
                // Read from item_customizations table (new) or fallback to JSON column (legacy)
                $c = $item->customization;

                if ($c) {
                    // Data from dedicated table
                    $baseColor  = $c->base_color;
                    $imagePath  = $c->uploaded_image;
                    $offsetX    = $c->offset_x;
                    $offsetY    = $c->offset_y;
                    $scaleVal   = $c->scale;
                    $rotationVal= $c->rotation;
                    $textContent= $c->text_content;
                    $fontSize   = $c->font_size;
                    $textColor  = $c->text_color;
                    $effect     = $c->effect;
                } else {
                    // Fallback: read from JSON column (legacy orders)
                    $raw = $item->customization_data;
                    $cd  = is_string($raw) ? (json_decode($raw, true) ?? []) : (is_array($raw) ? $raw : []);
                    $is  = $cd['image_settings'] ?? [];

                    $baseColor  = $cd['color'] ?? '-';
                    $imagePath  = $cd['uploaded_image'] ?? null;
                    $offsetX    = (string)($is['offsetX'] ?? '-');
                    $offsetY    = (string)($is['offsetY'] ?? '-');
                    $scaleVal   = (string)($is['scale'] ?? '-');
                    $rotationVal= (string)($is['rotation'] ?? '-');
                    $textContent= $cd['text_content'] ?? '-';
                    $fontSize   = (string)($cd['font_size'] ?? '-');
                    $textColor  = $cd['text_color'] ?? '-';
                    $effect     = $cd['effect'] ?? '-';
                }

                // Helpers
                $show     = fn($v) => ($v !== null && $v !== '' && $v !== '-' && $v !== false);
                $hasImage = $show($imagePath);

                // Product variant
                $productType = ucfirst($item->product_type ?? 'Component');
                try {
                    $product = $item->product;
                    $variant = $product?->size ?? $product?->ukuran ?? $product?->hardness_type ?? null;
                    if ($variant && $productType === 'Deck') $variant = 'Maple ' . $variant . '"';
                } catch (\Throwable) { $variant = null; }

                // Color swatches array
                $swatches = [];
                if ($show($baseColor)) $swatches[] = $baseColor;
                if ($show($textColor) && strtolower($textColor) !== '#ffffff') $swatches[] = $textColor;
            @endphp

            <div class="bp-comp @if(!$loop->last) mb-4 @endif">

                {{-- Component header --}}
                <div class="bp-comp-hdr">
                    <div class="bp-comp-left">
                        <div class="bp-icon">
                            @switch($item->product_type)
                                @case('deck')     <x-heroicon-o-rectangle-stack class="w-4 h-4 text-gray-500" /> @break
                                @case('truck')    <x-heroicon-o-wrench-screwdriver class="w-4 h-4 text-gray-500" /> @break
                                @case('wheel')    <x-heroicon-o-circle-stack class="w-4 h-4 text-gray-500" /> @break
                                @case('griptape') <x-heroicon-o-squares-2x2 class="w-4 h-4 text-gray-500" /> @break
                                @default          <x-heroicon-o-cube class="w-4 h-4 text-gray-500" />
                            @endswitch
                        </div>
                        <span class="bp-name">{{ $productType }}</span>
                    </div>
                    @if($variant)
                        <span class="bp-variant">{{ $variant }}</span>
                    @endif
                </div>

                {{-- ROW 1: Design Image | Custom Text | Colors --}}
                <div class="bp-row-3">

                    {{-- Design Image --}}
                    <div>
                        <p class="bp-label" style="margin-bottom:.5rem;">
                            <x-heroicon-o-photo class="w-3 h-3" /> Design Image
                        </p>
                        @if($hasImage)
                            @php
                                $cleanPath   = ltrim($imagePath, '/');
                                $imageUrl    = asset('storage/' . $cleanPath);
                                $downloadUrl = route('admin.design-image.download', ['path' => $cleanPath]);
                                $fileName    = basename($cleanPath);
                            @endphp
                            <div class="bp-img-box" style="padding:0;">
                                <img src="{{ $imageUrl }}" alt="Design"
                                     onerror="this.style.display='none'; this.parentElement.innerHTML='<div style=\'display:flex;flex-direction:column;align-items:center;justify-content:center;height:100%;color:white;\'><svg xmlns=\'http://www.w3.org/2000/svg\' width=\'24\' height=\'24\' fill=\'none\' viewBox=\'0 0 24 24\' stroke=\'currentColor\' stroke-width=\'2\'><path stroke-linecap=\'round\' stroke-linejoin=\'round\' d=\'M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z\'/></svg><p style=\'font-size:.75rem;margin-top:.25rem\'>Uploaded</p></div>';">
                            </div>
                            <a href="{{ $downloadUrl }}" class="bp-dl-btn" title="Download design image">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5 5-5M12 15V3"/>
                                </svg>
                                Download
                            </a>
                        @else
                            <div class="bp-box" style="height:7.5rem; justify-content:center;">
                                <span class="bp-empty">-</span>
                            </div>
                        @endif
                    </div>

                    {{-- Custom Text --}}
                    <div>
                        <p class="bp-label" style="margin-bottom:.5rem;">
                            <x-heroicon-o-language class="w-3 h-3" /> Custom Text
                        </p>
                        <div class="bp-box" style="height:7.5rem; align-items:flex-start; padding-top:1rem;">
                            @if($show($textContent))
                                <span class="bp-v" style="font-size:1rem;">{{ $textContent }}</span>
                            @else
                                <span class="bp-empty">-</span>
                            @endif
                        </div>
                    </div>

                    {{-- Colors --}}
                    <div>
                        <p class="bp-label" style="margin-bottom:.5rem;">
                            <x-heroicon-o-swatch class="w-3 h-3" /> Colors
                        </p>
                        <div class="bp-box" style="height:7.5rem;">
                            @if(!empty($swatches))
                                <div class="bp-swatches">
                                    @foreach($swatches as $sw)
                                        <span class="bp-swatch" style="background-color:{{ $sw }};"></span>
                                    @endforeach
                                </div>
                            @else
                                <span class="bp-empty">-</span>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- ROW 2: Offset X | Offset Y | Scale | Rotation --}}
                <div class="bp-row-4">
                    <div>
                        <p class="bp-label" style="margin-bottom:.5rem;">
                            <x-heroicon-o-arrows-right-left class="w-3 h-3" /> Offset X
                        </p>
                        <div class="bp-box">
                            @if($show($offsetX))
                                <span class="bp-v">{{ $offsetX > 0 ? '+' : '' }}{{ $offsetX }} px</span>
                            @else
                                <span class="bp-empty">-</span>
                            @endif
                        </div>
                    </div>
                    <div>
                        <p class="bp-label" style="margin-bottom:.5rem;">
                            <x-heroicon-o-arrows-up-down class="w-3 h-3" /> Offset Y
                        </p>
                        <div class="bp-box">
                            @if($show($offsetY))
                                <span class="bp-v">{{ $offsetY > 0 ? '+' : '' }}{{ $offsetY }} px</span>
                            @else
                                <span class="bp-empty">-</span>
                            @endif
                        </div>
                    </div>
                    <div>
                        <p class="bp-label" style="margin-bottom:.5rem;">
                            <x-heroicon-o-arrows-pointing-out class="w-3 h-3" /> Scale
                        </p>
                        <div class="bp-box">
                            @if($show($scaleVal))
                                <span class="bp-v">{{ number_format((float)$scaleVal, 2) }}×</span>
                            @else
                                <span class="bp-empty">-</span>
                            @endif
                        </div>
                    </div>
                    <div>
                        <p class="bp-label" style="margin-bottom:.5rem;">
                            <x-heroicon-o-arrow-path class="w-3 h-3" /> Rotation
                        </p>
                        <div class="bp-box">
                            @if($show($rotationVal))
                                <span class="bp-v">{{ $rotationVal }}°</span>
                            @else
                                <span class="bp-empty">-</span>
                            @endif
                        </div>
                    </div>
                </div>

            </div>
        @empty
            <div style="text-align:center; padding:3rem 0; color:#94a3b8;">
                <x-heroicon-o-clipboard-document class="w-10 h-10" style="margin:0 auto .75rem;" />
                <p style="font-size:.875rem;">Tidak ada item pada pesanan ini.</p>
            </div>
        @endforelse
    </div>

</div>
</x-filament-panels::page>
