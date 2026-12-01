<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/data.php';
$hasVideo = is_file(__DIR__ . '/assets/resort-drone.mp4') && filesize(__DIR__ . '/assets/resort-drone.mp4') > 1000;
$menuKeys = array_keys($DATA['menu']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e(SITE_NAME) ?> | Luxury by the Sea</title>
<meta name="description" content="Blue Horizon Beach Resort & Villas – sea-view rooms, private pool villas, beachside dining, 360° virtual tour and easy enquiries on WhatsApp.">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,400;0,500;0,600;1,400&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="loader" id="loader"><div><span class="loader-logo">BLUE HORIZON</span><small>BEACH RESORT &amp; VILLAS</small><i></i></div></div>
<div class="progress" id="progress"></div>

<div class="topbar">🌴 A PRIVATE COASTAL ESCAPE &nbsp;·&nbsp; <a href="tel:+<?= e(OWNER_WHATSAPP) ?>"><?= e(RESORT_PHONE_DISPLAY) ?></a></div>

<!-- ================= HEADER ================= -->
<header id="header">
  <nav class="nav">
    <a href="#home" class="brand">BLUE HORIZON<small>BEACH RESORT &amp; VILLAS</small></a>
    <div class="navlinks" id="navlinks">
      <a href="#about">Resort</a>
      <a href="#rooms">Stay</a>
      <a href="#views">Views</a>
      <a href="#dining">Food</a>
      <a href="#experiences">Experiences</a>
      <a href="#tour">360° Tour</a>
      <a href="#gallery">Gallery</a>
      <a href="#contact">Contact</a>
      <span class="auth-slot" id="authSlot"><button class="btn gold sm" id="loginBtn" type="button">Guest Login</button></span>
      <a href="#enquiry" class="btn sm">Book / Enquire</a>
    </div>
    <button class="menu-btn" id="menuBtn" aria-label="Open menu">☰</button>
  </nav>
</header>

<main>
<!-- ================= HERO ================= -->
<section class="hero" id="home">
  <div class="hero-media">
    <img src="<?= e(img('1571896349842-33c89424de2d', 2000)) ?>" alt="Blue Horizon beach resort">
    <?php if ($hasVideo): ?><video autoplay muted loop playsinline><source src="assets/resort-drone.mp4" type="video/mp4"></video><?php endif; ?>
  </div>
  <div class="hero-content">
    <div class="eyebrow">A world away from the everyday</div>
    <h1>Find your own<br><em>blue horizon.</em></h1>
    <p>Sea-view rooms, private pool villas, fresh coastal food and slow, sun-soaked days. Tell us your dates and we'll take care of the rest.</p>
    <div class="hero-actions">
      <a href="#rooms" class="btn gold">Explore our stays</a>
      <a href="#tour" class="btn outline">Take the 360° tour</a>
    </div>
  </div>
  <div class="hero-bottom"><span>Rooms · Villas · Dining</span><span>Stay · Explore · Unwind</span></div>
</section>

<!-- quick availability strip -->
<form class="strip" id="stripForm">
  <div class="field"><label for="sIn">Check in</label><input id="sIn" type="date" required></div>
  <div class="field"><label for="sOut">Check out</label><input id="sOut" type="date" required></div>
  <div class="field"><label for="sGuests">Guests</label>
    <select id="sGuests"><?php foreach ($DATA['guestOptions'] as $g): ?><option value="<?= e($g) ?>" <?= $g === '2' ? 'selected' : '' ?>><?= e($g) ?> guest<?= $g === '1' ? '' : 's' ?></option><?php endforeach; ?></select></div>
  <div class="field"><label for="sRoom">Stay</label>
    <select id="sRoom"><?php foreach ($DATA['rooms'] as $r): ?><option><?= e($r['name']) ?></option><?php endforeach; ?></select></div>
  <button class="btn" type="submit">Check availability ↗</button>
</form>

<!-- ================= ABOUT ================= -->
<section class="section" id="about">
  <div class="inner two">
    <div class="about-photo reveal-left"><img src="<?= e(img('1566073771259-6a8506099945', 1100)) ?>" alt="Resort pool and building"></div>
    <div class="reveal-right">
      <div class="kicker">Welcome to Blue Horizon</div>
      <h2>Where every stay<br>feels like a discovery.</h2>
      <p class="lead">Thoughtfully designed rooms, private villas and warm, genuine hospitality – right on the beach. Whether it's a honeymoon, a family holiday or a quiet weekend, we make it effortless.</p>
      <ul class="ticks">
        <li>Sea-view rooms &amp; private pool villas</li>
        <li>Multi-cuisine restaurant &amp; beachside grill</li>
        <li>Infinity pool, spa and water sports</li>
        <li>Free Wi-Fi, parking and 24×7 front desk</li>
      </ul>
      <a href="#enquiry" class="btn">Send an enquiry ↗</a>
    </div>
  </div>
  <div class="inner stats">
    <div class="stat reveal"><b data-count="30">0</b><span>Rooms &amp; villas</span></div>
    <div class="stat reveal d1"><b data-count="4">0</b><span>Resort views</span></div>
    <div class="stat reveal d2"><b data-count="50">0</b><span>Menu dishes</span></div>
    <div class="stat reveal d3"><b data-count="24">0</b><span>Hours service</span></div>
  </div>
</section>

<!-- ================= ROOMS ================= -->
<section class="section light" id="rooms">
  <div class="inner">
    <div class="head reveal"><div class="kicker">Stay your way</div><h2>Rooms made for unwinding.</h2>
      <p>Pick a stay to see its photos and amenities, or send an enquiry right away.</p></div>
    <div class="room-grid">
    <?php foreach ($DATA['rooms'] as $i => $r): ?>
      <article class="room reveal <?= $i ? 'd' . $i : '' ?>">
        <div class="room-img"><img src="<?= e($r['photos'][0]) ?>" alt="<?= e($r['name']) ?>"><span class="label"><?= e($r['tag']) ?></span></div>
        <div class="room-info">
          <h3><?= e($r['name']) ?></h3>
          <p><?= e($r['desc']) ?></p>
          <div class="chips"><?php foreach (array_slice($r['amenities'], 0, 4) as $a): ?><span><?= e($a) ?></span><?php endforeach; ?></div>
          <div class="room-meta"><span>👥 <?= e($r['guests']) ?></span><span>📐 <?= e($r['size']) ?></span></div>
          <div class="room-price">From <b>₹<?= number_format($r['price']) ?></b> / night <small>(sample price)</small></div>
          <div class="room-actions">
            <button class="btn sm" type="button" data-room-view="<?= $i ?>">View photos</button>
            <button class="btn gold sm" type="button" data-choose-room="<?= e($r['name']) ?>">Enquire</button>
          </div>
        </div>
      </article>
    <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ================= VIEWS ================= -->
<section class="section dark" id="views">
  <div class="inner">
    <div class="head reveal"><div class="kicker">Choose your view</div><h2>Every window has a story.</h2>
      <p>From sunrise over the sea to golden-hour on the deck – see what you'll wake up to.</p></div>
    <div class="tabs reveal" id="viewTabs">
      <?php foreach ($DATA['views'] as $i => $v): ?><button type="button" class="tab <?= $i === 0 ? 'active' : '' ?>" data-view="<?= $i ?>"><?= e($v['label']) ?></button><?php endforeach; ?>
    </div>
    <div class="view-stage reveal" id="viewStage">
      <img id="viewImg" src="<?= e($DATA['views'][0]['img']) ?>" alt="<?= e($DATA['views'][0]['label']) ?>">
      <div class="view-copy"><h3 id="viewTitle"><?= e($DATA['views'][0]['title']) ?></h3><p id="viewText"><?= e($DATA['views'][0]['text']) ?></p>
        <button class="btn gold" type="button" id="viewEnquire">Enquire for this view ↗</button></div>
    </div>
  </div>
</section>

<!-- ================= DINING ================= -->
<section class="section" id="dining">
  <div class="inner">
    <div class="head reveal"><div class="kicker">Taste of the coast</div><h2>Food &amp; dining.</h2>
      <p>Fresh seafood, Andhra specials and global favourites – cooked by our chefs, served by the sea.</p></div>

    <div class="carousel reveal" id="foodCarousel">
      <div class="car-track">
        <?php foreach ($DATA['dishes'] as $dsh): ?>
        <div class="car-slide"><img src="<?= e($dsh['img']) ?>" alt="<?= e($dsh['name']) ?>"><div class="car-copy"><h3><?= e($dsh['name']) ?></h3><p><?= e($dsh['desc']) ?></p></div></div>
        <?php endforeach; ?>
      </div>
      <button class="car-btn prev" type="button" aria-label="Previous">‹</button>
      <button class="car-btn next" type="button" aria-label="Next">›</button>
      <div class="car-dots"></div>
    </div>

    <div class="menu-box reveal">
      <div class="tabs" id="menuTabs">
        <?php foreach ($menuKeys as $i => $k): ?><button type="button" class="tab <?= $i === 0 ? 'active' : '' ?>" data-menu="<?= $i ?>"><?= e($k) ?></button><?php endforeach; ?>
      </div>
      <?php foreach ($menuKeys as $i => $k): ?>
      <div class="menu-panel <?= $i === 0 ? 'active' : '' ?>" data-panel="<?= $i ?>">
        <?php foreach ($DATA['menu'][$k] as [$n, $desc, $price, $veg]): ?>
        <div class="dish"><span class="dot <?= $veg ? 'veg' : 'nonveg' ?>" title="<?= $veg ? 'Vegetarian' : 'Non-vegetarian' ?>"></span>
          <div><b><?= e($n) ?></b><small><?= e($desc) ?></small></div><em>₹<?= number_format($price) ?></em></div>
        <?php endforeach; ?>
      </div>
      <?php endforeach; ?>
      <div class="timings">
        <?php foreach ($DATA['dining_hours'] as [$m, $t]): ?><div><b><?= e($m) ?></b><span><?= e($t) ?></span></div><?php endforeach; ?>
      </div>
      <p class="note">🟢 Veg &nbsp; 🔴 Non-veg &nbsp;·&nbsp; Sample menu &amp; prices. Choose a meal plan in the enquiry form, or ask for a custom menu for groups and events.</p>
    </div>
  </div>
</section>

<!-- ================= EXPERIENCES ================= -->
<section class="section dark" id="experiences">
  <div class="inner">
    <div class="head reveal"><div class="kicker">Make the most of your stay</div><h2>Little moments. Lasting memories.</h2></div>
    <div class="exp-grid">
      <?php foreach ($DATA['experiences'] as $i => $x): ?>
      <article class="exp reveal <?= $i % 3 ? 'd' . ($i % 3) : '' ?>"><img src="<?= e($x['img']) ?>" alt="<?= e($x['name']) ?>"><div><h3><?= e($x['name']) ?></h3><p><?= e($x['text']) ?></p></div></article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ================= 360 TOUR ================= -->
<section class="section" id="tour">
  <div class="inner">
    <div class="head reveal"><div class="kicker">Explore before you arrive</div><h2>360° virtual tour.</h2>
      <p>Drag to look around the beach, pool and sunset deck. Scroll or pinch to zoom.</p></div>
    <div class="tour reveal" id="tourBox">
      <canvas id="pano" width="960" height="540"></canvas>
      <div class="tour-ui">
        <button class="chip active" data-scene="beach" type="button">🏖 Beach</button>
        <button class="chip" data-scene="pool" type="button">🏊 Pool</button>
        <button class="chip" data-scene="sunset" type="button">🌅 Sunset deck</button>
        <button class="chip active" id="autoBtn" type="button">⏯ Auto-rotate</button>
        <button class="chip" id="fsBtn" type="button">⛶ Full screen</button>
      </div>
      <div class="tour-hint">✋ Drag to look around</div>
    </div>
    <p class="note center">This is an illustrated demo tour. Save real 360° photos as <code>assets/beach.jpg</code>, <code>assets/pool.jpg</code>, <code>assets/sunset.jpg</code> (equirectangular) and they load automatically.</p>
  </div>
</section>

<!-- ================= GALLERY ================= -->
<section class="section light" id="gallery">
  <div class="inner">
    <div class="head reveal"><div class="kicker">A glimpse of your stay</div><h2>Gallery.</h2></div>
    <div class="filters reveal" id="galFilters">
      <button class="chip dark active" data-f="all" type="button">All</button><button class="chip dark" data-f="resort" type="button">Resort</button><button class="chip dark" data-f="rooms" type="button">Rooms</button><button class="chip dark" data-f="dining" type="button">Dining</button><button class="chip dark" data-f="views" type="button">Views</button>
    </div>
    <div class="gallery" id="galGrid">
      <?php foreach ($DATA['gallery'] as $g): ?><figure data-c="<?= e($g['cat']) ?>"><img loading="lazy" src="<?= e($g['src']) ?>" alt="<?= e($g['cap']) ?>"><figcaption><?= e($g['cap']) ?></figcaption></figure><?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ================= REVIEWS ================= -->
<section class="section testi">
  <div class="inner">
    <div class="kicker center">Guest love</div>
    <div class="quotes" id="quotes">
      <?php foreach ($DATA['reviews'] as $i => [$q, $by]): ?><blockquote class="<?= $i === 0 ? 'show' : '' ?>"><p><?= e($q) ?></p><cite><?= e($by) ?></cite></blockquote><?php endforeach; ?>
    </div>
    <div class="dots" id="quoteDots"></div>
  </div>
</section>

<!-- ================= ENQUIRY ================= -->
<section class="section" id="enquiry">
  <div class="inner">
    <div class="head reveal"><div class="kicker">Plan your escape</div><h2>Book or enquire.</h2>
      <p>Send your dates and preferences. Your enquiry goes straight to our team on WhatsApp and we'll reply with availability and rates.</p></div>
    <div class="enq-layout">
      <aside class="enq-aside reveal-left">
        <div class="kicker">Blue Horizon Beach Resort</div>
        <h3>Your next stay starts with a message.</h3>
        <div class="contact-line"><span>📞</span><div><b>Call / WhatsApp</b><a href="tel:+<?= e(OWNER_WHATSAPP) ?>"><?= e(RESORT_PHONE_DISPLAY) ?></a></div></div>
        <div class="contact-line"><span>✉️</span><div><b>Email</b><a href="mailto:<?= e(RESORT_EMAIL) ?>"><?= e(RESORT_EMAIL) ?></a></div></div>
        <div class="contact-line"><span>📍</span><div><b>Address</b><?= e(RESORT_ADDRESS) ?></div></div>
        <div class="contact-line"><span>🕘</span><div><b>Check-in / out</b>Check-in 12:00 PM · Check-out 11:00 AM</div></div>
        <div class="lock-note" id="lockNote"><b>Sign in to send an enquiry.</b><br>It only takes a few seconds – just your name, mobile and a password.<br><button class="btn gold sm" type="button" data-open-login>Login / Sign up</button></div>
      </aside>

      <div class="reveal-right">
        <form class="enq-form" id="enqForm" novalidate>
          <div class="field"><label for="eName">Full name</label><input id="eName" name="name" required maxlength="80" placeholder="Your full name" autocomplete="name"></div>
          <div class="field"><label for="ePhone">Mobile number</label><input id="ePhone" name="phone" required inputmode="tel" placeholder="98765 43210" autocomplete="tel"></div>
          <div class="field"><label for="eIn">Check-in date</label><input id="eIn" name="checkin" type="date" required></div>
          <div class="field"><label for="eOut">Check-out date</label><input id="eOut" name="checkout" type="date" required></div>
          <div class="field"><label for="eGuests">Guests</label>
            <select id="eGuests" name="guests"><?php foreach ($DATA['guestOptions'] as $g): ?><option value="<?= e($g) ?>" <?= $g === '2' ? 'selected' : '' ?>><?= e($g) ?> guest<?= $g === '1' ? '' : 's' ?></option><?php endforeach; ?></select></div>
          <div class="field"><label for="eRoom">Stay</label>
            <select id="eRoom" name="room"><?php foreach ($DATA['rooms'] as $r): ?><option><?= e($r['name']) ?></option><?php endforeach; ?></select></div>
          <div class="field"><label for="eMeal">Meal plan</label>
            <select id="eMeal" name="meal"><?php foreach ($DATA['mealPlans'] as $m): ?><option><?= e($m) ?></option><?php endforeach; ?></select></div>
          <div class="field"><label for="eEmail">Email (optional)</label><input id="eEmail" name="email" type="email" placeholder="you@example.com" autocomplete="email"></div>
          <div class="field full"><label for="eMsg">Special requests</label><textarea id="eMsg" name="message" maxlength="1000" placeholder="Anniversary decoration, airport pickup, food preferences…"></textarea></div>
          <div class="full">
            <button class="btn block" type="submit" id="enqBtn">Send enquiry to WhatsApp ↗</button>
            <div class="status" id="enqStatus" role="status"></div>
            <p class="note">By sending, you agree that we may contact you on this number about your enquiry.</p>
          </div>
        </form>
        <div class="success-box" id="successBox" hidden>
          <div class="tick">✓</div>
          <h3>Enquiry received!</h3>
          <p>Your reference: <b id="refCode">—</b></p>
          <p id="waLine"></p>
          <a class="btn gold" id="waBtn" href="#" target="_blank" rel="noopener" hidden>Send on WhatsApp now ↗</a>
          <button class="btn sm outline-dark" type="button" id="againBtn">Send another enquiry</button>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ================= CONTACT / MAP ================= -->
<section class="section dark" id="contact">
  <div class="inner two">
    <div class="reveal-left">
      <div class="kicker">Find us</div><h2>Come visit.</h2>
      <p class="lead"><?= e(RESORT_ADDRESS) ?></p>
      <p class="lead">📞 <a href="tel:+<?= e(OWNER_WHATSAPP) ?>"><?= e(RESORT_PHONE_DISPLAY) ?></a><br>✉️ <a href="mailto:<?= e(RESORT_EMAIL) ?>"><?= e(RESORT_EMAIL) ?></a></p>
      <a class="btn gold" target="_blank" rel="noopener" href="https://www.google.com/maps/search/?api=1&query=<?= rawurlencode(MAP_QUERY) ?>">Get directions ↗</a>
    </div>
    <div class="map reveal-right"><iframe title="Resort location map" loading="lazy" referrerpolicy="no-referrer-when-downgrade" src="https://maps.google.com/maps?q=<?= rawurlencode(MAP_QUERY) ?>&output=embed"></iframe></div>
  </div>
</section>
</main>

<!-- ================= FOOTER ================= -->
<footer>
  <div class="footer-main">
    <div><a href="#home" class="brand">BLUE HORIZON<small>BEACH RESORT &amp; VILLAS</small></a>
      <p>Sea-view rooms, private villas and beachside dining. Your calm, sun-soaked escape.</p></div>
    <div class="flinks"><b>Explore</b><a href="#rooms">Rooms &amp; Villas</a><a href="#views">Views</a><a href="#dining">Food</a><a href="#tour">360° Tour</a><a href="#gallery">Gallery</a></div>
    <div class="flinks"><b>Contact</b><a href="tel:+<?= e(OWNER_WHATSAPP) ?>"><?= e(RESORT_PHONE_DISPLAY) ?></a><a href="mailto:<?= e(RESORT_EMAIL) ?>"><?= e(RESORT_EMAIL) ?></a><span><?= e(RESORT_ADDRESS) ?></span></div>
  </div>
  <div class="copyright"><span>© <span id="year"></span> <?= e(SITE_NAME) ?></span><a href="admin.php">Staff login</a></div>
</footer>

<a class="wa-float" id="waFloat" href="#" target="_blank" rel="noopener" aria-label="Chat on WhatsApp" title="Chat on WhatsApp">💬</a>
<button class="to-top" id="toTop" aria-label="Back to top" type="button">↑</button>
<div class="toast" id="toast" role="status"></div>

<!-- ============ LOGIN / SIGN-UP MODAL ============ -->
<div class="modal" id="authModal" role="dialog" aria-modal="true" aria-labelledby="authTitle">
  <div class="modal-card narrow">
    <button class="close" type="button" data-close aria-label="Close">×</button>
    <div class="kicker">Guest access</div>
    <h3 id="authTitle">Welcome</h3>
    <div class="tabs small">
      <button class="tab active" type="button" data-auth="login">Login</button>
      <button class="tab" type="button" data-auth="register">Sign up</button>
    </div>
    <form id="loginForm" class="modal-form">
      <div class="field"><label for="lPhone">Mobile number</label><input id="lPhone" name="phone" inputmode="tel" required placeholder="98765 43210" autocomplete="tel"></div>
      <div class="field"><label for="lPass">Password</label><input id="lPass" name="password" type="password" required autocomplete="current-password"></div>
      <button class="btn block" type="submit">Login</button>
    </form>
    <form id="registerForm" class="modal-form" hidden>
      <div class="field"><label for="rName">Full name</label><input id="rName" name="name" required maxlength="80" autocomplete="name"></div>
      <div class="field"><label for="rPhone">Mobile number</label><input id="rPhone" name="phone" inputmode="tel" required placeholder="98765 43210" autocomplete="tel"></div>
      <div class="field"><label for="rPass">Create password (min 6 characters)</label><input id="rPass" name="password" type="password" required minlength="6" autocomplete="new-password"></div>
      <button class="btn gold block" type="submit">Create account</button>
    </form>
    <div class="status" id="authStatus" role="status"></div>
  </div>
</div>

<!-- ============ ROOM PHOTOS MODAL ============ -->
<div class="modal" id="roomModal" role="dialog" aria-modal="true" aria-label="Room details">
  <div class="modal-card wide">
    <button class="close" type="button" data-close aria-label="Close">×</button>
    <div class="kicker">Accommodation</div><h3 id="rmTitle"></h3>
    <p id="rmDesc" class="lead"></p>
    <div class="chips" id="rmAmen"></div>
    <div class="photo-grid" id="rmPhotos"></div>
    <div class="modal-actions"><span id="rmPrice"></span><button class="btn gold" type="button" id="rmEnquire">Enquire for this stay ↗</button></div>
  </div>
</div>

<!-- ============ LIGHTBOX ============ -->
<div class="lightbox" id="lightbox"><button class="lb-close" type="button" aria-label="Close">×</button><button class="lb-nav lb-prev" type="button" aria-label="Previous">‹</button><img alt=""><p></p><button class="lb-nav lb-next" type="button" aria-label="Next">›</button></div>

<script>
window.SITE = {
  owner: <?= json_encode(OWNER_WHATSAPP) ?>,
  rooms: <?= json_encode($DATA['rooms'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>,
  views: <?= json_encode($DATA['views'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>
};
</script>
<script src="js/panorama.js"></script>
<script src="js/app.js"></script>
</body>
</html>
