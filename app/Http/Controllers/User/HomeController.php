<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\UnitUsaha;

class HomeController extends Controller
{
    public function index()
    {
        // Ambil laundry yang aktif / terdaftar
        $laundries = UnitUsaha::select(
            'id',
            'nama_laundry',
            'foto_laundry',
            'nama_jalan',
            'rating'
        )
            ->orderByDesc('rating')
            ->get();

        return view('pages.user.landing.index', compact('laundries'));
    }
}
