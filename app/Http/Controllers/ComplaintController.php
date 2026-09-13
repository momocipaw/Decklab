<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ComplaintController extends Controller
{
    /**
     * Show all complaints for the logged-in customer.
     */
    public function index()
    {
        $customer = Auth::guard('customer')->user();
        $complaints = $customer->complaints()->latest()->paginate(10);

        return view('customer.complaints.index', compact('customer', 'complaints'));
    }

    /**
     * Show the complaint creation form.
     */
    public function create()
    {
        $customer = Auth::guard('customer')->user();

        // Load orders that can be complained about (completed or delivered orders)
        $orders = $customer->orders()
            ->whereIn('status', ['delivered', 'shipped', 'confirmed', 'in_production', 'quality_check', 'packing'])
            ->latest()
            ->get();

        return view('customer.complaints.create', compact('customer', 'orders'));
    }

    /**
     * Store a new complaint.
     */
    public function store(Request $request)
    {
        $request->validate([
            'subject'      => 'required|string|max:255',
            'message'      => 'required|string|min:20|max:5000',
            'order_number' => 'nullable|string|max:50',
        ]);

        $customer = Auth::guard('customer')->user();

        // Try to find the linked order
        $order = null;
        if ($request->order_number) {
            $order = $customer->orders()
                ->where('order_number', $request->order_number)
                ->first();
        }

        $complaint = Complaint::create([
            'customer_id'  => $customer->id,
            'order_id'     => $order?->id,
            'order_number' => $request->order_number,
            'subject'      => $request->subject,
            'message'      => $request->message,
            'status'       => 'open',
        ]);

        return redirect()
            ->route('customer.complaints.show', $complaint->id)
            ->with('success', 'Komplain Anda telah berhasil dikirim. Tim kami akan segera meninjaunya.');
    }

    /**
     * Show a single complaint's detail.
     */
    public function show(int $id)
    {
        $customer = Auth::guard('customer')->user();

        // Ensure the complaint belongs to this customer
        $complaint = $customer->complaints()->findOrFail($id);

        return view('customer.complaints.show', compact('customer', 'complaint'));
    }
}
