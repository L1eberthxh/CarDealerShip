<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\Customer;
use App\Models\Order;

class CarController extends Controller
{
    public function index()
    {
        return view('analytics');
    }

    // 1. Покупатели и количество заказов
    public function customers()
    {
        $rows = Customer::getWithOrderCounts();

        $title = 'Покупатели';
        $description = 'Количество заказов каждого покупателя';

        $columns = [
            'id' => 'ID',
            'name' => 'Имя',
            'email' => 'Электронная почта',
            'orders_count' => 'Количество заказов'
        ];

        return view('analytics.result', compact(
            'rows', 'title', 'description', 'columns'
        ));
    }

    // 2. Сумма каждого заказа
    public function orders()
    {
        $rows = Order::getWithCustomers();

        $title = 'Заказы';
        $description = 'Сумма каждой покупки в автосалоне';

        $columns = [
            'id' => 'Номер заказа',
            'customer_name' => 'Покупатель',
            'total_amount' => 'Сумма заказа'
        ];

        return view('analytics.result', compact(
            'rows', 'title', 'description', 'columns'
        ));
    }

    // 3. Три клиента, потративших больше всех
    public function topCustomers()
    {
        $rows = Customer::getTopCustomers();

        $title = 'Топ-3 клиента';
        $description = 'Покупатели, потратившие больше всего денег';

        $columns = [
            'id' => 'ID',
            'name' => 'Имя',
            'email' => 'Электронная почта',
            'orders_count' => 'Заказов',
            'total_spent' => 'Всего потрачено'
        ];

        return view('analytics.result', compact(
            'rows', 'title', 'description', 'columns'
        ));
    }

    // 4. Средний чек
    public function averageCheck()
    {
        $rows = collect([
            (object) [
                'average_check' => Order::getAverageCheck()
            ]
        ]);

        $title = 'Средний чек';
        $description = 'Средняя сумма одного заказа';

        $columns = [
            'average_check' => 'Средняя сумма заказа'
        ];

        return view('analytics.result', compact(
            'rows', 'title', 'description', 'columns'
        ));
    }

    // 5. Самый дорогой автомобиль
    public function mostExpensiveCar()
    {
        $car = Car::getMostExpensive();

        $rows = $car ? collect([$car]) : collect();

        $title = 'Самый дорогой автомобиль';
        $description = 'Автомобиль с максимальной стоимостью';

        $columns = [
            'id' => 'ID',
            'name' => 'Модель автомобиля',
            'price' => 'Стоимость'
        ];

        return view('analytics.result', compact(
            'rows', 'title', 'description', 'columns'
        ));
    }
}
