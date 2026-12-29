@extends('admin.layout')
@section('body')
<div class="bar">
    <h1>{{ ucfirst($section) }}</h1>
    <a class="btn" href="{{ route('admin.'.$section.'.create') }}">Add {{ config('portfolio.'.$section.'.singular') }}</a>
</div>
@forelse($items as $item)
<div class="bar panel">
    <div><small>{{ $item->published ? 'Published' : 'Draft' }} · Order {{ $item->position }}</small><h3>{{ $item->card()->title }}</h3></div>
    @if($item->published)
        <a href="{{ in_array($section,['blogs','projects']) ? route($section.'.show',$item->id) : route('home').'#'.$section }}" target="_blank" rel="noopener">View ↗</a>
    @endif
    <a class="textlink" href="{{ route('admin.'.$section.'.edit',$item) }}">Edit</a>
    @include('admin.delete',['action'=>route('admin.'.$section.'.destroy',$item)])
</div>
@empty
<p>No entries yet.</p>
@endforelse
@endsection