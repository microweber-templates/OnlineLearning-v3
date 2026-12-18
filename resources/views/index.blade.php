@extends('templates.base::layouts.master')

@section('head')
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@400;600;700&display=swap">
<style>
    body.OnlineLearning .navigation-holder,
    body.OnlineLearning .footer-background { display: none !important; }
    .ol-page { font-family: "Baloo 2", sans-serif; background: #fff; color: #241c3a; }
    .ol-page h1, .ol-page h2, .ol-page h3, .ol-page p, .ol-page a { color: #241c3a; }
    .ol-page a { text-decoration: none; }
    .ol-wrap { max-width: 1120px; margin: 0 auto; padding: 0 24px; }
    .ol-header { background: #3d348b; display: flex; align-items: center; justify-content: space-between; gap: 16px; padding: 14px 28px; flex-wrap: wrap; }
    .ol-nav { display: flex; gap: 22px; flex-wrap: wrap; }
    .ol-page .ol-header a { color: #fff; font-weight: 600; }
    .ol-page a.ol-mark { color: #fff; font-size: 28px; font-weight: 700; letter-spacing: 0.04em; }
    .ol-page a.ol-reg { color: #3d348b; background: #fff; border-radius: 999px; padding: 8px 16px; }
    .ol-hero { position: relative; min-height: 620px; border-radius: 0 0 30px 30px; overflow: hidden; background: #1b1633 center/cover no-repeat; display: flex; align-items: center; }
    .ol-hero:after { content: ""; position: absolute; inset: 0; background: rgba(0,0,0,.49); }
    .ol-hero-copy { position: relative; z-index: 1; max-width: 720px; padding: 72px 24px; }
    .ol-page .ol-hero h1, .ol-page .ol-hero p { color: #fff; }
    .ol-page .ol-hero h1 { font-size: 58px; line-height: 1.05; margin: 0 0 16px; }
    .ol-page .ol-hero p { font-size: 20px; margin: 0 0 22px; }
    .ol-page a.ol-demo { color: #111; background: #fff; border-radius: 999px; display: inline-block; padding: 12px 26px; font-weight: 700; }
    .ol-services, .ol-why, .ol-courses, .ol-team, .ol-events, .ol-contact { padding: 72px 0; }
    .ol-grid3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 18px; }
    .ol-svc, .ol-card, .ol-event, .ol-person { background: #fff; border: 1px solid #eee8ff; border-radius: 20px; padding: 22px; }
    .ol-svc img { width: 64px; height: 64px; object-fit: contain; }
    .ol-page .ol-svc h2, .ol-page .ol-card h3, .ol-page .ol-event h3, .ol-page .ol-person h3 { margin: 10px 0 8px; }
    .ol-why { background: #f7f4ff; }
    .ol-page .ol-why h2 { color: #3d348b; font-size: 36px; margin: 0 0 12px; }
    .ol-ask { background: #fff; border-radius: 14px; padding: 16px 18px; margin: 0 0 10px; }
    .ol-page .ol-ask h3 { margin: 0; font-size: 20px; }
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
    .ol-page .ol-contact h2 { color: #3d348b; font-size: 40px; margin: 0 0 12px; }
    .ol-form { display: grid; gap: 10px; margin-top: 14px; }
    .ol-form input, .ol-form textarea { font: inherit; border: 1px solid #e4def6; border-radius: 12px; padding: 12px 14px; }
    .ol-page button.ol-send { color: #fff; background: #7a6ada; border: 0; border-radius: 999px; padding: 12px 24px; font-weight: 700; width: fit-content; cursor: pointer; }
    .ol-footer { background: #241c3a; padding: 28px 16px; text-align: center; }
    .ol-page .ol-footer p { color: #fff; margin: 0; }
    @media (max-width: 800px) {
        .ol-page .ol-hero h1 { font-size: 36px; }
        .ol-hero { min-height: 480px; }
        .ol-grid3, .ol-grid, .ol-stats-row, .ol-split { grid-template-columns: 1fr; }
    }
</style>
@endsection

@section('content')
<div class="ol-page">
    <header class="ol-header" id="top">
        <a class="ol-mark" href="{{ site_url() }}">LEARNING</a>
        <nav class="ol-nav" aria-label="Primary">
            <a href="{{ site_url() }}">Home</a>
            <a href="#services">Services</a>
            <a href="#courses">Courses</a>
            <a href="#team">Team</a>
            <a href="#events">Events</a>
            <a href="#courses">Shop</a>
        </nav>
        <a class="ol-reg" href="#contact">Register Now!</a>
    </header>

    <section class="ol-hero" style="background-image: url('{{ template_asset('img/layouts/new-templates/oycl7y4y0bk-1600.jpg') }}')">
        <div class="ol-wrap ol-hero-copy">
            <h1>With Online Learning Everything is Easier</h1>
            <p>A short description of this slide here.</p>
            <a class="ol-demo" href="#contact">Request Demo</a>
        </div>
    </section>

    <section class="ol-services" id="services">
        <div class="ol-wrap ol-grid3">
            <article class="ol-svc">
                <img src="{{ template_asset('img/layouts/new-templates/service-01.png') }}" alt="">
                <h2>Online Degrees</h2>
                <p>Whenever you need free templates in HTML CSS, you just remember TemplateMo website.</p>
            </article>
            <article class="ol-svc">
                <img src="{{ template_asset('img/layouts/new-templates/service-02.png') }}" alt="">
                <h2>Short Courses</h2>
                <p>You can browse free templates based on different tags such as digital marketing, etc.</p>
            </article>
            <article class="ol-svc">
                <img src="{{ template_asset('img/layouts/new-templates/service-03.png') }}" alt="">
                <h2>Web Experts</h2>
                <p>You can start learning HTML CSS by modifying free templates from our website too.</p>
            </article>
        </div>
    </section>

    <section class="ol-why" id="about">
        <div class="ol-wrap">
            <p class="ol-kicker">ABOUT US</p>
            <h2>Why MICROWEBER is the best?</h2>
            <p>What make us the best academy online? Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Quis ipsum suspendisse ultrices gravid risus commodo.</p>
            <div class="ol-ask"><h3>Where shall we begin?</h3></div>
            <div class="ol-ask"><h3>How do we work together?</h3></div>
            <div class="ol-ask"><h3>Do we get the best support?</h3></div>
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
            <div><h2>150+</h2><p>Happy Students</p></div>
            <div><h2>804+</h2><p>Course Hours</p></div>
            <div><h2>150+</h2><p>Employed Students</p></div>
            <div><h2>15+</h2><p>Years Experience</p></div>
        </div>
    </section>

    <section class="ol-team" id="team">
        <div class="ol-wrap">
            <h2>Team</h2>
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
                <h2>Feel free to contact us anytime</h2>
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

    <footer class="ol-footer">
        <p>&copy; {{ date('Y') }} LEARNING. All Rights Reserved.</p>
    </footer>
</div>
@endsection




