<?php

namespace App\Http\Controllers;

use App\Http\Requests\CertificationRequest;
use App\Models\Certification;

class CertificationController extends Controller
{
    public function index()
    {
        return view('admin.list', ['section' => 'certifications', 'items' => Certification::ordered()->get()]);
    }

    public function create()
    {
        return view('admin.form', ['section' => 'certifications', 'item' => null]);
    }

    public function store(CertificationRequest $request)
    {
        Certification::create($request->validated());

        return to_route('admin.certifications.index')->with('success', 'Saved.');
    }

    public function edit(Certification $certification)
    {
        return view('admin.form', ['section' => 'certifications', 'item' => $certification]);
    }

    public function update(CertificationRequest $request, Certification $certification)
    {
        $certification->update($request->validated());

        return to_route('admin.certifications.index')->with('success', 'Saved.');
    }

    public function destroy(Certification $certification)
    {
        $certification->delete();

        return to_route('admin.certifications.index')->with('success', 'Deleted.');
    }
}
