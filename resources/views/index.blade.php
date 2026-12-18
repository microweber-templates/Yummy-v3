@extends('templates.base::layouts.master')

@section('head')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Amatic+SC:wght@400;700&display=swap" rel="stylesheet">
<style>
    body.Yummy .navigation-holder,
    body.Yummy #footer-layout,
    body.Yummy .mw-powered-by { display: none !important; }
    .yu, .yu * { box-sizing: border-box; }
    .yu { color: #000; background: #fff; font-family: "Amatic SC", cursive; font-size: 20px; font-weight: 400; letter-spacing: 1.1px; line-height: 1.45; overflow-x: hidden; }
    .yu a { color: inherit; text-decoration: none; }
    .yu img { max-width: 100%; height: auto; display: block; }
    .yu h1, .yu h2, .yu h3, .yu h4, .yu h5 { font-weight: 700; line-height: 1.5; margin: 0; color: #000; }
    .yu-red { color: #d53e3e; }
    .yu-wrap { max-width: 1140px; margin: 0 auto; padding: 0 20px; }
    .yu-header { background: #fff; position: sticky; top: 0; z-index: 6; }
    .yu-bar { min-height: 106px; display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 10px 28px; }
    .yu a.yu-word { color: #000; font-size: 30px; font-weight: 700; line-height: 1; white-space: nowrap; padding: 5px 0; }
    .yu a.yu-word span { color: #d53e3e; }
    .yu-nav { display: flex; align-items: center; gap: 0; list-style: none; margin: 0; padding: 0; }
    .yu-nav a { color: #000; font-size: 20px; font-weight: 700; padding: 8px 16px; display: block; }
    .yu-nav a.is-on { font-weight: 700; }
    .yu a.yu-book, .yu button.yu-book { display: inline-flex; align-items: center; justify-content: center; background: #d53e3e; color: #fff; border: 0; border-radius: 33px; font-family: inherit; font-size: 16px; font-weight: 400; letter-spacing: 1.1px; padding: 11px 34px; min-height: 50px; cursor: pointer; }
    .yu-burger { display: none; width: 25px; height: 25px; padding: 0; border: 0; background: transparent; color: #d53e3e; align-items: center; justify-content: center; }
    .yu-burger span, .yu-burger span:before, .yu-burger span:after { display: block; width: 22px; height: 2px; background: currentColor; position: relative; }
    .yu-burger span:before, .yu-burger span:after { content: ""; position: absolute; left: 0; }
    .yu-burger span:before { top: -7px; }
    .yu-burger span:after { top: 7px; }
    .yu-hero { background: #eee; }
    .yu-hero-grid { max-width: 1140px; margin: 0 auto; padding: 70px 28px 80px; display: grid; grid-template-columns: minmax(0, 1.15fr) minmax(0, 0.85fr); gap: 28px; align-items: center; }
    .yu-hero h1 { font-size: 64px; line-height: 1.5; }
    .yu-hero p { margin: 18px 0 28px; font-size: 20px; font-weight: 700; max-width: 620px; }
    .yu-hero img { width: 100%; max-width: 388px; margin-left: auto; }
    .yu-section { padding: 70px 0; }
    .yu-gray { background: #eee; }
    .yu-head { text-align: center; margin-bottom: 36px; }
    .yu-head p { margin: 0; font-size: 20px; font-weight: 700; }
    .yu-head h2 { font-size: 52px; }
    .yu-head h3 { font-size: 44px; }
    .yu-about { display: grid; grid-template-columns: minmax(0, 1.25fr) minmax(0, 0.85fr); gap: 28px; align-items: end; }
    .yu-about-photo { min-height: 640px; background: #222 center/cover no-repeat; position: relative; }
    .yu-call { position: absolute; left: 28px; bottom: 36px; color: #fff; text-shadow: 0 2px 12px rgba(0,0,0,.55); }
    .yu-call h4 { color: #fff; font-size: 32px; }
    .yu-call h2 { color: #fff; font-size: 52px; }
    .yu-about-copy p { margin: 0 0 14px; }
    .yu-about-copy ul { margin: 0 0 14px; padding: 0; list-style: none; }
    .yu-about-copy li { margin: 8px 0; padding-left: 22px; position: relative; }
    .yu-about-copy li:before { content: ""; position: absolute; left: 0; top: 0.45em; width: 10px; height: 6px; border-left: 2px solid #d53e3e; border-bottom: 2px solid #d53e3e; transform: rotate(-45deg); }
    .yu-play-wrap { position: relative; margin-top: 18px; }
    .yu-play-wrap img { width: 100%; }
    .yu a.yu-play { position: absolute; left: 50%; top: 50%; width: 94px; height: 94px; margin: -47px 0 0 -47px; border-radius: 50%; background: radial-gradient(#d53e3e 50%, rgba(206, 18, 18, 0.4) 52%); }
    .yu a.yu-play:after { content: ""; position: absolute; left: 40px; top: 34px; border-style: solid; border-width: 13px 0 13px 20px; border-color: transparent transparent transparent #fff; }
    .yu-why-grid { display: grid; grid-template-columns: 342px minmax(0, 1fr); gap: 36px; align-items: start; }
    .yu-why-box { background: #d53e3e; color: #fff; padding: 36px 28px 40px; min-height: 520px; }
    .yu-why-box h3 { color: #fff; font-size: 44px; margin-bottom: 16px; }
    .yu-why-box p { margin: 0 0 16px; color: #fff; }
    .yu a.yu-more { display: inline-flex; align-items: center; justify-content: center; margin-top: 12px; min-height: 50px; padding: 8px 28px; background: #dd5a5a; color: #fff; border-radius: 33px; font-size: 16px; }
    .yu-feats { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 18px; padding-top: 48px; }
    .yu-feats svg { width: 32px; height: 32px; fill: #d53e3e; margin-bottom: 10px; }
    .yu-feats h5 { font-size: 24px; margin: 0 0 8px; }
    .yu-feats p { margin: 0; font-size: 20px; }
    .yu-counts { position: relative; background: #222 center/cover no-repeat; color: #fff; }
    .yu-counts:before { content: ""; position: absolute; inset: 0; background: rgba(0, 0, 0, 0.63); }
    .yu-counts-row { position: relative; max-width: 1140px; margin: 0 auto; padding: 78px 20px; display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); text-align: center; gap: 12px; }
    .yu-counts h2 { color: #fff; font-size: 52px; }
    .yu-counts p { margin: 0; color: #fff; font-size: 20px; font-weight: 700; }
    .yu-tabs { display: flex; flex-wrap: wrap; justify-content: center; gap: 12px; margin: 0 auto 28px; padding: 12px 16px; width: fit-content; max-width: 100%; background: #fbecec; }
    .yu-tab { border: 0; background: transparent; font-family: inherit; font-size: 20px; font-weight: 700; letter-spacing: 1.1px; cursor: pointer; color: #000; }
    .yu-tab.is-on { color: #d53e3e; }
    .yu-dishes { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 24px; }
    .yu-dish { background: #fbecec; min-width: 0; }
    .yu-dish-photo { height: 300px; background: #fff center/contain no-repeat; position: relative; }
    .yu-price { position: absolute; right: 8px; top: -18px; width: 110px; height: 110px; border-radius: 50%; background: #d53e3e; color: #fff; display: flex; align-items: center; justify-content: center; font-size: 28px; font-weight: 700; }
    .yu-dish-body { padding: 22px 18px 26px; }
    .yu-dish h3 { font-size: 28px; margin-bottom: 8px; }
    .yu-tags { display: flex; flex-wrap: wrap; gap: 10px; }
    .yu-cat { position: absolute; left: 16px; top: 16px; margin: 0; color: #d53e3e; font-weight: 700; }
    .yu-quotes { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 18px; }
    .yu-quote img { width: 120px; height: 120px; object-fit: cover; border-radius: 50%; margin-bottom: 12px; }
    .yu-quote h4 { font-size: 24px; margin-bottom: 12px; }
    .yu-quote h5 { font-size: 24px; }
    .yu-quote p { margin: 0; }
    .yu-parties { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); }
    .yu-party { min-height: 560px; background: #222 center/cover no-repeat; color: #fff; position: relative; display: flex; align-items: flex-end; }
    .yu-party:before { content: ""; position: absolute; inset: 0; background: linear-gradient(transparent, rgba(0,0,0,.75)); }
    .yu-party div { position: relative; padding: 32px 28px; }
    .yu-party h3, .yu-party h2, .yu-party p { color: #fff; }
    .yu-party h3 { font-size: 44px; }
    .yu-party h2 { font-size: 52px; }
    .yu-chefs { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 24px; }
    .yu-chefs img { width: 100%; aspect-ratio: 1; object-fit: cover; }
    .yu-chefs h4 { font-size: 32px; margin-top: 12px; }
    .yu-chefs p { margin: 4px 0; }
    .yu-book { display: grid; grid-template-columns: minmax(0, 0.7fr) minmax(0, 1.3fr); min-height: 500px; }
    .yu-book-photo { background: #222 center/cover no-repeat; min-height: 320px; }
    .yu-book-form { background: rgba(55, 55, 63, 0.04); padding: 36px 28px; }
    .yu-form { display: grid; gap: 12px; }
    .yu-form input, .yu-form textarea { width: 100%; border: 1px solid #ddd; background: #fff; padding: 14px 16px; font-family: inherit; font-size: 20px; letter-spacing: 1.1px; }
    .yu-gallery { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 12px; }
    .yu-gallery img { width: 100%; aspect-ratio: 1; object-fit: cover; }
    .yu-contact { display: grid; grid-template-columns: 1fr 1fr; gap: 18px; margin-bottom: 28px; }
    .yu-info { background: #f4f4f4; padding: 22px 24px; }
    .yu-info h4 { font-size: 32px; }
    .yu-info p { margin: 6px 0 0; }
    .yu-footer { background: #1f1f24; color: #fff; padding: 56px 20px 24px; }
    .yu-footer h4 { color: #fff; font-size: 32px; margin-bottom: 8px; }
    .yu-footer p { margin: 0 0 6px; color: #fff; }
    .yu-footer-row { max-width: 1140px; margin: 0 auto; display: grid; grid-template-columns: 1.1fr 1.2fr 1fr 0.8fr; gap: 22px; }
    .yu-social { display: flex; gap: 10px; margin-top: 8px; }
    .yu-social a { width: 32px; height: 32px; border: 1px solid #fff; border-radius: 50%; color: #fff; display: inline-flex; align-items: center; justify-content: center; font-size: 16px; }
    .yu-credit { max-width: 1140px; margin: 28px auto 0; color: #fff; font-size: 18px; }
    @media (max-width: 1024px) {
        .yu-bar { flex-direction: column; justify-content: center; min-height: 0; padding: 16px 16px 12px; }
        .yu-nav { display: none; }
        .yu a.yu-book-nav { display: none; }
        .yu-burger { display: inline-flex; }
        .yu-header.is-open .yu-nav { display: flex; flex-direction: column; align-items: center; width: 100%; padding-bottom: 8px; }
        .yu-hero-grid, .yu-about, .yu-why-grid, .yu-book, .yu-contact, .yu-footer-row { grid-template-columns: 1fr; }
        .yu-feats, .yu-counts-row, .yu-dishes, .yu-quotes, .yu-parties, .yu-chefs, .yu-gallery { grid-template-columns: 1fr 1fr; }
        .yu-hero img { margin: 18px auto 0; }
        .yu-about-photo { min-height: 420px; }
        .yu-call h2 { font-size: 36px; }
    }
    @media (max-width: 575px) {
        .yu-hero h1 { font-size: 32px; }
        .yu-head h2, .yu-call h2, .yu-counts h2, .yu-party h2 { font-size: 32px; }
        .yu-head h3, .yu-why-box h3, .yu-party h3 { font-size: 32px; }
        .yu-feats, .yu-counts-row, .yu-dishes, .yu-quotes, .yu-parties, .yu-chefs, .yu-gallery, .yu-footer-row { grid-template-columns: 1fr; }
        .yu-why-box { min-height: 0; }
        .yu-dish-photo { height: 220px; }
        .yu-party { min-height: 420px; }
    }
</style>
@endsection

@section('content')
@php
    $pic = function ($file) {
        return template_asset('img/page/'.$file).'?v=2';
    };
@endphp
<div class="yu" id="top">
    <header class="yu-header">
        <div class="yu-bar">
            <a class="yu-word" href="#top">Yummy<span>.</span></a>
            <nav>
                <ul class="yu-nav">
                    <li><a class="is-on" href="#top">Home</a></li>
                    <li><a href="#about">About</a></li>
                    <li><a href="#menu">Menu</a></li>
                    <li><a href="#dishes">Dishes</a></li>
                    <li><a href="#contact">Contact</a></li>
                    <li><a href="#events">Events</a></li>
                    <li><a href="#chefs">Chefs</a></li>
                    <li><a href="#gallery">Gallery</a></li>
                </ul>
            </nav>
            <a class="yu-book yu-book-nav" href="#book">Book a Table</a>
            <button class="yu-burger" type="button" aria-label="Menu"><span></span></button>
        </div>
    </header>

    <section class="yu-hero">
        <div class="yu-hero-grid">
            <div>
                <h1>Enjoy Your Healthy<br>Delicious Food</h1>
                <p>Sed autem laudantium dolores. Voluptatem itaque ea consequatur eveniet. Eum quas beatae cumque eum quaerat.</p>
                <a class="yu-book" href="#book">Book a Table</a>
            </div>
            <img src="{{ $pic('hero-img.png') }}" alt="Black bowl of tofu and peppers">
        </div>
    </section>

    <section class="yu-section" id="about">
        <div class="yu-wrap">
            <div class="yu-head">
                <p>About Us</p>
                <h2>Learn More <span class="yu-red">About Us</span></h2>
            </div>
            <div class="yu-about">
                <div class="yu-about-photo" style="background-image: url('{{ $pic('about.jpg') }}')">
                    <div class="yu-call">
                        <h4>Book a Table</h4>
                        <h2>+1 5589 55488 55</h2>
                    </div>
                </div>
                <div class="yu-about-copy">
                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
                    <ul>
                        <li>Ullamco laboris nisi ut aliquip ex ea commodo consequat.</li>
                        <li>Duis aute irure dolor in reprehenderit in voluptate velit.</li>
                        <li>Ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate trideta storacalaperda mastiro dolore eu fugiat nulla pariatur.</li>
                    </ul>
                    <p>Ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident</p>
                    <div class="yu-play-wrap">
                        <img src="{{ $pic('about-2.jpg') }}" alt="Restaurant table">
                        <a class="yu-play" href="https://www.youtube.com/watch?v=LXb3EKWsInQ" aria-label="Play"></a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="yu-section yu-gray">
        <div class="yu-wrap yu-why-grid">
            <div class="yu-why-box">
                <h3>Why Choose Yummy?</h3>
                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Duis aute irure dolor in reprehenderit</p>
                <p>Asperiores dolores sed et. Tenetur quia eos. Autem tempore quibusdam vel necessitatibus optio ad corporis.</p>
                <p>Tenetur quia eos. Autem tempore quibusdam vel necessitatibus optio ad corporis. Tenetur quia eos. Autem tempore quibusdam vel necessitatibus optio ad corporis.</p>
                <a class="yu-more" href="#about">Learn More</a>
            </div>
            <div class="yu-feats">
                <article>
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 2h9l5 5v15H6V2zm8 1.5V8h4.5L14 3.5zM8 12h8v1.5H8V12zm0 3h8v1.5H8V15zm0 3h5v1.5H8V18z"/></svg>
                    <h5>Corporis voluptates officia eiusmod</h5>
                    <p>Consequuntur sunt aut quasi enim aliquam quae harum pariatur laboris nisi ut aliquip</p>
                </article>
                <article>
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2l4 7 7 .8-5.2 4.7L19.5 22 12 18.2 4.5 22l1.7-7.5L1 7.8 8 7l4-5z"/></svg>
                    <h5>Ullamco laboris ladore pan</h5>
                    <p>Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt</p>
                </article>
                <article>
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 7l9-4 9 4v4c0 5-3.8 8.4-9 10-5.2-1.6-9-5-9-10V7zm2 1.2V11c0 3.8 2.8 6.6 7 8 4.2-1.4 7-4.2 7-8V8.2l-7-3.1-7 3.1z"/></svg>
                    <h5>Labore consequatur incidid dolore</h5>
                    <p>Aut suscipit aut cum nemo deleniti aut omnis. Doloribus ut maiores omnis facere</p>
                </article>
            </div>
        </div>
    </section>

    <section class="yu-counts" style="background-image: url('{{ $pic('stats-bg.jpg') }}')">
        <div class="yu-counts-row">
            <div><h2>232</h2><p>Clients</p></div>
            <div><h2>521</h2><p>Projects</p></div>
            <div><h2>1453</h2><p>Hour Of Support</p></div>
            <div><h2>32</h2><p>Workers</p></div>
        </div>
    </section>

    <section class="yu-section" id="menu">
        <div class="yu-wrap" id="dishes">
            <div class="yu-head">
                <p>LATEST COURSES</p>
                <h2>Check Our <span class="yu-red">Yummy Menu</span></h2>
            </div>
            <div class="yu-tabs">
                <button class="yu-tab is-on" type="button">Show All</button>
                <button class="yu-tab" type="button">Starters</button>
                <button class="yu-tab" type="button">Breakfast</button>
                <button class="yu-tab" type="button">Lunch</button>
                <button class="yu-tab" type="button">Dinner</button>
            </div>
            <div class="yu-dishes">
                <article class="yu-dish">
                    <div class="yu-dish-photo" style="background-image: url('{{ $pic('tn-menu-item-1-23033317.png') }}')"><div class="yu-price">$ 5.95</div></div>
                    <div class="yu-dish-body">
                        <h3>Magnam Tiste</h3>
                        <div class="yu-tags"><span>Lorem</span><span>Deren</span><span>Trataro</span><span>Fliede</span><span>Nerada</span></div>
                    </div>
                </article>
                <article class="yu-dish">
                    <div class="yu-dish-photo" style="background-image: url('{{ $pic('tn-menu-item-2-1472959581.png') }}')"><div class="yu-price">$ 14.95</div></div>
                    <div class="yu-dish-body">
                        <h3>Aut Luia</h3>
                        <div class="yu-tags"><span>Lorem</span><span>Trataro</span><span>Fliede</span></div>
                    </div>
                </article>
                <article class="yu-dish">
                    <div class="yu-dish-photo" style="background-image: url('{{ $pic('tn-menu-item-3-2547721202.png') }}')"><div class="yu-price">$ 8.95</div></div>
                    <div class="yu-dish-body">
                        <h3>Est Eligendi</h3>
                        <div class="yu-tags"><span>Lorem</span><span>Deren</span><span>Trataro</span></div>
                    </div>
                </article>
                <article class="yu-dish">
                    <div class="yu-dish-photo" style="background-image: url('{{ $pic('tn-menu-item-4-3720078353.png') }}')"><div class="yu-price">$ 12.95</div></div>
                    <div class="yu-dish-body">
                        <h3>Eos Luibusdam</h3>
                        <div class="yu-tags"><span>Lorem</span><span>Deren</span><span>Trataro</span><span>Fliede</span></div>
                    </div>
                </article>
                <article class="yu-dish">
                    <div class="yu-dish-photo" style="background-image: url('{{ $pic('tn-menu-item-5-3740036447.png') }}')"><div class="yu-price">$ 12.95</div></div>
                    <div class="yu-dish-body">
                        <h3>Eos Luibusdam</h3>
                        <div class="yu-tags"><span>Lorem</span><span>Deren</span><span>Trataro</span><span>Fliede</span></div>
                    </div>
                </article>
                <article class="yu-dish">
                    <div class="yu-dish-photo" style="background-image: url('{{ $pic('tn-menu-item-6-3928976072.png') }}')"><p class="yu-cat">Breakfast</p><div class="yu-price">$ 9.95</div></div>
                    <div class="yu-dish-body">
                        <h3>Laboriosam Direva</h3>
                        <div class="yu-tags"><span>Trataro</span><span>Nerada</span><span>Fliede</span></div>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <section class="yu-section yu-gray">
        <div class="yu-wrap">
            <div class="yu-head">
                <p>TESTIMONIALS</p>
                <h2>What Are They Saying <span class="yu-red">About Us</span></h2>
            </div>
            <div class="yu-quotes">
                <article class="yu-quote">
                    <img src="{{ $pic('tn-4-3404662741.jpg') }}" alt="Wilma Hover">
                    <h4>There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour, or randomised words which don't look even slightly believable.</h4>
                    <h5>Wilma Hover</h5>
                    <p>Example Inc.</p>
                    <p>www.example.com</p>
                    <p>Creator</p>
                </article>
                <article class="yu-quote">
                    <img src="{{ $pic('tn-1-93840135.jpg') }}" alt="Hattie Nelson">
                    <h4>There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour, or randomised words which don't look even slightly believable.</h4>
                    <h5>Hattie Nelson</h5>
                    <p>Example Inc.</p>
                    <p>www.example.com</p>
                    <p>Game Designer</p>
                </article>
                <article class="yu-quote">
                    <img src="{{ $pic('tn-2-1086308169.jpg') }}" alt="John Doe">
                    <h4>There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour, or randomised words which don't look even slightly believable.</h4>
                    <h5>John Doe</h5>
                    <p>Example Inc.</p>
                    <p>www.example.com</p>
                    <p>Social Media Ninja</p>
                </article>
                <article class="yu-quote">
                    <img src="{{ $pic('tn-3-3397945676.jpg') }}" alt="Mark Brown">
                    <h4>There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour, or randomised words which don't look even slightly believable.</h4>
                    <h5>Mark Brown</h5>
                    <p>Example Inc.</p>
                    <p>www.example.com</p>
                    <p>Social Media Ninja</p>
                </article>
            </div>
        </div>
    </section>

    <section id="events">
        <div class="yu-wrap yu-section" style="padding-bottom: 24px;">
            <div class="yu-head">
                <p>Events</p>
                <h2>Share <span class="yu-red">Your Moments</span> In Our Restaurant</h2>
            </div>
        </div>
        <div class="yu-parties">
            <article class="yu-party" style="background-image: url('{{ $pic('events-1.jpg') }}')">
                <div>
                    <h3>Custom Parties</h3>
                    <h2>$99</h2>
                    <p>Quo corporis voluptas ea ad. Consectetur inventore sapiente ipsum voluptas eos omnis facere. Enim facilis veritatis id est rem repudiandae nulla expedita quas.</p>
                </div>
            </article>
            <article class="yu-party" style="background-image: url('{{ $pic('events-2.jpg') }}')">
                <div>
                    <h3>Private Parties</h3>
                    <h2>$289</h2>
                    <p>In delectus sint qui et enim. Et ab repudiandae inventore quaerat doloribus. Facere nemo vero est ut dolores ea assumenda et. Delectus saepe accusamus aspernatur.</p>
                </div>
            </article>
            <article class="yu-party" style="background-image: url('{{ $pic('events-3.jpg') }}')">
                <div>
                    <h3>Birthday Parties</h3>
                    <h2>$499</h2>
                    <p>Laborum aperiam atque omnis minus omnis est qui assumenda quos. Quis id sit quibusdam. Esse quisquam ducimus officia ipsum ut quibusdam maxime. Non enim perspiciatis.</p>
                </div>
            </article>
        </div>
    </section>

    <section class="yu-section yu-gray" id="chefs">
        <div class="yu-wrap">
            <div class="yu-head">
                <p>CHEFS</p>
                <h3>Our <span class="yu-red">Proffesional</span> Chefs</h3>
            </div>
            <div class="yu-chefs">
                <article>
                    <img src="{{ $pic('tn-chefs-1-3499343984.jpg') }}" alt="Beverly A Richardson">
                    <h4>Beverly A Richardson</h4>
                    <p>Master Chef</p>
                    <p>Pop culture specialist. Evil tv practitioner. Friend of animals everywhere. Creator.</p>
                </article>
                <article>
                    <img src="{{ $pic('tn-chefs-2-1979979270.jpg') }}" alt="Margaret J Otero">
                    <h4>Margaret J Otero</h4>
                    <p>Patissier</p>
                    <p>Gamer. Incurable twitter buff. Communicator. Zombie nerd. Devoted student.</p>
                </article>
                <article>
                    <img src="{{ $pic('tn-chefs-3-1764649936.jpg') }}" alt="Maryln E Walker">
                    <h4>Maryln E Walker</h4>
                    <p>Cook</p>
                    <p>Gamer. Music maven. Hardcore social media ninja. Reader. Beer buff.</p>
                </article>
            </div>
        </div>
    </section>

    <section class="yu-section" id="book">
        <div class="yu-wrap">
            <div class="yu-head">
                <p>Book A Table</p>
                <h2>Book <span class="yu-red">Your Stay</span> With Us</h2>
            </div>
            <div class="yu-book">
                <div class="yu-book-photo" style="background-image: url('{{ $pic('gallery-1-6.jpg') }}')"></div>
                <form class="yu-book-form yu-form" action="#book" method="get">
                    <input type="text" name="name" placeholder="Your Name">
                    <input type="email" name="email" placeholder="Your Email">
                    <input type="text" name="phone" placeholder="Your Phone">
                    <input type="text" name="date" placeholder="Date">
                    <input type="text" name="time" placeholder="Time">
                    <input type="number" name="people" placeholder="# of people">
                    <textarea name="message" rows="4" placeholder="Message"></textarea>
                    <button class="yu-book" type="submit">Book a Table</button>
                </form>
            </div>
        </div>
    </section>

    <section class="yu-section yu-gray" id="gallery">
        <div class="yu-wrap">
            <div class="yu-head">
                <p>GALLERY</p>
                <h2>Check <span class="yu-red">Our Gallery</span></h2>
            </div>
            <div class="yu-gallery">
                <img src="{{ $pic('gallery-1.jpg') }}" alt="Gallery photo 1">
                <img src="{{ $pic('gallery-2.jpg') }}" alt="Gallery photo 2">
                <img src="{{ $pic('gallery-3.jpg') }}" alt="Gallery photo 3">
                <img src="{{ $pic('gallery-4.jpg') }}" alt="Gallery photo 4">
                <img src="{{ $pic('gallery-5.jpg') }}" alt="Gallery photo 5">
                <img src="{{ $pic('gallery-6.jpg') }}" alt="Gallery photo 6">
                <img src="{{ $pic('gallery-7.jpg') }}" alt="Gallery photo 7">
                <img src="{{ $pic('gallery-8.jpg') }}" alt="Gallery photo 8">
            </div>
        </div>
    </section>

    <section class="yu-section" id="contact">
        <div class="yu-wrap">
            <div class="yu-head">
                <p>Contact</p>
                <h2>Need Help? <span class="yu-red">Contact Us</span></h2>
            </div>
            <div class="yu-contact">
                <div class="yu-info">
                    <h4>Our Address</h4>
                    <p>A108 Adam Street, New York, NY 535022</p>
                </div>
                <div class="yu-info">
                    <h4>Email Us</h4>
                    <p>contact@example.com</p>
                </div>
                <div class="yu-info">
                    <h4>Call Us</h4>
                    <p>+1 5589 55488 55</p>
                </div>
                <div class="yu-info">
                    <h4>Opening Hours</h4>
                    <p>Mon-Sat: 11AM - 23PM; Sunday: Closed</p>
                </div>
            </div>
            <form class="yu-form" action="#contact" method="get">
                <input type="text" name="full-name" placeholder="Full Name">
                <input type="email" name="email" placeholder="Email">
                <input type="text" name="subject" placeholder="Subject">
                <textarea name="comment" rows="4" placeholder="Comment"></textarea>
                <button class="yu-book" type="submit">Send Message</button>
            </form>
        </div>
    </section>

    <footer class="yu-footer">
        <div class="yu-footer-row">
            <div>
                <h4>Address</h4>
                <p>A108 Adam Street</p>
                <p>New York, NY 535022 - US</p>
            </div>
            <div>
                <h4>Reservations</h4>
                <p>Phone: +1 5589 55488 55</p>
                <p>Email: info@example.com</p>
            </div>
            <div>
                <h4>Opening Hours</h4>
                <p>Mon-Sat: 11AM - 23PM</p>
                <p>Sunday: Closed</p>
            </div>
            <div>
                <h4>Follow Us</h4>
                <div class="yu-social">
                    <a href="#contact" aria-label="Facebook">f</a>
                    <a href="#contact" aria-label="Instagram">Ig</a>
                    <a href="#contact" aria-label="Twitter">t</a>
                </div>
            </div>
        </div>
        <p class="yu-credit">© All Rights Reserved.</p>
    </footer>
</div>
<script>
    document.querySelector('.yu-burger').addEventListener('click', function () {
        document.querySelector('.yu-header').classList.toggle('is-open');
    });
</script>
@endsection
