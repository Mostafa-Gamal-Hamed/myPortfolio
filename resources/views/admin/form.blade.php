@extends('admin.layout')
@section('body')
@php($fields = config('portfolio.'.$section))
<a class="textlink" href="{{ route('admin.list',$section) }}">← {{ ucfirst($section) }}</a>
<h1>{{ $item ? 'Edit' : 'New' }} {{ $fields['singular'] }}</h1>
<form class="panel fields" method="post" action="{{ $item ? route('admin.update',[$section,$item->id]) : route('admin.store',$section) }}">
    @csrf
    @if($item)
        @method('PATCH')
    @endif
    <label>{{ $fields['title'] }}<input required name="title" value="{{ old('title',$item?->title) }}"></label>
    <label>{{ $fields['label'] }}<input name="label" value="{{ old('label',$item?->label) }}"></label>
    <label class="full">{{ $fields['summary'] }}<textarea required name="summary" rows="3">{{ old('summary',$item?->summary) }}</textarea></label>
    <label class="full">{{ $fields['body'] }} (plain text)<textarea name="body" rows="10">{{ old('body',$item?->body) }}</textarea></label>
    <label>{{ $fields['tags'] }} (comma separated)<input name="tags" value="{{ old('tags',$item?->tags) }}"></label>
    <label>{{ $fields['url'] }}<input name="url" type="url" value="{{ old('url',$item?->url) }}"></label>
    <label>Display order<input type="number" min="0" name="position" required value="{{ old('position',$item?->position ?? 0) }}"></label>
    <label><input type="hidden" name="published" value="0"><input type="checkbox" name="published" value="1" @checked(old('published',$item?->published ?? false))> Published</label>
    <button class="btn">Save {{ $fields['singular'] }}</button>
</form>
@endsection