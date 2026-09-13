<?php

namespace App\Services;

use App\Models\City;
use App\Models\Province;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class RajaOngkirService
{
    protected string $apiKey;
    protected string $baseUrl;
    protected int $originCityId;

    public function __construct()
    {
        $this->apiKey = config('rajaongkir.api_key');
        $this->baseUrl = rtrim(config('rajaongkir.base_url', 'https://api.rajaongkir.com/starter'), '/');
        $this->originCityId = (int) config('rajaongkir.origin_city_id', 23);
    }

    /**
     * Daftar provinsi dari database lokal.
     * Tidak perlu API call — data sudah di-seed.
     */
    public function getProvinces(): array
    {
        return Province::orderBy('rajaongkir_id')
            ->get()
            ->map(fn(Province $p) => [
                'province_id' => (string) $p->rajaongkir_id,
                'province' => $p->name,
            ])
            ->toArray();
    }

    /**
     * Daftar kota/kabupaten dari database lokal.
     * Filter berdasarkan province_id (rajaongkir_id) jika diminta.
     * Tidak perlu API call — data sudah di-seed.
     */
    public function getCities(?int $provinceId = null): array
    {
        $query = City::query()->with('province');

        if ($provinceId) {
            // provinceId di sini adalah rajaongkir_id dari province
            $province = Province::where('rajaongkir_id', $provinceId)->first();
            if ($province) {
                $query->where('province_id', $province->id);
            } else {
                return [];
            }
        }

        return $query->orderBy('name')
            ->get()
            ->map(fn(City $c) => [
                'city_id' => (string) $c->rajaongkir_id,
                'province_id' => (string) $c->province->rajaongkir_id,
                'province' => $c->province->name,
                'type' => $c->type,
                'city_name' => $c->name,
                'postal_code' => $c->postal_code ?? '',
            ])
            ->toArray();
    }

    /**
     * Hitung ongkos kirim via Komerce API v1.
     * Endpoint: POST /calculate/domestic-cost
     * Content-Type: application/x-www-form-urlencoded
     */
    public function getCost(int $destinationCityId, int $weight, string $courier): array
    {
        try {
            $response = Http::withHeaders(['key' => $this->apiKey])
                ->withoutVerifying()
                ->timeout(15)
                ->asForm()  // application/x-www-form-urlencoded
                ->post("{$this->baseUrl}/calculate/domestic-cost", [
                    'origin'      => $this->originCityId,
                    'destination' => $destinationCityId,
                    'weight'      => max(1, $weight),
                    'courier'     => strtolower($courier),
                ]);

            Log::info('Komerce API response', [
                'status'   => $response->status(),
                'endpoint' => "{$this->baseUrl}/calculate/domestic-cost",
                'body'     => substr($response->body(), 0, 500),
            ]);

            if ($response->successful()) {
                $data = $response->json();

                // Format Komerce API v1: { data: [ { service, description, cost, etd } ] }
                $results = $data['data'] ?? [];

                if (!empty($results)) {
                    return collect($results)->map(function ($svc) {
                        return [
                            'service'     => $svc['service'] ?? $svc['code'] ?? '-',
                            'description' => $svc['description'] ?? $svc['service_name'] ?? '-',
                            'cost'        => (int) ($svc['cost'] ?? $svc['price'] ?? 0),
                            'etd'         => $svc['etd'] ?? $svc['estimated'] ?? '-',
                        ];
                    })->values()->all();
                }

                // Fallback: coba format lama RajaOngkir (rajaongkir.results)
                $legacyResults = $data['rajaongkir']['results'] ?? [];
                if (!empty($legacyResults)) {
                    $services = $legacyResults[0]['costs'] ?? [];
                    return collect($services)->map(function ($svc) {
                        return [
                            'service'     => $svc['service'],
                            'description' => $svc['description'],
                            'cost'        => $svc['cost'][0]['value'] ?? 0,
                            'etd'         => $svc['cost'][0]['etd'] ?? '-',
                        ];
                    })->values()->all();
                }
            }

            Log::warning('Komerce getCost failed', [
                'status'      => $response->status(),
                'destination' => $destinationCityId,
                'courier'     => $courier,
                'body'        => substr($response->body(), 0, 500),
            ]);
        } catch (\Exception $e) {
            Log::error('Komerce getCost exception: ' . $e->getMessage());
        }

        // Fallback jika API gagal/offline/timeout
        $courierName = strtoupper($courier);
        $perKgRate = match (strtolower($courier)) {
            'pos'  => 12000,
            'tiki' => 14000,
            default => 15000,
        };
        $serviceName = match (strtolower($courier)) {
            'pos'  => 'Kilat',
            default => 'REG',
        };
        $descName = match (strtolower($courier)) {
            'pos'  => 'Pos Kilat Khusus (Offline Fallback)',
            'tiki' => 'TIKI Reguler (Offline Fallback)',
            default => strtoupper($courier) . ' Reguler (Offline Fallback)',
        };
        $fallbackCost = $perKgRate * max(1, ceil($weight / 1000));

        Log::info("Komerce getCost returning offline fallback for courier {$courierName}");

        return [
            [
                'service'     => $serviceName,
                'description' => $descName,
                'cost'        => $fallbackCost,
                'etd'         => '3-5',
            ]
        ];
    }

    // ====================================================================
    // Helpers
    // ====================================================================

    /**
     * Hitung berat total berdasarkan item di cart.
     * Weight per item = 500 gram (configurable via config/rajaongkir.php)
     */
    public static function calculateWeight(array $cart): int
    {
        $weightPerItem = config('rajaongkir.default_weight_per_item', 500);
        $totalQty = collect($cart)->sum('quantity');
        return max(1, $totalQty * $weightPerItem);
    }

    /**
     * Ambil nama kota dari database berdasarkan rajaongkir_id.
     */
    public function getCityName(int $cityId): string
    {
        $city = City::where('rajaongkir_id', $cityId)->first();
        return $city ? ($city->type . ' ' . $city->name) : '';
    }
}
