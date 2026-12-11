<?php
function e($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function euro($value) { return '€ ' . number_format((float)$value, 2, ',', '.'); }
function categoryName($id) { return [0=>'iPhones', 1=>'Games', 2=>'Consoles'][(int)$id] ?? 'Tech'; }
function productImage($product) { return 'detail/images/' . rawurlencode(basename((string)$product['image'])); }
function productCard($product) { ?>
<article class="product-card" data-product data-name="<?= e($product['name']) ?>" data-price="<?= e($product['price']) ?>" data-id="<?= (int)$product['id'] ?>">
  <div class="product-visual">
    <a href="detail.php?id=<?= (int)$product['id'] ?>"><img loading="lazy" src="<?= e(productImage($product)) ?>" alt="<?= e($product['name']) ?>"></a>
    <button class="favorite" type="button" data-favorite="<?= (int)$product['id'] ?>" aria-label="Favoriet toevoegen" aria-pressed="false">♡</button>
  </div>
  <div class="product-body"><span class="eyebrow"><?= e(categoryName($product['category'])) ?></span>
    <h3><a href="detail.php?id=<?= (int)$product['id'] ?>"><?= e($product['name']) ?></a></h3>
    <div class="product-bottom"><strong><?= euro($product['price']) ?></strong><a class="arrow-button" aria-label="Bekijk <?= e($product['name']) ?>" href="detail.php?id=<?= (int)$product['id'] ?>">↗</a></div>
  </div>
</article>
<?php }
