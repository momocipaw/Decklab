<?php

namespace App\Http\Controllers;

use App\Services\RajaOngkirService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    /**
     * Get cart items from session
     */
    private function getCart()
    {
        return session()->get('cart', []);
    }

    /**
     * Save cart to session
     */
    private function saveCart(array $cart)
    {
        session()->put('cart', $cart);
    }

    /**
     * Display cart & checkout page
     */
    public function index()
    {
        $cart = $this->getCart();
        $cartItems = collect($cart)->map(function ($item, $index) {
            $product = $this->resolveProduct($item['product_type'], $item['product_id']);
            $displayName = $this->resolveProductName($item['product_type'], $product);
            return (object) [
                'index' => $index,
                'product_type' => $item['product_type'],
                'product_id' => $item['product_id'],
                'product_name' => $displayName,
                'product' => $product,
                'quantity' => $item['quantity'],
                'unit_price' => $item['unit_price'],
                'customization' => $item['customization'] ?? null,
                'total_price' => $this->calculateItemTotal($item),
            ];
        });

        $subtotal = $cartItems->sum('total_price');

        // Berat total untuk kalkulasi ongkir (gram)
        $totalWeight = RajaOngkirService::calculateWeight(session()->get('cart', []));

        // Daftar kurir yang tersedia
        $availableCouriers = config('rajaongkir.couriers', ['jne' => 'JNE']);

        return view('layouts.cart', compact('cartItems', 'subtotal', 'totalWeight', 'availableCouriers'));
    }

    /**
     * Add item to session cart
     */
    public static function addToSessionCart(array $item)
    {
        $cart = session()->get('cart', []);
        $cart[] = $item;
        session()->put('cart', $cart);
    }

    /**
     * Update quantity
     */
    public function updateQuantity(Request $request, $cartItemIndex)
    {
        $request->validate(['quantity' => 'required|integer|min:1|max:10']);

        $cart = $this->getCart();

        if (isset($cart[$cartItemIndex])) {
            $cart[$cartItemIndex]['quantity'] = $request->quantity;
            $this->saveCart($cart);
        }

        return back()->with('success', 'Jumlah diperbarui.');
    }

    /**
     * Remove item from cart
     */
    public function remove(Request $request, $cartItemIndex)
    {
        $cart = $this->getCart();

        if (isset($cart[$cartItemIndex])) {
            unset($cart[$cartItemIndex]);
            $cart = array_values($cart);
            $this->saveCart($cart); // re-index
        }

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'cart_count' => count($cart),
                'message' => 'Item dihapus dari keranjang.'
            ]);
        }

        return back()->with('success', 'Item dihapus dari keranjang.');
    }

    /**
     * Resolve clean display name per product type
     */
    private function resolveProductName(string $type, $product): string
    {
        if (!$product) return 'Unknown';

        return match ($type) {
            'truck' => 'Trucks ' . ucfirst($product->type),
            default => $product->name,
        };
    }

    /**
     * Resolve product model from type & id
     */
    private function resolveProduct(string $type, int $id)
    {
        return match ($type) {
            'deck'     => \App\Models\Deck::find($id),
            'wheel'    => \App\Models\Wheel::find($id),
            'truck'    => \App\Models\Truck::find($id),
            'griptape' => \App\Models\Griptape::find($id),
            default    => null,
        };
    }

    /**
     * Calculate item total price
     */
    private function calculateItemTotal(array $item): float
    {
        $customPrice = 0;
        if (isset($item['customization']['effect_price'])) {
            $customPrice = (float) $item['customization']['effect_price'];
        }
        return ($item['unit_price'] + $customPrice) * $item['quantity'];
    }
}
