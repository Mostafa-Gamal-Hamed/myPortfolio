<?php

namespace App\Http\Controllers;

use App\Http\Requests\ResumeRequest;
use App\Models\Profile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ResumeController extends Controller
{
    public function show()
    {
        return view('pages.resume', ['profile' => Profile::owner()]);
    }

    public function cv(Request $request)
    {
        $file = Profile::owner()->cv;
        $path = $file ? Storage::disk('local')->path($file) : public_path('assets/Mustafa-Gamal-Hamed-CV.pdf');
        abort_unless(is_file($path), 404);
        $headers = ['Content-Type' => 'application/pdf', 'X-Content-Type-Options' => 'nosniff', 'Cache-Control' => 'no-cache'];

        return $request->boolean('download')
            ? response()->download($path, 'Resume.pdf', $headers)
            : response()->file($path, $headers);
    }

    public function edit()
    {
        return view('admin.resume', ['uploaded' => (bool) Profile::owner()->cv]);
    }

    public function update(ResumeRequest $request)
    {
        $disk = Storage::disk('local');
        $path = $request->file('cv')->store('resumes', 'local');
        abort_unless($path, 500);

        try {
            $old = DB::transaction(function () use ($path) {
                $profile = Profile::lockForUpdate()->findOrFail(1);
                $old = $profile->cv;
                $profile->cv = $path;
                $profile->saveOrFail();

                return $old;
            });
        } catch (\Throwable $exception) {
            $disk->delete($path);
            throw $exception;
        }

        if ($old && $old !== $path) {
            $disk->delete($old);
        }

        return redirect()->route('admin.resume.edit')->with('success', 'Your new résumé is live.');
    }
}
