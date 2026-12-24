@extends('templates.base::layouts.master')

@section('head')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Amatic+SC:wght@400;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/vendor/microweber-packages/frontend-assets-libs/mw-icons-mind/line/style.css">
<style>
    body.Yummy .navigation-holder,
    body.Yummy #footer-layout,
    body.Yummy .mw-powered-by { display: none !important; }
    .yu, .yu * { box-sizing: border-box; }
    .yu { color: #000; background: #fff; font-family: "Amatic SC", cursive; font-size: 20px; font-weight: 400; letter-spacing: 1.1px; line-height: 1.45; overflow-x: hidden; }
    .yu a { color: inherit; text-decoration: none; }
    .yu img { max-width: 100%; height: auto; display: block; }
    .yu h1, .yu h2, .yu h3, .yu h4, .yu h5 { font-weight: 700; line-height: 1.5; margin: 0; color: #000; }
    .yu-head h2, .yu-head h3, .yu-call h2, .yu-feats h5, .yu-chefs h4 { font-weight: 600; }
    .yu-red { color: #d53e3e; }
    .yu-wrap { max-width: 1140px; margin: 0 auto; padding: 0 20px; }
    .yu-header { background: #fff; position: sticky; top: 0; z-index: 6; }
    .yu-bar { min-height: 106px; display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 10px 28px 10px 48px; }
    .yu a.yu-word { color: #000; font-size: 20px; font-weight: 600; line-height: 1; white-space: nowrap; padding: 5px 0; }
    .yu a.yu-word span { color: #d53e3e; }
    .yu-nav { display: flex; align-items: center; gap: 0; list-style: none; margin: 0; padding: 0; }
    .yu-nav a { color: #000; font-size: 20px; font-weight: 700; padding: 8px 16px; display: block; }
    .yu-nav a.is-on { font-weight: 700; text-decoration: underline; text-underline-offset: 6px; }
    .yu a.yu-book, .yu button.yu-book { display: inline-flex; align-items: center; justify-content: center; background: #d53e3e; color: #fff; border: 0; border-radius: 33px; font-family: inherit; font-size: 16px; font-weight: 400; letter-spacing: 1.1px; padding: 11px 34px; min-height: 50px; cursor: pointer; }
    .yu-burger { display: none; width: 25px; height: 25px; padding: 0; border: 0; background: transparent; color: rgb(26, 26, 26); align-items: center; justify-content: center; }
    .yu-burger span, .yu-burger span:before, .yu-burger span:after { display: block; width: 22px; height: 2px; background: currentColor; position: relative; }
    .yu-burger span:before, .yu-burger span:after { content: ""; position: absolute; left: 0; }
    .yu-burger span:before { top: -7px; }
    .yu-burger span:after { top: 7px; }
    .yu-hero { background: #eee; height: 800px; display: flex; align-items: center; }
    .yu-hero-grid { max-width: 1140px; margin: 0 auto; padding: 0 28px; width: 100%; display: grid; grid-template-columns: minmax(0, 1.15fr) minmax(0, 0.85fr); gap: 28px; align-items: center; }
    .yu-hero-actions { display: flex; align-items: center; gap: 20px; }
    .yu a.yu-book-hero { width: 106px; height: 98px; padding: 8px 6px; flex-direction: column; line-height: 1.05; gap: 0; white-space: normal; }
    .yu a.yu-hero-play { width: 60px; height: 60px; border-radius: 50%; background: #212529; position: relative; flex: none; }
    .yu a.yu-hero-play:after { content: ""; position: absolute; left: 24px; top: 18px; border-style: solid; border-width: 12px 0 12px 18px; border-color: transparent transparent transparent #fff; }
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
    .yu-call { position: absolute; left: 50%; top: 50%; transform: translate(-50%, -50%); width: min(520px, 88%); background: #fff; color: #000; text-align: center; padding: 28px 20px; }
    .yu-call h4 { color: #000; font-size: 32px; font-weight: 700; }
    .yu-call h2 { color: #000; font-size: 52px; }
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
    .yu a.yu-more { display: inline-flex; align-items: center; justify-content: center; margin-top: 12px; width: 132px; height: 50px; padding: 0; background: #dd5a5a; color: #fff; border-radius: 33px; font-size: 16px; }
    .yu-feats { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 18px; padding-top: 48px; }
    .yu-feats article { background: #fff; text-align: center; padding: 36px 16px 28px; display: flex; flex-direction: column; align-items: center; }
    .yu-badge { width: 64px; height: 64px; color: rgb(213, 62, 62); display: inline-flex; align-items: center; justify-content: center; margin-bottom: 16px; }
    .yu-badge i, .yu-badge i:before { font-family: icomoon; font-style: normal; font-weight: normal; font-size: 32px; line-height: 1; color: rgb(213, 62, 62); }
    .yu-feats h5 { font-size: 24px; margin: 0 0 8px; text-align: center; }
    .yu-feats p { margin: 0; font-size: 20px; text-align: center; }
    .yu-counts { position: relative; background: rgb(94, 94, 94); color: #fff; height: 350px; }
    .yu-counts-row { position: relative; max-width: 1140px; height: 350px; margin: 0 auto; padding: 0 20px; display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); text-align: center; gap: 12px; align-items: center; }
    .yu-counts h2 { color: #fff; font-size: 52px; }
    .yu-counts p { margin: 0; color: #fff; font-size: 20px; font-weight: 700; }
    .yu-tabs { display: flex; flex-wrap: wrap; justify-content: center; gap: 12px; margin: 0 auto 28px; padding: 0; width: fit-content; max-width: 100%; background: transparent; }
    .yu-tab { border: 0; background: transparent; font-family: inherit; font-size: 20px; font-weight: 700; letter-spacing: 1.1px; cursor: pointer; color: #000; padding: 8px 18px; }
    .yu-tab.is-on { color: #d53e3e; text-decoration: underline; text-underline-offset: 4px; background: #fff; border: 1px solid #f0d6d6; border-radius: 50px; }
    .yu-dishes { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 24px; }
    .yu-dish { background: #fbecec; min-width: 0; border-radius: 30px; overflow: visible; }
    .yu-dish-photo { height: 300px; background: transparent center/cover no-repeat; position: relative; border-radius: 30px; }
    .yu-price { position: absolute; right: -10px; top: -30px; width: 130px; height: 130px; padding: 0; border-radius: 50%; background: rgb(213, 62, 62); color: #fff; display: flex; align-items: center; justify-content: center; font-size: 20px; font-weight: 700; }
    .yu-dish-body { padding: 22px 18px 26px; }
    .yu-dish h3 { font-size: 28px; margin-bottom: 8px; }
    .yu-tags { display: flex; flex-wrap: wrap; gap: 10px; }
    .yu-cat { position: absolute; left: 16px; top: 16px; margin: 0; color: #d53e3e; font-weight: 700; }
    .yu-slider { position: relative; }
    .yu-viewport { overflow: hidden; }
    .yu-track { display: flex; width: 100%; transition: transform .35s ease; }
    .yu-slide { flex: 0 0 100%; min-width: 0; }
    .yu-quote { display: grid; grid-template-columns: minmax(0, 1.6fr) minmax(180px, 0.6fr); gap: 28px; align-items: center; padding: 12px 48px; }
    .yu-quote h4 { font-size: 32px; font-weight: 600; margin: 0; }
    .yu-quote h5 { font-size: 28px; font-weight: 600; }
    .yu-quote p { margin: 0; }
    .yu-dots { display: flex; justify-content: center; gap: 8px; margin-top: 18px; }
    .yu-dot { width: 12px; height: 12px; border-radius: 50%; border: 0; background: #ccc; padding: 0; cursor: pointer; }
    .yu-dot.is-on { background: #d53e3e; }
    .yu-prev, .yu-next { position: absolute; top: 38%; width: 42px; height: 42px; border-radius: 50%; border: 0; background: #fff; color: #000; font-size: 22px; cursor: pointer; box-shadow: 0 2px 8px rgba(0,0,0,.12); }
    .yu-prev { left: 0; }
    .yu-next { right: 0; }
    .yu-gal-slide { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 12px; }
    .yu-gal-slide img { width: 100%; aspect-ratio: 1; object-fit: cover; }
    .yu-parties { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); }
    .yu-party { min-height: 560px; background: #222 center/cover no-repeat; color: #fff; position: relative; display: flex; align-items: flex-end; }
    .yu-party:before { content: ""; position: absolute; inset: 0; background: linear-gradient(transparent, rgba(0,0,0,.75)); }
    .yu-party div { position: relative; padding: 32px 28px; }
    .yu-party h3, .yu-party h2, .yu-party p { color: #fff; }
    .yu-party h3 { font-size: 44px; }
    .yu-party h2 { font-size: 52px; display: inline-block; border-bottom: 2px solid #d53e3e; line-height: 1; padding-bottom: 4px; }
    .yu-chefs { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 24px; }
    .yu-chefs article { background: transparent; padding: 0; min-width: 0; }
    .yu-chefs img { width: 100%; max-width: 350px; aspect-ratio: 1; height: auto; object-fit: cover; margin: 0 0 16px; }
    .yu-chefs h4 { font-size: 32px; margin-top: 0; }
    .yu-chefs p { margin: 0; font-size: 20px; font-weight: 600; }
    .yu-book { display: grid; grid-template-columns: minmax(0, 0.7fr) minmax(0, 1.3fr); min-height: 500px; }
    .yu-book-photo { background: #222 center/cover no-repeat; min-height: 320px; }
    .yu-book-form { background: rgba(55, 55, 63, 0.04); padding: 36px 28px; }
    .yu-form { display: grid; gap: 12px; }
    .yu-form input, .yu-form textarea { width: 100%; border: 1px solid #ddd; background: #fff; padding: 14px 16px; font-family: inherit; font-size: 20px; letter-spacing: 1.1px; }
    .yu-footer h4 { color: #fff; font-size: 32px; margin-bottom: 8px; display: flex; align-items: center; gap: 8px; }
    .yu-footer h4 svg { width: 22px; height: 22px; fill: #fff; flex: none; }
    .yu-contact { display: grid; grid-template-columns: 1fr 1fr; gap: 18px; margin-bottom: 28px; }
    .yu-map { width: 100%; height: 420px; object-fit: cover; display: block; margin: 0 0 28px; border: 0; }
    .yu-info { background: #f4f4f4; padding: 30px; display: flex; align-items: center; gap: 18px; }
    .yu-info i, .yu-info i:before { font-family: icomoon; font-style: normal; font-weight: normal; font-size: 24px; line-height: 1; color: #fff; }
    .yu-info i { flex: none; width: 56px; height: 56px; border-radius: 50%; background: rgb(213, 62, 62); display: inline-flex; align-items: center; justify-content: center; }
    .yu-info h4 { font-size: 32px; }
    .yu-info p { margin: 6px 0 0; }
    .yu-footer { background: #1f1f24; color: #fff; padding: 56px 20px 24px; }
    .yu-footer p { margin: 0 0 6px; color: #fff; }
    .yu-footer-row { max-width: 1140px; margin: 0 auto; display: grid; grid-template-columns: 1.1fr 1.2fr 1fr 0.8fr; gap: 22px; }
    .yu-social { display: flex; gap: 10px; margin-top: 8px; }
    .yu-social a { width: 32px; height: 32px; border: 1px solid #fff; border-radius: 50%; color: #fff; display: inline-flex; align-items: center; justify-content: center; }
    .yu-social svg { width: 16px; height: 16px; fill: #fff; }
    .yu-credit { max-width: 1140px; margin: 28px auto 0; color: #fff; font-size: 18px; }
    @media (max-width: 1024px) {
        .yu-hero { height: auto; min-height: 0; padding: 36px 0 48px; }
        .yu-bar { flex-direction: column; justify-content: center; min-height: 0; padding: 16px 16px 12px; }
        .yu-nav { display: none; }
        .yu a.yu-book-nav { display: none; }
        .yu-burger { display: inline-flex; }
        .yu-header.is-open .yu-nav { display: flex; flex-direction: column; align-items: center; width: 100%; padding-bottom: 8px; }
        .yu-hero-grid, .yu-about, .yu-why-grid, .yu-book, .yu-contact, .yu-footer-row { grid-template-columns: 1fr; }
        .yu-feats, .yu-dishes, .yu-parties, .yu-chefs { grid-template-columns: 1fr 1fr; }
        .yu-hero img { margin: 18px auto 0; }
        .yu-about-photo { min-height: 420px; }
        .yu-call h2 { font-size: 36px; }
        .yu-quote, .yu-gal-slide { grid-template-columns: 1fr; }
        .yu-gal-slide img + img { display: none; }
    }
    @media (max-width: 575px) {
        .yu-hero h1 { font-size: 32px; }
        .yu-head h2, .yu-head h3 { font-size: 24.71px; font-weight: 600; }
        .yu-call h2, .yu-counts h2, .yu-party h2 { font-size: 32px; }
        .yu-counts { height: auto; }
        .yu-counts-row { height: auto; grid-template-columns: 1fr; padding: 0 12px; gap: 14px; }
        .yu-why-box h3, .yu-party h3 { font-size: 32px; }
        .yu-feats, .yu-dishes, .yu-parties, .yu-chefs, .yu-footer-row { grid-template-columns: 1fr; }
        .yu-why-box { min-height: 0; }
        .yu-dish-photo { height: 220px; }
        .yu-party { min-height: 420px; }
        .yu a.yu-book-hero { display: block; width: 139px; height: 50px; line-height: 50px; text-align: center; white-space: nowrap; padding: 0; }
        .yu a.yu-book-hero span { display: inline; }
        .yu a.yu-book-hero span + span:before { content: "\00a0"; }
    }
/* mw-menu-close */
.yu-header.is-open .yu-burger { position: relative; }
.yu-header.is-open .yu-burger span { visibility: hidden; }
.yu-header.is-open .yu-burger::before {
    content: "\00d7";
    position: absolute;
    inset: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    color: rgb(26, 26, 26);
    font-size: 32px;
    line-height: 1;
    font-weight: 300;
    pointer-events: none;
}

</style>
@endsection

@section('content')
<div class="edit" rel="content" field="content">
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
                <div class="yu-hero-actions">
                    <a class="yu-book yu-book-hero" href="#book"><span>Book</span><span>a</span><span>Table</span></a>
                    <a class="yu-hero-play" href="https://www.youtube.com/watch?v=LXb3EKWsInQ" aria-label="Play"></a>
                </div>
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
                    <span class="yu-badge"><i class="mw-micon-File-Clipboard" aria-hidden="true"></i></span>
                    <h5>Corporis voluptates officia eiusmod</h5>
                    <p>Consequuntur sunt aut quasi enim aliquam quae harum pariatur laboris nisi ut aliquip</p>
                </article>
                <article>
                    <span class="yu-badge"><i class="mw-micon-Diamond" aria-hidden="true"></i></span>
                    <h5>Ullamco laboris ladore pan</h5>
                    <p>Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt</p>
                </article>
                <article>
                    <span class="yu-badge"><i class="mw-micon-Box-withFolders" aria-hidden="true"></i></span>
                    <h5>Labore consequatur incidid dolore</h5>
                    <p>Aut suscipit aut cum nemo deleniti aut omnis. Doloribus ut maiores omnis facere</p>
                </article>
            </div>
        </div>
    </section>

    <section class="yu-counts">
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
            <div class="yu-slider" data-yu-slider>
                <div class="yu-viewport">
                    <div class="yu-track">
                        <article class="yu-slide yu-quote">
                            <h4>There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour, or randomised words which don't look even slightly believable.</h4>
                            <div>
                                <h5>Wilma Hover</h5>
                                <p>Example Inc.</p>
                                <p>www.example.com</p>
                                <p>Creator</p>
                            </div>
                        </article>
                        <article class="yu-slide yu-quote">
                            <h4>There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour, or randomised words which don't look even slightly believable.</h4>
                            <div>
                                <h5>Hattie Nelson</h5>
                                <p>Example Inc.</p>
                                <p>www.example.com</p>
                                <p>Game Designer</p>
                            </div>
                        </article>
                        <article class="yu-slide yu-quote">
                            <h4>There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour, or randomised words which don't look even slightly believable.</h4>
                            <div>
                                <h5>John Doe</h5>
                                <p>Example Inc.</p>
                                <p>www.example.com</p>
                                <p>Social Media Ninja</p>
                            </div>
                        </article>
                        <article class="yu-slide yu-quote">
                            <h4>There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour, or randomised words which don't look even slightly believable.</h4>
                            <div>
                                <h5>Mark Brown</h5>
                                <p>Example Inc.</p>
                                <p>www.example.com</p>
                                <p>Social Media Ninja</p>
                            </div>
                        </article>
                    </div>
                </div>
                <div class="yu-dots">
                    <button class="yu-dot is-on" type="button" aria-label="Testimonial 1"></button>
                    <button class="yu-dot" type="button" aria-label="Testimonial 2"></button>
                    <button class="yu-dot" type="button" aria-label="Testimonial 3"></button>
                    <button class="yu-dot" type="button" aria-label="Testimonial 4"></button>
                </div>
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
                    <img src="{{ $pic('tn-chefs-1-3499343984.jpg') }}" alt="" width="350" height="350">
                    <h4>Beverly A Richardson</h4>
                    <p>Master Chef</p>
                </article>
                <article>
                    <img src="{{ $pic('tn-chefs-2-1979979270.jpg') }}" alt="" width="350" height="350">
                    <h4>Margaret J Otero</h4>
                    <p>Patissier</p>
                </article>
                <article>
                    <img src="{{ $pic('tn-chefs-3-1764649936.jpg') }}" alt="" width="350" height="350">
                    <h4>Maryln E Walker</h4>
                    <p>Cook</p>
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
            <div class="yu-slider" data-yu-photos>
                <button class="yu-prev" type="button" aria-label="Previous">&#8249;</button>
                <div class="yu-viewport">
                    <div class="yu-gal-slide">
                        <img src="{{ $pic('gallery-1.jpg') }}" alt="Gallery photo 1">
                        <img src="{{ $pic('gallery-2.jpg') }}" alt="Gallery photo 2">
                        <img src="{{ $pic('gallery-3.jpg') }}" alt="Gallery photo 3">
                    </div>
                </div>
                <button class="yu-next" type="button" aria-label="Next">&#8250;</button>
                <div class="yu-dots">
                    <button class="yu-dot is-on" type="button" aria-label="Gallery 1"></button>
                    <button class="yu-dot" type="button" aria-label="Gallery 2"></button>
                    <button class="yu-dot" type="button" aria-label="Gallery 3"></button>
                </div>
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
                    <i class="mw-micon-Map2" aria-hidden="true"></i>
                    <div>
                        <h4>Our Address</h4>
                        <p>A108 Adam Street, New York, NY 535022</p>
                    </div>
                </div>
                <div class="yu-info">
                    <i class="mw-micon-Email" aria-hidden="true"></i>
                    <div>
                        <h4>Email Us</h4>
                        <p>contact@example.com</p>
                    </div>
                </div>
                <div class="yu-info">
                    <i class="mw-micon-Telephone" aria-hidden="true"></i>
                    <div>
                        <h4>Call Us</h4>
                        <p>+1 5589 55488 55</p>
                    </div>
                </div>
                <div class="yu-info">
                    <i class="mw-micon-Network" aria-hidden="true"></i>
                    <div>
                        <h4>Opening Hours</h4>
                        <p>Mon-Sat: 11AM - 23PM; Sunday: Closed</p>
                    </div>
                </div>
            </div>
            <img class="yu-map" alt="Map of A108 Adam Street, New York" src="{{ template_asset('img/map-newyork.jpg') }}">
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
                <h4><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2a7 7 0 0 0-7 7c0 5.25 7 13 7 13s7-7.75 7-13a7 7 0 0 0-7-7zm0 9.5a2.5 2.5 0 1 1 0-5 2.5 2.5 0 0 1 0 5z"/></svg>Address</h4>
                <p>A108 Adam Street</p>
                <p>New York, NY 535022 - US</p>
            </div>
            <div>
                <h4><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6.6 10.8a15 15 0 0 0 6.6 6.6l2.2-2.2a1 1 0 0 1 1-.25 11.4 11.4 0 0 0 3.6.57 1 1 0 0 1 1 1V20a1 1 0 0 1-1 1A17 17 0 0 1 3 7a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1 11.4 11.4 0 0 0 .57 3.6 1 1 0 0 1-.25 1z"/></svg>Reservations</h4>
                <p>Phone: +1 5589 55488 55</p>
                <p>Email: info@example.com</p>
            </div>
            <div>
                <h4><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2a10 10 0 1 0 .01 20.01A10 10 0 0 0 12 2zm1 11V6h-2v7h6v-2h-4z"/></svg>Opening Hours</h4>
                <p>Mon-Sat: 11AM - 23PM</p>
                <p>Sunday: Closed</p>
            </div>
            <div>
                <h4>Follow Us</h4>
                <div class="yu-social">
                    <a href="#contact" aria-label="Facebook"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M14 9h3V6h-3c-2.2 0-4 1.8-4 4v2H8v3h2v7h3v-7h2.6l.4-3H13v-2c0-.6.4-1 1-1z"/></svg></a>
                    <a href="#contact" aria-label="Twitter"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M22 5.8a8.2 8.2 0 0 1-2.4.7 4.1 4.1 0 0 0 1.8-2.3 8.2 8.2 0 0 1-2.6 1 4.1 4.1 0 0 0-7 3.7A11.6 11.6 0 0 1 3 4.9a4.1 4.1 0 0 0 1.3 5.5 4 4 0 0 1-1.9-.5v.1a4.1 4.1 0 0 0 3.3 4 4.1 4.1 0 0 1-1.9.1 4.1 4.1 0 0 0 3.8 2.8A8.2 8.2 0 0 1 2 18.4 11.6 11.6 0 0 0 8.3 20.2c7.5 0 11.6-6.2 11.6-11.6v-.5A8.3 8.3 0 0 0 22 5.8z"/></svg></a>
                    <a href="#contact" aria-label="LinkedIn"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6.5 9H4V20h2.5V9zM5.2 4a1.6 1.6 0 1 0 0 3.2A1.6 1.6 0 0 0 5.2 4zM20 20h-2.5v-5.6c0-1.8-.8-2.4-1.8-2.4s-2 .9-2 2.5V20H11V9h2.4v1.5c.5-.9 1.7-1.8 3.4-1.8 2.2 0 3.2 1.4 3.2 4.1V20z"/></svg></a>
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
    document.querySelectorAll('[data-yu-slider]').forEach(function (root) {
        var track = root.querySelector('.yu-track');
        var slides = root.querySelectorAll('.yu-slide');
        var dots = root.querySelectorAll('.yu-dot');
        var index = 0;
        function go(next) {
            index = (next + slides.length) % slides.length;
            track.style.transform = 'translateX(' + (-index * 100) + '%)';
            dots.forEach(function (dot, dotIndex) {
                dot.classList.toggle('is-on', dotIndex === index);
            });
        }
        var prev = root.querySelector('.yu-prev');
        var next = root.querySelector('.yu-next');
        if (prev) prev.addEventListener('click', function () { go(index - 1); });
        if (next) next.addEventListener('click', function () { go(index + 1); });
        dots.forEach(function (dot, dotIndex) {
            dot.addEventListener('click', function () { go(dotIndex); });
        });
    });
    document.querySelectorAll('[data-yu-photos]').forEach(function (root) {
        var row = root.querySelector('.yu-gal-slide');
        var dots = root.querySelectorAll('.yu-dot');
        var index = 0;
        function go(next) {
            var imgs = Array.prototype.slice.call(row.querySelectorAll('img'));
            index = (next + imgs.length) % imgs.length;
            imgs.forEach(function (img, imgIndex) {
                row.appendChild(imgs[(index + imgIndex) % imgs.length]);
            });
            dots.forEach(function (dot, dotIndex) {
                dot.classList.toggle('is-on', dotIndex === index);
            });
        }
        root.querySelector('.yu-prev').addEventListener('click', function () { go(index - 1); });
        root.querySelector('.yu-next').addEventListener('click', function () { go(index + 1); });
        dots.forEach(function (dot, dotIndex) {
            dot.addEventListener('click', function () { go(dotIndex); });
        });
    });
</script>
<script>
/* mw-menu-close */
(function () {
    var root = document.querySelector('.yu-header');
    var btn = document.querySelector('.yu-burger');
    var nav = document.querySelector('.yu-nav');
    if (!root || !nav) return;
    function isOpen() { return root.classList.contains('is-open'); }
    function closeMenu() {
        root.classList.remove('is-open');
        if (btn) {
            btn.setAttribute('aria-expanded', 'false');
            btn.setAttribute('aria-label', 'Menu');
        }
    }
    root.addEventListener('click', function (event) {
        if (event.target.closest('a')) closeMenu();
    });
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') closeMenu();
    });
    document.addEventListener('click', function (event) {
        if (!isOpen()) return;
        if (root.contains(event.target)) return;
        closeMenu();
    });
    if (btn) {
        btn.addEventListener('click', function () {
            var open = isOpen();
            btn.setAttribute('aria-expanded', open ? 'true' : 'false');
            btn.setAttribute('aria-label', open ? 'Close menu' : 'Menu');
        });
    }
})();
</script>

</div>
@endsection
