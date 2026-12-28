@extends('layout')

@section('body')
<main id="main">
    <section class="page">
        <div class="wrap">
            <p class="crumb"><a href="index.html">Home</a> / Résumé</p>
            <div class="page-head">
                <div class="eyebrow">Résumé</div>
                <h1>Mustafa Gamal Hamed</h1>
                <p class="lead">Application Security Engineer | Secure Code Review | Web Penetration Testing</p>
                <div class="actions"><a class="btn" href="assets/Mustafa-Gamal-Hamed-CV.pdf" download>Download
                        PDF</a><a class="btn secondary" href="assets/Mustafa-Gamal-Hamed-CV.pdf" target="_blank"
                        rel="noopener noreferrer">Open PDF in new tab</a></div>
            </div>
            <div class="resume-pages" aria-label="Résumé preview"><img src="assets/cv-page-1.png" width="1075"
                    height="1520"
                    alt="Résumé, page 1: Profile, professional experience, skills and application security lab projects."><img
                    src="assets/cv-page-2.png" width="1075" height="1520" loading="lazy"
                    alt="Résumé, page 2: Application security lab projects, certifications, education, and languages.">
            </div>
            <div class="resume-fallback">
                <p class="meta">PDF résumé · 2 pages</p><a class="textlink" href="index.html#experience">View
                    experience on the portfolio</a>
            </div>
        </div>
    </section>
</main>
@endsection
