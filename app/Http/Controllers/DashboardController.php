<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Certification;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Message;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Skill;

class DashboardController extends Controller
{
    public function index()
    {
        $counts = [
            'skills' => Skill::count(),
            'projects' => Project::count(),
            'blogs' => Blog::count(),
            'experience' => Experience::count(),
            'certifications' => Certification::count(),
            'education' => Education::count(),
        ];

        return view('admin.dashboard', [
            'profile' => Profile::owner(),
            'sections' => array_keys($counts),
            'counts' => $counts,
            'messages' => Message::latest('id')->simplePaginate(10),
        ]);
    }
}
