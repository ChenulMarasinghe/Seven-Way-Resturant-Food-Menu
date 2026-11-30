<?php
$d = require __DIR__.'/data.php';
$s = $d['site'];
function e($v){ return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function rs($p){ return is_numeric($p) ? 'Rs. '.number_format($p) : 'Rs. '.str_replace('from ','',$p).'+'; }
function img($n){
  $path = __DIR__."/assets/images/$n.jpg";
  $version = is_file($path) ? filemtime($path) : '';
  return "url('assets/images/$n.jpg".($version ? '?v='.$version : '')."')";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($s['name']) ?> | Baththaramulla</title>
<meta name="description" content="Rice, kottu, noodles, mojitos and nightly specials at Seven Way Restaurant, <?= e($s['address']) ?>.">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="fire-atmosphere" aria-hidden="true"></div>
<header class="nav" id="nav">
  <a class="brand" href="#home"><img class="logo" src="assets/images/logo-header.png" alt="Seven Way chef logo"><span class="brand-copy"><span><b class="brand-seven">Seven</b> <b class="brand-way">Way</b></span><small>Restaurant</small></span></a>
  <button class="burger" id="burger" aria-label="Menu"><i></i><i></i></button>
  <nav id="links"><a href="#about">About</a><a href="#menu">Menu</a><a href="#specials">Specials</a><a href="#gallery">Gallery</a><a href="#visit">Visit</a>
  <a class="cta" target="_blank" rel="noopener" href="https://wa.me/<?= ltrim(e($s['tel']),'+') ?>?text=Hi%20Seven%20Way%2C%20I%20would%20like%20to%20order">Order on WhatsApp</a></nav>
</header>

<section class="hero" id="home">
  <div class="hero-bg" style="background-image:<?= img('hero') ?>"></div>
  <div class="hero-in">
    <p class="eyebrow">Baththaramulla</p>
    <h1>Flavour that takes<br>every way to your table</h1>
    <p class="lead">Kottu, rice, noodles, fresh mojitos and special nights, served hot at <?= e($s['address']) ?>.</p>
    <a class="btn gold" href="#menu">View Menu</a><a class="btn ghost" href="#specials">Night Specials</a>
  </div>
  <a href="#about" class="scroll" aria-label="Scroll"><span></span></a>
</section>

<section class="about" id="about">
  <div class="wrap two">
    <div class="photo rv" style="background-image:<?= img('about') ?>"></div>
    <div class="rv">
      <p class="eyebrow dark">Our Kitchen</p>
      <h2>Freshly cooked, every single order</h2>
      <p>At Seven Way Restaurant we cook the favourites Sri Lanka loves: sizzling kottu, fragrant rice, wok-tossed noodles and homestyle rice and curry. From a quick lunch to a family dinner, there is always a plate made for you.</p>
      <div class="stats"><div><b data-n="8">0</b><span>Menu categories</span></div><div><b data-n="40">0</b><span>Dishes &amp; drinks</span></div><div><b data-n="3">0</b><span>Special nights</span></div></div>
    </div>
  </div>
</section>

<section class="menu" id="menu">
  <div class="wrap">
    <p class="eyebrow dark center">The Menu</p><h2 class="center rv">Choose your favourite</h2>
    <div class="tabs" role="tablist">
      <?php foreach($d['menu'] as $i=>$c): ?><button class="tab<?= $i?'':' on' ?>" data-t="<?= e($c['slug']) ?>"><?= e($c['name']) ?></button><?php endforeach; ?>
      <button class="tab veg-tab" data-t="vegetarian">Veg Food</button>
    </div>
    <?php foreach($d['menu'] as $i=>$c): ?>
    <div class="panel<?= $i?'':' on' ?>" id="p-<?= e($c['slug']) ?>">
      <div class="banner" style="background-image:<?= img('cat-'.$c['slug']) ?>"><h3><?= e($c['name']) ?></h3></div>
      <div class="list<?= !empty($c['sizes']) ? ' sized-list' : '' ?>">
        <?php if($c['note'] && empty($c['sizes'])): ?><p class="pnote"><?= e($c['note']) ?></p><?php endif; ?>
        <?php if(!empty($c['sizes'])): ?>
          <div class="size-caption-row"><span>Choose your size</span></div>
          <div class="size-head"><span>Dish</span><span>Normal</span><span>Large</span></div>
        <?php endif; ?>
        <?php if(!empty($c['groups'])): ?>
          <?php foreach($c['groups'] as $group): ?>
            <div class="beverage-group"><h4><?= e($group['name']) ?></h4>
              <?php foreach($group['items'] as $it): ?>
                <div class="row"><span class="nm"><?= e($it[0]) ?></span><span class="dots"></span><span class="pr"><?= rs($it[1]) ?></span></div>
              <?php endforeach; ?>
            </div>
          <?php endforeach; ?>
        <?php else: ?>
        <?php foreach($c['items'] as $it): ?>
          <?php if(!empty($c['sizes'])): ?>
            <div class="row size-row"><span class="nm"><?= e($it[0]) ?></span><span class="pr"><?= rs($it[1]) ?></span><span class="pr"><?= rs($it[2]) ?></span></div>
          <?php else: ?>
            <div class="row"><span class="nm"><?= e($it[0]) ?></span><span class="dots"></span><span class="pr"><?= rs($it[1]) ?></span></div>
          <?php endif; ?>
        <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>
    <?php endforeach; ?>
    <div class="panel veg-panel" id="p-vegetarian">
      <div class="banner" style="background-image:<?= img('cat-rice-curry') ?>"><h3>Vegetarian Favourites</h3></div>
      <div class="list veg-list">
        <?php foreach($d['menu'] as $c): if(empty($c['vegItems'])) continue; ?>
          <?php $vegItems = array_values(array_filter($c['items'] ?? [], fn($item) => in_array($item[0], $c['vegItems'], true))); if(!$vegItems) continue; ?>
          <div class="veg-category">
            <h4><?= e($c['name']) ?></h4>
            <?php if(!empty($c['sizes'])): ?><div class="size-head"><span>Dish</span><span>Normal</span><span>Large</span></div><?php endif; ?>
            <?php foreach($vegItems as $it): ?>
              <?php if(!empty($c['sizes'])): ?>
                <div class="row size-row"><span class="nm"><?= e($it[0]) ?></span><span class="pr"><?= rs($it[1]) ?></span><span class="pr"><?= rs($it[2]) ?></span></div>
              <?php else: ?>
                <div class="row"><span class="nm"><?= e($it[0]) ?></span><span class="dots"></span><span class="pr"><?= rs($it[1]) ?></span></div>
              <?php endif; ?>
            <?php endforeach; ?>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<section class="specials" id="specials">
  <div class="wrap">
    <p class="eyebrow center">Seven Way Specials</p><h2 class="center rv">Specials made for sharing</h2>
    <div class="sgrid">
      <?php foreach($d['specials'] as $sp): ?>
      <article class="sc rv" style="background-image:<?= img($sp['img']) ?>">
        <div class="sc-in"><span class="tag"><?= e($sp['tag']) ?></span><h3><?= e($sp['title']) ?></h3>
        <ul><?php foreach($sp['items'] as $x): ?><li><?= e($x) ?></li><?php endforeach; ?></ul>
        <?php if($sp['price']): ?><b class="sp"><?= e($sp['price']) ?></b><?php endif; ?></div>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="gallery" id="gallery">
  <div class="wrap">
    <p class="eyebrow dark center">Gallery</p><h2 class="center rv">A taste of Seven Way</h2>
    <div class="ggrid">
      <?php for($g=1;$g<=6;$g++): ?><button class="g rv" data-src="assets/images/gallery-<?= $g ?>.jpg" style="background-image:<?= img('gallery-'.$g) ?>" aria-label="Open photo <?= $g ?>"></button><?php endfor; ?>
    </div>
  </div>
</section>

<section class="visit" id="visit">
  <div class="wrap two">
    <div class="rv">
      <p class="eyebrow">Visit Us</p><h2>Come hungry,<br>leave happy</h2>
      <ul class="cl">
        <li><b>Address</b><?= e($s['address']) ?></li>
        <li><b>Hotline</b><a href="tel:<?= e($s['tel']) ?>"><?= e($s['phone']) ?></a></li>
        <li><b>Order on WhatsApp</b><a target="_blank" rel="noopener" href="https://wa.me/<?= ltrim(e($s['tel']),'+') ?>?text=Hi%20Seven%20Way%2C%20I%20would%20like%20to%20order">Send us a message</a></li>
      </ul>
      <a class="btn gold" target="_blank" rel="noopener" href="https://www.google.com/maps/search/?api=1&query=<?= urlencode($s['address'].' Sri Lanka') ?>">Get Directions</a>
    </div>
    <iframe class="rv" loading="lazy" title="Map" src="https://www.google.com/maps?q=<?= urlencode($s['address'].' Sri Lanka') ?>&output=embed"></iframe>
  </div>
</section>

<footer><span>&copy; <?= date('Y') ?> <?= e($s['name']) ?></span><span><?= e($s['address']) ?> &middot; <?= e($s['phone']) ?></span></footer>
<div class="lb" id="lb"><img alt="" id="lbi"></div>
<script src="assets/js/main.js"></script>
</body>
</html>
