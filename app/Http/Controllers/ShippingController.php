<?php

namespace App\Http\Controllers;

use App\Services\RajaOngkirService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ShippingController extends Controller
{
    public function __construct(protected RajaOngkirService $rajaOngkir)
    {
    }

    /**
     * GET /shipping/provinces
     * Ambil daftar provinsi
     */
    public function provinces(): JsonResponse
    {
        $provinces = $this->rajaOngkir->getProvinces();

        if (empty($provinces)) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data provinsi. Coba lagi.',
                'data'    => [],
            ], 503);
        }

        return response()->json([
            'success' => true,
            'data'    => $provinces,
        ]);
    }

    /**
     * GET /shipping/cities?province_id={id}
     * Ambil kota berdasarkan provinsi
     */
    public function cities(Request $request): JsonResponse
    {
        $provinceId = $request->integer('province_id', 0) ?: null;

        $cities = $this->rajaOngkir->getCities($provinceId);

        if (empty($cities)) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data kota. Coba lagi.',
                'data'    => [],
            ], 503);
        }

        return response()->json([
            'success' => true,
            'data'    => $cities,
        ]);
    }

    /**
     * POST /shipping/cost
     * Hitung ongkos kirim
     *
     * Body: { destination_city_id, weight, courier }
     */
    public function cost(Request $request): JsonResponse
    {
        $request->validate([
            'destination_city_id' => 'required|integer|min:1',
            'weight'              => 'required|integer|min:1',
            'courier'             => 'required|string|in:' . implode(',', array_keys(config('rajaongkir.couriers', ['jne' => 'JNE']))),
        ]);

        $services = $this->rajaOngkir->getCost(
            $request->integer('destination_city_id'),
            $request->integer('weight'),
            $request->input('courier'),
        );

        if (empty($services)) {
            return response()->json([
                'success' => false,
                'message' => 'Ongkir tidak tersedia untuk tujuan ini. Coba kurir lain.',
                'data'    => [],
            ], 422);
        }

        return response()->json([
            'success' => true,
            'data'    => $services,
        ]);
    }
}
