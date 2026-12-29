<?php

namespace Database\Seeders;

use App\Models\Message;
use Illuminate\Database\Seeder;

class MessageSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->environment('local', 'testing')) {
            Message::firstOrCreate(['email' => 'demo@example.test'], [
                'name' => 'Demo visitor',
                'message' => 'Sample message for testing the portfolio inbox.',
            ]);
        }
    }
}
