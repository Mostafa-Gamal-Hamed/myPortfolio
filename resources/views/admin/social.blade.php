@extends('admin.layout')
@section('body')
<h1>Social links</h1>
<form class="panel fields" method="post" action="{{ route('admin.social.update') }}">
    @csrf
    @method('PATCH')
    @foreach(['github'=>'GitHub','linkedin'=>'LinkedIn','email'=>'Public email'] as $field=>$label)
        <label class="full">{{ $label }}
            <input required type="{{ $field === 'email' ? 'email' : 'url' }}" name="{{ $field }}"
                   value="{{ old($field, $profile->$field) }}">
            @error($field)<span class="text-danger">{{ $message }}</span>@enderror
        </label>
    @endforeach
    <button class="btn">Save links</button>
</form>
@endsection
