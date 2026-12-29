<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProjectRequest;
use App\Models\Project;
use App\Models\Profile;

class ProjectController extends Controller
{
    public function index()
    {
        return view('admin.list', ['section' => 'projects', 'items' => Project::ordered()->get()]);
    }

    public function create()
    {
        return view('admin.form', ['section' => 'projects', 'item' => null]);
    }

    public function store(ProjectRequest $request)
    {
        Project::create($request->validated());

        return to_route('admin.projects.index')->with('success', 'Saved.');
    }

    public function edit(Project $project)
    {
        return view('admin.form', ['section' => 'projects', 'item' => $project]);
    }

    public function update(ProjectRequest $request, Project $project)
    {
        $project->update($request->validated());

        return to_route('admin.projects.index')->with('success', 'Saved.');
    }

    public function destroy(Project $project)
    {
        $project->delete();

        return to_route('admin.projects.index')->with('success', 'Deleted.');
    }

    public function show(Project $project)
    {
        abort_unless($project->published, 404);

        return view('pages.detail', ['profile' => Profile::owner(), 'item' => $project->card()]);
    }
}
