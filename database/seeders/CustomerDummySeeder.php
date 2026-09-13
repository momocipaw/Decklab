<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Deck;
use App\Models\Wheel;
use App\Models\Truck;
use App\Models\Griptape;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CustomerDummySeeder extends Seeder
{
    public function run(): void
    {
        // 1. Ambil produk yang ada untuk relasi order items
        $decks = Deck::all();
        $wheels = Wheel::all();
        $trucks = Truck::all();
        $griptapes = Griptape::all();

        if ($decks->isEmpty() || $wheels->isEmpty() || $trucks->isEmpty() || $griptapes->isEmpty()) {
            $this->command->warn('Harap jalankan seeder produk terlebih dahulu (php artisan db:seed).');
            return;
        }

        // 2. Buat 15 Customer Baru
        $customers = Customer::factory()->count(15)->create();

        // 3. Tambahkan riwayat pesanan (Orders) acak untuk setiap customer
        foreach ($customers as $index => $customer) {
            // Beri acak 0 sampai 3 pesanan per customer
            $orderCount = rand(0, 3);

            for ($i = 0; $i < $orderCount; $i++) {
                // Tentukan status acak
                $statuses = ['pending', 'confirmed', 'in_production', 'quality_check', 'packing', 'shipped', 'delivered', 'cancelled'];
                $status = $statuses[array_rand($statuses)];
                
                // Status pembayaran disesuaikan dengan status pesanan
                if ($status === 'pending' || $status === 'cancelled') {
                    $paymentStatus = rand(0, 5) === 0 ? 'failed' : 'unpaid';
                } else {
                    $paymentStatus = 'paid';
                }

                // Metode pembayaran & bank tujuan
                $paymentMethod = rand(0, 1) === 0 ? 'bank_transfer' : 'cod';
                $bankDestination = $paymentMethod === 'bank_transfer' 
                    ? ['bca', 'mandiri', 'bri'][rand(0, 2)] 
                    : null;

                // Tentukan produk acak untuk pesanan ini
                $itemsToCreate = [];
                $subtotal = 0;

                // Pilih 1-3 item acak
                $itemCount = rand(1, 3);
                for ($j = 0; $j < $itemCount; $j++) {
                    $prodType = ['deck', 'wheel', 'truck', 'griptape'][rand(0, 3)];
                    
                    switch ($prodType) {
                        case 'deck':
                            $product = $decks->random();
                            $unitPrice = $product->price;
                            break;
                        case 'wheel':
                            $product = $wheels->random();
                            $unitPrice = $product->price;
                            break;
                        case 'truck':
                            $product = $trucks->random();
                            $unitPrice = $product->price;
                            break;
                        case 'griptape':
                            $product = $griptapes->random();
                            $unitPrice = $product->price;
                            break;
                    }

                    $qty = rand(1, 2);
                    $itemTotal = $unitPrice * $qty;
                    $subtotal += $itemTotal;

                    $itemsToCreate[] = [
                        'product_type' => $prodType,
                        'product_id' => $product->id,
                        'quantity' => $qty,
                        'unit_price' => $unitPrice,
                        'customization_price' => 0.00,
                        'total_price' => $itemTotal,
                    ];
                }

                $shippingCost = rand(15, 50) * 1000; // Rp 15.000 - Rp 50.000
                $total = $subtotal + $shippingCost;

                // Tanggal dibuat mundur acak dalam 30 hari terakhir
                $createdAt = now()->subDays(rand(0, 30))->subHours(rand(0, 23))->subMinutes(rand(0, 59));

                // Simpan Order
                $order = Order::create([
                    'customer_id' => $customer->id,
                    'order_number' => 'DL-' . $createdAt->format('Ymd') . '-' . str_pad(rand(100, 999), 4, '0', STR_PAD_LEFT),
                    'customer_name' => $customer->name,
                    'customer_email' => $customer->email,
                    'customer_phone' => $customer->phone,
                    'status' => $status,
                    'subtotal' => $subtotal,
                    'shipping_cost' => $shippingCost,
                    'total' => $total,
                    'payment_method' => $paymentMethod,
                    'bank_destination' => $bankDestination,
                    'payment_status' => $paymentStatus,
                    'shipping_address' => $customer->address,
                    'shipping_zone' => $customer->shipping_zone,
                    'created_at' => $createdAt,
                    'updated_at' => $createdAt,
                ]);

                // Simpan Order Items
                foreach ($itemsToCreate as $itemData) {
                    $itemData['order_id'] = $order->id;
                    $itemData['created_at'] = $createdAt;
                    $itemData['updated_at'] = $createdAt;
                    OrderItem::create($itemData);
                }
            }
        }
    }
}
