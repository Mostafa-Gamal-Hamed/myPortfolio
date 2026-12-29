<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileRequest;
use App\Models\Profile;

class ProfileController extends Controller
{
    public function update(ProfileRequest $request)
    {
        Profile::owner()->update($request->validated());

        return back()->with('success', 'Profile updated.');
    }
}
