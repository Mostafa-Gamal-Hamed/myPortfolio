<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Keep this map independent of future model and configuration changes.
    private const FIELDS = ['title', 'label', 'summary', 'body', 'tags', 'url'];
    private const TABLES = [
        'skills' => ['name', 'category', 'description', 'examples', 'related_skills', 'reference_url'],
        'projects' => ['title', 'status', 'summary', 'case_study', 'technologies', 'project_url'],
        'blogs' => ['title', 'category', 'excerpt', 'content', 'topics', 'source_url'],
        'experience' => ['job_title', 'period', 'company', 'responsibilities', 'tools', 'company_url'],
        'certifications' => ['name', 'issuer', 'description', 'highlights', 'skills', 'verification_url'],
        'education' => ['degree', 'period', 'institution', 'details', 'subjects', 'institution_url'],
    ];

    public function up(): void
    {
        if (DB::table('entries')->whereNotIn('section', array_keys(self::TABLES))->exists()) {
            throw new RuntimeException('Unrecognized section. Map it before migrating.');
        }

        foreach (self::TABLES as $table => $columns) {
            Schema::create($table, function (Blueprint $schema) use ($columns) {
                $schema->id();
                $schema->string($columns[0]);
                $schema->string($columns[1])->nullable();
                $schema->text($columns[2]);
                $schema->text($columns[3])->nullable();
                $schema->text($columns[4])->nullable();
                $schema->text($columns[5])->nullable();
                $schema->unsignedInteger('position')->default(0);
                $schema->boolean('published')->default(false);
                $schema->timestamps();
                $schema->index(['published', 'position']);
            });

            $source = DB::table('entries')->where('section', $table);
            $meta = ['id', 'position', 'published', 'created_at', 'updated_at'];
            DB::table($table)->insertUsing(
                array_merge($meta, $columns),
                (clone $source)->select(array_merge($meta, self::FIELDS))
            );
            if ($source->count() !== DB::table($table)->count()) {
                throw new RuntimeException("Count mismatch copying {$table}");
            }
            $this->syncSequence($table);
        }

        Schema::rename('entries', 'entries_archive');
    }

    private function syncSequence(string $table): void
    {
        if (DB::getDriverName() === 'pgsql' && ($max = DB::table($table)->max('id'))) {
            DB::select("select setval(pg_get_serial_sequence(?, 'id'), ?, true)", [$table, $max]);
        }
    }

    public function down(): void
    {
        // Independent sequences can issue the same ID after cutover.
        $next = max(array_map(fn ($table) => (int) DB::table($table)->max('id'), array_keys(self::TABLES)));
        DB::transaction(function () use ($next) {
            DB::table('entries_archive')->delete();
            foreach (self::TABLES as $table => $columns) {
                foreach (DB::table($table)->lazyById() as $row) {
                    $data = (array) $row;
                    $values = [];
                    foreach ($columns as $i => $column) {
                        $values[self::FIELDS[$i]] = $data[$column];
                    }
                    $id = DB::table('entries_archive')->where('id', $row->id)->exists() ? ++$next : $row->id;
                    DB::table('entries_archive')->insert($values + [
                        'id' => $id, 'section' => $table, 'published' => $row->published,
                        'position' => $row->position, 'created_at' => $row->created_at, 'updated_at' => $row->updated_at,
                    ]);
                }
            }
        });

        Schema::rename('entries_archive', 'entries');
        $this->syncSequence('entries');
        foreach (array_keys(self::TABLES) as $table) {
            Schema::drop($table);
        }
    }
};
