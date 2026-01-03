<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_code', 'user_id', 'service_id', 'employee_id',
        'booking_date', 'status', 'total_price', 'employee_commission',
        'payment_proof','expires_at', 'payment_method_id'
    ];

    protected $casts = [
        'booking_date' => 'datetime',
        'expires_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function employee()
    {
        return $this->belongsTo(User::class, 'employee_id');
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function paymentMethod()
{
    return $this->belongsTo(PaymentMethod::class);
}
}
