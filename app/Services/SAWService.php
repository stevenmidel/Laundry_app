<?php

namespace App\Services;

class SAWService
{
    /**
     * =============================
     * SAW NORMALISASI + BOBOT
     * =============================
     */
    public function calculate(array $data): array
    {
        $maxRating = max(array_column($data, 'rating')) ?: 1;
        $minHarga  = min(array_filter(array_column($data, 'harga'))) ?: 1;
        $minJarak  = min(array_filter(array_column($data, 'jarak'))) ?: 1;

        foreach ($data as &$item) {

            $harga = $item['harga'] > 0 ? $item['harga'] : $minHarga;
            $jarak = max($item['jarak'], 0.5);

            $item['score'] =
                (0.4 * ($item['rating'] / $maxRating)) +
                (0.3 * ($minHarga / $harga)) +
                (0.3 * ($minJarak / $jarak));
        }

        usort($data, fn($a, $b) => $b['score'] <=> $a['score']);

        return $data;
    }
}
