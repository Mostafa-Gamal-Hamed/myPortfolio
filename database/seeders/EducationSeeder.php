<?php

namespace Database\Seeders;

use App\Models\Education;
use Illuminate\Database\Seeder;

class EducationSeeder extends Seeder
{
    public function run(): void
    {
        if (Education::query()->exists()) {
            return;
        }

        $now = now();
        Education::query()->insert([
            [
                'degree' => 'BSc in Information Systems',
                'period' => 'Oct 2016 — Jun 2020 · Cairo, Egypt',
                'institution' => 'New Cairo Academy',
                'details' => null,
                'subjects' => null,
                'institution_url' => null,
                'position' => 0,
                'published' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }
}
