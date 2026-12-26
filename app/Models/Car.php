<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Car extends Model
{
    use HasFactory;

protected $table = 'cars';
protected $fillable = [
    'name',
    'price',
];

public function orders()
{
    return $this->belongsToMany(Order::class, 'order_cars')->withPivot('quantity');
}
public static function getMostExpensive()
{
    return self::orderByDesc('price')->first();
}
}


