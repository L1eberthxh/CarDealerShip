<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

protected $table = 'orders';
protected $fillable = [
    'customer_id',
    'total_amount',
];

public function customer()
{
    return $this->belongsTo(Customer::class);
}

public function cars()
{
    return $this->belongsToMany(Car::class, 'order_cars')->withPivot('quantity');
}
public static function getWithCustomers()
{
    return self::with('customer')->orderByDesc('id')->get()->map(function ($order) {
            return (object) [
                'id' => $order->id,
                'customer_name' => $order->customer->name,
                'total_amount' => $order->total_amount
            ];
        });
}

public static function getAverageCheck()
{
    return self::avg('total_amount');
}
}
