<?php

namespace App\Http\Controllers;

use App\Http\Requests\EducationRequest;
use App\Models\Education;

class EducationController extends Controller
{
    public function index()
    {
        return view('admin.list', ['section' => 'education', 'items' => Education::ordered()->get()]);
    }

    public function create()
    {
        return view('admin.form', ['section' => 'education', 'item' => null]);
    }

    public function store(EducationRequest $request)
    {
        Education::create($request->validated());

        return to_route('admin.education.index')->with('success', 'Saved.');
    }

    public function edit(Education $education)
    {
        return view('admin.form', ['section' => 'education', 'item' => $education]);
    }

    public function update(EducationRequest $request, Education $education)
    {
        $education->update($request->validated());

        return to_route('admin.education.index')->with('success', 'Saved.');
    }

    public function destroy(Education $education)
    {
        $education->delete();

        return to_route('admin.education.index')->with('success', 'Deleted.');
    }
}
