@extends('layout')

@section('body')
<main id="main">
    <section class="page">
        <div class="wrap">
            <p class="crumb"><a href="index.html">Home</a> / <a href="blog.html">Blog</a> / DevSecOps</p>
            <div class="page-head">
                <div class="meta"><span>DevSecOps</span><span>·</span><span>5 min read</span></div>
                <h1>Where SAST, SCA and DAST fit in CI/CD</h1>
                <p class="lead">A pragmatic way to combine source analysis, dependency checks and runtime testing
                    without treating scanners as a substitute for engineering judgment.</p>
                <p class="meta">Mustafa Gamal Hamed · Technical notes</p>
            </div>
            <div class="article-layout">
                <article class="article-content">
                    <p>Security automation is most valuable when a finding reaches the right person early enough to
                        be fixed. In a Laravel CI/CD workflow, different tools answer different questions; using
                        only one creates gaps in coverage.</p>
                    <h2 id="layers">Three complementary layers</h2>
                    <p><strong>SAST</strong> examines application source code. It can help identify risky patterns
                        and data flows before the application is running. SonarQube and Snyk Code are examples of
                        tools in this area.</p>
                    <p><strong>SCA</strong> examines third-party dependencies against known advisories. Composer
                        audit is a natural check for PHP projects with a committed lockfile. SCA does not prove that
                        the application’s own authorization logic is correct.</p>
                    <p><strong>DAST</strong> evaluates a running application. A tool such as OWASP ZAP can
                        complement source-level checks by observing responses and exercising an authorized test
                        environment. Authentication, scope, seed data and repeatable environment setup matter.</p>
                    <h2 id="pipeline">Build a practical pipeline</h2>
                    <ol>
                        <li>Install locked dependencies and run dependency auditing.</li>
                        <li>Run application tests and static analysis.</li>
                        <li>Start a disposable, seeded test environment and verify it is ready.</li>
                        <li>Configure scoped dynamic testing with dedicated test credentials.</li>
                        <li>Preserve reports for review; enforce a defined, risk-based merge policy.</li>
                    </ol>
                    <p>For a pull request, a quality gate should reflect the team’s accepted risk. A deliberately
                        introduced test failure can help verify that the gate blocks a merge when expected. The same
                        gate should still permit a clean change to pass.</p>
                    <h2 id="review">Treat findings as evidence, not a verdict</h2>
                    <p>Automated tools can miss risks and can raise false positives. Review the affected code or
                        HTTP evidence, confirm the issue in an authorized environment, evaluate impact, and identify
                        a practical remediation. Some business-logic defects require manual review or targeted
                        tests.</p>
                    <p>Further reading: <a href="https://owasp.org/projects/samm/" target="_blank"
                            rel="noopener noreferrer">OWASP Software Assurance Maturity Model</a>.</p>
                    <div class="backrow"><a class="btn secondary" href="blog.html">All articles</a><a class="btn"
                            href="index.html#contact">Contact me</a></div>
                </article>
                <aside class="aside">
                    <h3>In this article</h3>
                    <ul>
                        <li><a href="#layers">Complementary controls</a></li>
                        <li><a href="#pipeline">Pipeline stages</a></li>
                        <li><a href="#review">Review and triage</a></li>
                    </ul>
                    <p>Read more on the <a class="textlink" href="blog.html">technical blog</a>.</p>
                </aside>
            </div>
        </div>
    </section>
</main>
@endsection
