<?php

namespace App\Http\Controllers;

use App\Models\Griptape;
use Illuminate\Http\Request;

class GriptapeController extends Controller
{
    public function selection()
    {
        // Ambil semua griptape aktif, diurutkan terbaru dulu
        $griptapes = Griptape::active()->latest()->get();

        if ($griptapes->isEmpty()) {
            abort(404, 'Tidak ada griptape aktif saat ini.');
        }

        return view('layouts.griptape_selection', compact('griptapes'));
    }

    public function customize(Request $request)
    {
        $id = $request->query('id');
        
        $griptape = $id 
            ? Griptape::active()->findOrFail($id)
            : Griptape::active()->latest()->firstOrFail();
            
        return view('layouts.griptape', compact('griptape'));
    }

    public function addToCart(Request $request)
    {
        $request->validate([
            'griptape_id' => 'required|exists:griptapes,id',
        ]);

        $griptape = Griptape::findOrFail($request->griptape_id);

        CartController::addToSessionCart([
            'product_type'  => 'griptape',
            'product_id'    => $griptape->id,
            'quantity'      => 1,
            'unit_price'    => (float) $griptape->price,
            'customization' => null,
        ]);

        return redirect()->route('cart.index')->with('success', 'Griptape ditambahkan ke keranjang!');
    }

    public function storeCustomization(Request $request)
    {
        $request->validate([
            'griptape_id' => 'required|exists:griptapes,id',
            'color'       => 'nullable|string',
            'effect'      => 'in:matte,glossy',
        ]);

        $griptape    = Griptape::findOrFail($request->griptape_id);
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

        $textInput  = trim($request->text_content ?? '');

        $customization = [
            'color'          => $request->color ?: '-',
            'colors'         => $colors ?? [$request->color ?? '#8B6F47'],
            'effect'         => $request->effect ?? 'matte',
            'effect_price'   => $effectPrice,
            'text_content'   => $textInput !== '' ? $textInput : '-',
            'font_size'      => $request->font_size ?? '-',
            'text_color'     => $request->text_color ?? '-',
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
            'product_type'  => 'griptape',
            'product_id'    => $griptape->id,
            'quantity'      => 1,
            'unit_price'    => (float) $griptape->price,
            'customization' => $customization,
        ]);

        return redirect()->route('cart.index')->with('success', 'Griptape ditambahkan ke keranjang!');
    }
}
