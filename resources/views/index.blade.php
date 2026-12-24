@extends('templates.base::layouts.master')

@section('head')
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Jost:wght@400;600;700&display=swap">
<style>
    .ol-page, .ol-page * { box-sizing: border-box; font-family: Jost, sans-serif; }
    .ol-page { background: #fff; color: #000; }
    .ol-page h1, .ol-page h2, .ol-page h3, .ol-page h4, .ol-page p, .ol-page a { color: #241c3a; }
    .ol-page a { text-decoration: none; }
    .ol-wrap { max-width: 1120px; margin: 0 auto; padding: 0 24px; }
    .ol-header { background: #7a6ada; display: flex; align-items: center; justify-content: space-between; gap: 16px; min-height: 68px; padding: 10px 28px 10px 75px; flex-wrap: nowrap; position: relative; }
    .ol-nav { display: flex; gap: 28px; flex-wrap: nowrap; list-style: none; margin: 0; padding: 0; }
    .ol-page .ol-header a { color: #fff; font-weight: 600; white-space: nowrap; }
    .ol-page a.ol-mark { color: #fff; font-size: 20px; font-weight: 400; letter-spacing: 0; }
    .ol-menu-input { position: absolute; width: 1px; height: 1px; opacity: 0; }
    .ol-toggle { display: none; width: 42px; height: 42px; align-items: center; justify-content: center; flex-direction: column; gap: 5px; cursor: pointer; }
    .ol-toggle span { display: block; width: 22px; height: 2px; background: #fff; }
    .ol-page a.ol-shop { color: #fff; background: #7a6ada; border: 2px solid #fff; border-radius: 54px; padding: 8px 28px; min-height: 42px; display: inline-flex; align-items: center; }
    .ol-hero { background: #7a6ada; padding: 28px 20px 18px; }
    .ol-hero-card { position: relative; width: 845px; max-width: 100%; height: 650px; margin: 0 auto; border-radius: 30px; overflow: hidden; background: #1b1633 center/cover no-repeat; display: flex; align-items: flex-start; }
    .ol-hero-card:after { content: ""; position: absolute; inset: 0; background: rgba(0,0,0,.49); }
    .ol-hero-copy { position: relative; z-index: 1; width: 657px; max-width: 100%; margin-left: 100px; padding: 222px 0 36px; }
    .ol-page .ol-hero h3, .ol-page .ol-hero p { color: #fff; }
    .ol-page .ol-hero h3 { font-size: 50px; font-weight: 400; line-height: 1.5; margin: 0 0 16px; }
    .ol-page .ol-hero p { font-size: 20px; margin: 0 0 22px; }
    .ol-page a.ol-demo { color: #000; background: #7a6ada; border: 2px solid #fff; border-radius: 54px; display: inline-block; padding: 10px 26px; font-weight: 400; font-size: 20px; }
    .ol-dots { display: flex; justify-content: center; gap: 8px; padding: 16px 0 4px; }
    .ol-dots span { width: 10px; height: 10px; border-radius: 50%; background: rgba(255,255,255,.45); display: block; }
    .ol-dots span.ol-dot-on { background: #fff; }
    .ol-services, .ol-why, .ol-courses, .ol-team, .ol-events, .ol-contact { padding: 72px 0; }
    .ol-grid3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 18px; }
    .ol-svc, .ol-card, .ol-event, .ol-person { background: #fff; border: 1px solid #eee8ff; border-radius: 20px; padding: 22px; }
    .ol-svc img { width: 86px; height: 86px; object-fit: contain; }
    .ol-page h2.ol-svc-h { margin: 10px 0 8px; color: #000; font-size: 22px; font-weight: 600; }
    .ol-page a.ol-read { display: inline-flex; align-items: center; justify-content: center; box-sizing: border-box; width: 152px; height: 42px; margin-top: 16px; padding: 7px 37px; border: 2px solid #fff; border-radius: 54px; background: rgb(122, 106, 218); color: #fff; font-size: 16px; font-weight: 400; }
    .ol-page .ol-card h3, .ol-page .ol-event h3, .ol-page .ol-person h3 { margin: 10px 0 8px; color: #241c3a; }
    .ol-why { background: #fff; }
    .ol-why-grid { display: grid; grid-template-columns: 1.05fr 0.95fr; gap: 48px; align-items: center; }
    .ol-panel { background: #7a6ad8; border-radius: 30px; padding: 28px 24px; }
    .ol-q-open { background: #fff; border-radius: 28px; padding: 6px 6px 16px; margin: 0 0 12px; }
    .ol-page a.ol-q { display: flex; align-items: center; width: 100%; min-height: 60px; margin: 0 0 12px; padding: 12px 22px; border-radius: 40px; background: #fff; color: #7a6ad8; font-size: 16px; font-weight: 600; }
    .ol-q-open a.ol-q { margin: 0; }
    .ol-q-open p { margin: 4px 18px 0; color: #000; font-size: 16px; line-height: 1.5; }
    .ol-why-kicker { color: #7a6ad8; font-weight: 700; margin: 0 0 8px; }
    .ol-page .ol-why-copy h4 { margin: 0 0 12px; color: #000; font-size: 32px; font-weight: 700; line-height: 1.3; }
    .ol-page a.ol-more { display: inline-flex; align-items: center; margin-top: 16px; padding: 12px 26px; border-radius: 54px; background: #7a6ad8; color: #fff; font-size: 16px; font-weight: 400; }
    .ol-stats { background: #7a6ada; padding: 36px 0; }
    .ol-stats-row { display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px; text-align: center; }
    .ol-page .ol-stats h2, .ol-page .ol-stats p { color: #fff; margin: 0; }
    .ol-page .ol-stats h2 { font-size: 48px; font-weight: 700; }
    .ol-courses { background: #fff; }
    .ol-head { margin-bottom: 22px; text-align: center; }
    .ol-page h2.ol-courses-h { margin: 0 auto; color: #000; font-size: calc(1.325rem + 0.9vw); font-weight: 700; line-height: 1.5; text-align: center; }
    .ol-page .ol-kicker { color: #7a6ada; font-weight: 700; letter-spacing: 0.08em; margin: 0 0 4px; }
    .ol-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 18px; }
    .ol-courses .ol-wrap { max-width: 1115px; padding: 0; }
    .ol-courses .ol-grid { width: 1080px; max-width: 100%; margin-left: auto; margin-right: auto; }
    .ol-card { padding: 0; overflow: visible; border: 0; border-radius: 30px; background: rgb(243, 241, 253); }
    .ol-card-photo { position: relative; border-radius: 30px; }
    .ol-card img { width: 100%; height: 300px; object-fit: cover; display: block; border-radius: 30px; }
    .ol-chip { position: absolute; top: -30px; right: -10px; width: 130px; height: 130px; border-radius: 50%; background: rgb(131, 112, 238); color: #fff; display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center; }
    .ol-page .ol-chip s { color: #fff; font-size: 10px; font-weight: 400; line-height: 15px; text-decoration: line-through; }
    .ol-page .ol-chip b { color: #fff; font-size: 20px; font-weight: 700; line-height: 30px; }
    .ol-filters { display: flex; justify-content: center; flex-wrap: wrap; gap: 16px; margin: 0 0 36px; }
    .ol-filter { color: #000; font-size: 16px; font-weight: 400; line-height: 29px; }
    .ol-card div.ol-card-copy { padding: 16px 18px 20px; }
    .ol-page .ol-card h3 { margin: 8px 0 0; color: #000; font-size: 20px; font-weight: 700; }
    .ol-page .ol-card p.ol-cat { display: inline-block; color: rgb(122, 106, 218); font-size: 9.75px; font-weight: 500; line-height: 16px; margin: 0; text-transform: uppercase; }
    .ol-pill { position: absolute; top: 25px; left: 25px; padding: 7px 15px; border-radius: 30px; background: rgb(243, 241, 253); color: rgb(131, 112, 238); font-size: 12px; font-weight: 700; line-height: 18px; text-transform: uppercase; }
    .ol-price { display: flex; gap: 10px; align-items: baseline; }
    .ol-page .ol-price b { color: #3d348b; font-size: 20px; }
    .ol-page .ol-price s { color: #8a849c; }
    .ol-person { text-align: center; }
    .ol-person img { width: 220px; height: 220px; margin: 0 auto; object-fit: cover; }
    .ol-page .ol-person h3 { margin: 10px 0 8px; color: #000; font-size: 22px; font-weight: 600; text-align: center; }
    .ol-say { padding: 24px 0 72px; text-align: center; }
    .ol-page .ol-say h3 { margin: 0 0 16px; font-size: 32px; font-weight: 700; }
    .ol-quote { max-width: 720px; margin: 0 auto; text-align: left; }
    .ol-quote-author { display: flex; align-items: center; gap: 16px; margin-top: 18px; }
    .ol-quote-author img { width: 100px; height: 100px; object-fit: cover; }
    .ol-page .ol-quote-author h4 { margin: 0; font-size: 22px; font-weight: 600; }
    .ol-page .ol-person p.ol-role { color: #7a6ada; font-weight: 700; margin: 0; }
    .ol-events { background: #f7f4ff; }
    .ol-event { display: grid; grid-template-columns: 235px 1fr; gap: 20px; align-items: center; background: #f1f0fe; border-radius: 25px; margin: 0 0 18px; }
    .ol-event img { width: 235px; height: 180px; object-fit: cover; border-radius: 25px; }
    .ol-page .ol-event h3 { margin: 8px 0; color: #000; font-size: 22px; font-weight: 600; }
    .ol-meta { display: flex; gap: 18px; flex-wrap: wrap; }
    .ol-page .ol-event p { margin: 4px 0; }
    .ol-contact { background: #fff; }
    .ol-split { display: grid; grid-template-columns: 1fr 1fr; gap: 28px; align-items: center; }
    .ol-contact-art { width: 100%; max-width: 420px; }
    .ol-page h2.ol-contact-h { color: #000; font-size: calc(1.325rem + 0.9vw); font-weight: 700; line-height: 1.2; margin: 0 0 12px; }
    .ol-page a.ol-offer { display: flex; align-items: center; width: 481px; max-width: 100%; min-height: 131px; margin-top: 24px; background: #fff; border-radius: 25px; color: rgb(122, 106, 218); font-weight: 400; overflow: hidden; }
    .ol-off { flex: 0 0 76px; width: 76px; align-self: stretch; min-height: 131px; display: flex; flex-direction: column; align-items: center; justify-content: center; background: rgb(122, 106, 216); color: #fff; border-radius: 15px 60px 60px 15px; text-transform: uppercase; font-size: 16px; line-height: 25px; }
    .ol-page .ol-off em { color: #fff; font-style: normal; font-size: 28px; font-weight: 600; line-height: 25px; }
    .ol-offer-copy { display: flex; flex-direction: column; gap: 8px; margin-left: 44px; min-width: 0; }
    .ol-offer-date { color: rgb(74, 74, 74); font-size: 15px; font-weight: 400; line-height: 23px; text-transform: uppercase; }
    .ol-page .ol-offer-date em { font-style: normal; font-weight: 600; color: rgb(122, 106, 216); }
    .ol-offer-line { color: rgb(122, 106, 218); font-size: 22px; font-weight: 600; line-height: 33px; }
    .ol-page .ol-offer-line em { font-style: normal; font-weight: 600; color: rgb(122, 106, 216); }
    .ol-offer-go { margin-left: auto; margin-right: 30px; width: 50px; height: 50px; border-radius: 50%; background: rgb(241, 240, 254); position: relative; flex: 0 0 50px; }
    .ol-offer-go:before { content: ""; position: absolute; width: 8px; height: 8px; border-top: 2px solid rgb(122, 106, 218); border-right: 2px solid rgb(122, 106, 218); transform: rotate(45deg); left: 18px; top: 20px; }
    .ol-form-card { background: #7a6ad8; border-radius: 24px; padding: 28px 22px; }
    .ol-form { display: grid; gap: 10px; margin-top: 0; }
    .ol-form input, .ol-form textarea { font: inherit; border: 1px solid #e4def6; border-radius: 12px; padding: 12px 14px; }
    .ol-page button.ol-send { color: #fff; background: #7a6ada; border: 0; border-radius: 999px; padding: 12px 24px; font-weight: 700; width: fit-content; cursor: pointer; }
    .ol-footer { background: #7a6ada; padding: 28px 16px; text-align: center; }
    .ol-page .ol-footer p { color: #fff; margin: 0; }
    @media (max-width: 1024px) {
        .ol-header { display: grid; grid-template-columns: 1fr auto; align-items: center; row-gap: 6px; min-height: 80px; }
        .ol-mark { grid-column: 1; grid-row: 1; justify-self: start; align-self: center; }
        .ol-page a.ol-mark { display: inline; line-height: 1.5; width: auto; }
        .ol-shop { grid-column: 2; grid-row: 1; }
        .ol-nav { display: none; }
        .ol-toggle { display: inline-flex; grid-column: 1; grid-row: 2; justify-self: start; }
        #ol-menu:checked ~ .ol-nav { display: flex; position: absolute; top: 80px; left: 0; right: 0; z-index: 4; flex-direction: column; gap: 8px; padding: 12px 18px 16px; background: #7a6ada; }
        .ol-header { padding: 10px 16px; }
        .ol-page .ol-hero h3 { font-size: 50px; }
        .ol-hero-card { width: calc(100% - 24px); height: auto; min-height: 0; }
        .ol-hero-copy { width: 290px; max-width: 100%; margin-left: 0; padding: 106px 0 36px; }
        .ol-courses .ol-wrap { max-width: none; padding: 0 24px; }
        .ol-courses .ol-grid { width: auto; }
        .ol-grid3, .ol-grid, .ol-stats-row, .ol-split { grid-template-columns: 1fr; }
        .ol-why-grid, .ol-event { grid-template-columns: 1fr; }
        .ol-event img { width: 100%; max-width: 235px; height: 160px; }
        .ol-person img { width: 220px; height: 220px; }
        .ol-page a.ol-offer { width: 100%; }
        .ol-offer-copy { margin-left: 16px; }
        .ol-offer-go { margin-right: 12px; }
    }
    @media (max-width: 1240px) {
        .ol-courses .ol-wrap { padding-left: 24px; padding-right: 24px; box-sizing: border-box; }
        .ol-courses .ol-grid { width: 100%; max-width: 100%; }
        .ol-chip { right: 4px; }
    }
    @media (min-width: 1025px) {
        .ol-page h2.ol-courses-h, .ol-page h2.ol-contact-h { font-size: 52px; }
        .ol-contact .ol-wrap { max-width: none; width: 100%; padding: 0 24px 0 111px; }
    }
/* mw-menu-close */
#ol-menu:checked ~ .ol-toggle { position: relative; }
#ol-menu:checked ~ .ol-toggle span { visibility: hidden; }
#ol-menu:checked ~ .ol-toggle::before {
    content: "\00d7";
    position: absolute;
    inset: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: 34px;
    line-height: 1;
    font-weight: 300;
    pointer-events: none;
}

</style>
@endsection

@section('content')
<div class="edit" rel="content" field="content">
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
                <h3>With Online Learning Everything is Easier</h3>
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
                <a class="ol-read" href="#courses">Read More</a>
            </article>
            <article class="ol-svc">
                <img src="{{ template_asset('img/layouts/new-templates/service-02.png') }}" alt="">
                <h2 class="ol-svc-h">Short Courses</h2>
                <p>You can browse free templates based on different tags such as digital marketing, etc.</p>
                <a class="ol-read" href="#courses">Read More</a>
            </article>
            <article class="ol-svc">
                <img src="{{ template_asset('img/layouts/new-templates/service-03.png') }}" alt="">
                <h2 class="ol-svc-h">Web Experts</h2>
                <p>You can start learning HTML CSS by modifying free templates from our website too.</p>
                <a class="ol-read" href="#courses">Read More</a>
            </article>
        </div>
    </section>

    <section class="ol-why" id="about">
        <div class="ol-wrap ol-why-grid">
            <div class="ol-panel">
                <div class="ol-q-open">
                    <a class="ol-q" href="#about">Where shall we begin?</a>
                    <p>Dolor almesit amet, consectetur adipiscing elit, sed doesn't eiusmod tempor incididunt ut labore consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Quis ipsum suspendisse ultrices gravida.</p>
                </div>
                <a class="ol-q" href="#about">How do we work together?</a>
                <a class="ol-q" href="#about">Why MICROWEBER is the best ?</a>
                <a class="ol-q" href="#about">Do we get the best support?</a>
            </div>
            <div class="ol-why-copy">
                <p class="ol-why-kicker">ABOUT US</p>
                <h4>What make us the best academy online?</h4>
                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Quis ipsum suspendisse ultrices gravid risus commodo.</p>
                <a class="ol-more" href="#contact">Discover More</a>
            </div>
        </div>
    </section>

    <section class="ol-courses" id="courses">
        <div class="ol-wrap">
            <div class="ol-head">
                <p class="ol-kicker">LATEST COURSES</p>
                <h2 class="ol-courses-h">Latest Courses</h2>
            </div>
            <div class="ol-filters">
                <span class="ol-filter">SHOW ALL</span>
                <span class="ol-filter">WEB DESIGN</span>
                <span class="ol-filter">DEVELOPMENT</span>
                <span class="ol-filter">MICROWEBER</span>
            </div>
            <div class="ol-grid">
                <article class="ol-card">
                    <div class="ol-card-photo">
                        <img src="{{ template_asset('img/layouts/new-templates/course-learn.webp') }}" alt="A person at an iMac">
                        <span class="ol-pill">DEVELOPMENT</span>
                        <div class="ol-chip"><s>$ 230.00</s><b>$ 160.00</b></div>
                    </div>
                    <div class="ol-card-copy">
                        <p class="ol-cat">INFO</p>
                        <h3>Learn Web Design</h3>
                    </div>
                </article>
                <article class="ol-card">
                    <div class="ol-card-photo">
                        <img src="{{ template_asset('img/layouts/new-templates/course-tips.webp') }}" alt="A laptop with code">
                        <span class="ol-pill">MICROWEBER</span>
                        <div class="ol-chip"><b>$ 340.00</b></div>
                    </div>
                    <div class="ol-card-copy">
                        <p class="ol-cat">INFO</p>
                        <h3>Web Development Tips</h3>
                    </div>
                </article>
                <article class="ol-card">
                    <div class="ol-card-photo">
                        <img src="{{ template_asset('img/layouts/new-templates/course-trends.webp') }}" alt="A classroom seen from the back">
                        <div class="ol-chip"><s>$ 700.00</s><b>$ 640.00</b></div>
                    </div>
                    <div class="ol-card-copy">
                        <p class="ol-cat">INFO</p>
                        <h3>Latest Web Trends</h3>
                    </div>
                </article>
                <article class="ol-card">
                    <div class="ol-card-photo">
                        <img src="{{ template_asset('img/layouts/new-templates/course-steps.webp') }}" alt="A laptop on a video call">
                        <div class="ol-chip"><b>$ 450.00</b></div>
                    </div>
                    <div class="ol-card-copy">
                        <p class="ol-cat">INFO</p>
                        <h3>Online Learning Steps</h3>
                    </div>
                </article>
                <article class="ol-card">
                    <div class="ol-card-photo">
                        <img src="{{ template_asset('img/layouts/new-templates/course-master.webp') }}" alt="A man at two monitors">
                        <div class="ol-chip"><s>$ 320.00</s><b>$ 240.00</b></div>
                    </div>
                    <div class="ol-card-copy">
                        <p class="ol-cat">INFO</p>
                        <h3>Be a Microweber Master</h3>
                    </div>
                </article>
                <article class="ol-card">
                    <div class="ol-card-photo">
                        <img src="{{ template_asset('img/layouts/new-templates/course-stack.webp') }}" alt="A woman in headphones">
                        <div class="ol-chip"><s>$ 840.00</s><b>$ 700.00</b></div>
                    </div>
                    <div class="ol-card-copy">
                        <p class="ol-cat">INFO</p>
                        <h3>Full Stack Developer</h3>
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
            <div class="ol-grid3">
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
    <section class="ol-say" id="say">
        <div class="ol-wrap">
            <p class="ol-kicker">TESTIMONIALS</p>
            <h3>What they say about us?</h3>
            <div class="ol-quote">
                <p>There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour, or randomised words which don't look even slightly believable.</p>
                <div class="ol-quote-author">
                    <img src="{{ template_asset('img/layouts/new-templates/member-04.jpg') }}" alt="">
                    <div>
                        <span>Creator</span>
                        <h4>Wilma Hover</h4>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="ol-events" id="events">
        <div class="ol-wrap">
            <p class="ol-kicker">SCHEDULE</p>
            <h2>Upcoming Events</h2>
            <article class="ol-event">
                <img src="{{ template_asset('img/content/zvmziw3vdsq-1600jpg.jpg') }}" alt="">
                <div>
                    <p class="ol-cat">Web Design</p>
                    <h3>UI Best Practices</h3>
                    <div class="ol-meta"><span>16 Feb 2036</span><span>22 Hours</span><span>$120</span></div>
                </div>
            </article>
            <article class="ol-event">
                <img src="{{ template_asset('img/content/i1vqzsu86ok-1600jpg.jpg') }}" alt="">
                <div>
                    <p class="ol-cat">Web Design</p>
                    <h3>New Design Trend</h3>
                    <div class="ol-meta"><span>24 Feb 2036</span><span>30 Hours</span><span>$320</span></div>
                </div>
            </article>
            <article class="ol-event">
                <img src="{{ template_asset('img/content/oz61kfuqsus-1600jpg.jpg') }}" alt="">
                <div>
                    <p class="ol-cat">Web Design</p>
                    <h3>Web Programming</h3>
                    <div class="ol-meta"><span>12 Mar 2036</span><span>48 Hours</span><span>$440</span></div>
                </div>
            </article>
        </div>
    </section>

    <section class="ol-contact" id="contact">
        <div class="ol-wrap ol-split">
            <div>
                <p class="ol-kicker">CONTACT US</p>
                <h2 class="ol-contact-h">Feel free to contact us anytime</h2>
                <p>Thank you for choosing our templates. We provide you best CSS templates at absolutely 100% free of charge. You may support us by sharing our website to your friends.</p>
                <a class="ol-offer" href="#courses">
                    <span class="ol-off">OFF<em>50%</em></span>
                    <span class="ol-offer-copy">
                        <span class="ol-offer-date">VALIDE: <em>24 APRIL 2036</em></span>
                        <span class="ol-offer-line">Special Offer <em>50%</em> OFF!</span>
                    </span>
                    <span class="ol-offer-go" aria-hidden="true"></span>
                </a>
            </div>
            <form class="ol-form ol-form-card" action="#contact">
                <input type="text" name="name" placeholder="Your name" aria-label="Your name">
                <input type="email" name="email" placeholder="Your email" aria-label="Your email">
                <textarea name="message" rows="4" placeholder="Your message" aria-label="Your message"></textarea>
                <button class="ol-send" type="button">Send</button>
            </form>
        </div>
    </section>

    <footer class="ol-footer footer-background">
        <p>&copy; All Rights Reserved.</p>
    </footer>
</div>
<script>
/* mw-menu-close */
(function () {
    var input = document.getElementById('ol-menu');
    var root = document.querySelector('.ol-header');
    var nav = document.querySelector('.ol-nav');
    if (!input || !root || !nav) return;
    var label = root.querySelector('label[for="ol-menu"]');
    function closeMenu() {
        input.checked = false;
        if (label) label.setAttribute('aria-label', 'Menu');
    }
    root.addEventListener('click', function (event) {
        if (event.target.closest('a')) closeMenu();
    });
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') closeMenu();
    });
    document.addEventListener('click', function (event) {
        if (!input.checked) return;
        if (root.contains(event.target)) return;
        closeMenu();
    });
    input.addEventListener('change', function () {
        if (label) label.setAttribute('aria-label', input.checked ? 'Close menu' : 'Menu');
    });
})();
</script>

</div>
@endsection




