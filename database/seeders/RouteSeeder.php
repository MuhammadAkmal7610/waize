<?php
namespace Database\Seeders;


use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\Route;


class RouteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Route::create([
            'id' => (string) Str::uuid(),
            'distance' => 5.5,
            'estimatedTime' => '12 min',
            'baseFare' => 500,
            'perKmCharge' => 150,
            'totalFee' => 1325,
            'pickupLocation' => 'Libreville Centre',
            'dropoffLocation' => 'Akanda'
        ]);

        Route::create([
            'id' => (string) Str::uuid(),
            'distance' => 3.2,
            'estimatedTime' => '8 min',
            'baseFare' => 500,
            'perKmCharge' => 150,
            'totalFee' => 980,
            'pickupLocation' => 'Port-Gentil Port',
            'dropoffLocation' => 'Downtown Market'
        ]);
    }
}
