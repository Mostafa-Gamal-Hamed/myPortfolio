<?php

namespace Database\Seeders;

use App\Models\Profile;
use Illuminate\Database\Seeder;

class ProfileSeeder extends Seeder
{
    public function run(): void
    {
        Profile::query()->firstOrCreate(['id' => 1], [
            'name' => 'Mustafa Gamal Hamed',
            'role' => 'Application Security Engineer & Web Developer',
            'location' => 'Cairo, Egypt',
            'intro' => 'I combine a full-stack development background with hands-on application security to help build, test and secure web applications throughout the software development lifecycle.',
        ]);
    }
}
