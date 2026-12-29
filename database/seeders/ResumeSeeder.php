<?php

namespace Database\Seeders;

use App\Models\Profile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Seeder;

class ResumeSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(ProfileSeeder::class);
        $profile = Profile::owner();
        if ($profile->cv !== null) {
            return;
        }

        $disk = Storage::disk('local');
        $path = 'resumes/'.\Illuminate\Support\Str::uuid().'.pdf';
        $pdf = public_path('assets/Mustafa-Gamal-Hamed-CV.pdf');
        if (!is_file($pdf) || !$disk->put($path, file_get_contents($pdf))) {
            throw new \RuntimeException('Could not import the bundled résumé.');
        }

        try {
            $saved = Profile::whereKey(1)->whereNull('cv')->update(['cv' => $path]);
        } catch (\Throwable $error) {
            $disk->delete($path);
            throw $error;
        }

        if (!$saved) {
            $disk->delete($path);
        }
    }
}
