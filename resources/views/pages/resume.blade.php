@extends('layout')
@section('body')
<main id="main" class="page wrap">
    <div class="page-head">
        <div class="eyebrow">Résumé</div>
        <h1>{{ $profile->name }}</h1>
        <p class="lead">{{ $profile->role }}</p>
        <div class="actions">
            <a class="btn" href="{{ route('cv',['download'=>1]) }}">Download PDF</a>
            <a class="btn secondary" target="_blank" rel="noopener" href="{{ route('cv') }}">Open PDF ↗</a>
        </div>
    </div>
    <iframe class="pdf-frame" title="Résumé preview" src="{{ route('cv') }}"></iframe>
</main>
@endsection