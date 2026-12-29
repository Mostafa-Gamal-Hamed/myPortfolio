<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        if (Project::query()->exists()) {
            return;
        }

        $now = now();
        Project::query()->insert([
            [
                'title' => 'HealthifyMe — AppSec & CI/CD',
                'status' => 'Security engineering',
                'summary' => 'A Laravel security engineering simulation combining source analysis, dependency checks and authenticated dynamic testing.',
                'case_study' => 'The workflow brings Composer audit, SonarCloud and OWASP ZAP together in GitHub Actions. The focus is verifying changes before merging them and keeping the checks repeatable.',
                'technologies' => 'Laravel, GitHub Actions, SonarCloud, OWASP ZAP, Docker',
                'project_url' => 'https://github.com/Mostafa-Gamal-Hamed/HealthifyMe',
                'position' => 16,
                'published' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'Application Security Simulation Lab',
                'status' => 'Personal lab',
                'summary' => 'Isolated web application testing and secure code review in a local lab.',
                'case_study' => 'Custom Laravel applications run in Docker. The lab focuses on verifying access control decisions and checking fixes with regression tests.',
                'technologies' => 'Burp Suite, Kali Linux, OWASP Top 10',
                'project_url' => null,
                'position' => 17,
                'published' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'AKM Online',
                'status' => 'In progress',
                'summary' => 'A language-learning platform with course scheduling and reservations.',
                'case_study' => 'The design separates administrator, teacher and student permissions. Private and small group reservations share a course schedule.',
                'technologies' => 'Laravel, SQL, RBAC, REST APIs',
                'project_url' => null,
                'position' => 18,
                'published' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }
}
