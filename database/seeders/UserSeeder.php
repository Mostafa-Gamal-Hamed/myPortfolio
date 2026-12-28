<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        if (User::exists() || !$this->command || !app()->runningInConsole() || app()->runningUnitTests()) {
            return;
        }

        $email = $this->command->ask('Owner email (leave blank to skip)');
        if (!$email) {
            return;
        }
        $password = $this->command->secret('New owner password (at least 16 characters)');
        validator(compact('email', 'password'), [
            'email' => 'required|email|max:255',
            'password' => 'required|string|min:16',
        ])->validate();

        User::create(['name' => 'Mustafa Gamal Hamed', 'email' => $email, 'password' => Hash::make($password)]);
    }
}
