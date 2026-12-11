<?php
require_once __DIR__.'/includes/db.php';
$id=(int)($_GET['id']??0);
require_once __DIR__.'/includes/products.php';
$product=findProduct($pdo,$id);
if (!$product) http_response_code(404);
$pageTitle=$product?$product['name']:'Product niet gevonden'; $dir='';
include __DIR__.'/includes/header.php';
?>
<section class="shell section">
<?php if($product): $back=[0=>'iphones.php',1=>'games.php',2=>'consoles.php'][(int)$product['category']]??'producten.php'; ?>
<div class="breadcrumb"><a href="index.php">Home</a> / <a href="<?= e($back) ?>"><?= e(categoryName($product['category'])) ?></a> / <?= e($product['name']) ?></div>
<div class="detail-layout"><div class="detail-image"><img data-product-image src="<?= e(productImage($product)) ?>" alt="<?= e($product['name']) ?>"><?php imageCredit($product); ?></div>
<div class="detail-copy"><span class="eyebrow"><?= e(categoryName($product['category'])) ?> / TECHVAULT</span><h1><?= e($product['name']) ?></h1><div class="detail-price"><?= euro($product['price']) ?></div><p class="description"><?= nl2br(e($product['description']??'')) ?></p>
<div class="hero-actions"><a class="button primary" href="bestellen.php?id=<?= (int)$product['id'] ?>">Bestellen →</a><button type="button" class="button secondary" data-favorite="<?= (int)$product['id'] ?>" aria-pressed="false" data-favorite-text>♡ Bewaren</button></div><p class="muted">Demo-webshop · er wordt geen echte betaling uitgevoerd.</p></div></div>
<?php else: ?><div class="empty-state"><h1>Product niet gevonden.</h1><a class="button primary" href="producten.php">Terug naar de collectie</a></div><?php endif; ?>
</section>
<?php include __DIR__.'/includes/footer.php'; ?>
