<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Show order confirmation page with payment info & upload form
     */
    public function confirmation($orderNumber)
    {
        $order = Order::where('order_number', $orderNumber)
            ->with('latestPayment')
            ->firstOrFail();

        return view('orders.confirmation', compact('order'));
    }

    /**
     * Upload payment proof
     */
    public function uploadProof(Request $request, $orderNumber)
    {
        $order = Order::where('order_number', $orderNumber)->firstOrFail();

        $request->validate([
            'proof_image' => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'sender_bank' => 'required|string',
            'sender_name' => 'required|string',
        ]);

        $path = $request->file('proof_image')->store('payment-proofs', 'public');

        $payment = $order->latestPayment;
        $payment->update([
            'proof_image' => $path,
            'bank_name' => $request->sender_bank,
            'account_name' => $request->sender_name,
            'status' => 'pending',
            'paid_at' => now(),
        ]);

        // Update order payment status
        $order->update(['payment_status' => 'paid']);

        return back()->with('success', 'Bukti pembayaran berhasil diunggah! Menunggu konfirmasi admin.');
    }

    /**
     * Check order status
     */
    public function status($orderNumber)
    {
        $order = Order::where('order_number', $orderNumber)
            ->with(['items', 'latestPayment'])
            ->firstOrFail();

        return view('orders.status', compact('order'));
    }
}
