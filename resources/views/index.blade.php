@extends('layout')

@section('body')
    <main id="main">
        <section class="hero">
            <div class="wrap hero-grid">
                <div>
                    <div class="eyebrow">Application Security · {{ $profile->location }}</div>
                    <h1>{{ $profile->name }}<span>.</span></h1>
                    <p class="role">{{ $profile->role }}</p>
                    <p class="lead">{{ $profile->intro }}</p>
                    <div class="actions"><a class="btn" href="#projects">Explore my work</a><a class="btn secondary"
                            href="{{ route('resume') }}">View résumé</a></div>
                    <div class="socials">@include('inc.social')</div>
                </div>
                <aside class="visual" aria-label="Illustration of server-side authorization and continuous security">
                    <div class="visual-top">
                        <div class="lights"><i></i><i></i><i></i></div><span>Security engineering</span><span>PHP</span>
                    </div>
                    <div class="visual-body">
                        <div class="code-heading"><span class="symbol">&lt;/&gt;</span> Server-side authorization</div>
                        <pre class="codebox"><span class="comment">// Example: enforce the resource policy</span>
<span class="kw">Gate</span>::<span class="fn">authorize</span>(<span class="str">'update'</span>, $order);

$order-&gt;<span class="fn">update</span>(
  $request-&gt;<span class="fn">validated</span>()
);</pre>
                        <div class="visual-sub">Continuous security checks</div>
                        <div class="pipeline">
                            <div class="stage"><b>SAST</b><small>Source code</small></div>
                            <div class="stage"><b>SCA</b><small>Dependencies</small></div>
                            <div class="stage"><b>DAST</b><small>Runtime</small></div>
                        </div>
                    </div>
                    <div class="hero-side-note"><span class="shield">✳</span> Security integrated into software
                        development.</div>
                </aside>
            </div>
        </section>
        <div class="strip">
            <div class="wrap strip-inner">
                <div class="strip-item"><b>4+ years</b><span>Web development, including freelance work</span></div>
                <div class="strip-item"><b>PHP · Laravel · Python</b><span>Development and security testing</span></div>
                <div class="strip-item"><b>AppSec &amp; DevSecOps</b><span>Secure development and continuous
                        testing</span></div>
            </div>
        </div>
        @if($about)
<section class="section" id="about">
            <div class="wrap">
                <div class="section-header">
                    <div><span class="eyebrow">About me</span>
                        <h2>{{ $about->title }}</h2>
                    </div>
                </div>
                <div class="about-grid">
                    <div class="prose">
                        <p class="about-lead">{{ $about->intro }}</p>
                        <p class="copy">{{ $about->description }}</p>
                    </div>
                    <div class="focus-list">
                        <div class="focus-item">
                            <div class="focus-icon">&lt;/&gt;</div>
                            <div><b>Secure code review</b>
                                <p>Trace security decisions in code and propose actionable fixes.</p>
                            </div>
                        </div>
                        <div class="focus-item">
                            <div class="focus-icon">API</div>
                            <div><b>Web & API security</b>
                                <p>Verify authentication, access control and business logic.</p>
                            </div>
                        </div>
                        <div class="focus-item">
                            <div class="focus-icon">CI</div>
                            <div><b>Security automation</b>
                                <p>Integrate SAST, SCA and DAST into repeatable development workflows.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        @endif
@foreach(['projects'=>'Selected projects','skills'=>'Technical skills','experience'=>'Professional experience','certifications'=>'Certifications & training','education'=>'Education','blogs'=>'Technical blog'] as $section=>$heading)
    @php($items = $groups->get($section, collect()))
    @if($items->isNotEmpty())
    <section class="section {{ $loop->odd ? 'alt' : '' }}" id="{{ $section === 'blogs' ? 'blog' : $section }}">
        <div class="wrap">
            <div class="section-header">
                <h2>{{ $heading }}</h2>
                @if($section === 'blogs')
                    <a class="btn secondary small" href="{{ route('blogs') }}">All articles →</a>
                @endif
            </div>
            @include('pages.cards',['items'=>$section === 'blogs' ? $items->take(3) : $items])
        </div>
    </section>
    @endif
@endforeach
<section class="section" id="contact">
    <div class="wrap contact-grid">
        <div>
            <div class="eyebrow">Contact</div>
            <h2>Let’s talk about secure software.</h2>
            <div class="socials">@include('inc.social')</div>
        </div>
        <form class="panel" method="post" action="{{ route('contact') }}#contact">
            @csrf
            @if(session('sent')) <p class="notice" role="status">{{ session('sent') }}</p> @endif
            @if($errors->any()) <p role="alert">{{ $errors->first() }}</p> @endif
            <label>Name<input required name="name" maxlength="100" autocomplete="name" value="{{ old('name') }}"></label>
            <label>Email<input required type="email" name="email" autocomplete="email" value="{{ old('email') }}"></label>
            <label>Message<textarea required name="message" rows="5" maxlength="3000">{{ old('message') }}</textarea></label>
            <button class="btn">Send message</button>
        </form>
    </div>
</section>
</main>
@endsection
