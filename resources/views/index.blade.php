@extends('layout')

@section('body')
    <main id="main">
        <section class="hero">
            <div class="wrap hero-grid">
                <div>
                    <div class="eyebrow">Application Security · Cairo, Egypt</div>
                    <h1>Mustafa Gamal <span>Hamed.</span></h1>
                    <p class="role">Application Security Engineer &amp; Web Developer</p>
                    <p class="lead">I combine a full-stack development background with hands-on application security
                        to help build, test and secure web applications throughout the software development lifecycle.
                    </p>
                    <div class="actions"><a class="btn" href="#projects">Explore my work</a><a class="btn secondary"
                            href="resume.html">View résumé</a></div>
                    <div class="socials"><a href="https://github.com/Mostafa-Gamal-Hamed" target="_blank"
                            rel="noopener noreferrer">GitHub</a><a
                            href="https://www.linkedin.com/in/mustafa-hamed-89b834252/" target="_blank"
                            rel="noopener noreferrer">LinkedIn</a><a href="mailto:mustafagamal35@gmail.com">Email me</a>
                    </div>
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
                        <p>{{ $about->description }}</p>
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
        <section class="section alt" id="projects">
            <div class="wrap">
                <div class="section-header">
                    <div><span class="eyebrow">Portfolio</span>
                        <h2>Selected projects</h2>
                        <p>Practical security assessments, development projects and hands-on learning.</p>
                    </div><a class="btn secondary small" href="https://github.com/Mostafa-Gamal-Hamed" target="_blank"
                        rel="noopener noreferrer">GitHub profile</a>
                </div>
                <div class="projects-grid">
                    <article class="project featured">
                        <div class="project-body"><span class="card-label">Featured security project</span>
                            <h3>HealthifyMe — AppSec &amp; CI/CD</h3>
                            <p>A Laravel security engineering simulation combining code and dependency analysis,
                                authenticated dynamic testing, security gates and pull request verification.</p>
                            <div class="tags"><span class="tag">Laravel</span><span class="tag">GitHub
                                    Actions</span><span class="tag">SonarCloud</span><span class="tag">OWASP
                                    ZAP</span><span class="tag">Docker</span></div>
                            <div class="project-links"><a class="btn small" href="project-healthifyme.html">View case
                                    study</a><a class="textlink" href="https://github.com/Mostafa-Gamal-Hamed/HealthifyMe"
                                    target="_blank" rel="noopener noreferrer">Source on GitHub</a></div>
                        </div>
                        <div class="project-art">
                            <div class="flow branch">
                                <div class="unit wide"><b>GitHub Actions</b><small>Laravel CI workflow</small></div>
                                <div class="unit"><b>SCA</b><small>Composer audit</small></div>
                                <div class="unit"><b>SAST</b><small>SonarCloud</small></div>
                                <div class="unit"><b>DAST</b><small>OWASP ZAP</small></div>
                                <div class="unit wide"><b>Quality gates</b><small>Verification and merge
                                        protection</small></div>
                            </div>
                        </div>
                    </article>
                    <article class="project">
                        <div class="project-art alt-art">
                            <div class="flow">
                                <div class="unit"><b>LAB</b>Kali Linux</div><span class="join">·</span>
                                <div class="unit"><b>TEST</b>Burp / ZAP</div><span class="join">·</span>
                                <div class="unit"><b>FIX</b>Laravel</div>
                            </div>
                        </div>
                        <div class="project-body"><span class="card-label">Personal security lab</span>
                            <h3>Application Security Simulation Lab</h3>
                            <p>Isolated web application testing, secure code review and authorization verification using
                                Kali Linux, Docker and custom Laravel applications.</p>
                            <div class="tags"><span class="tag">Burp Suite</span><span class="tag">Kali
                                    Linux</span><span class="tag">OWASP Top 10</span></div>
                            <div class="project-links"><a class="textlink" href="project-lab.html">View project</a>
                            </div>
                        </div>
                    </article>
                    <article class="project">
                        <div class="project-art">
                            <div class="flow branch">
                                <div class="unit wide"><b>AKM Online</b><small>Laravel platform design</small></div>
                                <div class="unit"><b>Admin</b></div>
                                <div class="unit"><b>Teacher</b></div>
                                <div class="unit"><b>Student</b></div>
                            </div>
                        </div>
                        <div class="project-body"><span class="card-label">Software development · In progress</span>
                            <h3>AKM Online</h3>
                            <p>A language-learning platform design with role-based access for administrators, teachers
                                and students, course scheduling and reservations.</p>
                            <div class="tags"><span class="tag">Laravel</span><span class="tag">SQL</span><span
                                    class="tag">RBAC</span><span class="tag">REST APIs</span></div>
                            <div class="project-links"><a class="textlink" href="project-akm.html">View project</a>
                            </div>
                        </div>
                    </article>
                </div>
            </div>
        </section>
        <section class="section" id="skills">
            <div class="wrap">
                <div class="section-header">
                    <div><span class="eyebrow">Technical skills</span>
                        <h2>Security meets software engineering.</h2>
                    </div>
                </div>
                <div class="skillgrid">
                    <div class="skillcard">
                        <h3>Application Security</h3>
                        <p>Identify weaknesses and validate security boundaries.</p>
                        <div class="tags"><span class="tag gray">OWASP Top 10</span><span class="tag gray">Threat
                                Modeling</span><span class="tag gray">Secure Code Review</span><span class="tag gray">REST
                                API Security</span><span class="tag gray">Access
                                Control</span><span class="tag gray">Business Logic</span></div>
                    </div>
                    <div class="skillcard">
                        <h3>Security Testing</h3>
                        <p>Manual and automated application-level assessments.</p>
                        <div class="tags"><span class="tag gray">Burp Suite</span><span class="tag gray">OWASP
                                ZAP</span><span class="tag gray">Web Penetration Testing</span><span
                                class="tag gray">Vulnerability Assessment</span><span class="tag gray">PHPUnit</span>
                        </div>
                    </div>
                    <div class="skillcard">
                        <h3>DevSecOps</h3>
                        <p>Security checks integrated into development workflows.</p>
                        <div class="tags"><span class="tag gray">SAST</span><span class="tag gray">DAST</span><span
                                class="tag gray">SCA</span><span class="tag gray">SonarQube / SonarCloud</span><span
                                class="tag gray">Snyk</span><span class="tag gray">GitHub Actions</span><span
                                class="tag gray">Docker</span></div>
                    </div>
                    <div class="skillcard">
                        <h3>Software Development</h3>
                        <p>A developer-first approach to application security.</p>
                        <div class="tags"><span class="tag gray">PHP</span><span class="tag gray">Laravel</span><span
                                class="tag gray">JavaScript</span><span class="tag gray">Python</span><span
                                class="tag gray">SQL</span><span class="tag gray">REST APIs</span></div>
                    </div>
                    <div class="skillcard">
                        <h3>Systems & Networking</h3>
                        <p>Supporting knowledge across infrastructure and traffic.</p>
                        <div class="tags"><span class="tag gray">Linux</span><span class="tag gray">Kali
                                Linux</span><span class="tag gray">TCP/IP</span><span class="tag gray">HTTP /
                                HTTPS</span><span class="tag gray">Nmap</span><span class="tag gray">Wireshark</span>
                        </div>
                    </div>
                    <div class="skillcard">
                        <h3>Security Practices</h3>
                        <p>Secure solutions from design to verification.</p>
                        <div class="tags"><span class="tag gray">Secure SDLC</span><span class="tag gray">Risk
                                Assessment</span><span class="tag gray">RBAC</span><span class="tag gray">Input
                                Validation</span><span class="tag gray">Remediation</span></div>
                    </div>
                </div>
            </div>
        </section>
        <section class="section alt" id="experience">
            <div class="wrap">
                <div class="section-header">
                    <div><span class="eyebrow">Career</span>
                        <h2>Professional experience</h2>
                        <p>Web development experience with an expanding application security focus.</p>
                    </div>
                </div>
                <div class="timeline">
                    <article class="experience">
                        <div>
                            <div class="date">Aug 2023 — Oct 2026</div>
                            <div class="location">Cairo, Egypt</div>
                        </div>
                        <div>
                            <h3>PHP &amp; Laravel Web Developer</h3>
                            <p class="company">Astra Tech</p>
                            <ul>
                                <li>Developed and maintained web applications with Laravel and secure coding practices.
                                </li>
                                <li>Implemented authentication, role-based access control, encryption and input
                                    validation.</li>
                                <li>Conducted internal code reviews and worked on application-level security
                                    improvements.</li>
                            </ul>
                        </div>
                    </article>
                    <article class="experience">
                        <div>
                            <div class="date">Sep 2022 — Aug 2023</div>
                            <div class="location">Cairo, Egypt</div>
                        </div>
                        <div>
                            <h3>Freelance Full-Stack Web Developer</h3>
                            <p class="company">Freelance</p>
                            <ul>
                                <li>Built dynamic Laravel and JavaScript websites for local and international clients.
                                </li>
                                <li>Created responsive interfaces using CSS, Bootstrap and Tailwind.</li>
                            </ul>
                        </div>
                    </article>
                    <article class="experience">
                        <div>
                            <div class="date">Oct 2016 — Jun 2020</div>
                            <div class="location">Cairo, Egypt</div>
                        </div>
                        <div>
                            <h3>BSc in Information Systems</h3>
                            <p class="company" style="margin-bottom:0">New Cairo Academy</p>
                        </div>
                    </article>
                </div>
            </div>
        </section>
        <section class="section" id="certifications">
            <div class="wrap">
                <div class="section-header">
                    <div><span class="eyebrow">Professional development</span>
                        <h2>Certifications &amp; training</h2>
                    </div>
                </div>
                <div class="cert-grid">
                    <div class="cert">
                        <div class="cert-logo">IBM</div>
                        <div>
                            <h3>Application Security for Developers and DevOps Professionals</h3>
                            <p>SCA, secure development and AppSec testing</p>
                        </div>
                    </div>
                    <div class="cert">
                        <div class="cert-logo">G</div>
                        <div>
                            <h3>Google Cybersecurity Professional Certificate</h3>
                            <p>Network security, NIST CSF and security operations</p>
                        </div>
                    </div>
                    <div class="cert">
                        <div class="cert-logo">THM</div>
                        <div>
                            <h3>SOC Level 1 · TryHackMe</h3>
                            <p>Log analysis, Wireshark and MITRE ATT&CK</p>
                        </div>
                    </div>
                    <div class="cert">
                        <div class="cert-logo">U</div>
                        <div>
                            <h3>Complete Ethical Hacking Bootcamp</h3>
                            <p>Udemy · web security and vulnerability scanning</p>
                        </div>
                    </div>
                    <div class="cert">
                        <div class="cert-logo">AS</div>
                        <div>
                            <h3>AI Threat Detection Training</h3>
                            <p>Archon Security · OWASP Top 10 for LLMs</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section class="section alt" id="blog">
            <div class="wrap">
                <div class="section-header">
                    <div><span class="eyebrow">Technical blog</span>
                        <h2>Writing about application security.</h2>
                        <p>Practical notes on building more secure web applications.</p>
                    </div><a class="btn secondary small" href="{{ url('blogs') }}">All articles</a>
                </div>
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
                    <article class="articlecard" data-blog-card data-category="Secure Coding"><a
                            class="article-art purple" href="post-secure-code-review.html" tabindex="-1"
                            aria-hidden="true">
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
            </div>
        </section>
        <section class="section" id="contact">
            <div class="wrap">
                <div class="contact-box">
                    <div>
                        <div class="eyebrow">Contact</div>
                        <h2>Let’s talk about secure software.</h2>
                        <p>Open to application security, product security and web security testing opportunities.</p>
                        <div class="actions"><a class="btn" href="mailto:mustafagamal35@gmail.com">Contact
                                me</a><a class="btn secondary" href="assets/Mustafa-Gamal-Hamed-CV.pdf" download>Download
                                CV</a></div>
                    </div>
                    <div class="contact-links"><a class="contact-link" href="mailto:mustafagamal35@gmail.com">
                            <div><small>Email</small><b>mustafagamal35@gmail.com</b></div><span
                                class="contact-type">Email</span>
                        </a><a class="contact-link" href="https://www.linkedin.com/in/mustafa-hamed-89b834252/"
                            target="_blank" rel="noopener noreferrer">
                            <div><small>LinkedIn</small><b>Mustafa Gamal Hamed</b></div><span
                                class="contact-type">Connect</span>
                        </a><a class="contact-link" href="https://github.com/Mostafa-Gamal-Hamed" target="_blank"
                            rel="noopener noreferrer">
                            <div><small>GitHub</small><b>Mostafa-Gamal-Hamed</b></div><span
                                class="contact-type">Explore</span>
                        </a></div>
                </div>
            </div>
        </section>
    </main>
@endsection
