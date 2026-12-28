<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateAboutRequest;
use App\Models\About;
use Illuminate\Http\Request;

class AboutController extends Controller
{
    public function edit()
    {
        $about = About::firstOrFail();

        return view('admin.about.edit', compact('about'));
    }

    public function update(UpdateAboutRequest $request)
    {
        $about = About::firstOrFail();

        $about->update($request->validated());

        return redirect()->route('admin.about.edit')
        ->with('success', 'About updated successfully.');
    }
}
