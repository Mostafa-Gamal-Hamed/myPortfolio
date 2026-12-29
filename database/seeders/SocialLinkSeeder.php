<?php

namespace Database\Seeders;

use App\Models\Profile;
use Illuminate\Database\Seeder;

class SocialLinkSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(ProfileSeeder::class);
        $profile = Profile::owner();
        $profile->github ??= 'https://github.com/Mostafa-Gamal-Hamed';
        $profile->linkedin ??= 'https://www.linkedin.com/in/mustafa-hamed-89b834252/';
        $profile->email ??= 'mustafagamal35@gmail.com';
        $profile->save();
    }
}
