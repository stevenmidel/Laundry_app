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
        $maxRating = max(array_column($data, 'rating'));
        $minHarga  = min(array_column($data, 'harga'));
        $minJarak  = min(array_column($data, 'jarak'));

        foreach ($data as &$item) {
            $item['score'] =
                (0.4 * ($item['rating'] / $maxRating)) +
                (0.3 * ($minHarga / $item['harga'])) +
                (0.3 * ($minJarak / $item['jarak']));
        }

        usort($data, fn($a, $b) => $b['score'] <=> $a['score']);

        return $data;
    }
}
