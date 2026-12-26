<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Car;
use App\Models\Customer;
use App\Models\Order;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        
        $cars = [
            ['name' => 'Toyota Camry', 'price' => 3500000],
            ['name' => 'BMW 3 Series', 'price' => 4200000],
            ['name' => 'Hyundai Solaris', 'price' => 1800000],
            ['name' => 'Kia Sportage', 'price' => 3100000],
            ['name' => 'Mercedes-Benz E-Class', 'price' => 5800000],
            ['name' => 'Volkswagen Polo', 'price' => 2100000],
        ];

        foreach ($cars as $car) {
            Car::create($car);
        }

        
        $customers = [
            ['name' => 'Иван Иванов', 'email' => 'ivan@example.com'],
            ['name' => 'Алексей Петров', 'email' => 'alex@example.com'],
            ['name' => 'Максим Сидоров', 'email' => 'max@example.com'],
            ['name' => 'Дмитрий Смирнов', 'email' => 'dmitry@example.com'],
            ['name' => 'Андрей Козлов', 'email' => 'andrey@example.com'],
        ];

        foreach ($customers as $customer) {
            Customer::create($customer);
        }

        $customers = Customer::all();
        $cars = Car::all();

        
        $orders = [
            [
                'customer' => 0,
                'cars' => [0 => 1, 1 => 1],
            ],
            [
                'customer' => 0,
                'cars' => [2 => 2],
            ],
            [
                'customer' => 1,
                'cars' => [3 => 1, 5 => 1],
            ],
            [
                'customer' => 2,
                'cars' => [4 => 1],
            ],
            [
                'customer' => 2,
                'cars' => [0 => 1],
            ],
            [
                'customer' => 3,
                'cars' => [1 => 2],
            ],
            [
                'customer' => 4,
                'cars' => [2 => 1, 5 => 1],
            ],
        ];

        foreach ($orders as $orderData) {
            $total = 0;
            $carData = [];

            foreach ($orderData['cars'] as $carIndex => $quantity) {
                $car = $cars[$carIndex];

                $total += $car->price * $quantity;
                $carData[$car->id] = ['quantity' => $quantity];
            }

            $order = Order::create([
                'customer_id' => $customers[$orderData['customer']]->id,
                'total_amount' => $total,
            ]);

            $order->cars()->attach($carData);
        }
    }
}
