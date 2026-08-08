<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\UnitUsaha;
use App\Services\HaversineService;
use App\Services\SAWService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Models\LayananLaundry;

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

    public function nearest(Request $request)
    {
        try {
            $validated = $request->validate([
                'latitude'  => 'required|numeric',
                'longitude' => 'required|numeric',
            ]);

            $units = UnitUsaha::with('layananLaundry')
                ->whereNotNull('latitude')
                ->whereNotNull('longitude')
                ->get();

            if ($units->isEmpty()) {
                return response()->json([]);
            }

            $processed = [];

            foreach ($units as $unit) {

                if ($unit->layananLaundry->isEmpty()) {
                    continue;
                }

                $distance = $this->haversineService->calculate(
                    $validated['latitude'],
                    $validated['longitude'],
                    $unit->latitude,
                    $unit->longitude
                );

                $processed[] = [
                    'id'           => $unit->id,
                    'nama_laundry' => $unit->nama_laundry,
                    'alamat'       => $unit->nama_jalan,
                    'latitude'     => (float) $unit->latitude,
                    'longitude'    => (float) $unit->longitude,
                    'rating'       => (float) ($unit->rating ?? 0),
                    'jarak'        => round($distance, 2),
                    'layanan'      => $unit->layananLaundry->map(function ($layanan) {
                        return [
                            'nama'     => $layanan->nama_layanan,
                            'harga'    => (float) $layanan->harga,
                            'estimasi' => $layanan->estimasi,
                            'rating'   => (float) ($layanan->rating ?? 0),
                        ];
                    })->values()->all(),
                    'detail_url' => route('user.laundry.detail', $unit->id),
                ];
            }

            // urutkan murni berdasarkan jarak, bukan SAW
            usort($processed, fn($a, $b) => $a['jarak'] <=> $b['jarak']);

            return response()->json(array_slice($processed, 0, 5));
        } catch (\Throwable $e) {
            Log::error('ERROR REKOMENDASI TERDEKAT', [
                'message' => $e->getMessage(),
                'line'    => $e->getLine(),
                'file'    => $e->getFile(),
            ]);

            return response()->json([
                'message' => 'Terjadi kesalahan saat memuat laundry terdekat'
            ], 500);
        }
    }

    public function daftarLayanan()
    {
        return response()->json(
            LayananLaundry::select('nama_layanan')
                ->distinct()
                ->orderBy('nama_layanan')
                ->pluck('nama_layanan')
        );
    }

    public function calculate(Request $request)
    {
        try {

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

            $units = UnitUsaha::with('layananLaundry')
                ->whereNotNull('latitude')
                ->whereNotNull('longitude')
                ->get();

            if ($units->isEmpty()) {
                return response()->json([]);
            }

            $jenisDipilih = collect($validated['jenis'])
                ->map(fn($j) => strtolower(trim($j)))
                ->values();

            $processed = [];

            foreach ($units as $unit) {

                /*
                |--------------------------------------------------------------------------
                | Filter Layanan
                |--------------------------------------------------------------------------
                */

                $layananCocok = $unit->layananLaundry
                    ->filter(function ($layanan) use ($jenisDipilih) {
                        return $jenisDipilih->contains(
                            strtolower(trim($layanan->nama_layanan))
                        );
                    });

                if ($layananCocok->isEmpty()) {
                    continue;
                }

                /*
                |--------------------------------------------------------------------------
                | Filter Harga
                |--------------------------------------------------------------------------
                */

                $layananCocok = $layananCocok->filter(function ($layanan) use ($validated) {

                    if (
                        !is_null($validated['harga_min']) &&
                        $layanan->harga < $validated['harga_min']
                    ) {
                        return false;
                    }

                    if (
                        !is_null($validated['harga_max']) &&
                        $layanan->harga > $validated['harga_max']
                    ) {
                        return false;
                    }

                    return true;
                });

                if ($layananCocok->isEmpty()) {
                    continue;
                }

                /*
                |--------------------------------------------------------------------------
                | Harga yang digunakan SAW
                |--------------------------------------------------------------------------
                | Ambil harga termurah dari layanan yang dipilih user
                */

                $hargaSAW = $layananCocok->min('harga');

                /*
                |--------------------------------------------------------------------------
                | Hitung Jarak
                |--------------------------------------------------------------------------
                */

                $distance = $this->haversineService->calculate(
                    $validated['latitude'],
                    $validated['longitude'],
                    $unit->latitude,
                    $unit->longitude
                );

                if ($distance > $validated['radius']) {
                    continue;
                }

                /*
                |--------------------------------------------------------------------------
                | Filter Rating
                |--------------------------------------------------------------------------
                */

                if (
                    !is_null($validated['rating']) &&
                    ($unit->rating ?? 0) < $validated['rating']
                ) {
                    continue;
                }

                /*
                |--------------------------------------------------------------------------
                | Data untuk SAW
                |--------------------------------------------------------------------------
                */

                $processed[] = [

                    'id'            => $unit->id,

                    'nama_laundry'  => $unit->nama_laundry,

                    'alamat'        => $unit->nama_jalan,

                    'latitude'      => (float) $unit->latitude,

                    'longitude'     => (float) $unit->longitude,

                    'rating'        => (float) ($unit->rating ?? 0),

                    'harga'         => (float) $hargaSAW,

                    'jarak'         => round($distance, 2),

                    'layanan'       => $layananCocok
                        ->map(function ($layanan) {

                            return [

                                'nama'      => $layanan->nama_layanan,

                                'harga'     => (float) $layanan->harga,

                                'estimasi'  => $layanan->estimasi,

                                'rating'    => (float) ($layanan->rating ?? 0),

                            ];
                        })
                        ->values()
                        ->all(),

                    'detail_url'    => route(
                        'user.laundry.detail',
                        $unit->id
                    ),
                ];
            }

            if (empty($processed)) {
                return response()->json([]);
            }

            $ranking = $this->sawService->calculate($processed);

            return response()->json(
                collect($ranking)
                    ->values()
                    ->take(5)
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
