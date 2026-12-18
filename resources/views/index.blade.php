@extends('templates.base::layouts.master')

@section('head')
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@400;600;700&display=swap">
<style>
    .ol-page, .ol-page * { box-sizing: border-box; }
    .ol-page { font-family: "Baloo 2", sans-serif; background: #fff; color: #241c3a; }
    .ol-page h1, .ol-page h2, .ol-page h3, .ol-page p, .ol-page a { color: #241c3a; }
    .ol-page a { text-decoration: none; }
    .ol-wrap { max-width: 1120px; margin: 0 auto; padding: 0 24px; }
    .ol-header { background: #7a6ada; display: flex; align-items: center; justify-content: space-between; gap: 16px; min-height: 68px; padding: 10px 28px; flex-wrap: nowrap; position: relative; }
    .ol-nav { display: flex; gap: 28px; flex-wrap: nowrap; list-style: none; margin: 0; padding: 0; }
    .ol-page .ol-header a { color: #fff; font-weight: 600; white-space: nowrap; }
    .ol-page a.ol-mark { color: #fff; font-size: 30px; font-weight: 700; letter-spacing: 0.04em; }
    .ol-menu-input { position: absolute; width: 1px; height: 1px; opacity: 0; }
    .ol-toggle { display: none; width: 42px; height: 42px; align-items: center; justify-content: center; flex-direction: column; gap: 5px; cursor: pointer; }
    .ol-toggle span { display: block; width: 22px; height: 2px; background: #fff; }
    .ol-page a.ol-shop { color: #fff; background: #7a6ada; border: 2px solid #fff; border-radius: 54px; padding: 8px 28px; min-height: 42px; display: inline-flex; align-items: center; }
    .ol-hero { background: #7a6ada; padding: 28px 20px 18px; }
    .ol-hero-card { position: relative; max-width: 1080px; margin: 0 auto; min-height: 560px; border-radius: 30px; overflow: hidden; background: #1b1633 center/cover no-repeat; display: flex; align-items: center; }
    .ol-hero-card:after { content: ""; position: absolute; inset: 0; background: rgba(0,0,0,.49); }
    .ol-hero-copy { position: relative; z-index: 1; max-width: 640px; padding: 64px 48px; }
    .ol-page .ol-hero h1, .ol-page .ol-hero p { color: #fff; }
    .ol-page .ol-hero h1 { font-size: 50px; line-height: 1.1; margin: 0 0 16px; }
    .ol-page .ol-hero p { font-size: 20px; margin: 0 0 22px; }
    .ol-page a.ol-demo { color: #000; background: #7a6ada; border: 2px solid #fff; border-radius: 54px; display: inline-block; padding: 10px 26px; font-weight: 400; font-size: 20px; }
    .ol-dots { display: flex; justify-content: center; gap: 8px; padding: 16px 0 4px; }
    .ol-dots span { width: 10px; height: 10px; border-radius: 50%; background: rgba(255,255,255,.45); display: block; }
    .ol-dots span.ol-dot-on { background: #fff; }
    .ol-services, .ol-why, .ol-courses, .ol-team, .ol-events, .ol-contact { padding: 72px 0; }
    .ol-grid3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 18px; }
    .ol-svc, .ol-card, .ol-event, .ol-person { background: #fff; border: 1px solid #eee8ff; border-radius: 20px; padding: 22px; }
    .ol-svc img { width: 64px; height: 64px; object-fit: contain; }
    .ol-page h2.ol-svc-h { margin: 10px 0 8px; color: #000; font-size: 22px; font-weight: 600; }
    .ol-page .ol-card h3, .ol-page .ol-event h3, .ol-page .ol-person h3 { margin: 10px 0 8px; color: #241c3a; }
    .ol-why { background: #f7f4ff; }
    .ol-page a.ol-q { display: flex; align-items: center; width: min(445px, 100%); min-height: 60px; margin: 0 0 12px; padding: 12px 22px; border-radius: 40px; background: #fff; color: #7a6ad8; font-size: 16px; font-weight: 600; }
    .ol-stats { background: #7a6ada; padding: 36px 0; }
    .ol-stats-row { display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px; text-align: center; }
    .ol-page .ol-stats h2, .ol-page .ol-stats p { color: #fff; margin: 0; }
    .ol-page .ol-stats h2 { font-size: 42px; }
    .ol-courses { background: #fff; }
    .ol-head { display: flex; justify-content: space-between; align-items: end; gap: 12px; margin-bottom: 22px; }
    .ol-page .ol-kicker { color: #7a6ada; font-weight: 700; letter-spacing: 0.08em; margin: 0 0 4px; }
    .ol-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 18px; }
    .ol-card { padding: 0; overflow: hidden; }
    .ol-card img { width: 100%; height: 180px; object-fit: cover; display: block; }
    .ol-card div { padding: 16px 18px 20px; }
    .ol-page .ol-card p.ol-cat { color: #7a6ada; font-weight: 700; margin: 0; }
    .ol-price { display: flex; gap: 10px; align-items: baseline; }
    .ol-page .ol-price b { color: #3d348b; font-size: 20px; }
    .ol-page .ol-price s { color: #8a849c; }
    .ol-person img { width: 96px; height: 96px; border-radius: 50%; object-fit: cover; }
    .ol-page .ol-person p.ol-role { color: #7a6ada; font-weight: 700; margin: 0; }
    .ol-events { background: #f7f4ff; }
    .ol-event img { width: 100%; height: 150px; object-fit: cover; border-radius: 14px; }
    .ol-page .ol-event p { margin: 4px 0; }
    .ol-contact { background: #fff; }
    .ol-split { display: grid; grid-template-columns: 1fr 1fr; gap: 28px; align-items: center; }
    .ol-contact-art { width: 100%; max-width: 420px; }
    .ol-page h2.ol-contact-h { color: #000; font-size: 52px; margin: 0 0 12px; }
    .ol-form { display: grid; gap: 10px; margin-top: 14px; }
    .ol-form input, .ol-form textarea { font: inherit; border: 1px solid #e4def6; border-radius: 12px; padding: 12px 14px; }
    .ol-page button.ol-send { color: #fff; background: #7a6ada; border: 0; border-radius: 999px; padding: 12px 24px; font-weight: 700; width: fit-content; cursor: pointer; }
    .ol-footer { background: #7a6ada; padding: 28px 16px; text-align: center; }
    .ol-page .ol-footer p { color: #fff; margin: 0; }
    @media (max-width: 1024px) {
        .ol-header { display: grid; grid-template-columns: 1fr auto; align-items: center; row-gap: 6px; min-height: 80px; }
        .ol-mark { grid-column: 1; grid-row: 1; }
        .ol-shop { grid-column: 2; grid-row: 1; }
        .ol-nav { display: none; }
        .ol-toggle { display: inline-flex; grid-column: 1; grid-row: 2; justify-self: start; }
        #ol-menu:checked ~ .ol-nav { display: flex; position: absolute; top: 80px; left: 0; right: 0; z-index: 4; flex-direction: column; gap: 8px; padding: 12px 18px 16px; background: #7a6ada; }
        .ol-page .ol-hero h1 { font-size: 32px; }
        .ol-hero-card { min-height: 420px; }
        .ol-hero-copy { padding: 36px 22px; }
        .ol-grid3, .ol-grid, .ol-stats-row, .ol-split { grid-template-columns: 1fr; }
        .ol-page h2.ol-contact-h { font-size: 32px; }
    }
</style>
@endsection

@section('content')
<div class="ol-page">
    <header class="ol-header navigation-holder header-background" id="top">
        <a class="ol-mark" href="{{ site_url() }}">LEARNING</a>
        <input class="ol-menu-input" id="ol-menu" type="checkbox" aria-label="Menu">
        <nav class="ol-nav" aria-label="Primary">
            <a href="{{ site_url() }}">Home</a>
            <a href="#services">Services</a>
            <a href="#courses">Courses</a>
            <a href="#team">Team</a>
            <a href="#events">Events</a>
            <a href="#contact">Register Now!</a>
        </nav>
        <a class="ol-shop" href="#courses">SHOP</a>
        <label class="ol-toggle" for="ol-menu" aria-label="Menu"><span></span><span></span><span></span></label>
    </header>

    <section class="ol-hero">
        <div class="ol-hero-card" style="background-image: url('{{ template_asset('img/layouts/new-templates/oycl7y4y0bk-1600.jpg') }}')">
            <div class="ol-hero-copy">
                <h1>With Online Learning Everything is Easier</h1>
                <p>A short description of this slide here.</p>
                <a class="ol-demo" href="#contact">Request Demo</a>
            </div>
        </div>
        <div class="ol-dots" aria-hidden="true"><span class="ol-dot-on"></span><span></span><span></span></div>
    </section>

    <section class="ol-services" id="services">
        <div class="ol-wrap ol-grid3">
            <article class="ol-svc">
                <img src="{{ template_asset('img/layouts/new-templates/service-01.png') }}" alt="">
                <h2 class="ol-svc-h">Online Degrees</h2>
                <p>Whenever you need free templates in HTML CSS, you just remember TemplateMo website.</p>
            </article>
            <article class="ol-svc">
                <img src="{{ template_asset('img/layouts/new-templates/service-02.png') }}" alt="">
                <h2 class="ol-svc-h">Short Courses</h2>
                <p>You can browse free templates based on different tags such as digital marketing, etc.</p>
            </article>
            <article class="ol-svc">
                <img src="{{ template_asset('img/layouts/new-templates/service-03.png') }}" alt="">
                <h2 class="ol-svc-h">Web Experts</h2>
                <p>You can start learning HTML CSS by modifying free templates from our website too.</p>
            </article>
        </div>
    </section>

    <section class="ol-why" id="about">
        <div class="ol-wrap">
            <p class="ol-kicker">ABOUT US</p>
            <p>What make us the best academy online? Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Quis ipsum suspendisse ultrices gravid risus commodo.</p>
            <a class="ol-q" href="#about">Where shall we begin?</a>
            <a class="ol-q" href="#about">How do we work together?</a>
            <a class="ol-q" href="#about">Why MICROWEBER is the best ?</a>
            <a class="ol-q" href="#about">Do we get the best support?</a>
        </div>
    </section>

    <section class="ol-courses" id="courses">
        <div class="ol-wrap">
            <div class="ol-head">
                <div>
                    <p class="ol-kicker">LATEST COURSES</p>
                    <h2>Latest Courses</h2>
                </div>
                <a href="#courses">Show All</a>
            </div>
            <div class="ol-grid">
                <article class="ol-card">
                    <img src="{{ template_asset('img/layouts/new-templates/course-01.jpg') }}" alt="Web Design course">
                    <div>
                        <p class="ol-cat">development</p>
                        <h3>Web Design</h3>
                        <div class="ol-price"><b>$ 160.00</b><s>$ 230.00</s></div>
                    </div>
                </article>
                <article class="ol-card">
                    <img src="{{ template_asset('img/layouts/new-templates/course-02.jpg') }}" alt="Learn Web Design">
                    <div>
                        <p class="ol-cat">Microweber</p>
                        <h3>Learn Web Design</h3>
                        <div class="ol-price"><b>$ 340.00</b></div>
                    </div>
                </article>
                <article class="ol-card">
                    <img src="{{ template_asset('img/layouts/new-templates/course-03.jpg') }}" alt="Web Development Tips">
                    <div>
                        <p class="ol-cat">development</p>
                        <h3>Web Development Tips</h3>
                        <div class="ol-price"><b>$ 640.00</b><s>$ 700.00</s></div>
                    </div>
                </article>
                <article class="ol-card">
                    <img src="{{ template_asset('img/layouts/new-templates/course-04.jpg') }}" alt="Latest Web Trends">
                    <div>
                        <p class="ol-cat">Microweber</p>
                        <h3>Latest Web Trends</h3>
                        <div class="ol-price"><b>$ 450.00</b></div>
                    </div>
                </article>
                <article class="ol-card">
                    <img src="{{ template_asset('img/layouts/new-templates/course-05.jpg') }}" alt="Online Learning Steps">
                    <div>
                        <p class="ol-cat">development</p>
                        <h3>Online Learning Steps</h3>
                        <div class="ol-price"><b>$ 240.00</b><s>$ 320.00</s></div>
                    </div>
                </article>
                <article class="ol-card">
                    <img src="{{ template_asset('img/layouts/new-templates/course-06.jpg') }}" alt="Be a Microweber Master">
                    <div>
                        <p class="ol-cat">Microweber</p>
                        <h3>Be a Microweber Master</h3>
                        <div class="ol-price"><b>$ 700.00</b><s>$ 840.00</s></div>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <section class="ol-stats">
        <div class="ol-wrap ol-stats-row">
            <div><h2>150 +</h2><p>Happy Students</p></div>
            <div><h2>804 +</h2><p>Course Hours</p></div>
            <div><h2>150 +</h2><p>Employed Students</p></div>
            <div><h2>15 +</h2><p>Years Experience</p></div>
        </div>
    </section>

    <section class="ol-team" id="team">
        <div class="ol-wrap">
            <h2>Team</h2>
            <div class="ol-grid3">
                <article class="ol-person">
                    <img src="{{ template_asset('img/layouts/new-templates/member-04.jpg') }}" alt="Wilma Hover">
                    <p class="ol-role">Creator</p>
                    <h3>Wilma Hover</h3>
                    <p>There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form.</p>
                </article>
                <article class="ol-person">
                    <img src="{{ template_asset('img/layouts/new-templates/member-02.jpg') }}" alt="Hattie Nelson">
                    <p class="ol-role">Game Designer</p>
                    <h3>Hattie Nelson</h3>
                    <p>There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form.</p>
                </article>
                <article class="ol-person">
                    <img src="{{ template_asset('img/layouts/new-templates/member-03.jpg') }}" alt="John Doe">
                    <p class="ol-role">Social Media Ninja</p>
                    <h3>John Doe</h3>
                    <p>There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form.</p>
                </article>
                <article class="ol-person">
                    <img src="{{ template_asset('img/layouts/new-templates/member-01.jpg') }}" alt="Mark Brown">
                    <p class="ol-role">Example Inc.</p>
                    <h3>Mark Brown</h3>
                    <p>There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form.</p>
                </article>
                <article class="ol-person">
                    <img src="{{ template_asset('img/layouts/new-templates/member-04.jpg') }}" alt="Wilma Hover">
                    <p class="ol-role">Creator</p>
                    <h3>Wilma Hover</h3>
                    <p>There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form.</p>
                </article>
                <article class="ol-person">
                    <img src="{{ template_asset('img/layouts/new-templates/member-02.jpg') }}" alt="Hattie Nelson">
                    <p class="ol-role">Game Designer</p>
                    <h3>Hattie Nelson</h3>
                    <p>There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form.</p>
                </article>
                <article class="ol-person">
                    <img src="{{ template_asset('img/layouts/new-templates/member-03.jpg') }}" alt="John Doe">
                    <p class="ol-role">Social Media Ninja</p>
                    <h3>John Doe</h3>
                    <p>There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form.</p>
                </article>
                <article class="ol-person">
                    <img src="{{ template_asset('img/layouts/new-templates/member-01.jpg') }}" alt="Mark Brown">
                    <p class="ol-role">Example Inc.</p>
                    <h3>Mark Brown</h3>
                    <p>There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form.</p>
                </article>
                <article class="ol-person">
                    <img src="{{ template_asset('img/layouts/new-templates/member-01.jpg') }}" alt="Beverly A Richardson">
                    <p class="ol-role">Creator</p>
                    <h3>Beverly A Richardson</h3>
                    <p>Pop culture specialist. Evil tv practitioner. Friend of animals everywhere. Creator.</p>
                </article>
                <article class="ol-person">
                    <img src="{{ template_asset('img/layouts/new-templates/member-02.jpg') }}" alt="Margaret J Otero">
                    <p class="ol-role">Game Designer</p>
                    <h3>Margaret J Otero</h3>
                    <p>Gamer. Incurable twitter buff. Communicator. Zombie nerd. Devoted student.</p>
                </article>
                <article class="ol-person">
                    <img src="{{ template_asset('img/layouts/new-templates/member-03.jpg') }}" alt="Maryln E Walker">
                    <p class="ol-role">Social Media Ninja</p>
                    <h3>Maryln E Walker</h3>
                    <p>Gamer. Music maven. Hardcore social media ninja. Reader. Beer buff.</p>
                </article>
            </div>
        </div>
    </section>

    <section class="ol-events" id="events">
        <div class="ol-wrap">
            <p class="ol-kicker">SCHEDULE</p>
            <h2>Upcoming Events</h2>
            <div class="ol-grid3">
                <article class="ol-event">
                    <img src="{{ template_asset('img/layouts/new-templates/event-01.jpg') }}" alt="UI Best Practices">
                    <p class="ol-cat">Web Design</p>
                    <h3>UI Best Practices</h3>
                    <p>Date: 16 Feb 2036</p>
                    <p>Duration: 22 Hours</p>
                    <p>Price: $120</p>
                </article>
                <article class="ol-event">
                    <img src="{{ template_asset('img/layouts/new-templates/event-02.jpg') }}" alt="New Design Trend">
                    <p class="ol-cat">Web Design</p>
                    <h3>New Design Trend</h3>
                    <p>Date: 24 Feb 2036</p>
                    <p>Duration: 30 Hours</p>
                    <p>Price: $320</p>
                </article>
                <article class="ol-event">
                    <img src="{{ template_asset('img/layouts/new-templates/event-03.jpg') }}" alt="Web Programming">
                    <p class="ol-cat">Web Design</p>
                    <h3>Web Programming</h3>
                    <p>Date: 12 Mar 2036</p>
                    <p>Duration: 48 Hours</p>
                    <p>Price: $440</p>
                </article>
            </div>
        </div>
    </section>

    <section class="ol-contact" id="contact">
        <div class="ol-wrap ol-split">
            <img class="ol-contact-art" src="{{ template_asset('img/layouts/new-templates/contact-dec-01.png') }}" alt="">
            <div>
                <h2 class="ol-contact-h">Feel free to contact us anytime</h2>
                <p>Thank you for choosing our templates. We provide you best CSS templates at absolutely 100% free of charge. You may support us by sharing our website to your friends.</p>
                <form class="ol-form" action="#contact">
                    <input type="text" name="name" placeholder="Your name" aria-label="Your name">
                    <input type="email" name="email" placeholder="Your email" aria-label="Your email">
                    <textarea name="message" rows="4" placeholder="Your message" aria-label="Your message"></textarea>
                    <button class="ol-send" type="button">Send</button>
                </form>
            </div>
        </div>
    </section>

    <footer class="ol-footer footer-background">
        <p>&copy; All Rights Reserved.</p>
    </footer>
</div>
@endsection




