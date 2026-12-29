<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class PortfolioMigrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_existing_rows_keep_every_value_and_public_id(): void
    {
        foreach (DB::table('entries_archive')->get() as $old) {
            $row = DB::table($old->section)->find($old->id);
            $this->assertNotNull($row);
            $columns = config("portfolio.{$old->section}.columns");
            foreach (['title','label','summary','body','tags','url'] as $i => $key) {
                $this->assertSame($old->$key, $row->{$columns[$i]});
            }
            foreach (['published','position','created_at','updated_at'] as $key) {
                $this->assertSame($old->$key, $row->$key);
            }
            if (in_array($old->section, ['projects','blogs']) && $old->published) {
                $this->get("/{$old->section}/{$old->id}")->assertOk()->assertSee($old->title);
            }
        }
    }

    public function test_rollback_and_upgrade_preserve_new_rows_even_if_ids_collide(): void
    {
        $migration = require database_path('migrations/2026_12_29_100000_split_portfolio_entries.php');
        DB::table('projects')->insert(['id'=>800, 'title'=>'New project', 'summary'=>'Draft', 'position'=>42]);
        DB::table('blogs')->insert(['id'=>800, 'title'=>'New post', 'excerpt'=>'Preview']);
        $migration->down();
        $this->assertDatabaseHas('entries', ['section'=>'projects', 'title'=>'New project', 'published'=>false, 'position'=>42]);
        $this->assertDatabaseHas('entries', ['section'=>'blogs', 'title'=>'New post']);
        $migration->up();
        $this->assertDatabaseHas('projects', ['title'=>'New project', 'published'=>false, 'position'=>42]);
        $this->assertDatabaseHas('blogs', ['title'=>'New post']);
    }
}
