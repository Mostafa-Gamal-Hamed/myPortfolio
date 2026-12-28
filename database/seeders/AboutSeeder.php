<?php

namespace Database\Seeders;

use App\Models\About;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AboutSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        About::firstOrCreate([], [
            'title' => 'About Me',
            'intro' => 'Application Security Engineer',
            'description' => 'My work combines PHP and Laravel development with secure code review, access control testing and continuous security checks.',
        ]);
    }
}
