@extends('admin.layout')
@section('body')
<h1>Portfolio</h1>
<div class="tiles">
<a class="panel" href="{{ route('admin.about.edit') }}">About <strong>↗</strong></a>
<a class="panel" href="{{ route('admin.resume.edit') }}">Résumé <strong>↗</strong></a>
<a class="panel" href="{{ route('admin.social.edit') }}">Social links <strong>↗</strong></a>
@foreach($sections as $section)
<a class="panel" href="{{ route('admin.'.$section.'.index') }}">{{ ucfirst($section) }} <strong>{{ $counts[$section] ?? 0 }}</strong></a>
@endforeach
<a class="panel" href="#inbox">Inbox <strong>↓</strong></a>
</div>
<h2>Public profile</h2>
<form class="panel fields" action="{{ route('admin.profile') }}" method="post">
    @csrf
    @method('PATCH')
    @foreach(['name','role','location'] as $key)
    <label>{{ ucfirst($key) }}<input required name="{{ $key }}" value="{{ old($key,$profile->$key) }}"></label>
    @endforeach
    <label class="full">Introduction<textarea name="intro" required rows="4">{{ old('intro',$profile->intro) }}</textarea></label>
    <button class="btn">Save profile</button>
</form>
<h2 id="inbox">Inbox</h2>
@forelse($messages as $message)
<article class="panel">
    <h3>{{ $message->name }}</h3>
    <a class="textlink" href="mailto:{{ $message->email }}">{{ $message->email }}</a> · {{ $message->created_at }}
    <p class="copy">{{ $message->message }}</p>
    @include('admin.delete',['action'=>route('admin.messages.delete',$message->id)])
</article>
@empty
<p>No messages yet.</p>
@endforelse
<div class="bar">
@if($messages->previousPageUrl()) <a href="{{ $messages->previousPageUrl() }}#inbox">Newer messages</a> @endif
@if($messages->hasMorePages()) <a href="{{ $messages->nextPageUrl() }}#inbox">Older messages</a> @endif
</div>
@endsection