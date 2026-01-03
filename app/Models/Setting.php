<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;

    // TAMBAHKAN INI AGAR BISA DISIMPAN
    protected $fillable = [
        'key', 
        'value'
    ];
}