@extends('admin.layout')
@section('body')
<h1>Résumé</h1>
<div class="panel bar">
    <div><h3>Current résumé</h3><small>{{ $uploaded ? 'Uploaded PDF' : 'Original portfolio PDF' }}</small></div>
    <a class="textlink" href="{{ route('resume') }}" target="_blank" rel="noopener">Preview ↗</a>
    <a class="btn secondary small" href="{{ route('cv',['download'=>1]) }}">Download PDF</a>
</div>
<form class="panel fields" method="post" enctype="multipart/form-data" action="{{ route('admin.resume.update') }}">
    @csrf
    @method('PATCH')
    <label class="full">Public résumé · PDF up to 5 MB
        <input type="file" name="cv" accept=".pdf,application/pdf" required>
    </label>
    <button class="btn">{{ $uploaded ? 'Replace résumé' : 'Upload résumé' }}</button>
</form>
@endsection
