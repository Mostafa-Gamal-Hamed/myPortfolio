<header class="header">
    <nav class="nav wrap" aria-label="Main navigation">
        <a class="brand" href="{{ url('/') }}" aria-label="Mustafa Hamed home"><span class="mark">MH</span><span
                class="brand-name">Mustafa
                Hamed<span style="color:var(--green)">.</span></span>
        </a>
        <div class="navlinks" id="navlinks">
            @if (request()->is('/'))
                <a href="{{ url('#about') }}">About</a>
                <a href="{{ url('#skills') }}">Skills</a>
                <a href="{{ url('#projects') }}">Projects</a>
                <a href="{{ url('#experience') }}">Experience</a>
                <a href="{{ url('#blog') }}">Blog</a>
                <a href="{{ url('#contact') }}">Contact</a>
                <a href="{{ url('resume') }}">Résumé</a>
            @else
                <a href="{{ url('/') }}">Home</a>
                <a href="{{ url('blogs') }}">Blog</a>
                <a href="{{ url('/#contact') }}">Contact</a>
                <a href="{{ url('resume') }}">Résumé</a>
            @endif

        </div>
        <a class="btn small" href="assets/Mustafa-Gamal-Hamed-CV.pdf" download>Download CV</a>
        <button class="menu-toggle" aria-controls="navlinks" aria-expanded="false">Menu</button>
    </nav>
</header>
