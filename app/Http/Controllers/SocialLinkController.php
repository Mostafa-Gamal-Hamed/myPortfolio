<?php

namespace App\Http\Controllers;

use App\Http\Requests\SocialLinkRequest;
use App\Models\Profile;

class SocialLinkController extends Controller
{
    public function edit()
    {
        return view('admin.social', ['profile' => Profile::owner()]);
    }

    public function update(SocialLinkRequest $request)
    {
        Profile::owner()->update($request->validated());

        return to_route('admin.social.edit')->with('success', 'Social links updated.');
    }
}
