<div class="portfolio-grid {{ in_array($section,['experience','education']) ? 'career' : '' }}">
@foreach($items as $entry)
    <article class="panel entry" data-blog-card data-category="{{ $entry->label }}">
        @if($entry->label)<div class="meta">{{ $entry->label }}</div>@endif
        <h3>{{ $entry->title }}</h3>
        <p>{{ $entry->summary }}</p>
        @if(!in_array($section,['projects','blogs']) && $entry->body)
            <p class="copy">{{ $entry->body }}</p>
        @endif
        @include('pages.tags')
        @if(in_array($section,['projects','blogs']))
            <a class="textlink" href="{{ route('detail',[$section,$entry->id]) }}">{{ $section === 'blogs' ? 'Read article' : 'View project' }} →</a>
        @elseif($entry->url)
            <a class="textlink" href="{{ $entry->url }}">Learn more ↗</a>
        @endif
    </article>
@endforeach
</div>