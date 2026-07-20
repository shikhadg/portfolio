<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Shikha Singh — Software Engineer | PHP · Laravel · Backend</title>
  <meta name="description" content="Backend Software Engineer with 3+ years building scalable web apps with PHP, Laravel & the LAMP stack." />

  <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Crect width='100' height='100' rx='22' fill='%236366f1'/%3E%3Ctext x='50' y='68' font-size='52' font-family='Arial' font-weight='bold' fill='white' text-anchor='middle'%3ESS%3C/text%3E%3C/svg%3E" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;500;600;700;800&family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="{{ asset('css/portfolio.css') }}" />
</head>
<body>
  <div class="bg-grid" aria-hidden="true"></div>
  <div class="bg-glow glow-1" aria-hidden="true"></div>
  <div class="bg-glow glow-2" aria-hidden="true"></div>
  <div class="scroll-progress" id="scrollProgress" aria-hidden="true"></div>

  <header class="nav" id="nav">
    <div class="container nav-inner">
      <a href="#home" class="brand">
        <span class="brand-mark">SS</span>
        <span class="brand-text">Shikha Singh</span>
      </a>
      <nav class="nav-links" id="navLinks">
        <a href="#about">About</a>
        <a href="#skills">Skills</a>
        <a href="#experience">Experience</a>
        <a href="#projects">Projects</a>
        <a href="#contact">Contact</a>
        <a href="{{ asset('assets/Shikha_Singh_Resume.pdf') }}" class="btn btn-sm btn-primary" download>Resume</a>
      </nav>
      <button class="nav-toggle" id="navToggle" aria-label="Toggle menu" aria-expanded="false">
        <span></span><span></span><span></span>
      </button>
    </div>
  </header>

  <main>
    {{-- ===== HERO ===== --}}
    <section class="hero section" id="home">
      <div class="container hero-inner">
        <div class="hero-copy reveal">
          <p class="eyebrow"><span class="status-dot"></span> Available for opportunities</p>
          <h1 class="hero-title">Hi, I'm <span class="grad-text">Shikha Singh</span></h1>
          <h2 class="hero-sub">Backend Software Engineer <span class="rotator" id="rotator" aria-hidden="true"></span></h2>
          <p class="hero-desc">
            I design, build and scale web applications with <strong>PHP, Laravel &amp; the LAMP stack</strong> —
            crafting secure REST APIs, optimizing MySQL &amp; PostgreSQL, and deploying to AWS.
            3+ years turning complex requirements into fast, reliable backends.
          </p>
          <div class="hero-cta">
            <a href="#projects" class="btn btn-primary">View My Work</a>
            <a href="{{ asset('assets/Shikha_Singh_Resume.pdf') }}" class="btn btn-ghost" download>
              <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 3v12m0 0l-4-4m4 4l4-4M4 21h16"/></svg>
              Download Resume
            </a>
          </div>
          <div class="hero-social">
            <a href="mailto:{{ config('portfolio.owner.email') }}" aria-label="Email" title="Email">
              <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/></svg>
            </a>
            <a href="{{ config('portfolio.owner.linkedin') }}" target="_blank" rel="noopener" aria-label="LinkedIn" title="LinkedIn">
              <svg viewBox="0 0 24 24" width="20" height="20" fill="currentColor"><path d="M4.98 3.5a2.5 2.5 0 11-.02 5 2.5 2.5 0 01.02-5zM3 8.98h4v12H3v-12zM9 8.98h3.8v1.64h.05c.53-1 1.83-2.05 3.76-2.05 4.02 0 4.76 2.64 4.76 6.08v6.33h-4v-5.6c0-1.34-.02-3.06-1.86-3.06-1.87 0-2.15 1.46-2.15 2.96v5.7H9v-12z"/></svg>
            </a>
            <a href="{{ config('portfolio.owner.github') }}" target="_blank" rel="noopener" aria-label="GitHub" title="GitHub">
              <svg viewBox="0 0 24 24" width="20" height="20" fill="currentColor"><path d="M12 2C6.48 2 2 6.58 2 12.26c0 4.5 2.87 8.32 6.84 9.67.5.1.68-.22.68-.49 0-.24-.01-.87-.01-1.71-2.78.62-3.37-1.37-3.37-1.37-.45-1.18-1.11-1.5-1.11-1.5-.91-.64.07-.62.07-.62 1 .07 1.53 1.05 1.53 1.05.89 1.56 2.34 1.11 2.91.85.09-.66.35-1.11.63-1.36-2.22-.26-4.55-1.14-4.55-5.07 0-1.12.39-2.03 1.03-2.75-.1-.26-.45-1.3.1-2.71 0 0 .84-.27 2.75 1.05a9.36 9.36 0 015 0c1.91-1.32 2.75-1.05 2.75-1.05.55 1.41.2 2.45.1 2.71.64.72 1.03 1.63 1.03 2.75 0 3.94-2.34 4.81-4.57 5.06.36.32.68.94.68 1.9 0 1.37-.01 2.47-.01 2.81 0 .27.18.6.69.49A10.02 10.02 0 0022 12.26C22 6.58 17.52 2 12 2z"/></svg>
            </a>
          </div>
        </div>
        <div class="hero-visual reveal">
          <div class="avatar-card">
            <div class="avatar-ring"><div class="avatar">SS</div></div>
            <div class="chip chip-1">PHP</div>
            <div class="chip chip-2">Laravel</div>
            <div class="chip chip-3">MySQL</div>
            <div class="chip chip-4">AWS</div>
            <div class="chip chip-5">REST API</div>
          </div>
          <div class="code-card" aria-hidden="true">
            <div class="code-head">
              <span class="dot red"></span><span class="dot amber"></span><span class="dot green"></span>
              <span class="code-file">developer.php</span>
            </div>
            <pre class="code-body"><span class="c-key">$dev</span> = <span class="c-key">new</span> <span class="c-cls">Engineer</span>([
  <span class="c-str">'name'</span>   => <span class="c-str">'Shikha Singh'</span>,
  <span class="c-str">'role'</span>   => <span class="c-str">'Backend Developer'</span>,
  <span class="c-str">'stack'</span>  => [<span class="c-str">'Laravel'</span>, <span class="c-str">'PHP'</span>, <span class="c-str">'MySQL'</span>],
  <span class="c-str">'exp'</span>    => <span class="c-num">3</span>,
  <span class="c-str">'focus'</span>  => <span class="c-str">'Scalable APIs'</span>,
]);</pre>
          </div>
        </div>
      </div>

      <div class="container">
        <div class="stats reveal">
          <div class="stat"><span class="stat-num" data-count="3" data-suffix="+">0</span><span class="stat-label">Years Experience</span></div>
          <div class="stat"><span class="stat-num" data-count="60" data-suffix="+">0</span><span class="stat-label">REST APIs Built</span></div>
          <div class="stat"><span class="stat-num" data-count="50" data-suffix="+">0</span><span class="stat-label">Prod Issues Solved</span></div>
          <div class="stat"><span class="stat-num" data-count="3000" data-suffix="+">0</span><span class="stat-label">Users Served</span></div>
        </div>
      </div>
    </section>

    {{-- ===== ABOUT ===== --}}
    <section class="section" id="about">
      <div class="container">
        <div class="section-head reveal">
          <span class="section-tag">01 — About</span>
          <h2 class="section-title">Who I am</h2>
        </div>
        <div class="about-grid">
          <div class="about-text reveal">
            <p>I'm a <strong>Backend Software Engineer</strong> with 3 years of experience designing, developing and maintaining scalable web applications. My core is the <strong>LAMP stack</strong> — PHP with Laravel, CakePHP and Phalcon — where I build RESTful APIs, apply clean <strong>OOP &amp; MVC architecture</strong>, and follow SOLID principles.</p>
            <p>I care about <strong>performance</strong>: query optimization, indexing, backend refactoring and production support that keep systems fast under real load. I also work across <strong>AWS deployments, CI/CD pipelines and Agile</strong> delivery to ship reliably.</p>
            <div class="about-tags">
              <span>OOP &amp; MVC</span><span>SOLID</span><span>REST APIs</span>
              <span>Query Optimization</span><span>AWS EC2 / S3</span><span>Agile / Scrum</span>
            </div>
          </div>
          <ul class="about-highlights reveal">
            <li><b>~40%</b> faster data sync across distributed platforms</li>
            <li><b>~30%</b> quicker API responses via backend refactoring</li>
            <li><b>25%</b> fewer customer-reported incidents</li>
            <li><b>100%</b> backward compatibility across 15+ releases</li>
          </ul>
        </div>
      </div>
    </section>

    {{-- ===== SKILLS ===== --}}
    <section class="section" id="skills">
      <div class="container">
        <div class="section-head reveal">
          <span class="section-tag">02 — Skills</span>
          <h2 class="section-title">What I work with</h2>
        </div>
        <div class="skills-grid">
          @php
            $skillGroups = [
              ['</>', 'Backend', ['PHP','Laravel','CakePHP','Phalcon','REST APIs','MVC','OOP','SOLID','Queues & Jobs']],
              ['▤', 'Databases', ['MySQL','PostgreSQL','Query Optimization','Indexing','Schema Design','Normalization']],
              ['◐', 'Frontend', ['HTML5','CSS3','Bootstrap','JavaScript (ES6+)','AJAX','jQuery','Vue.js','React']],
              ['☁', 'Cloud & DevOps', ['AWS EC2','AWS S3','CI/CD Pipelines','Docker']],
              ['✓', 'Testing & Tools', ['PHPUnit','Git','Postman','Debugging']],
              ['⇄', 'Practices', ['Agile / Scrum','Code Reviews','Best Practices','Technical Docs']],
            ];
          @endphp
          @foreach ($skillGroups as [$icon, $title, $items])
            <article class="skill-card reveal">
              <div class="skill-ic">{{ $icon }}</div>
              <h3>{{ $title }}</h3>
              <div class="tags">
                @foreach ($items as $item)<span>{{ $item }}</span>@endforeach
              </div>
            </article>
          @endforeach
        </div>
      </div>
    </section>

    {{-- ===== EXPERIENCE ===== --}}
    <section class="section" id="experience">
      <div class="container">
        <div class="section-head reveal">
          <span class="section-tag">03 — Experience</span>
          <h2 class="section-title">Where I've worked</h2>
        </div>
        <div class="timeline">
          <div class="tl-item reveal">
            <div class="tl-dot"></div>
            <div class="tl-card">
              <div class="tl-top"><h3>Software Developer</h3><span class="tl-date">2024 — Present</span></div>
              <p class="tl-org">Saman Technosys Pvt. Ltd. · Mumbai, India</p>
              <ul>
                <li>Built backend for <b>10+ data-driven dashboards</b> serving <b>3,000+ active users</b> with real-time analytics.</li>
                <li>Designed secure RESTful APIs between distributed platforms — improved data sync speed by <b>~40%</b>.</li>
                <li>Created reusable form-processing modules, cutting admin handling time by <b>~30%</b>.</li>
                <li>Refactored high-load MySQL queries &amp; indexing, achieving up to <b>30% faster</b> responses.</li>
              </ul>
            </div>
          </div>
          <div class="tl-item reveal">
            <div class="tl-dot"></div>
            <div class="tl-card">
              <div class="tl-top"><h3>Software Developer</h3><span class="tl-date">Mar 2023 — Aug 2024</span></div>
              <p class="tl-org">Great Place IT Services · Nagpur, India</p>
              <ul>
                <li>Redesigned database schemas to accelerate data retrieval by <b>25%</b> for daily concurrent users.</li>
                <li>Reinforced backend layers with REST APIs, decreasing service latency by <b>35%</b>.</li>
                <li>Resolved <b>50+ production issues</b>, lowering customer-reported incidents by <b>25%</b>.</li>
                <li>Supported <b>15+ releases</b> with 100% backward compatibility, reducing deployment risk.</li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </section>

    {{-- ===== PROJECTS (from database) ===== --}}
    <section class="section" id="projects">
      <div class="container">
        <div class="section-head reveal">
          <span class="section-tag">04 — Projects</span>
          <h2 class="section-title">Things I've built</h2>
        </div>
        <div class="projects-grid">
          @forelse ($projects as $project)
            <article class="project-card reveal">
              <div class="pc-top">
                <div class="pc-ic">{{ $project->icon }}</div>
                <span class="pc-year">{{ $project->year }}</span>
              </div>
              <h3>{{ $project->title }}</h3>
              <p class="pc-role">{{ $project->category }}</p>
              <p class="pc-desc">{{ $project->description }}</p>
              <div class="tags">
                @foreach (($project->tech ?? []) as $tech)<span>{{ $tech }}</span>@endforeach
              </div>
            </article>
          @empty
            <p>Projects coming soon.</p>
          @endforelse
        </div>
      </div>
    </section>

    {{-- ===== EDUCATION / AWARDS ===== --}}
    <section class="section" id="more">
      <div class="container">
        <div class="two-col">
          <div class="reveal">
            <div class="section-head">
              <span class="section-tag">05 — Education</span>
              <h2 class="section-title">Education</h2>
            </div>
            <div class="edu-card">
              <h3>Master of Science (M.Sc.)</h3>
              <p class="edu-school">St. Francis De Sales College</p>
              <p class="edu-loc">Nagpur, India</p>
            </div>
          </div>
          <div class="reveal">
            <div class="section-head">
              <span class="section-tag">06 — Recognition</span>
              <h2 class="section-title">Awards &amp; Certificates</h2>
            </div>
            <ul class="awards">
              <li><span class="aw-ic">🏆</span><div><b>Employee of the Month</b><span>Feb 2025</span></div></li>
              <li><span class="aw-ic">⭐</span><div><b>Outstanding Project Handling Award</b><span>Oct 2025</span></div></li>
              <li><span class="aw-ic">📜</span><div><b>APLL Certified IT Smart Web Development</b><span>Certification</span></div></li>
              <li><span class="aw-ic">📜</span><div><b>Complete JavaScript Certification</b><span>Certification</span></div></li>
            </ul>
          </div>
        </div>
      </div>
    </section>

    {{-- ===== CONTACT (working form → DB) ===== --}}
    <section class="section contact" id="contact">
      <div class="container">
        <div class="contact-card reveal">
          <span class="section-tag">07 — Contact</span>
          <h2 class="section-title">Let's build something together</h2>
          <p class="contact-lead">Open to backend engineering roles and freelance projects. Send a message — it lands straight in my inbox.</p>

          @if (session('status'))
            <div class="alert">{{ session('status') }}</div>
          @endif

          <form class="contact-form" method="POST" action="{{ route('contact.store') }}">
            @csrf
            <div class="form-row">
              <div class="field">
                <label for="name">Name</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required />
                @error('name')<span class="err">{{ $message }}</span>@enderror
              </div>
              <div class="field">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required />
                @error('email')<span class="err">{{ $message }}</span>@enderror
              </div>
            </div>
            <div class="field">
              <label for="subject">Subject</label>
              <input type="text" id="subject" name="subject" value="{{ old('subject') }}" />
              @error('subject')<span class="err">{{ $message }}</span>@enderror
            </div>
            <div class="field">
              <label for="message">Message</label>
              <textarea id="message" name="message" required>{{ old('message') }}</textarea>
              @error('message')<span class="err">{{ $message }}</span>@enderror
            </div>
            <button type="submit" class="btn btn-primary">Send Message</button>
          </form>

          <div class="contact-links">
            <a href="{{ config('portfolio.owner.linkedin') }}" target="_blank" rel="noopener">LinkedIn ↗</a>
            <a href="{{ config('portfolio.owner.github') }}" target="_blank" rel="noopener">GitHub ↗</a>
            <a href="mailto:{{ config('portfolio.owner.email') }}">Email ↗</a>
            <a href="{{ asset('assets/Shikha_Singh_Resume.pdf') }}" download>Resume ↓</a>
          </div>
        </div>
      </div>
    </section>
  </main>

  <footer class="footer">
    <div class="container footer-inner">
      <span>© <span id="year"></span> Shikha Singh</span>
      <span class="footer-made">Built with Laravel · Blade · MySQL</span>
      <a href="#home" class="to-top" aria-label="Back to top">↑ Top</a>
    </div>
  </footer>

  <script src="{{ asset('js/portfolio.js') }}"></script>
</body>
</html>
