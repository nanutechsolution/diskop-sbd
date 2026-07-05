<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Sme;
use Illuminate\Http\JsonResponse;

class GisController extends Controller
{
    /**
     * Menghasilkan data spasial format GeoJSON berstandar Satu Data Indonesia.
     * Hanya menampilkan UMKM yang statusnya aktif dan memiliki koordinat valid.
     */
    public function getSmesGeoJson(): JsonResponse
    {
        $smes = Sme::with('businessSector')
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->where('status', 'aktif')
            ->get();

        $features = $smes->map(function ($sme) {
            return [
                'type' => 'Feature',
                'geometry' => [
                    'type' => 'Point',
                    // Standar GeoJSON: format koordinat adalah [longitude, latitude]
                    'coordinates' => [(float) $sme->longitude, (float) $sme->latitude],
                ],
                'properties' => [
                    'id' => $sme->id,
                    'name' => $sme->name,
                    'owner' => $sme->owner_name,
                    'sector' => $sme->businessSector->name ?? 'Belum Diklasifikasi',
                    'address' => $sme->address,
                ]
            ];
        });

        return response()->json([
            'type' => 'FeatureCollection',
            'features' => $features
        ]);
    }
}