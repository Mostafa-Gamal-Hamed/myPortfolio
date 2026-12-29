<?php

namespace App\Http\Controllers;

use App\Http\Requests\ExperienceRequest;
use App\Models\Experience;

class ExperienceController extends Controller
{
    public function index()
    {
        return view('admin.list', ['section' => 'experience', 'items' => Experience::ordered()->get()]);
    }

    public function create()
    {
        return view('admin.form', ['section' => 'experience', 'item' => null]);
    }

    public function store(ExperienceRequest $request)
    {
        Experience::create($request->validated());

        return to_route('admin.experience.index')->with('success', 'Saved.');
    }

    public function edit(Experience $experience)
    {
        return view('admin.form', ['section' => 'experience', 'item' => $experience]);
    }

    public function update(ExperienceRequest $request, Experience $experience)
    {
        $experience->update($request->validated());

        return to_route('admin.experience.index')->with('success', 'Saved.');
    }

    public function destroy(Experience $experience)
    {
        $experience->delete();

        return to_route('admin.experience.index')->with('success', 'Deleted.');
    }
}
