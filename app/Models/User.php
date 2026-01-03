<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'role', 'phone', 'is_available'
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_available' => 'boolean',
        ];
    }

    // Relasi booking sebagai pelanggan
    public function bookings()
    {
        return $this->hasMany(Booking::class, 'user_id');
    }

    // Relasi booking sebagai karyawan yang mengerjakan
    public function assignments()
    {
        return $this->hasMany(Booking::class, 'employee_id');
    }
    
    // Helper untuk cek role
    public function isAdmin() { return $this->role === 'admin'; }
    public function isEmployee() { return $this->role === 'employee'; }
    public function isUser() { return $this->role === 'user'; }
}
