<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Ulasan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UlasanController extends Controller
{
    public function store(Request $request, $unitId)
    {
        $request->validate([
            'reviews.*.nama'    => 'required|string|max:100',
            'reviews.*.tanggal' => 'required|date',
            'reviews.*.ulasan'  => 'required|string',
        ]);

        foreach ($request->reviews as $review) {

            // skip jika kosong (ulasan 2 & 3 opsional)
            if (empty($review['ulasan'])) {
                continue;
            }

            Ulasan::create([
                'user_id'        => Auth::id(),   // admin login
                'unit_usaha_id'  => $unitId,
                'nama_pemberi'   => $review['nama'],
                'tanggal_ulasan' => $review['tanggal'],
                'komentar'       => $review['ulasan'],
            ]);
        }

        return back()->with('success', 'Ulasan berhasil disimpan');
    }
}
