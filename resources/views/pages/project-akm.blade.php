@extends('layout')

@section('body')
<main id="main">
    <section class="page">
        <div class="wrap">
            <p class="crumb"><a href="index.html">Home</a> / <a href="index.html#projects">Projects</a> / AKM
                Online</p>
            <div class="page-head">
                <div class="eyebrow">Development · Design in progress</div>
                <h1>AKM Online</h1>
                <p class="lead">A Laravel language-learning platform design for administrators, teachers and
                    students.</p>
                <div class="tags"><span class="tag">PHP</span><span class="tag">Laravel</span><span
                        class="tag">MySQL</span><span class="tag">RBAC</span><span
                        class="tag">Validation</span></div>
                <div class="actions" style="margin-top:22px"></div>
            </div>
            <div class="project" style="max-width:850px;margin:0 0 35px">
                <div class="project-art">
                    <div class="flow branch">
                        <div class="unit wide"><b>AKM Online</b><small>Laravel platform design</small></div>
                        <div class="unit"><b>Admin</b></div>
                        <div class="unit"><b>Teacher</b></div>
                        <div class="unit"><b>Student</b></div>
                    </div>
                </div>
            </div>
            <div class="article-layout">
                <div class="article-content">
                    <h2>Product concept</h2>
                    <p>AKM Online is a design for a language teaching platform serving children and teenagers. It
                        models teacher profiles, course sessions and student reservations within a shared user
                        system.</p>
                    <h2>Planned capabilities</h2>
                    <ul>
                        <li>Separate administrator, teacher and student roles.</li>
                        <li>Teacher profiles with language, status and availability.</li>
                        <li>Private and group course reservation types.</li>
                        <li>Administrative management for teachers, courses and reservations.</li>
                    </ul>
                    <h2>Security considerations</h2>
                    <p>The design emphasizes explicit role-based permissions, resource-level checks, server-side
                        request validation and secure password handling. These are design priorities rather than a
                        claim that all planned features are already deployed.</p>
                    <div class="backrow"><a class="btn secondary" href="index.html#projects">All projects</a><a
                            class="btn" href="index.html#contact">Contact me</a></div>
                </div>
                <aside class="aside">
                    <h3>Focus areas</h3>
                    <div class="tags"><span class="tag gray">PHP</span><span class="tag gray">Laravel</span><span
                            class="tag gray">MySQL</span><span class="tag gray">RBAC</span><span
                            class="tag gray">Validation</span></div>
                    <p>See the other <a class="textlink" href="index.html#projects">portfolio projects</a>.</p>
                </aside>
            </div>
        </div>
    </section>
</main>
@endsection
