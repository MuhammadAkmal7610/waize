<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\ChatMessage;

class ChatMessageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $mission1Id = '5f5c459d-13db-4cd0-b0d6-b2aac34c5b35'; 
        $mission2Id = '862280ae-2b43-422a-a3e1-e9f8191de929'; 

        $driver1Id = '1'; 
        $customer1Id = '2';
        $driver2Id = '1';
        $customer2Id = '3';

        $messages = [
            [
                'mission_id' => $mission1Id,
                'text' => 'Hello, I am on my way.',
                'isSender' => true,
                'time' => '09:45',
                'sender_id' => $driver1Id,
                'receiver_id' => $customer1Id
            ],
            [
                'mission_id' => $mission1Id,
                'text' => 'Great! See you soon.',
                'isSender' => false,
                'time' => '09:46',
                'sender_id' => $customer1Id,
                'receiver_id' => $driver1Id
            ],
            [
                'mission_id' => $mission2Id,
                'text' => 'Glass delivery on the way.',
                'isSender' => true,
                'time' => '10:00',
                'sender_id' => $driver2Id,
                'receiver_id' => $customer2Id
            ],
        ];

        foreach ($messages as $msg) {
            ChatMessage::create($msg);
        }
    }
}