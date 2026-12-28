@extends('layout')
@section('body')
<main class="wrap page" id="main">
    <div class="page-head">
        <div class="eyebrow">Technical blog</div>
        <h1>Security engineering notes.</h1>
    </div>
    <div class="filterbar">
        <div class="filters">
            <button class="filter" data-filter="All" aria-pressed="true">All</button>
            @foreach($items->pluck('label')->filter()->unique() as $label)
                <button class="filter" data-filter="{{ $label }}" aria-pressed="false">{{ $label }}</button>
            @endforeach
        </div>
        <input class="search" type="search" aria-label="Search articles" placeholder="Search articles" id="blog-search">
    </div>
    <p id="results-count" aria-live="polite"></p>
    @include('pages.cards',['section'=>'blogs'])
    <p id="no-results" style="display:{{ $items->isEmpty() ? 'block' : 'none' }}">No articles found.</p>
</main>
@endsection