<?php
namespace Database\Seeders;


use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\Earning;


class EarningSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Earning::create([
            'id' => Str::uuid(),
            'driver_id' => '1',
            'title' => 'Livraison Glass',
            'amount' => '2000 FCFA',
            'date' => '2026-02-28',
            'time' => '10:15',
            'type' => 'Livraison',
            'status' => 'Validé'
        ]);

        Earning::create([
            'id' => Str::uuid(),
            'driver_id' => '1',
            'title' => 'Restaurant Delivery',
            'amount' => '1500 FCFA',
            'date' => '2026-03-01',
            'time' => '12:30',
            'type' => 'Restaurant',
            'status' => 'En attente'
        ]);
    }
}
