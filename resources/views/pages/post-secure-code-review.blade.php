@extends('layout')

@section('body')
<main id="main">
    <section class="page">
        <div class="wrap">
            <p class="crumb"><a href="index.html">Home</a> / <a href="blog.html">Blog</a> / Secure Coding</p>
            <div class="page-head">
                <div class="meta"><span>Secure Coding</span><span>·</span><span>5 min read</span></div>
                <h1>A developer’s checklist for secure code review</h1>
                <p class="lead">A focused review process for Laravel applications: trust boundaries, input
                    handling, access control and verification.</p>
                <p class="meta">Mustafa Gamal Hamed · Technical notes</p>
            </div>
            <div class="article-layout">
                <article class="article-content">
                    <p>Reviewing code through a security lens starts by understanding what the feature is supposed
                        to do. A scanner warning can help direct attention, but a reviewer also needs context about
                        users, resources, trust boundaries and expected behavior.</p>
                    <h2 id="map">Map the trust boundary</h2>
                    <p>Start with the route or controller. Identify the authenticated identity, data received from
                        clients, database records accessed, sensitive operations performed and data returned. Trace
                        untrusted values to the places where they influence a query, response, filesystem or
                        outbound request.</p>
                    <h2 id="check">Review the security decisions</h2>
                    <ul>
                        <li><strong>Authorization:</strong> Is every sensitive operation tied to an explicit role,
                            relationship or ownership rule? Is that rule enforced on the server?</li>
                        <li><strong>Validation:</strong> Are accepted fields, formats and ranges clearly defined?
                            Validation should be specific to the operation rather than accepting arbitrary input.
                        </li>
                        <li><strong>Database operations:</strong> Use parameterized queries or framework APIs that
                            safely bind data. Review any raw SQL separately.</li>
                        <li><strong>Output:</strong> Use context-appropriate escaping and review any deliberate use
                            of unescaped content.</li>
                        <li><strong>Secrets and sessions:</strong> Keep secrets outside tracked source, avoid
                            logging sensitive values, and review session and cookie settings.</li>
                    </ul>
                    <h2 id="verify">Make the fix verifiable</h2>
                    <p>Write a finding that explains the affected operation, the security boundary, the expected
                        behavior and the risk. Recommend a specific code change and include a regression test where
                        practical. Verify the fix in a test environment and retain enough evidence to support future
                        review.</p>
                    <p>A strong code review is more than a vulnerability list. It is a collaborative engineering
                        activity that helps developers understand the risk and prevent the same mistake from
                        returning.</p>
                    <p>Related reading: <a
                            href="https://cheatsheetseries.owasp.org/cheatsheets/Authorization_Cheat_Sheet.html"
                            target="_blank" rel="noopener noreferrer">OWASP Authorization Cheat Sheet</a> and <a
                            href="https://devguide.owasp.org/en/05-implementation/" target="_blank"
                            rel="noopener noreferrer">OWASP Developer Guide: Implementation</a>.</p>
                    <div class="backrow"><a class="btn secondary" href="blog.html">All articles</a><a class="btn"
                            href="index.html#contact">Contact me</a></div>
                </article>
                <aside class="aside">
                    <h3>In this article</h3>
                    <ul>
                        <li><a href="#map">Trust boundaries</a></li>
                        <li><a href="#check">Review checklist</a></li>
                        <li><a href="#verify">Verification</a></li>
                    </ul>
                    <p>Read more on the <a class="textlink" href="blog.html">technical blog</a>.</p>
                </aside>
            </div>
        </div>
    </section>
</main>
@endsection
