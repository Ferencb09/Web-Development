<?php
require_once __DIR__.'/includes/db.php';
$id=(int)($_GET['id']??0);
$stmt=$pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]); $product=$stmt->fetch();
$success=false; $error=''; $quantity=1;
if(!$product) http_response_code(404);
if($product && $_SERVER['REQUEST_METHOD']==='POST'){
 $quantity=filter_var($_POST['quantity']??null,FILTER_VALIDATE_INT,['options'=>['min_range'=>1,'max_range'=>99]]);
 $payment=$_POST['payment']??'';
 if($quantity===false || !in_array($payment,['iDEAL','PayPal','Creditcard'],true)){$error='Controleer het aantal en de betaalmethode.'; $quantity=1;}
 else {$success=true;}
}
$pageTitle='Bestellen'; $dir=''; include __DIR__.'/includes/header.php';
?>
<section class="shell section checkout">
<div class="breadcrumb"><a href="index.php">Home</a> / Bestellen</div>
<?php if(!$product): ?><div class="empty-state"><h1>Product niet gevonden.</h1><a class="button primary" href="producten.php">Terug naar de collectie</a></div>
<?php elseif($success): ?><div class="confirmation"><span class="success-icon">✓</span><span class="eyebrow">DEMO COMPLETED</span><h1>Bedankt!</h1><p>Je demo-bestelling van <?= (int)$quantity ?> × <?= e($product['name']) ?> is afgerond.</p><strong class="detail-price"><?= euro($product['price']*$quantity) ?></strong><p>Er is niets afgeschreven, opgeslagen of verzonden.</p><a class="button primary" href="index.php">Terug naar home →</a></div>
<?php else: ?><span class="eyebrow">CHECKOUT / 01</span><h1>Jouw bestelling<span>.</span></h1><p class="lead">Rond een testbestelling af. Gebruik geen echte betaalgegevens.</p>
<div class="checkout-grid"><form class="panel order-form" method="post"><h2>Bestelgegevens</h2><?php if($error): ?><p role="alert" class="error"><?= e($error) ?></p><?php endif; ?>
<p class="muted">Dit is een simulatie; persoonlijke gegevens zijn niet nodig.</p>
<label for="quantity">Aantal</label><input id="quantity" name="quantity" type="number" min="1" max="99" value="<?= (int)$quantity ?>" required data-quantity>
<label for="payment">Betaalmethode (simulatie)</label><select name="payment" id="payment" required><option value="iDEAL">iDEAL</option><option value="PayPal">PayPal</option><option value="Creditcard">Creditcard</option></select>
<button class="button primary" type="submit">Demo-bestelling plaatsen →</button><a class="text-link" href="detail.php?id=<?= $id ?>">← Terug naar product</a></form>
<aside class="panel order-summary"><span class="eyebrow">ORDER SUMMARY</span><h2>Overzicht</h2><div class="summary-product"><img src="<?= e(productImage($product)) ?>" alt=""><div><b><?= e($product['name']) ?></b><p><?= euro($product['price']) ?> per stuk</p></div></div><div class="summary-line"><span>Subtotaal</span><strong data-total data-unit="<?= e($product['price']) ?>"><?= euro($product['price']*$quantity) ?></strong></div><p class="muted">Geen echte transactie of verzending.</p></aside></div>
<?php endif; ?></section>
<?php include __DIR__.'/includes/footer.php'; ?>
