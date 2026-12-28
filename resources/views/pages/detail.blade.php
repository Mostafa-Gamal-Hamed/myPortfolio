@extends('layout')
@section('body')
<main class="wrap page reading" id="main">
    <a class="textlink" href="{{ $item->section === 'blogs' ? route('blogs') : route('home').'#projects' }}">← All {{ $item->section }}</a>
    <article class="page-head">
        <p class="eyebrow">{{ $item->label }}</p>
        <h1>{{ $item->title }}</h1>
        <p class="lead">{{ $item->summary }}</p>
        <p class="copy">{{ $item->body }}</p>
        @include('pages.tags',['entry'=>$item])
        @if($item->url)<a class="btn secondary" href="{{ $item->url }}">Visit source ↗</a>@endif
    </article>
</main>
@endsection