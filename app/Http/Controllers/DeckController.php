<?php

namespace App\Http\Controllers;

use App\Models\Deck;
use Illuminate\Http\Request;

class DeckController extends Controller
{
    public function selection()
    {
        $decks = Deck::active()->orderBy('size')->get();
        return view('layouts.Deck_selection', compact('decks'));
    }

    public function customize(Request $request)
    {
        $size = $request->query('size');
        $deck = Deck::active()->where('size', $size)->firstOrFail();
        return view('decks', compact('deck'));
    }

    public function storeCustomization(Request $request)
    {
        $request->validate([
            'deck_id'      => 'required|exists:decks,id',
            'color'        => 'nullable|string',
            'effect'       => 'in:matte,glossy',
            'text_content' => 'nullable|string|max:30',
            'font_size'    => 'nullable|integer|min:16|max:120',
            'text_color'   => 'nullable|string',
        ]);

        $deck        = Deck::findOrFail($request->deck_id);
        $effectPrice = $request->effect === 'glossy' ? 50000 : 0;

        // Handle uploaded image
        $imagePath = null;
        if ($request->hasFile('uploaded_image')) {
            $imagePath = $request->file('uploaded_image')->store('customizations', 'public');
        }

        // Parse colors JSON from form
        $colorsRaw = $request->input('colors');
        $colors    = null;
        if ($colorsRaw) {
            $decoded = json_decode($colorsRaw, true);
            $colors  = is_array($decoded) ? $decoded : [$colorsRaw];
        }

        // Build customization data — always persist real slider values
        $hasImage   = $imagePath !== null || (bool) $request->input('has_image', 0);
        $textInput  = trim($request->text_content ?? '');

        $customization = [
            'color'        => $request->color ?: '-',
            'colors'       => $colors ?? [$request->color ?? '#8B6F47'],
            'effect'       => $request->effect ?? 'matte',
            'effect_price' => $effectPrice,
            'text_content' => $textInput !== '' ? $textInput : '-',
            'font_size'    => $request->font_size ?? '-',
            'text_color'   => $request->text_color ?? '-',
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

        // Add to session cart
        CartController::addToSessionCart([
            'product_type' => 'deck',
            'product_id'   => $deck->id,
            'quantity'     => 1,
            'unit_price'   => (float) $deck->price,
            'customization' => $customization,
        ]);

        return redirect()->route('cart.index')->with('success', 'Deck ditambahkan ke keranjang!');
    }
}
