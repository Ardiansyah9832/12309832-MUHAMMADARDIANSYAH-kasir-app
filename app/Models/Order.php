<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
     protected $fillable = [
        'employee_id',
        'customer_id',
        'sale_date',
        'total_price',
        'total_pay',
        'total_return',
        'points_earned',
        'points_used'
    ];

    // relasi ke detail
    public function details()
    {
        return $this->hasMany(OrderDetail::class);
    }

    // relasi ke customer
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    // relasi ke employee (user)
    public function employee()
    {
        return $this->belongsTo(User::class, 'employee_id');
    }
}
