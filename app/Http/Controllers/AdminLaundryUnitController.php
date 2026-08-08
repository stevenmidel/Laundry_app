<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\UnitUsaha;
use App\Models\LayananLaundry;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AdminLaundryUnitController extends Controller
{
    /**
     * Tampilkan semua unit usaha milik admin.
     */
    public function index()
    {
        $adminId = Auth::id();

        $units = UnitUsaha::with('layanan')
            ->where('admin_id', $adminId)
            ->get();

        return view('pages.AdminLaundry.UnitUsaha', compact('units'));
    }

    /**
     * Simpan unit usaha baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_laundry'   => 'required|string|max:255',
            'foto_laundry'   => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'nama_jalan'     => 'required|string|max:255',
            'latitude'       => 'required|numeric',
            'longitude'      => 'required|numeric',

            'nama_layanan'   => 'required|array|min:1',
            'nama_layanan.*' => 'required|string|max:255',

            'harga'          => 'required|array|min:1',
            'harga.*'        => 'required|numeric|min:0',

            'estimasi'       => 'nullable|array',
            'estimasi.*'     => 'nullable|string|max:255',

            'weekday_open'   => 'required|date_format:H:i',
            'weekday_close'  => 'required|date_format:H:i|after:weekday_open',
            'weekend_open'   => 'required|date_format:H:i',
            'weekend_close'  => 'required|date_format:H:i|after:weekend_open',

            'keterangan'     => 'nullable|string',
        ]);

        try {

            DB::transaction(function () use ($request, $validated) {

                // Upload Foto
                $fotoPath = null;

                if ($request->hasFile('foto_laundry')) {
                    $fotoPath = $request->file('foto_laundry')
                        ->store('laundry', 'public');
                }

                // Simpan Unit Usaha
                $unitUsaha = UnitUsaha::create([
                    'admin_id'       => Auth::id(),
                    'nama_laundry'   => $validated['nama_laundry'],
                    'foto_laundry'   => $fotoPath,
                    'nama_jalan'     => $validated['nama_jalan'],
                    'latitude'       => $validated['latitude'],
                    'longitude'      => $validated['longitude'],
                    'weekday_open'   => $validated['weekday_open'],
                    'weekday_close'  => $validated['weekday_close'],
                    'weekend_open'   => $validated['weekend_open'],
                    'weekend_close'  => $validated['weekend_close'],
                    'keterangan'     => $validated['keterangan'] ?? null,
                    'rating'         => null,
                ]);

                // Simpan Semua Layanan
                foreach ($validated['nama_layanan'] as $index => $namaLayanan) {

                    LayananLaundry::create([
                        'unit_usaha_id' => $unitUsaha->id,
                        'nama_layanan'  => $namaLayanan,
                        'harga'         => $validated['harga'][$index],
                        'estimasi'      => $validated['estimasi'][$index] ?? null,
                        'deskripsi'     => null,
                    ]);
                }
            });

            return redirect()
                ->route('admin.laundry.unit.index')
                ->with('success', 'Unit usaha berhasil ditambahkan.');
        } catch (\Throwable $e) {

            return back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan : ' . $e->getMessage());
        }
    }
    /**
     * Form edit.
     */
    public function edit($id)
    {
        $unit = UnitUsaha::with('layanan')->findOrFail($id);

        if ($unit->admin_id !== Auth::id()) {
            abort(403);
        }

        return view('pages.AdminLaundry.Edit', compact('unit'));
    }
    /**
     * Update unit usaha.
     */
    public function update(Request $request, $id)
    {
        $unit = UnitUsaha::findOrFail($id);

        if ($unit->admin_id !== Auth::id()) {
            abort(403);
        }

        // Normalisasi Jam 
        $request->merge([
            'weekday_open'  => Carbon::parse($request->weekday_open)->format('H:i'),
            'weekday_close' => Carbon::parse($request->weekday_close)->format('H:i'),
            'weekend_open'  => Carbon::parse($request->weekend_open)->format('H:i'),
            'weekend_close' => Carbon::parse($request->weekend_close)->format('H:i'),
        ]);

        $validated = $request->validate([

            'nama_laundry'   => 'required|string|max:255',
            'foto_laundry'   => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'nama_jalan'     => 'required|string|max:255',

            'latitude'       => 'required|numeric',
            'longitude'      => 'required|numeric',

            'nama_layanan'   => 'required|array|min:1',
            'nama_layanan.*' => 'required|string|max:255',

            'harga'          => 'required|array|min:1',
            'harga.*'        => 'required|numeric|min:0',

            'estimasi'       => 'nullable|array',
            'estimasi.*'     => 'nullable|string|max:255',

            'weekday_open'   => 'required|date_format:H:i',
            'weekday_close'  => 'required|date_format:H:i|after:weekday_open',

            'weekend_open'   => 'required|date_format:H:i',
            'weekend_close'  => 'required|date_format:H:i|after:weekend_open',

            'keterangan'     => 'nullable|string',

        ]);

        try {

            DB::transaction(function () use ($request, $validated, $unit) {

                // Upload Foto Baru
                if ($request->hasFile('foto_laundry')) {

                    if (
                        $unit->foto_laundry &&
                        Storage::disk('public')->exists($unit->foto_laundry)
                    ) {
                        Storage::disk('public')->delete($unit->foto_laundry);
                    }

                    $unit->foto_laundry = $request
                        ->file('foto_laundry')
                        ->store('laundry', 'public');
                }

                // Update Unit Usaha
                $unit->update([

                    'nama_laundry'  => $validated['nama_laundry'],
                    'nama_jalan'    => $validated['nama_jalan'],
                    'latitude'      => $validated['latitude'],
                    'longitude'     => $validated['longitude'],

                    'weekday_open'  => $validated['weekday_open'],
                    'weekday_close' => $validated['weekday_close'],

                    'weekend_open'  => $validated['weekend_open'],
                    'weekend_close' => $validated['weekend_close'],

                    'keterangan'    => $validated['keterangan'] ?? null,

                    'foto_laundry'  => $unit->foto_laundry,

                ]);

                /*
|--------------------------------------------------------------------------
| UPDATE / TAMBAH LAYANAN
|--------------------------------------------------------------------------
*/

                $existingIds = [];

                foreach ($validated['nama_layanan'] as $i => $nama) {

                    $layananId = $request->layanan_id[$i] ?? null;

                    // ==========================
                    // Jika layanan lama
                    // ==========================
                    if ($layananId) {

                        $layanan = LayananLaundry::where('id', $layananId)
                            ->where('unit_usaha_id', $unit->id)
                            ->first();

                        if ($layanan) {

                            $layanan->update([
                                'nama_layanan' => $nama,
                                'harga'        => $validated['harga'][$i],
                                'estimasi'     => $validated['estimasi'][$i] ?? null,
                            ]);

                            $existingIds[] = $layanan->id;
                        }
                    }

                    // ==========================
                    // Jika layanan baru
                    // ==========================
                    else {

                        $layanan = LayananLaundry::create([
                            'unit_usaha_id' => $unit->id,
                            'nama_layanan'  => $nama,
                            'harga'         => $validated['harga'][$i],
                            'estimasi'      => $validated['estimasi'][$i] ?? null,
                            'deskripsi'     => null,
                            'rating'        => null,
                        ]);

                        $existingIds[] = $layanan->id;
                    }
                }

                /*
                |--------------------------------------------------------------------------
                | Hapus layanan yang dihapus dari form
                |--------------------------------------------------------------------------
                */

                LayananLaundry::where('unit_usaha_id', $unit->id)
                    ->whereNotIn('id', $existingIds)
                    ->delete();
            });

            return redirect()
                ->route('admin.laundry.unit.index')
                ->with('success', 'Unit usaha berhasil diperbarui.');
        } catch (\Throwable $e) {

            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    /**
     * Hapus unit usaha.
     */
    public function destroy($id)
    {
        $unit = UnitUsaha::findOrFail($id);

        if ($unit->admin_id !== Auth::id()) {
            abort(403);
        }

        try {
            if ($unit->foto_laundry && Storage::disk('public')->exists($unit->foto_laundry)) {
                Storage::disk('public')->delete($unit->foto_laundry);
            }

            $unit->delete();

            return redirect()
                ->route('admin.laundry.unit.index')
                ->with('success', 'Unit usaha berhasil dihapus.');
        } catch (QueryException $e) {
            return back()
                ->with('error', 'Unit usaha gagal dihapus karena masih digunakan.');
        }
    }
}
