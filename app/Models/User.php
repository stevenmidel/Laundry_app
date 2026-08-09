<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'nama_layanan',
        'email',
        'username',
        'password',
        'foto',
        'role',
        'status',
        'pengawas_id',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationship yang sudah ada
    |--------------------------------------------------------------------------
    */

    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id', 'id');
    }

    public function ulasans()
    {
        return $this->hasMany(Ulasan::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Relationship Pengawas Laundry
    |--------------------------------------------------------------------------
    */


    /**
     * Pengawas yang ditugaskan kepada Admin Laundry.
     */
    public function pengawas()
    {
        return $this->belongsTo(User::class, 'pengawas_id');
    }

    /**
     * Admin Laundry yang diawasi oleh Pengawas.
     */
    public function adminsDiawasi()
    {
        return $this->hasMany(User::class, 'pengawas_id')
            ->where('role', 'admin_laundry');
    }

    public function adminLaundryDiawasi()
    {
        return $this->hasMany(
            User::class,
            'pengawas_id',
            'id'
        )->where('role', 'admin_laundry');
    }

    public function activityLogs()
    {
        return $this->hasMany(ActivityLog::class, 'user_id');
    }

    /**
     * Admin Laundry yang berada di bawah pengawasan Pengawas.
     */
    public function adminLaundries()
    {
        return $this->hasMany(User::class, 'pengawas_id', 'id');
    }
}
