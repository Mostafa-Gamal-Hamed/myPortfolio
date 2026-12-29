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
            'intro' => 'Application Security Engineer | Secure Code Review | Web Penetration Testing',
            'description' => 'Application Security-focused engineer with 3+ years of professional experience in web development using PHP, Laravel, and JavaScript.
            Experienced in secure code review, web application vulnerability assessment, and security testing of authentication, authorization, business logic, and REST APIs.
            Familiar with OWASP Top 10 risks and security testing tools, including Burp Suite, OWASP ZAP, and Snyk. Leverages a strong software development background to identify application-level security weaknesses and recommend practical remediation strategies.',
        ]);
    }
}
