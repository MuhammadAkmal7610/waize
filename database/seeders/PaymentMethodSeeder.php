<?php
namespace Database\Seeders;


use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\PaymentMethod;


class PaymentMethodSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $methods = [
            [
                'name' => 'MoovMoney', 
                'type' => 'Mobile Wallet'
            ],
            [
                'name' => 'Airtel Money', 
                'type' => 'Mobile Wallet'
                ],
            [
                'name' => 'Bank Transfer', 
                'type' => 'Bank'
            ],
        ];

        foreach ($methods as $method) {
            PaymentMethod::create($method);
        }
    }
}
