<?php

namespace App\Http\Controllers;

use App\Models\Truck;
use Illuminate\Http\Request;

class TruckController extends Controller
{
    public function selection()
    {
        $trucks = Truck::active()->get();
        return view('layouts.trucks_selection', compact('trucks'));
    }

    public function detail($type)
    {
        $truck = Truck::active()->where('type', $type)->firstOrFail();
        return view('layouts.truck_detail', compact('truck'));
    }

    public function addToCart(Request $request)
    {
        $request->validate([
            'truck_id' => 'required|exists:trucks,id',
            'size'     => 'required|in:139,144,149',
        ]);

        $truck = Truck::findOrFail($request->truck_id);

        CartController::addToSessionCart([
            'product_type'  => 'truck',
            'product_id'    => $truck->id,
            'quantity'      => 1,
            'unit_price'    => (float) $truck->price,
            'customization' => ['size' => $request->size],
        ]);

        return redirect()->route('cart.index')->with('success', 'Truck ditambahkan ke keranjang!');
    }
}
