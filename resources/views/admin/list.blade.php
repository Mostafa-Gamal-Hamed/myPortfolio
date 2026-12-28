@extends('admin.layout')
@section('body')
<div class="bar">
    <h1>{{ ucfirst($section) }}</h1>
    <a class="btn" href="{{ route('admin.create',$section) }}">Add entry</a>
</div>
@forelse($items as $item)
<div class="bar panel">
    <div><small>{{ $item->published ? 'Published' : 'Draft' }} · Order {{ $item->position }}</small><h3>{{ $item->title }}</h3></div>
    <a class="textlink" href="{{ route('admin.edit',[$section,$item->id]) }}">Edit</a>
    @include('admin.delete',['action'=>route('admin.delete',[$section,$item->id])])
</div>
@empty
<p>No entries yet.</p>
@endforelse
@endsection