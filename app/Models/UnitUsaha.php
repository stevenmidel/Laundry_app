<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UnitUsaha extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_laundry',
        'foto_laundry',
        'nama_jalan',
        'latitude',
        'longitude',
        'harga',
        'jenis_layanan',
        'weekday_open',
        'weekday_close',
        'weekend_open',
        'weekend_close',
        'keterangan',
        'rating',
        'admin_id'
    ];

    protected $casts = [
        'rating' => 'float',
    ];

    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    public function ulasans()
    {
        return $this->hasMany(Ulasan::class);
    }

    public function getJamOperasionalAttribute()
    {
        return
            "Senin–Jumat: {$this->weekday_open} – {$this->weekday_close}\n" .
            "Sabtu–Minggu: {$this->weekend_open} – {$this->weekend_close}";
    }
}
