<?php

namespace App\Http\Controllers;

use App\Models\Wheel;
use Illuminate\Http\Request;

class WheelController extends Controller
{
    public function selection()
    {
        $wheels = Wheel::active()->get();
        return view('layouts.wheels_selection', compact('wheels'));
    }

    public function customize(Request $request)
    {
        $hardness = $request->query('hardness');
        $wheel = Wheel::active()->where('hardness_type', $hardness)->firstOrFail();
        return view('layouts.wheels', compact('wheel'));
    }

    public function addToCart(Request $request)
    {
        $request->validate([
            'wheel_id' => 'required|exists:wheels,id',
        ]);

        $wheel = Wheel::findOrFail($request->wheel_id);

        CartController::addToSessionCart([
            'product_type'  => 'wheel',
            'product_id'    => $wheel->id,
            'quantity'      => 1,
            'unit_price'    => (float) $wheel->price,
            'customization' => null,
        ]);

        return redirect()->route('cart.index')->with('success', 'Wheels ditambahkan ke keranjang!');
    }

    public function storeCustomization(Request $request)
    {
        $request->validate([
            'wheel_id' => 'required|exists:wheels,id',
            'color'    => 'nullable|string',
            'effect'   => 'in:matte,glossy',
        ]);

        $wheel       = Wheel::findOrFail($request->wheel_id);
        $effectPrice = $request->effect === 'glossy' ? 50000 : 0;

        $imagePath = null;
        if ($request->hasFile('uploaded_image')) {
            $imagePath = $request->file('uploaded_image')->store('customizations', 'public');
        }

        $colorsRaw = $request->input('colors');
        $colors    = null;
        if ($colorsRaw) {
            $decoded = json_decode($colorsRaw, true);
            $colors  = is_array($decoded) ? $decoded : [$colorsRaw];
        }

        $hasImage = $imagePath !== null || (bool) $request->input('has_image', 0);

        $customization = [
            'color'          => $request->color ?: '-',
            'colors'         => $colors ?? [$request->color ?? '#8B6F47'],
            'effect'         => $request->effect ?? 'matte',
            'effect_price'   => $effectPrice,
            'text_content'   => '-',
            'font_size'      => '-',
            'text_color'     => '-',
            'uploaded_image' => $imagePath,
            'image_settings' => [
                'has_image' => $hasImage,
                'offsetX'   => (int)($request->offset_x ?? 0),
                'offsetY'   => (int)($request->offset_y ?? 0),
                'scale'     => (float)($request->scale ?? 1.0),
                'rotation'  => (int)($request->rotation ?? 0),
                'repeat'    => (bool)($request->repeat ?? false),
            ],
        ];

        CartController::addToSessionCart([
            'product_type'  => 'wheel',
            'product_id'    => $wheel->id,
            'quantity'      => 1,
            'unit_price'    => (float) $wheel->price,
            'customization' => $customization,
        ]);

        return redirect()->route('cart.index')->with('success', 'Wheels ditambahkan ke keranjang!');
    }
}
