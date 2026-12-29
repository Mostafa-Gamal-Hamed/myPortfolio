<?php

namespace Database\Seeders;

use App\Models\Certification;
use Illuminate\Database\Seeder;

class CertificationSeeder extends Seeder
{
    public function run(): void
    {
        if (Certification::query()->exists()) {
            return;
        }

        $now = now();
        Certification::query()->insert([
            [
                'name' => 'Application Security for Developers and DevOps Professionals',
                'issuer' => 'IBM',
                'description' => 'SCA, secure development and AppSec testing',
                'highlights' => null,
                'skills' => null,
                'verification_url' => null,
                'position' => 6,
                'published' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Google Cybersecurity Professional Certificate',
                'issuer' => 'G',
                'description' => 'Network security, NIST CSF and security operations',
                'highlights' => null,
                'skills' => null,
                'verification_url' => null,
                'position' => 7,
                'published' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'SOC Level 1 · TryHackMe',
                'issuer' => 'THM',
                'description' => 'Log analysis, Wireshark and MITRE ATT&CK',
                'highlights' => null,
                'skills' => null,
                'verification_url' => null,
                'position' => 8,
                'published' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Complete Ethical Hacking Bootcamp',
                'issuer' => 'U',
                'description' => 'Udemy · web security and vulnerability scanning',
                'highlights' => null,
                'skills' => null,
                'verification_url' => null,
                'position' => 9,
                'published' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'AI Threat Detection Training',
                'issuer' => 'AS',
                'description' => 'Archon Security · OWASP Top 10 for LLMs',
                'highlights' => null,
                'skills' => null,
                'verification_url' => null,
                'position' => 10,
                'published' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }
}
