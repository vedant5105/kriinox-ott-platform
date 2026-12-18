<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#09090f">
    <title>KRIINOX OTT PLATFORM</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/kriinox.css') }}">
</head>
<body class="store-body">
<div class="ambient ambient-one"></div><div class="ambient ambient-two"></div>
<header class="topbar">
    <a class="brand" href="/"><span class="brand-mark">K</span><span>KRIINOX <i>OTT PLATFORM</i></span></a>
    <nav class="top-links"><a class="active" href="/">Discover</a><a href="#catalog">Catalog</a><a href="#how">How it works</a></nav>
    <a class="nav-cta" href="#catalog">Explore plans <span>↗</span></a>
</header>
<main>
<section class="hero wrap">
    <div class="hero-copy">
        <div class="eyebrow"><span class="pulse"></span> PREMIUM DIGITAL ACCESS</div>
        <h1>Your next<br><span>watchlist</span> starts here.</h1>
        <p class="hero-sub">A cleaner way to discover premium entertainment plans. Choose a service, explore the available options, and get started.</p>
        <div class="hero-actions"><a class="btn-primary" href="#catalog">Explore catalog <span>→</span></a><a class="text-link" href="#how">How it works <span>↗</span></a></div>
        <div class="trust-row"><div class="avatar-stack"><b>K</b><b>O</b><b>+</b></div><span>One destination. Multiple experiences.</span></div>
    </div>
    <div class="hero-art">
        <div class="art-orbit orbit-a"></div><div class="art-orbit orbit-b"></div>
        <div class="poster poster-back"><span>STREAM</span><b>BEYOND<br>LIMITS</b></div>
        <div class="poster poster-front"><div class="poster-top"><span class="poster-tag">KRIINOX ORIGINAL</span><span>✦</span></div><div class="poster-bottom"><small>THE PREMIUM EXPERIENCE</small><strong>PLAY<br>YOUR<br>WORLD.</strong><em>01 / 04</em></div></div>
        <div class="floating-note"><span class="note-icon">✦</span><span><b>Curated access</b><small>Explore your favorites</small></span></div>
        <div class="hero-glow"></div>
    </div>
</section>
<section class="ticker"><div>DISCOVER MORE <span>✦</span> STREAM YOUR WAY <span>✦</span> PREMIUM MADE SIMPLE <span>✦</span> DISCOVER MORE <span>✦</span> STREAM YOUR WAY <span>✦</span></div></section>
<section class="catalog-section wrap" id="catalog">
    <div class="section-head"><div><div class="eyebrow">THE COLLECTION</div><h2>Find your <span>next favorite.</span></h2><p>Explore services and choose the plan that suits you.</p></div><div class="catalog-count"><b id="visibleCount">07</b><small> SERVICES</small></div></div>
    <div class="catalog-tools"><div class="search-box"><span>⌕</span><input id="productSearch" type="search" placeholder="Search services..." aria-label="Search services"></div><div class="filter-pills"><button class="filter active" data-filter="All">All services</button><button class="filter" data-filter="Entertainment">Entertainment</button><button class="filter" data-filter="Music">Music</button><button class="filter" data-filter="Video">Video</button></div></div>
    <div class="product-grid" id="productGrid">
        <article class="service-card" data-name="Netflix" data-category="Entertainment"><div class="service-visual netflix"><span class="service-symbol">N</span><span class="visual-caption">WATCH WITHOUT LIMITS</span></div><div class="service-info"><div><h3>Netflix</h3><p>Movies, series & originals</p></div><span class="service-arrow">↗</span></div><div class="service-meta"><span>ENTERTAINMENT</span><span class="availability">Explore service</span></div></article>
        <article class="service-card" data-name="Prime Video" data-category="Video"><div class="service-visual prime"><span class="service-symbol">prime</span><span class="visual-caption">MORE TO DISCOVER</span></div><div class="service-info"><div><h3>Prime Video</h3><p>Films, series & exclusives</p></div><span class="service-arrow">↗</span></div><div class="service-meta"><span>VIDEO</span><span class="availability">Explore service</span></div></article>
        <article class="service-card" data-name="JioHotstar" data-category="Entertainment"><div class="service-visual hotstar"><span class="service-symbol">Jio<br>Hotstar</span><span class="visual-caption">A WORLD OF STORIES</span></div><div class="service-info"><div><h3>JioHotstar</h3><p>Entertainment & sports</p></div><span class="service-arrow">↗</span></div><div class="service-meta"><span>ENTERTAINMENT</span><span class="availability">Explore service</span></div></article>
        <article class="service-card" data-name="Spotify" data-category="Music"><div class="service-visual spotify"><span class="service-symbol">◉</span><span class="visual-caption">FEEL EVERY BEAT</span></div><div class="service-info"><div><h3>Spotify</h3><p>Music for every moment</p></div><span class="service-arrow">↗</span></div><div class="service-meta"><span>MUSIC</span><span class="availability">Explore service</span></div></article>
        <article class="service-card" data-name="YouTube Premium" data-category="Video"><div class="service-visual youtube"><span class="service-symbol">▶</span><span class="visual-caption">YOUR VIDEO, YOUR WAY</span></div><div class="service-info"><div><h3>YouTube Premium</h3><p>Enjoy more of what you love</p></div><span class="service-arrow">↗</span></div><div class="service-meta"><span>VIDEO</span><span class="availability">Explore service</span></div></article>
        <article class="service-card" data-name="SonyLIV" data-category="Entertainment"><div class="service-visual sonyliv"><span class="service-symbol">SONY<br><i>LIV</i></span><span class="visual-caption">ENTERTAINMENT REIMAGINED</span></div><div class="service-info"><div><h3>SonyLIV</h3><p>Shows, originals & live sport</p></div><span class="service-arrow">↗</span></div><div class="service-meta"><span>ENTERTAINMENT</span><span class="availability">Explore service</span></div></article>
        <article class="service-card" data-name="ZEE5" data-category="Entertainment"><div class="service-visual zee"><span class="service-symbol">ZEE5</span><span class="visual-caption">LANGUAGES. STORIES. YOU.</span></div><div class="service-info"><div><h3>ZEE5</h3><p>Stories across languages</p></div><span class="service-arrow">↗</span></div><div class="service-meta"><span>ENTERTAINMENT</span><span class="availability">Explore service</span></div></article>
    </div>
    <div class="empty-state" id="emptyState" hidden>No services match your search.</div>
</section>
<section class="how-section" id="how"><div class="wrap how-inner"><div><div class="eyebrow">SIMPLE BY DESIGN</div><h2>Three steps.<br><span>More to enjoy.</span></h2></div><div class="steps"><div class="step"><b>01</b><div><h3>Explore</h3><p>Browse the available digital services.</p></div></div><div class="step"><b>02</b><div><h3>Choose</h3><p>Review plan details and displayed prices.</p></div></div><div class="step"><b>03</b><div><h3>Get started</h3><p>Follow the verified order process when available.</p></div></div></div></div></section>
</main>
<footer class="footer wrap"><a class="brand" href="/"><span class="brand-mark">K</span><span>KRIINOX <i>OTT PLATFORM</i></span></a><span>© <span id="year"></span> KRIINOX. All rights reserved.</span><a href="/admin/pricing-preview" class="admin-preview-link">Reseller preview ↗</a></footer>
<script src="{{ asset('js/kriinox.js') }}"></script>
</body></html>
