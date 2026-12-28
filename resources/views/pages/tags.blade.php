@if($entry->tags)
<div class="tags">
    @foreach(array_filter(array_map('trim',explode(',',$entry->tags))) as $tag)
        <span class="tag gray">{{ $tag }}</span>
    @endforeach
</div>
@endif