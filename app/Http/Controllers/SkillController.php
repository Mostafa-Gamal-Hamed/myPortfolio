<?php

namespace App\Http\Controllers;

use App\Http\Requests\SkillRequest;
use App\Models\Skill;

class SkillController extends Controller
{
    public function index()
    {
        return view('admin.list', ['section' => 'skills', 'items' => Skill::ordered()->get()]);
    }

    public function create()
    {
        return view('admin.form', ['section' => 'skills', 'item' => null]);
    }

    public function store(SkillRequest $request)
    {
        Skill::create($request->validated());

        return to_route('admin.skills.index')->with('success', 'Saved.');
    }

    public function edit(Skill $skill)
    {
        return view('admin.form', ['section' => 'skills', 'item' => $skill]);
    }

    public function update(SkillRequest $request, Skill $skill)
    {
        $skill->update($request->validated());

        return to_route('admin.skills.index')->with('success', 'Saved.');
    }

    public function destroy(Skill $skill)
    {
        $skill->delete();

        return to_route('admin.skills.index')->with('success', 'Deleted.');
    }
}
