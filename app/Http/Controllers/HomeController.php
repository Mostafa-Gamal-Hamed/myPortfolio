<?php

namespace App\Http\Controllers;

use App\Models\About;
use App\Models\Blog;
use App\Models\Certification;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Skill;

class HomeController extends Controller
{
    public function index()
    {
        $groups = collect([
            'skills' => Skill::visible()->get()->map->card(),
            'projects' => Project::visible()->get()->map->card(),
            'blogs' => Blog::visible()->limit(3)->get()->map->card(),
            'experience' => Experience::visible()->get()->map->card(),
            'certifications' => Certification::visible()->get()->map->card(),
            'education' => Education::visible()->get()->map->card(),
        ])->filter(fn ($items) => $items->isNotEmpty());

        return view('index', [
            'profile' => Profile::owner(),
            'about' => About::first(),
            'groups' => $groups,
        ]);
    }
}
