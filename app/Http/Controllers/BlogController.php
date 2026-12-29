<?php

namespace App\Http\Controllers;

use App\Http\Requests\BlogRequest;
use App\Models\Blog;
use App\Models\Profile;

class BlogController extends Controller
{
    public function index()
    {
        return view('admin.list', ['section' => 'blogs', 'items' => Blog::ordered()->get()]);
    }

    public function create()
    {
        return view('admin.form', ['section' => 'blogs', 'item' => null]);
    }

    public function store(BlogRequest $request)
    {
        Blog::create($request->validated());

        return to_route('admin.blogs.index')->with('success', 'Saved.');
    }

    public function edit(Blog $blog)
    {
        return view('admin.form', ['section' => 'blogs', 'item' => $blog]);
    }

    public function update(BlogRequest $request, Blog $blog)
    {
        $blog->update($request->validated());

        return to_route('admin.blogs.index')->with('success', 'Saved.');
    }

    public function destroy(Blog $blog)
    {
        $blog->delete();

        return to_route('admin.blogs.index')->with('success', 'Deleted.');
    }

    public function archive()
    {
        return view('pages.blog', [
            'profile' => Profile::owner(),
            'items' => Blog::visible()->get()->map->card(),
        ]);
    }

    public function show(Blog $blog)
    {
        abort_unless($blog->published, 404);

        return view('pages.detail', ['profile' => Profile::owner(), 'item' => $blog->card()]);
    }
}
