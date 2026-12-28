<header class="header">
    <nav class="nav wrap" aria-label="Main navigation">
        <a class="brand" href="{{ url('/') }}" aria-label="{{ $profile->name }} home"><span class="mark">MH</span><span
                class="brand-name">{{ $profile->name }}<span style="color:var(--green)">.</span></span>
        </a>
        <div class="navlinks" id="navlinks">
            @if (request()->routeIs('home'))
                @if($about) <a href="#about">About</a> @endif
                @foreach(['skills','projects','experience','blogs'] as $key)
                    @if($groups->has($key))
                        <a href="#{{ $key === 'blogs' ? 'blog' : $key }}">{{ $key === 'blogs' ? 'Blog' : ucfirst($key) }}</a>
                    @endif
                @endforeach
                <a href="#contact">Contact</a>
                <a href="{{ url('resume') }}">Résumé</a>
            @else
                <a href="{{ url('/') }}">Home</a>
                <a href="{{ url('blogs') }}">Blog</a>
                <a href="{{ url('/#contact') }}">Contact</a>
                <a href="{{ url('resume') }}">Résumé</a>
            @endif

        </div>
        <a class="btn small" href="{{ route('cv',['download'=>1]) }}" download>Download CV</a>
        <button class="menu-toggle" aria-controls="navlinks" aria-expanded="false">Menu</button>
    </nav>
</header>
