<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\UnitUsaha;
use App\Services\HaversineService;
use App\Services\SAWService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PerhitunganMetodeController extends Controller
{
    protected HaversineService $haversineService;
    protected SAWService $sawService;

    public function __construct(
        HaversineService $haversineService,
        SAWService $sawService
    ) {
        $this->haversineService = $haversineService;
        $this->sawService = $sawService;
    }

    public function calculate(Request $request)
    {
        try {
            // ================= VALIDASI =================
            $validated = $request->validate([
                'latitude'   => 'required|numeric',
                'longitude'  => 'required|numeric',
                'radius'     => 'required|numeric',
                'rating'     => 'nullable|numeric|min:1|max:5',
                'harga_min'  => 'nullable|numeric',
                'harga_max'  => 'nullable|numeric',
                'jenis'      => 'required|array|min:1',
                'jenis.*'    => 'required|string',
            ]);

            // ================= AMBIL DATA =================
            $units = UnitUsaha::whereNotNull('latitude')
                ->whereNotNull('longitude')
                ->get();

            if ($units->isEmpty()) {
                return response()->json([]);
            }

            // Normalisasi jenis dari user
            $jenisDipilih = collect($validated['jenis'])
                ->map(fn($j) => strtolower(trim($j)))
                ->values();

            $processed = [];

            foreach ($units as $unit) {

                // ================= FILTER JENIS LAYANAN =================
                // Accessor sudah mengembalikan array
                $jenisUnit = collect($unit->jenis_layanan)
                    ->map(fn($j) => strtolower(trim($j)));

                $jenisCocok = $jenisUnit
                    ->intersect($jenisDipilih)
                    ->values()
                    ->all();

                if (empty($jenisCocok)) {
                    continue;
                }

                // ================= HITUNG JARAK =================
                $distance = $this->haversineService->calculate(
                    $validated['latitude'],
                    $validated['longitude'],
                    $unit->latitude,
                    $unit->longitude
                );

                // ================= FILTER RADIUS =================
                if ($distance > $validated['radius']) {
                    continue;
                }

                // ================= FILTER RATING =================
                if (
                    !is_null($validated['rating']) &&
                    ($unit->rating ?? 0) < $validated['rating']
                ) {
                    continue;
                }

                // ================= FILTER HARGA MIN =================
                if (
                    !is_null($validated['harga_min']) &&
                    $unit->harga < $validated['harga_min']
                ) {
                    continue;
                }

                // ================= FILTER HARGA MAX =================
                if (
                    !is_null($validated['harga_max']) &&
                    $unit->harga > $validated['harga_max']
                ) {
                    continue;
                }

                // ================= DATA UNTUK SAW =================
                $processed[] = [
                    'id'            => $unit->id,
                    'nama_laundry'  => $unit->nama_laundry,
                    'alamat'        => $unit->nama_jalan,
                    'latitude'      => (float) $unit->latitude,
                    'longitude'     => (float) $unit->longitude,
                    'rating'        => (float) ($unit->rating ?? 0),
                    'harga'         => (float) ($unit->harga ?? 0),
                    'jarak'         => (float) round($distance, 2),
                    'jenis_layanan' => $jenisCocok,
                ];
            }

            if (empty($processed)) {
                return response()->json([]);
            }

            // ================= HITUNG SAW =================
            $ranking = $this->sawService->calculate($processed);

            // ================= RETURN TOP 5 =================
            // Batasan Rekomendasi
            return response()->json(
                collect($ranking)->values()->take(5)
            );
        } catch (\Throwable $e) {

            Log::error('ERROR REKOMENDASI LAUNDRY', [
                'message' => $e->getMessage(),
                'line'    => $e->getLine(),
                'file'    => $e->getFile(),
            ]);

            return response()->json([
                'message' => 'Terjadi kesalahan saat memproses rekomendasi'
            ], 500);
        }
    }
}
