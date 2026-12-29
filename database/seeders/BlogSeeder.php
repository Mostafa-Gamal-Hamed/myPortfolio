<?php

namespace Database\Seeders;

use App\Models\Blog;
use Illuminate\Database\Seeder;

class BlogSeeder extends Seeder
{
    public function run(): void
    {
        if (Blog::query()->exists()) {
            return;
        }

        $now = now();
        Blog::query()->insert([
            [
                'title' => 'Authentication is not authorization',
                'category' => 'AppSec',
                'excerpt' => 'How resource-level access checks and regression tests protect user data, even when every request is authenticated.',
                'content' => 'A login tells an application who made a request. It still needs to decide whether that person may act on this particular record.

Consider a teacher editing a class. The route requires a signed-in teacher, but that only answers the first question. The policy must also check the assignment between the teacher and the class before any changes are saved.

Test both sides of that rule. Give two teachers the same role and assign the class to one. Verify the assigned teacher can edit it, the other receives a denial, and a denied request leaves the record unchanged.',
                'topics' => null,
                'source_url' => null,
                'position' => 13,
                'published' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'Where SAST, SCA and DAST fit in CI/CD',
                'category' => 'DevSecOps',
                'excerpt' => 'A pragmatic way to combine source analysis, dependency checks and runtime testing without treating scanners as a substitute for engineering judgment.',
                'content' => 'Start with the question each check can answer. Static analysis examines source code for risky patterns. Dependency analysis checks the versions in your lockfile against known advisories. Dynamic testing observes how a running application responds.

For a Laravel pull request, run unit tests, static checks and a dependency audit first. Use an isolated test deployment with synthetic data for dynamic checks. Give the scanner a dedicated test identity.

A finding needs an owner and a reproducible test. Record the affected code path, evaluate the impact and add a regression test alongside the fix.',
                'topics' => null,
                'source_url' => null,
                'position' => 14,
                'published' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'A developer’s checklist for secure code review',
                'category' => 'Secure Coding',
                'excerpt' => 'A focused review process for Laravel applications: trust boundaries, input handling, access control and verification.',
                'content' => 'Pick one operation, such as updating a profile, and follow it from the route to the database. Identify which fields the caller controls and which values must come from the session.

Check that authorization happens before the write. Look for an explicit list of editable fields, validation appropriate to each field and escaped rendering when the values appear on a page.

Finish with a test that submits an unexpected field. Verify that permitted edits succeed and protected fields retain their original values.',
                'topics' => null,
                'source_url' => null,
                'position' => 15,
                'published' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }
}
