<?php
function e($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function euro($value) { return '€ ' . number_format((float)$value, 2, ',', '.'); }
function categoryName($id) { return [0=>'iPhones', 1=>'Games', 2=>'Consoles'][(int)$id] ?? 'Tech'; }
function productImage($product) {
    if (!empty($product['remote_image'])) return $product['remote_image'];
    if (!empty($product['commons_file'])) {
        $file = str_replace(' ', '_', $product['commons_file']);
        $hash = md5($file);
        return 'https://upload.wikimedia.org/wikipedia/commons/thumb/'.$hash[0].'/'.substr($hash,0,2).'/'.rawurlencode($file).'/500px-'.rawurlencode($file);
    }
    return 'detail/images/' . rawurlencode(basename((string)$product['image']));
}
function imageCredit($product) {
    if (!empty($product['image_source'])) { ?>
        <a class="image-credit" href="<?= e($product['image_source']) ?>" target="_blank" rel="noopener noreferrer">Afbeelding: <?= e($product['image_credit']) ?> ↗</a>
    <?php }
}
function productCard($product) { ?>
<article class="product-card" data-product data-name="<?= e($product['name']) ?>" data-price="<?= e($product['price']) ?>" data-id="<?= (int)$product['id'] ?>">
  <div class="product-visual">
    <a href="detail.php?id=<?= (int)$product['id'] ?>"><img loading="lazy" decoding="async" data-product-image src="<?= e(productImage($product)) ?>" alt="<?= e($product['name']) ?>"></a>
    <button class="favorite" type="button" data-favorite="<?= (int)$product['id'] ?>" aria-label="Favoriet toevoegen" aria-pressed="false">♡</button>
  </div>
  <div class="product-body"><span class="eyebrow"><?= e(categoryName($product['category'])) ?></span>
    <h3><a href="detail.php?id=<?= (int)$product['id'] ?>"><?= e($product['name']) ?></a></h3>
    <div class="product-bottom"><strong><?= euro($product['price']) ?></strong><a class="arrow-button" aria-label="Bekijk <?= e($product['name']) ?>" href="detail.php?id=<?= (int)$product['id'] ?>">↗</a></div>
  </div>
</article>
<?php }
