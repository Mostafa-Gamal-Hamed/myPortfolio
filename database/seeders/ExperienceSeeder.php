<?php

namespace Database\Seeders;

use App\Models\Experience;
use Illuminate\Database\Seeder;

class ExperienceSeeder extends Seeder
{
    public function run(): void
    {
        if (Experience::query()->exists()) {
            return;
        }

        $now = now();
        Experience::query()->insert([
            [
                'job_title' => 'PHP & Laravel Web Developer',
                'period' => 'Aug 2023 — Oct 2026 · Cairo, Egypt',
                'company' => 'Astra Tech',
                'responsibilities' => 'Developed and maintained web applications with Laravel and secure coding practices.
Implemented authentication, role-based access control, encryption and input validation.
Conducted internal code reviews and worked on application-level security improvements.',
                'tools' => null,
                'company_url' => null,
                'position' => 11,
                'published' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'job_title' => 'Freelance Full-Stack Web Developer',
                'period' => 'Sep 2022 — Aug 2023 · Cairo, Egypt',
                'company' => 'Freelance',
                'responsibilities' => 'Built dynamic Laravel and JavaScript websites for local and international clients.
Created responsive interfaces using CSS, Bootstrap and Tailwind.',
                'tools' => null,
                'company_url' => null,
                'position' => 12,
                'published' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }
}
