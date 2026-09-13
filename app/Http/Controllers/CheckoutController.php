<?php

namespace App\Http\Controllers;

use App\Mail\OrderInvoiceMail;
use App\Models\ItemCustomization;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Services\RajaOngkirService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class CheckoutController extends Controller
{
    public function __construct(protected RajaOngkirService $rajaOngkir)
    {
    }

    public function process(Request $request)
    {
        $request->validate([
            'customer_name'       => 'required|string|max:255',
            'customer_email'      => 'required|email',
            'customer_phone'      => 'required|string',
            'shipping_address'    => 'required|string',
            'shipping_zone'       => 'required|string',
            'destination_city_id' => 'required|integer|min:1',
            'courier'             => 'required|string',
            'shipping_service'    => 'required|string',
            'delivery_notes'      => 'nullable|string',
            'bank_destination'    => 'required|in:mandiri,bca,bri',
        ]);

        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return back()->with('error', 'Keranjang kosong!');
        }

        // Calculate subtotal
        $subtotal = collect($cart)->sum(function ($item) {
            $customPrice = isset($item['customization']['effect_price']) ? (float) $item['customization']['effect_price'] : 0;
            return ($item['unit_price'] + $customPrice) * $item['quantity'];
        });

        // Verifikasi ongkir server-side (tidak percaya nilai dari client)
        $destinationCityId = (int) $request->destination_city_id;
        $courier           = $request->courier;
        $shippingService   = strtoupper($request->shipping_service);
        $totalWeight       = RajaOngkirService::calculateWeight($cart);

        $shippingCost = 0;
        $shippingEtd  = '-';
        $cityName     = $request->shipping_zone;

        try {
            $services = $this->rajaOngkir->getCost($destinationCityId, $totalWeight, $courier);
            $selected = collect($services)->firstWhere('service', $shippingService);

            if ($selected) {
                $shippingCost = (int) $selected['cost'];
                $shippingEtd  = $selected['etd'];
            } elseif (!empty($services)) {
                Log::warning('Checkout: layanan tidak cocok, pakai fallback', compact('shippingService', 'services'));
                $shippingCost = (int) $services[0]['cost'];
                $shippingEtd  = $services[0]['etd'];
            }

            $resolvedCity = $this->rajaOngkir->getCityName($destinationCityId);
            if ($resolvedCity) {
                $cityName = $resolvedCity;
            }
        } catch (\Exception $e) {
            Log::error('Checkout: gagal verifikasi ongkir: ' . $e->getMessage());
        }

        $total = $subtotal + $shippingCost;

        // Get customer_id if logged in
        $customerId = Auth::guard('customer')->id();

        DB::transaction(function () use ($request, $cart, $subtotal, $shippingCost, $shippingEtd, $total, $customerId, $destinationCityId, $courier, $shippingService, $cityName) {
            // Create order
            $order = Order::create([
                'order_number'        => Order::generateOrderNumber(),
                'customer_id'         => $customerId,
                'customer_name'       => $request->customer_name,
                'customer_email'      => $request->customer_email,
                'customer_phone'      => $request->customer_phone,
                'status'              => 'pending',
                'subtotal'            => $subtotal,
                'shipping_cost'       => $shippingCost,
                'total'               => $total,
                'payment_method'      => 'bank_transfer',
                'bank_destination'    => $request->bank_destination,
                'payment_status'      => 'unpaid',
                'shipping_address'    => $request->shipping_address,
                'shipping_zone'       => $cityName,
                'destination_city_id' => $destinationCityId,
                'courier'             => strtoupper($courier),
                'shipping_service'    => $shippingService,
                'shipping_etd'        => $shippingEtd,
                'delivery_notes'      => $request->delivery_notes,
            ]);

            // Create order items + customization records
            foreach ($cart as $cartItem) {
                $cust        = $cartItem['customization'] ?? [];
                $customPrice = isset($cust['effect_price']) ? (float) $cust['effect_price'] : 0;
                $totalPrice  = ($cartItem['unit_price'] + $customPrice) * $cartItem['quantity'];

                $orderItem = OrderItem::create([
                    'order_id'            => $order->id,
                    'product_type'        => $cartItem['product_type'],
                    'product_id'          => $cartItem['product_id'],
                    'quantity'            => $cartItem['quantity'],
                    'unit_price'          => $cartItem['unit_price'],
                    'customization_price' => $customPrice,
                    'customization_data'  => $cust ?: null,
                    'total_price'         => $totalPrice,
                ]);

                // Save into dedicated item_customizations table
                // Only create when there is meaningful customization data
                // (skip for trucks and items with null/no customization)
                $hasMeaningfulCustomization = !empty($cust) && (
                    isset($cust['color']) ||
                    isset($cust['uploaded_image']) ||
                    isset($cust['image_settings']) ||
                    isset($cust['text_content']) ||
                    isset($cust['effect'])
                );

                if ($hasMeaningfulCustomization) {
                    $imgSettings = $cust['image_settings'] ?? [];

                    ItemCustomization::create([
                        'order_item_id'  => $orderItem->id,
                        'base_color'     => $cust['color'] ?? '-',
                        'uploaded_image' => $cust['uploaded_image'] ?? null,
                        'offset_x'      => $this->paramValue($imgSettings['offsetX'] ?? null),
                        'offset_y'      => $this->paramValue($imgSettings['offsetY'] ?? null),
                        'scale'          => $this->paramValue($imgSettings['scale'] ?? null),
                        'rotation'       => $this->paramValue($imgSettings['rotation'] ?? null),
                        'repeat'         => !empty($imgSettings['repeat']),
                        'text_content'   => $this->paramValue($cust['text_content'] ?? null),
                        'font_size'      => $this->paramValue($cust['font_size'] ?? null),
                        'text_color'     => $this->paramValue($cust['text_color'] ?? null),
                        'effect'         => $cust['effect'] ?? 'matte',
                        'effect_price'   => $customPrice,
                    ]);
                }
            }

            // Create payment record
            Payment::create([
                'order_id'         => $order->id,
                'method'           => 'bank_transfer',
                'bank_destination' => $request->bank_destination,
                'amount'           => $total,
                'status'           => 'pending',
            ]);

            // Clear cart
            session()->forget('cart');

            // Store order number for redirect
            session(['last_order_number' => $order->order_number]);
        });

        // Kirim email invoice ke pemesan
        try {
            $lastOrderNumber = session('last_order_number');
            $orderForMail = Order::where('order_number', $lastOrderNumber)
                ->with(['items', 'latestPayment'])
                ->first();

            if ($orderForMail) {
                Mail::to($orderForMail->customer_email)
                    ->send(new OrderInvoiceMail($orderForMail));
            }
        } catch (\Exception $e) {
            Log::error('Checkout: gagal mengirim email invoice: ' . $e->getMessage());
        }

        return redirect()->route('order.confirmation', session('last_order_number'));
    }

    /**
     * Return the value or '-' if empty/null.
     */
    private function paramValue(mixed $val): string
    {
        if ($val === null || $val === '' || $val === false || $val === '-') {
            return '-';
        }

        return (string) $val;
    }
}
