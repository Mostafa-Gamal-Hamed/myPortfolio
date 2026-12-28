@extends('layout')

@section('body')
<main id="main">
    <section class="page">
        <div class="wrap">
            <p class="crumb"><a href="index.html">Home</a> / <a href="blog.html">Blog</a> / AppSec</p>
            <div class="page-head">
                <div class="meta"><span>AppSec</span><span>·</span><span>4 min read</span></div>
                <h1>Authentication is not authorization</h1>
                <p class="lead">How resource-level access checks and regression tests protect user data, even when
                    every request is authenticated.</p>
                <p class="meta">Mustafa Gamal Hamed · Technical notes</p>
            </div>
            <div class="article-layout">
                <article class="article-content">
                    <p>Logging in answers one question: who is making this request? It does not answer whether that
                        identity is entitled to perform the requested action. Treating the two decisions as
                        interchangeable is a common source of access-control defects.</p>
                    <h2 id="scenario">Start with a resource, not a role</h2>
                    <p>Consider an authenticated user updating an order. The fact that this user has a valid session
                        is necessary, but the application must also establish whether the order is associated with
                        that user and whether this operation is permitted. A user identifier submitted in the
                        request is not a trustworthy substitute for the authenticated identity.</p>
                    <p>For a Laravel application, a policy provides a useful place to encode that decision. The
                        following is a simplified example of a policy check for an order owned by a user; real
                        applications must model their business rules, including any legitimate exceptions.</p>
                    <pre>public function update(User $user, Order $order): bool
{
    return $user-&gt;id === $order-&gt;user_id;
}</pre>
                    <p>The controller should enforce the policy before performing the update. Request validation and
                        ownership checks serve different purposes: both are necessary.</p>
                    <pre>Gate::authorize('update', $order);
$order-&gt;update($request-&gt;validated());</pre>
                    <h2 id="tests">Test the boundary</h2>
                    <ul>
                        <li>The owner can perform the authorized operation.</li>
                        <li>An authenticated user outside that ownership boundary is denied.</li>
                        <li>An unauthenticated request is denied or redirected appropriately.</li>
                        <li>Requests that attempt to modify fields outside the intended operation cannot do so.</li>
                    </ul>
                    <p>Include tests for both allowed and denied paths. A passing test for a legitimate request
                        proves very little about the quality of the authorization boundary by itself.</p>
                    <h2 id="takeaway">Keep the decision server-side</h2>
                    <p>Use centralized policy enforcement, grant only explicitly needed access, and evaluate the
                        actual resource on each sensitive request. Hiding a button in a frontend is useful for
                        usability, but it does not enforce authorization.</p>
                    <p>Further reading: <a
                            href="https://cheatsheetseries.owasp.org/cheatsheets/Authorization_Cheat_Sheet.html"
                            target="_blank" rel="noopener noreferrer">OWASP Authorization Cheat Sheet</a>.</p>
                    <div class="backrow"><a class="btn secondary" href="blog.html">All articles</a><a class="btn"
                            href="index.html#contact">Contact me</a></div>
                </article>
                <aside class="aside">
                    <h3>In this article</h3>
                    <ul>
                        <li><a href="#scenario">Resource-level decisions</a></li>
                        <li><a href="#tests">Regression tests</a></li>
                        <li><a href="#takeaway">Server-side enforcement</a></li>
                    </ul>
                    <p>Read more on the <a class="textlink" href="blog.html">technical blog</a>.</p>
                </aside>
            </div>
        </div>
    </section>
</main>
@endsection
