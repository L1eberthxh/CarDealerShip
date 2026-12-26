<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;

protected $table = 'customers';
protected $fillable = [
    'name',
    'email',
];

public function orders()
{
    return $this->hasMany(Order::class);
}
public static function getWithOrderCounts()
{
    return self::withCount('orders')->orderByDesc('orders_count')->get();
}

public static function getTopCustomers()
{
    return self::withCount('orders')->withSum('orders as total_spent', 'total_amount')->orderByDesc('total_spent')->limit(3)->get();
}
}
