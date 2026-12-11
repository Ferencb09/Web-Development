<?php
require_once __DIR__.'/includes/db.php';
$pageTitle='Home'; $dir='';
require_once __DIR__.'/includes/products.php';
$all=allProducts($pdo);
$featured=[];
foreach ([0,2,1] as $cat) {
    $items=array_values(array_filter($all,function($p) use ($cat){return (int)$p['category']===$cat;}));
    $featured=array_merge($featured,array_slice(array_reverse($items),0,$cat===1?4:2));
}
include __DIR__.'/includes/header.php';
?>
<section class="shell hero">
<div class="hero-copy"><span class="eyebrow"><span class="live-dot"></span> DE WERELD VAN TECHVAULT</span>
<h1>Upgrade<br>your <span>world.</span></h1>
<p>Van jouw volgende iPhone tot een compleet nieuwe gaming-ervaring. Ontdek technologie die bij je past.</p>
<div class="hero-actions"><a class="button primary" href="producten.php">Ontdek de collectie <span>→</span></a><a class="button secondary" href="games.php">Bekijk games</a></div>
<div class="hero-meta"><span>01 / SMARTPHONES</span><span>02 / CONSOLES</span><span>03 / GAMES</span></div></div>
<div class="hero-art"><div class="orbit orbit-one"></div><div class="orbit orbit-two"></div><span class="hero-number">01</span><img src="detail/images/iphone15.jpg" alt="iPhone 15"><div class="art-label"><small>THE TECH COLLECTION</small><b>Find your next upgrade.</b></div></div>
</section>
<div class="shell perks"><div><b>01.</b><span>Alles op één plek<small><?= count($all) ?> producten in drie categorieën</small></span></div><div><b>02.</b><span>Jouw favorieten<small>Bewaar je volgende upgrade</small></span></div><div><b>03.</b><span>Eenvoudig bestellen<small>Veilige demo zonder betaling</small></span></div></div>
<section class="shell section"><div class="section-head"><div><span class="eyebrow">SHOP BY CATEGORY</span><h2>Wat zoek je?</h2></div><a class="text-link" href="producten.php">Bekijk alles →</a></div>
<div class="category-grid">
<?php foreach([['iPhones','Jouw dagelijkse upgrade','iphone15.jpg','iphones.php','01'],['Consoles','Speel op jouw manier','ps5.png','consoles.php','02'],['Games','Ontdek nieuwe werelden','gta6.png','games.php','03']] as $c): ?>
<a class="category-card" href="<?= e($c[3]) ?>"><span class="category-number"><?= e($c[4]) ?> / COLLECTION</span><img loading="lazy" src="detail/images/<?= e($c[2]) ?>" alt=""><div><h3><?= e($c[0]) ?></h3><p><?= e($c[1]) ?></p></div><span class="arrow-button">↗</span></a>
<?php endforeach; ?>
</div></section>
<section class="shell section"><div class="section-head"><div><span class="eyebrow">THE COLLECTION</span><h2>Ontdek de producten</h2></div><a class="text-link" href="producten.php">Alle producten →</a></div><div class="product-grid"><?php foreach($featured as $product) productCard($product); ?></div></section>
<section class="shell section"><div class="promo"><span class="eyebrow">NEXT LEVEL</span><h2>Game on. <span>Level up.</span></h2><p>Ontdek de games en consoles in onze collectie.</p><a class="button primary" href="consoles.php">Bekijk consoles →</a></div></section>
<?php include __DIR__.'/includes/footer.php'; ?>
