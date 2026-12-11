<?php
require_once __DIR__.'/db.php';
$dir=''; $pageTitle=$catalogTitle;
require_once __DIR__.'/products.php';
$products=allProducts($pdo);
if ($category !== null) $products=array_values(array_filter($products, function($p) use ($category) { return (int)$p['category']===$category; }));
$favorites=isset($_GET['favorites']);
include __DIR__.'/header.php';
?>
<section class="shell section catalog" data-catalog data-favorites-only="<?= $favorites?'1':'0' ?>">
<div class="breadcrumb"><a href="index.php">Home</a> / <?= e($favorites?'Favorieten':$catalogTitle) ?></div>
<span class="eyebrow">EXPLORE THE VAULT</span><h1><?= e($favorites?'Jouw favorieten':$catalogTitle) ?><span>.</span></h1><p class="lead"><?= e($catalogDescription) ?> Prijzen zijn bedoeld voor deze demo.</p>
<div class="filter-bar"><div class="filter-links"><a href="producten.php" <?= $category===null&&!$favorites?'class="active"':'' ?>>Alles</a><a href="iphones.php" <?= $category===0?'class="active"':'' ?>>iPhones</a><a href="games.php" <?= $category===1?'class="active"':'' ?>>Games</a><a href="consoles.php" <?= $category===2?'class="active"':'' ?>>Consoles</a><a href="producten.php?favorites=1" <?= $favorites?'class="active"':'' ?>>♡ Favorieten</a></div><div class="filter-controls"><input type="search" data-search placeholder="Zoek een product..." aria-label="Zoek een product"><select data-sort aria-label="Sorteer producten"><option value="default">Standaard</option><option value="low">Prijs: laag naar hoog</option><option value="high">Prijs: hoog naar laag</option><option value="name">Naam: A–Z</option></select></div></div>
<p class="result-count" data-count aria-live="polite"><?= count($products) ?> producten</p>
<div class="product-grid" data-grid><?php foreach($products as $product) productCard($product); ?></div>
<p class="empty-state" data-empty <?= count($products)?'hidden':'' ?>>Geen producten gevonden. Probeer een andere zoekterm of voeg favorieten toe.</p>
<noscript><p>Schakel JavaScript in voor zoeken, sorteren en favorieten.</p></noscript>
</section>
<?php include __DIR__.'/footer.php'; ?>
