<?php

namespace Database\Seeders;

use App\Models\Skill;
use Illuminate\Database\Seeder;

class SkillSeeder extends Seeder
{
    public function run(): void
    {
        if (Skill::query()->exists()) {
            return;
        }

        $now = now();
        Skill::query()->insert([
            [
                'name' => 'Application Security',
                'category' => null,
                'description' => 'Identify weaknesses and validate security boundaries.',
                'examples' => null,
                'related_skills' => 'OWASP Top 10, Secure SDLC, Threat Modeling, Secure Code Review, REST API Security, Web Pentesting, Access Control, Business Logic',
                'reference_url' => null,
                'position' => 0,
                'published' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Security Testing',
                'category' => null,
                'description' => 'Manual and automated application-level assessments.',
                'examples' => null,
                'related_skills' => 'Burp Suite, OWASP ZAP, Web Penetration Testing, Vulnerability Assessment, PHPUnit',
                'reference_url' => null,
                'position' => 1,
                'published' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'DevSecOps',
                'category' => null,
                'description' => 'Security checks integrated into development workflows.',
                'examples' => null,
                'related_skills' => 'SAST, DAST, SCA, SonarQube / SonarCloud, Snyk, GitHub Actions, Docker',
                'reference_url' => null,
                'position' => 2,
                'published' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Software Development',
                'category' => null,
                'description' => 'A developer-first approach to application security.',
                'examples' => null,
                'related_skills' => 'PHP, Laravel, JavaScript, Python, SQL, REST APIs',
                'reference_url' => null,
                'position' => 3,
                'published' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Systems & Networking',
                'category' => null,
                'description' => 'Supporting knowledge across infrastructure and traffic.',
                'examples' => null,
                'related_skills' => 'Linux, Kali Linux, TCP/IP, HTTP / HTTPS, Nmap, Wireshark',
                'reference_url' => null,
                'position' => 4,
                'published' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Security Practices',
                'category' => null,
                'description' => 'Secure solutions from design to verification.',
                'examples' => null,
                'related_skills' => 'Secure SDLC, Risk Assessment, RBAC, Input Validation, Remediation',
                'reference_url' => null,
                'position' => 5,
                'published' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }
}
