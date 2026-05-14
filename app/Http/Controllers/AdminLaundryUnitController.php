<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\UnitUsaha;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Auth;

class AdminLaundryUnitController extends Controller
{
    /**
     * Tampilkan semua unit usaha milik admin.
     */
    public function index()
    {
        $adminId = Auth::id();
        $units = UnitUsaha::where('admin_id', $adminId)->get();

        return view('pages.AdminLaundry.UnitUsaha', compact('units'));
    }

    /**
     * Simpan unit usaha baru.
     */
    public function store(Request $request)
    {
        /* ---------------------------------------------------
         | NORMALISASI DATA
         --------------------------------------------------- */
        if (is_array($request->jenis_layanan)) {
            $request->merge([
                'jenis_layanan' => implode(', ', $request->jenis_layanan)
            ]);
        }

        $validated = $request->validate([
            'nama_laundry'   => 'required|string|max:255',
            'foto_laundry'   => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'nama_jalan'     => 'required|string|max:255',
            'latitude'       => 'required|numeric',
            'longitude'      => 'required|numeric',
            'harga'          => 'required|numeric|min:0',
            'jenis_layanan'  => 'required|string',
            'weekday_open'   => 'required|date_format:H:i',
            'weekday_close'  => 'required|date_format:H:i|after:weekday_open',
            'weekend_open'   => 'required|date_format:H:i',
            'weekend_close'  => 'required|date_format:H:i|after:weekend_open',
            'keterangan'     => 'nullable|string',
        ]);

        try {
            if ($request->hasFile('foto_laundry')) {
                $validated['foto_laundry'] =
                    $request->file('foto_laundry')->store('laundry', 'public');
            }

            $validated['admin_id'] = Auth::id();
            $validated['rating'] = null;

            UnitUsaha::create($validated);

            return redirect()
                ->route('admin.laundry.unit.index')
                ->with('success', 'Unit usaha laundry berhasil ditambahkan.');
        } catch (\Throwable $e) {
            return back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan. Data gagal disimpan.');
        }
    }

    /**
     * Form edit.
     */
    public function edit($id)
    {
        $unit = UnitUsaha::findOrFail($id);

        if ($unit->admin_id !== Auth::id()) {
            abort(403);
        }

        $selectedLayanan = is_array($unit->jenis_layanan)
            ? $unit->jenis_layanan
            : array_map('trim', explode(',', $unit->jenis_layanan));

        return view('pages.AdminLaundry.Edit', compact('unit', 'selectedLayanan'));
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

        /* ---------------------------------------------------
         | NORMALISASI JAM
         --------------------------------------------------- */
        $request->merge([
            'weekday_open'  => Carbon::parse($request->weekday_open)->format('H:i'),
            'weekday_close' => Carbon::parse($request->weekday_close)->format('H:i'),
            'weekend_open'  => Carbon::parse($request->weekend_open)->format('H:i'),
            'weekend_close' => Carbon::parse($request->weekend_close)->format('H:i'),
        ]);

        /* ---------------------------------------------------
         | NORMALISASI JENIS LAYANAN
         --------------------------------------------------- */
        if (is_array($request->jenis_layanan)) {
            $request->merge([
                'jenis_layanan' => implode(', ', $request->jenis_layanan)
            ]);
        }

        $validated = $request->validate([
            'nama_laundry'   => 'required|string|max:255',
            'foto_laundry'   => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'nama_jalan'     => 'required|string|max:255',
            'latitude'       => 'required|numeric',
            'longitude'      => 'required|numeric',
            'harga'          => 'required|numeric|min:0',
            'jenis_layanan'  => 'required|string',
            'weekday_open'   => 'required|date_format:H:i',
            'weekday_close'  => 'required|date_format:H:i|after:weekday_open',
            'weekend_open'   => 'required|date_format:H:i',
            'weekend_close'  => 'required|date_format:H:i|after:weekend_open',
            'keterangan'     => 'nullable|string',
        ]);

        try {
            if ($request->hasFile('foto_laundry')) {
                if ($unit->foto_laundry && Storage::disk('public')->exists($unit->foto_laundry)) {
                    Storage::disk('public')->delete($unit->foto_laundry);
                }

                $validated['foto_laundry'] =
                    $request->file('foto_laundry')->store('laundry', 'public');
            }

            $unit->update($validated);

            return redirect()
                ->route('admin.laundry.unit.index')
                ->with('success', 'Unit usaha berhasil diperbarui.');
        } catch (\Throwable $e) {
            return back()
                ->withInput()
                ->with('error', 'Perubahan gagal disimpan.');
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
