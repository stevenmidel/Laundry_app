<?php

namespace App\Services;

class HaversineService
{
    /**
     * ==========================================
     * HITUNG JARAK DENGAN ALGORITMA HAVERSINE
     * ==========================================
     *
     * @param float $latFrom  Latitude user
     * @param float $lngFrom  Longitude user
     * @param float $latTo    Latitude laundry
     * @param float $lngTo    Longitude laundry
     * @param int   $earthRadius Radius bumi (km)
     *
     * @return float Jarak dalam kilometer
     */
    public function calculate(
        float $latFrom,
        float $lngFrom,
        float $latTo,
        float $lngTo,
        int $earthRadius = 6371
    ): float {
        // Konversi derajat ke radian
        $latFromRad = deg2rad($latFrom);
        $lngFromRad = deg2rad($lngFrom);
        $latToRad   = deg2rad($latTo);
        $lngToRad   = deg2rad($lngTo);

        // Selisih koordinat
        $latDelta = $latToRad - $latFromRad;
        $lngDelta = $lngToRad - $lngFromRad;

        // Rumus Haversine
        $a = sin($latDelta / 2) ** 2 +
            cos($latFromRad) * cos($latToRad) *
            sin($lngDelta / 2) ** 2;

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        // Jarak akhir
        $distance = $earthRadius * $c;

        // Pembulatan 2 angka desimal agar rapi
        return round($distance, 2);
    }
}
