@extends('layout')

@section('body')
<main id="main">
    <section class="page">
        <div class="wrap">
            <p class="crumb"><a href="index.html">Home</a> / Blog</p>
            <div class="page-head">
                <div class="eyebrow">Technical blog</div>
                <h1>Security engineering notes.</h1>
                <p class="lead">Practical articles on secure coding, web application security and DevSecOps.</p>
            </div>
            <div class="filterbar">
                <div class="filters" aria-label="Filter articles"><button class="filter" data-filter="All"
                        aria-pressed="true">All</button><button class="filter" data-filter="AppSec"
                        aria-pressed="false">AppSec</button><button class="filter" data-filter="DevSecOps"
                        aria-pressed="false">DevSecOps</button><button class="filter" data-filter="Secure Coding"
                        aria-pressed="false">Secure Coding</button></div><input class="search" id="blog-search"
                    aria-label="Search articles" placeholder="Search articles…" type="search">
            </div>
            <p id="results-count" class="meta" aria-live="polite">3 articles</p>
            <div class="article-grid">
                <article class="articlecard" data-blog-card data-category="AppSec"><a class="article-art "
                        href="post-authorization.html" tabindex="-1" aria-hidden="true">
                        <div class="article-glyph">403</div>
                    </a>
                    <div class="article-body">
                        <div class="meta"><span>AppSec</span><span>·</span><span>4 min read</span></div>
                        <h3><a href="post-authorization.html">Authentication is not authorization</a></h3>
                        <p>How resource-level access checks and regression tests protect user data, even when every
                            request is authenticated.</p><a class="textlink" href="post-authorization.html">Read
                            article</a>
                    </div>
                </article>
                <article class="articlecard" data-blog-card data-category="DevSecOps"><a class="article-art blue"
                        href="post-security-pipeline.html" tabindex="-1" aria-hidden="true">
                        <div class="article-glyph">CI/CD</div>
                    </a>
                    <div class="article-body">
                        <div class="meta"><span>DevSecOps</span><span>·</span><span>5 min read</span></div>
                        <h3><a href="post-security-pipeline.html">Where SAST, SCA and DAST fit in CI/CD</a></h3>
                        <p>A pragmatic way to combine source analysis, dependency checks and runtime testing without
                            treating scanners as a substitute for engineering judgment.</p><a class="textlink"
                            href="post-security-pipeline.html">Read article</a>
                    </div>
                </article>
                <article class="articlecard" data-blog-card data-category="Secure Coding"><a class="article-art purple"
                        href="post-secure-code-review.html" tabindex="-1" aria-hidden="true">
                        <div class="article-glyph">&lt;/&gt;</div>
                    </a>
                    <div class="article-body">
                        <div class="meta"><span>Secure Coding</span><span>·</span><span>5 min read</span></div>
                        <h3><a href="post-secure-code-review.html">A developer’s checklist for secure code
                                review</a></h3>
                        <p>A focused review process for Laravel applications: trust boundaries, input handling,
                            access control and verification.</p><a class="textlink"
                            href="post-secure-code-review.html">Read article</a>
                    </div>
                </article>
            </div>
            <div class="empty" id="no-results">No articles match your search. Try another topic or search term.
            </div>
        </div>
    </section>
</main>
@endsection
