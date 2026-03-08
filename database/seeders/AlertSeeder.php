<?php
namespace Database\Seeders;


use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\Alert;


class AlertSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Alert::create([
            'id' => (string) Str::uuid(),
            'user_id' => 1,
            'title' => 'Nouvelle mission disponible',
            'description' => 'Une nouvelle mission est disponible près de vous.',
            'time' => 'Il y a 2 min',
            'type' => 'Mission',
            'priority' => 'High',
            'isRead' => false
        ]);

        Alert::create([
            'id' => (string) Str::uuid(),
            'user_id' => 1,
            'title' => 'Paiement reçu',
            'description' => 'Votre paiement a été traité avec succès.',
            'time' => 'Il y a 10 min',
            'type' => 'Paiement',
            'priority' => 'Medium',
            'isRead' => false
        ]);

        Alert::create([
            'id' => (string) Str::uuid(),
            'user_id' => 1,
            'title' => 'Rappel mission',
            'description' => 'N’oubliez pas votre mission prévue aujourd’hui.',
            'time' => 'Il y a 1 heure',
            'type' => 'Rappel',
            'priority' => 'Low',
            'isRead' => true
        ]);
    }
}
