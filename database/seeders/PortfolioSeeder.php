<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class PortfolioSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            SocialLinkSeeder::class,
            ResumeSeeder::class,
            SkillSeeder::class,
            ProjectSeeder::class,
            BlogSeeder::class,
            ExperienceSeeder::class,
            CertificationSeeder::class,
            EducationSeeder::class,
        ]);
    }
}
