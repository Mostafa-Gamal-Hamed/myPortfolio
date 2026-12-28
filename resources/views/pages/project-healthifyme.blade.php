@extends('layout')

@section('body')
<main id="main">
    <section class="page">
        <div class="wrap">
            <p class="crumb"><a href="index.html">Home</a> / <a href="index.html#projects">Projects</a> /
                HealthifyMe — Application Security &amp;amp; CI/CD</p>
            <div class="page-head">
                <div class="eyebrow">Security engineering simulation</div>
                <h1>HealthifyMe — Application Security &amp; CI/CD</h1>
                <p class="lead">A hands-on Laravel project focused on integrating repeatable security validation
                    into a software delivery workflow.</p>
                <div class="tags"><span class="tag">Laravel</span><span class="tag">GitHub
                        Actions</span><span class="tag">Composer audit</span><span
                        class="tag">SonarCloud</span><span class="tag">OWASP ZAP</span><span
                        class="tag">Docker</span></div>
                <div class="actions" style="margin-top:22px"><a class="btn"
                        href="https://github.com/Mostafa-Gamal-Hamed/HealthifyMe" target="_blank"
                        rel="noopener noreferrer">GitHub repository</a><a class="btn secondary"
                        href="https://github.com/Mostafa-Gamal-Hamed/HealthifyMe/pull/2" target="_blank"
                        rel="noopener noreferrer">Security pull request</a></div>
            </div>
            <div class="project" style="max-width:850px;margin:0 0 35px">
                <div class="project-art">
                    <div class="flow branch">
                        <div class="unit wide"><b>GitHub Actions</b><small>Laravel CI workflow</small></div>
                        <div class="unit"><b>SCA</b><small>Composer audit</small></div>
                        <div class="unit"><b>SAST</b><small>SonarCloud</small></div>
                        <div class="unit"><b>DAST</b><small>OWASP ZAP</small></div>
                        <div class="unit wide"><b>Quality gates</b><small>Verification and merge protection</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="article-layout">
                <div class="article-content">
                    <h2>Objective</h2>
                    <p>Build a controlled application security workflow around a Laravel application: combine secure
                        code review, automated security scans and merge checks so that security testing is
                        repeatable rather than an isolated activity.</p>
                    <h2>Work completed in the simulation</h2>
                    <ul>
                        <li>Configured GitHub Actions to install dependencies, audit the Composer lockfile and run
                            Laravel CI checks.</li>
                        <li>Integrated SonarCloud static analysis and tested quality-gate behavior with positive and
                            negative scenarios.</li>
                        <li>Explored authenticated OWASP ZAP testing with a dedicated seeded account, scoped target
                            and verification of the authenticated session.</li>
                        <li>Generated dynamic testing reports and configured an automation exit-status policy for
                            medium-or-higher alerts.</li>
                        <li>Practiced configuring branch protection so failing security checks can prevent merging.
                        </li>
                    </ul>
                    <h2>Testing and remediation</h2>
                    <p>The simulation emphasizes validating alerts before enforcement, assessing the affected
                        application context, and documenting practical fixes. Runtime findings are not automatically
                        treated as confirmed vulnerabilities. The work is a personal training project, not a
                        production security guarantee.</p>
                    <h2>What it demonstrates</h2>
                    <p>Knowledge of secure development, dependency risk, static and dynamic testing, test
                        environment setup, security gate verification and vulnerability triage.</p>
                    <div class="backrow"><a class="btn secondary" href="index.html#projects">All projects</a><a
                            class="btn" href="index.html#contact">Contact me</a></div>
                </div>
                <aside class="aside">
                    <h3>Focus areas</h3>
                    <div class="tags"><span class="tag gray">Laravel</span><span class="tag gray">GitHub
                            Actions</span><span class="tag gray">Composer audit</span><span
                            class="tag gray">SonarCloud</span><span class="tag gray">OWASP ZAP</span><span
                            class="tag gray">Docker</span></div>
                    <p>See the other <a class="textlink" href="index.html#projects">portfolio projects</a>.</p>
                </aside>
            </div>
        </div>
    </section>
</main>
@endsection
