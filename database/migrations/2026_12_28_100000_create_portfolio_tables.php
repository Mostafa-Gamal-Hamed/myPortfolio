<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('entries', function (Blueprint $table) {
            $table->id();
            $table->string('section')->index();
            $table->string('title');
            $table->string('label')->nullable();
            $table->text('summary');
            $table->text('body')->nullable();
            $table->text('tags')->nullable();
            $table->text('url')->nullable();
            $table->unsignedInteger('position')->default(0);
            $table->boolean('published')->default(true);
            $table->timestamps();
        });

        Schema::create('profiles', function (Blueprint $table) {
            $table->id();
            foreach (['name','role','location','email','github','linkedin','intro','cv'] as $key) {
                $table->text($key)->nullable();
            }
        });

        Schema::create('messages', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->text('message');
            $table->timestamps();
        });

        DB::table('profiles')->insert([
            'id' => 1, 'name' => 'Mustafa Gamal Hamed',
            'role' => 'Application Security Engineer & Web Developer',
            'location' => 'Cairo, Egypt', 'email' => 'mustafagamal35@gmail.com',
            'github' => 'https://github.com/Mostafa-Gamal-Hamed',
            'linkedin' => 'https://www.linkedin.com/in/mustafa-hamed-89b834252/',
            'intro' => 'I combine a full-stack development background with hands-on application security to help build, test and secure web applications throughout the software development lifecycle.',
        ]);

        $entries = json_decode(<<<'JSON'
[
  {
    "section": "skills",
    "title": "Application Security",
    "summary": "Identify weaknesses and validate security boundaries.",
    "label": "",
    "body": "",
    "tags": "OWASP Top 10, Threat Modeling, Secure Code Review, REST API Security, Access Control, Business Logic",
    "url": "",
    "position": 0
  },
  {
    "section": "skills",
    "title": "Security Testing",
    "summary": "Manual and automated application-level assessments.",
    "label": "",
    "body": "",
    "tags": "Burp Suite, OWASP ZAP, Web Penetration Testing, Vulnerability Assessment, PHPUnit",
    "url": "",
    "position": 1
  },
  {
    "section": "skills",
    "title": "DevSecOps",
    "summary": "Security checks integrated into development workflows.",
    "label": "",
    "body": "",
    "tags": "SAST, DAST, SCA, SonarQube / SonarCloud, Snyk, GitHub Actions, Docker",
    "url": "",
    "position": 2
  },
  {
    "section": "skills",
    "title": "Software Development",
    "summary": "A developer-first approach to application security.",
    "label": "",
    "body": "",
    "tags": "PHP, Laravel, JavaScript, Python, SQL, REST APIs",
    "url": "",
    "position": 3
  },
  {
    "section": "skills",
    "title": "Systems & Networking",
    "summary": "Supporting knowledge across infrastructure and traffic.",
    "label": "",
    "body": "",
    "tags": "Linux, Kali Linux, TCP/IP, HTTP / HTTPS, Nmap, Wireshark",
    "url": "",
    "position": 4
  },
  {
    "section": "skills",
    "title": "Security Practices",
    "summary": "Secure solutions from design to verification.",
    "label": "",
    "body": "",
    "tags": "Secure SDLC, Risk Assessment, RBAC, Input Validation, Remediation",
    "url": "",
    "position": 5
  },
  {
    "section": "certifications",
    "title": "Application Security for Developers and DevOps Professionals",
    "summary": "SCA, secure development and AppSec testing",
    "label": "IBM",
    "body": "",
    "tags": "",
    "url": "",
    "position": 6
  },
  {
    "section": "certifications",
    "title": "Google Cybersecurity Professional Certificate",
    "summary": "Network security, NIST CSF and security operations",
    "label": "G",
    "body": "",
    "tags": "",
    "url": "",
    "position": 7
  },
  {
    "section": "certifications",
    "title": "SOC Level 1 · TryHackMe",
    "summary": "Log analysis, Wireshark and MITRE ATT&CK",
    "label": "THM",
    "body": "",
    "tags": "",
    "url": "",
    "position": 8
  },
  {
    "section": "certifications",
    "title": "Complete Ethical Hacking Bootcamp",
    "summary": "Udemy · web security and vulnerability scanning",
    "label": "U",
    "body": "",
    "tags": "",
    "url": "",
    "position": 9
  },
  {
    "section": "certifications",
    "title": "AI Threat Detection Training",
    "summary": "Archon Security · OWASP Top 10 for LLMs",
    "label": "AS",
    "body": "",
    "tags": "",
    "url": "",
    "position": 10
  },
  {
    "section": "experience",
    "title": "PHP & Laravel Web Developer",
    "summary": "Astra Tech",
    "label": "Aug 2023 — Oct 2026 · Cairo, Egypt",
    "body": "Developed and maintained web applications with Laravel and secure coding practices.\nImplemented authentication, role-based access control, encryption and input validation.\nConducted internal code reviews and worked on application-level security improvements.",
    "tags": "",
    "url": "",
    "position": 11
  },
  {
    "section": "experience",
    "title": "Freelance Full-Stack Web Developer",
    "summary": "Freelance",
    "label": "Sep 2022 — Aug 2023 · Cairo, Egypt",
    "body": "Built dynamic Laravel and JavaScript websites for local and international clients.\nCreated responsive interfaces using CSS, Bootstrap and Tailwind.",
    "tags": "",
    "url": "",
    "position": 12
  },
  {
    "section": "blogs",
    "title": "Authentication is not authorization",
    "summary": "How resource-level access checks and regression tests protect user data, even when every request is authenticated.",
    "label": "AppSec",
    "body": "A login tells an application who made a request. It still needs to decide whether that person may act on this particular record.\n\nConsider a teacher editing a class. The route requires a signed-in teacher, but that only answers the first question. The policy must also check the assignment between the teacher and the class before any changes are saved.\n\nTest both sides of that rule. Give two teachers the same role and assign the class to one. Verify the assigned teacher can edit it, the other receives a denial, and a denied request leaves the record unchanged.",
    "tags": "",
    "url": "",
    "position": 13
  },
  {
    "section": "blogs",
    "title": "Where SAST, SCA and DAST fit in CI/CD",
    "summary": "A pragmatic way to combine source analysis, dependency checks and runtime testing without treating scanners as a substitute for engineering judgment.",
    "label": "DevSecOps",
    "body": "Start with the question each check can answer. Static analysis examines source code for risky patterns. Dependency analysis checks the versions in your lockfile against known advisories. Dynamic testing observes how a running application responds.\n\nFor a Laravel pull request, run unit tests, static checks and a dependency audit first. Use an isolated test deployment with synthetic data for dynamic checks. Give the scanner a dedicated test identity.\n\nA finding needs an owner and a reproducible test. Record the affected code path, evaluate the impact and add a regression test alongside the fix.",
    "tags": "",
    "url": "",
    "position": 14
  },
  {
    "section": "blogs",
    "title": "A developer’s checklist for secure code review",
    "summary": "A focused review process for Laravel applications: trust boundaries, input handling, access control and verification.",
    "label": "Secure Coding",
    "body": "Pick one operation, such as updating a profile, and follow it from the route to the database. Identify which fields the caller controls and which values must come from the session.\n\nCheck that authorization happens before the write. Look for an explicit list of editable fields, validation appropriate to each field and escaped rendering when the values appear on a page.\n\nFinish with a test that submits an unexpected field. Verify that permitted edits succeed and protected fields retain their original values.",
    "tags": "",
    "url": "",
    "position": 15
  },
  {
    "section": "projects",
    "title": "HealthifyMe — AppSec & CI/CD",
    "summary": "A Laravel security engineering simulation combining source analysis, dependency checks and authenticated dynamic testing.",
    "label": "Security engineering",
    "body": "The workflow brings Composer audit, SonarCloud and OWASP ZAP together in GitHub Actions. The focus is verifying changes before merging them and keeping the checks repeatable.",
    "tags": "Laravel, GitHub Actions, SonarCloud, OWASP ZAP, Docker",
    "url": "https://github.com/Mostafa-Gamal-Hamed/HealthifyMe",
    "position": 16
  },
  {
    "section": "projects",
    "title": "Application Security Simulation Lab",
    "summary": "Isolated web application testing and secure code review in a local lab.",
    "label": "Personal lab",
    "body": "Custom Laravel applications run in Docker. The lab focuses on verifying access control decisions and checking fixes with regression tests.",
    "tags": "Burp Suite, Kali Linux, OWASP Top 10",
    "url": "",
    "position": 17
  },
  {
    "section": "projects",
    "title": "AKM Online",
    "summary": "A language-learning platform with course scheduling and reservations.",
    "label": "In progress",
    "body": "The design separates administrator, teacher and student permissions. Private and small group reservations share a course schedule.",
    "tags": "Laravel, SQL, RBAC, REST APIs",
    "url": "",
    "position": 18
  },
  {
    "section": "education",
    "title": "BSc in Information Systems",
    "summary": "New Cairo Academy",
    "label": "Oct 2016 — Jun 2020 · Cairo, Egypt",
    "position": 0
  }
]
JSON, true, 512, JSON_THROW_ON_ERROR);
        foreach ($entries as $entry) {
            DB::table('entries')->insert($entry + ['created_at' => now(), 'updated_at' => now()]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('messages');
        Schema::dropIfExists('entries');
        Schema::dropIfExists('profiles');
    }
};
