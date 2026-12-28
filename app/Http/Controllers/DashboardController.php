<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class DashboardController extends Controller
{
    private const SECTIONS = ['skills','projects','experience','education','certifications','blogs'];

    private function entries(string $section)
    {
        abort_unless(in_array($section, self::SECTIONS, true), 404);

        return DB::table('entries')->where('section', $section);
    }

    public function index(?string $section = null)
    {
        if ($section) {
            $items = $this->entries($section)->orderBy('position')->orderByDesc('id')->get();
            return view('admin.list', compact('section', 'items'));
        }

        return view('admin.dashboard', [
            'profile' => DB::table('profiles')->find(1),
            'sections' => self::SECTIONS,
            'counts' => DB::table('entries')->selectRaw('section, count(*) as total')->groupBy('section')->pluck('total','section'),
            'messages' => DB::table('messages')->orderByDesc('id')->simplePaginate(10),
        ]);
    }

    public function form(string $section, ?int $id = null)
    {
        $query = $this->entries($section);
        $item = $id === null ? null : $query->find($id);
        abort_if($id !== null && !$item, 404);

        return view('admin.form', compact('item','section'));
    }

    public function save(Request $request, string $section, ?int $id = null)
    {
        $query = $this->entries($section);
        abort_if($id !== null && !(clone $query)->where('id', $id)->exists(), 404);
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'summary' => 'required|string|max:1500',
            'label' => 'nullable|string|max:150',
            'tags' => 'nullable|string|max:500',
            'url' => 'nullable|url:https,http|max:2048',
            'position' => 'required|integer|min:0|max:99999',
            'body' => 'nullable|string|max:15000',
            'published' => 'sometimes|boolean',
        ]);
        $data['published'] = $request->boolean('published');
        $data['updated_at'] = now();
        if ($id === null) {
            $query->insert($data + ['section' => $section, 'created_at' => now()]);
        } else {
            $query->where('id', $id)->update($data);
        }

        return redirect()->route('admin.list', $section)->with('success', 'Saved.');
    }

    public function destroy(string $section, int $id)
    {
        abort_unless($this->entries($section)->where('id', $id)->delete(), 404);

        return redirect()->route('admin.list', $section)->with('success', 'Deleted.');
    }

    public function removeMessage(int $id)
    {
        abort_unless(DB::table('messages')->delete($id), 404);

        return redirect(route('admin.dashboard').'#inbox')->with('success', 'Message deleted.');
    }

    public function profile(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'role' => 'required|string|max:160',
            'location' => 'required|string|max:100',
            'email' => 'required|email|max:254',
            'github' => 'required|url:https|max:500',
            'linkedin' => 'required|url:https|max:500',
            'intro' => 'required|string|max:1000',
            'cv' => 'nullable|file|mimes:pdf|extensions:pdf|max:5120',
        ]);
        $profile = DB::table('profiles')->where('id', 1);
        $old = $profile->value('cv');
        unset($data['cv']);
        if ($request->hasFile('cv')) {
            $data['cv'] = $request->file('cv')->store('resumes', 'local');
            abort_unless($data['cv'], 500);
        }
        $profile->update($data);
        if ($old && isset($data['cv'])) {
            Storage::disk('local')->delete($old);
        }

        return back()->with('success', 'Profile updated.');
    }
}
