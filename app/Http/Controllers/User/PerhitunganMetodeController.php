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
    protected $haversineService;
    protected $sawService;

    public function __construct(
        HaversineService $haversineService,
        SAWService $sawService
    ) {
        $this->haversineService = $haversineService;
        $this->sawService = $sawService;
    }

    /**
     * =============================
     * HITUNG REKOMENDASI LAUNDRY
     * =============================
     */
    public function calculate(Request $request)
    {
        try {
            // ================= VALIDASI =================
            $validated = $request->validate([
                'latitude'   => 'required|numeric',
                'longitude'  => 'required|numeric',
                'radius'     => 'required|numeric',
                'rating'     => 'required|numeric|min:1|max:5',
                'harga_min'  => 'nullable|numeric',
                'harga_max'  => 'nullable|numeric',
                'jenis'      => 'required|string',
            ]);

            // ================= AMBIL DATA =================
            // Hard Filter untuk eliminasi yang tidak masuk dalam kategori permintaan user
            $units = UnitUsaha::where('jenis_layanan', $validated['jenis'])
                ->whereNotNull('latitude')
                ->whereNotNull('longitude')
                ->get();

            if ($units->isEmpty()) {
                return response()->json([]);
            }

            $processed = [];

            foreach ($units as $unit) {

                // ================= HITUNG JARAK =================
                $distance = $this->haversineService->calculate(
                    $validated['latitude'],
                    $validated['longitude'],
                    $unit->latitude,
                    $unit->longitude
                );

                // ================= FILTER =================
                // Filter Radius ke database
                if ($distance > $validated['radius']) {
                    continue;
                }

                // Filter Rating ke database
                if (($unit->rating ?? 0) < $validated['rating']) {
                    continue;
                }

                // Filter Minimal Harga
                if (!is_null($validated['harga_min']) && $unit->harga < $validated['harga_min']) {
                    continue;
                }

                // Filter Maksimal Harga
                if (!is_null($validated['harga_max']) && $unit->harga > $validated['harga_max']) {
                    continue;
                }

                // ================= DATA UNTUK SAW =================
                $processed[] = [
                    'id'           => $unit->id,
                    'nama_laundry' => $unit->nama_laundry,
                    'alamat'       => $unit->nama_jalan,
                    'latitude'     => $unit->latitude,
                    'longitude'    => $unit->longitude,
                    'rating'       => $unit->rating ?? 0,
                    'harga'        => $unit->harga ?? 0,
                    'jarak'        => round($distance, 2),
                    'jenis_layanan' => $unit->jenis_layanan,
                ];
            }

            if (empty($processed)) {
                return response()->json([]);
            }

            // ================= HITUNG SAW =================
            $ranking = $this->sawService->calculate($processed);

            // ================= RETURN 5 TERATAS =================
            return response()->json(
                collect($ranking)->values()->take(5)
            );
        } catch (\Throwable $e) {

            // ================= LOG ERROR =================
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
