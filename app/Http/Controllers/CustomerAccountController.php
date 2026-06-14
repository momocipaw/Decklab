<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class CustomerAccountController extends Controller
{
    /**
     * Show customer's order history.
     */
    public function orders()
    {
        $customer = Auth::guard('customer')->user();
        $orders = $customer->orders()
            ->with('latestPayment')
            ->latest()
            ->paginate(10);

        return view('customer.orders', compact('orders', 'customer'));
    }

    /**
     * Show customer profile edit form.
     */
    public function profile()
    {
        $customer = Auth::guard('customer')->user();
        return view('customer.profile', compact('customer'));
    }

    /**
     * Update customer profile.
     */
    public function updateProfile(Request $request)
    {
        $customer = Auth::guard('customer')->user();

        $request->validate([
            'name'          => 'required|string|max:255',
            'email'         => ['required', 'email', Rule::unique('customers')->ignore($customer->id)],
            'phone'         => 'nullable|string|max:20',
            'address'       => 'nullable|string|max:1000',
            'shipping_zone' => 'nullable|string|max:255',
        ]);

        $customer->update($request->only([
            'name', 'email', 'phone', 'address', 'shipping_zone',
        ]));

        return back()->with('success', 'Profil berhasil diperbarui.');
    }
}
