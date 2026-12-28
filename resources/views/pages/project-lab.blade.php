@extends('layout')

@section('body')
<main id="main">
    <section class="page">
        <div class="wrap">
            <p class="crumb"><a href="index.html">Home</a> / <a href="index.html#projects">Projects</a> /
                Application Security Simulation Lab</p>
            <div class="page-head">
                <div class="eyebrow">Personal security lab</div>
                <h1>Application Security Simulation Lab</h1>
                <p class="lead">A controlled learning environment for web application testing, secure code review
                    and vulnerability remediation practice.</p>
                <div class="tags"><span class="tag">Kali Linux</span><span class="tag">Docker</span><span
                        class="tag">Burp Suite</span><span class="tag">Laravel</span><span class="tag">REST
                        API security</span><span class="tag">OWASP Top 10</span></div>
                <div class="actions" style="margin-top:22px"></div>
            </div>
            <div class="project" style="max-width:850px;margin:0 0 35px">
                <div class="project-art alt-art">
                    <div class="flow">
                        <div class="unit"><b>LAB</b>Kali Linux</div><span class="join">·</span>
                        <div class="unit"><b>TEST</b>Burp / ZAP</div><span class="join">·</span>
                        <div class="unit"><b>FIX</b>Laravel</div>
                    </div>
                </div>
            </div>
            <div class="article-layout">
                <div class="article-content">
                    <h2>Objective</h2>
                    <p>Practice identifying and validating web application security risks in isolated, authorized
                        systems while building stronger secure development skills.</p>
                    <h2>Approach</h2>
                    <ul>
                        <li>Set up a virtual lab environment using Kali Linux and Docker.</li>
                        <li>Tested custom Laravel applications and REST APIs with manual and automated tools.</li>
                        <li>Reviewed OWASP risk categories including injection, cross-site scripting, CSRF and
                            access control.</li>
                        <li>Examined authentication, authorization, session management, input validation and
                            database interactions.</li>
                        <li>Practiced reporting findings with evidence and suggesting practical remediation.</li>
                    </ul>
                    <h2>Skills developed</h2>
                    <p>Manual testing, secure code review, resource ownership verification, security regression
                        testing and defensive analysis. All testing is scoped to authorized lab assets.</p>
                    <div class="backrow"><a class="btn secondary" href="index.html#projects">All projects</a><a
                            class="btn" href="index.html#contact">Contact me</a></div>
                </div>
                <aside class="aside">
                    <h3>Focus areas</h3>
                    <div class="tags"><span class="tag gray">Kali Linux</span><span
                            class="tag gray">Docker</span><span class="tag gray">Burp Suite</span><span
                            class="tag gray">Laravel</span><span class="tag gray">REST API security</span><span
                            class="tag gray">OWASP Top 10</span></div>
                    <p>See the other <a class="textlink" href="index.html#projects">portfolio projects</a>.</p>
                </aside>
            </div>
        </div>
    </section>
</main>
@endsection
