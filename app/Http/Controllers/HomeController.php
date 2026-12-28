<?php

namespace App\Http\Controllers;

use App\Models\About;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class HomeController extends Controller
{
    private function page(string $view, array $data = [])
    {
        return view($view, $data + ['profile' => DB::table('profiles')->find(1)]);
    }

    private function visible()
    {
        return DB::table('entries')->where('published', true)->orderBy('position')->orderByDesc('id');
    }

    public function index()
    {
        return $this->page('index', [
            'about' => About::first(),
            'groups' => $this->visible()->get()->groupBy('section'),
        ]);
    }

    public function blogs()
    {
        return $this->page('pages.blog', ['items' => $this->visible()->where('section', 'blogs')->get()]);
    }

    public function show(string $section, int $id)
    {
        $item = $this->visible()->where('section', $section)->find($id);
        abort_unless($item, 404);

        return $this->page('pages.detail', compact('item'));
    }

    public function resume()
    {
        return $this->page('pages.resume');
    }

    public function cv(Request $request)
    {
        $file = DB::table('profiles')->value('cv');
        $path = $file ? Storage::disk('local')->path($file) : public_path('assets/Mustafa-Gamal-Hamed-CV.pdf');
        abort_unless(is_file($path), 404);
        $headers = ['Content-Type' => 'application/pdf', 'X-Content-Type-Options' => 'nosniff', 'Cache-Control' => 'no-cache'];

        return $request->boolean('download')
            ? response()->download($path, 'Resume.pdf', $headers)
            : response()->file($path, $headers);
    }

    public function contact(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:254',
            'message' => 'required|string|max:3000',
        ]);
        DB::table('messages')->insert($data + ['created_at' => now(), 'updated_at' => now()]);

        return redirect(route('home').'#contact')->with('sent', 'Thanks! Your message has been received.');
    }
}
