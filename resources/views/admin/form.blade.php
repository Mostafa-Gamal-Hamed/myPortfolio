@extends('admin.layout')
@section('body')
@php($fields = config('portfolio.'.$section))
<a class="textlink" href="{{ route('admin.'.$section.'.index') }}">← {{ ucfirst($section) }}</a>
<h1>{{ $item ? 'Edit' : 'New' }} {{ $fields['singular'] }}</h1>
<form class="panel fields" method="post" action="{{ $item ? route('admin.'.$section.'.update',$item) : route('admin.'.$section.'.store') }}">
    @csrf
    @if($item)
        @method('PATCH')
    @endif
    @foreach(['title','label','summary','body','tags','url'] as $key)
        @php($field = $fields['columns'][$loop->index])
        <label class="{{ in_array($key,['body','summary']) ? 'full' : '' }}">
            {{ $fields[$key] }}{{ $key === 'tags' ? ' (comma separated)' : '' }}
            @if(in_array($key,['body','summary']))
                <textarea name="{{ $field }}" rows="{{ $key === 'body' ? 10 : 3 }}" @required($key === 'summary')>{{ old($field,$item?->$field) }}</textarea>
            @else
                <input name="{{ $field }}" type="{{ $key === 'url' ? 'url' : 'text' }}"
                       value="{{ old($field,$item?->$field) }}" @required($key === 'title')>
            @endif
            @error($field)<span class="text-danger">{{ $message }}</span>@enderror
        </label>
    @endforeach
    <label>Display order<input type="number" min="0" name="position" required value="{{ old('position',$item?->position ?? 0) }}"></label>
    <label><input type="hidden" name="published" value="0"><input type="checkbox" name="published" value="1" @checked(old('published',$item?->published ?? false))> Published</label>
    <button class="btn">Save {{ $fields['singular'] }}</button>
</form>
@endsection