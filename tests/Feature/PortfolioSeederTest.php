<?php

namespace Tests\Feature;

use App\Models\Profile;
use Database\Seeders\MessageSeeder;
use Database\Seeders\PortfolioSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PortfolioSeederTest extends TestCase
{
    use RefreshDatabase;

    private const COUNTS = [
        'skills' => 6,
        'projects' => 3,
        'blogs' => 3,
        'experience' => 2,
        'certifications' => 5,
        'education' => 1,
    ];

    public function test_empty_sections_can_be_seeded_twice_without_duplicates(): void
    {
        Storage::fake('local');
        foreach (self::COUNTS as $table => $count) {
            DB::table($table)->delete();
        }
        DB::table('profiles')->delete();

        $this->seed(PortfolioSeeder::class);
        $path = Profile::owner()->cv;
        Storage::disk('local')->assertExists($path);
        $this->seed(PortfolioSeeder::class);

        foreach (self::COUNTS as $table => $count) {
            $this->assertDatabaseCount($table, $count);
        }
        $this->assertDatabaseCount('profiles', 1);
        $this->assertSame($path, Profile::owner()->cv);
        $this->assertCount(1, Storage::disk('local')->allFiles('resumes'));
        $this->get('/')->assertOk()->assertSee('New Cairo Academy');
        $this->get('/cv')->assertOk();
        $this->assertDatabaseCount('messages', 0);
        $this->seed(MessageSeeder::class);
        $this->seed(MessageSeeder::class);
        $this->assertDatabaseCount('messages', 1);
    }

    public function test_migrated_content_and_owner_edits_survive_reseeding(): void
    {
        Storage::fake('local');
        DB::table('profiles')->where('id', 1)->update([
            'name' => 'Owner edit', 'github' => 'https://github.com/example', 'cv' => 'resumes/custom.pdf',
        ]);
        DB::table('blogs')->where('id', DB::table('blogs')->min('id'))->update([
            'title' => 'Personal draft', 'published' => false,
        ]);
        DB::table('skills')->where('id', DB::table('skills')->min('id'))->delete();

        $this->seed(PortfolioSeeder::class);
        $this->seed(PortfolioSeeder::class);

        $this->assertDatabaseHas('blogs', ['title'=>'Personal draft', 'published'=>false]);
        $this->assertDatabaseCount('blogs', 3);
        $this->assertDatabaseCount('skills', 5);
        $this->assertDatabaseHas('profiles', [
            'name' => 'Owner edit', 'github' => 'https://github.com/example', 'cv' => 'resumes/custom.pdf',
        ]);
        $this->assertEmpty(Storage::disk('local')->allFiles());
    }
}
