<?php
namespace Database\Seeders;


use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\Mission;


class MissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Mission::create([
            'id' => Str::uuid(),
            'title' => 'Livraison Glass',
            'description' => 'Glass delivery to customer',
            'amount' => '2000 FCFA',
            'status' => 'En attente',
            'time' => '10:00',
            'address' => 'Libreville',
            'pickup_location' => 'Glass Factory',
            'dropoff_location' => 'Customer House',
            'customer_name' => 'John Doe',
            'customer_phone' => '123456789',
            'distance' => 5,
            'delivery_fee' => 500,
        ]);
    }
}
