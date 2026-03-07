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
            'id' => Str::uuid()->toString(),
            'driver_id' => null,
            'title' => 'Livraison Glass',
            'description' => 'Glass delivery to customer',
            'amount' => '2000 FCFA',
            'status' => 'En attente',       // initial status
            'accepted_at' => null,
            'started_at' => null,
            'time' => '10:00',
            'address' => 'Libreville',
            'pickup_location' => 'Glass Factory',
            'dropoff_location' => 'Customer House',
            'customer_name' => 'John Doe',
            'customer_phone' => '123456789',
            'distance' => 5.00,
            'delivery_fee' => 500.00,
        ]);
        Mission::create([
            'id' => Str::uuid()->toString(),
            'driver_id' => null,
            'title' => 'Electronics Delivery',
            'description' => 'Deliver electronics items to customer',
            'amount' => '5000 FCFA',
            'status' => 'En attente',
            'accepted_at' => null,
            'started_at' => null,
            'time' => '14:00',
            'address' => 'Libreville',
            'pickup_location' => 'Electronics Warehouse',
            'dropoff_location' => 'Customer House',
            'customer_name' => 'Alice Smith',
            'customer_phone' => '987654321',
            'distance' => 12.50,
            'delivery_fee' => 1000.00,
        ]);
    }
}
