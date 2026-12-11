<?php
$dir = "";
require_once __DIR__ . '/includes/db.php';

$id = $_GET['id'] ?? 0;

$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

$back = [
    0 => 'iphones.php',
    1 => 'games.php',
    2 => 'consoles.php'
];

require_once __DIR__ . '/includes/header.php';
?>

<div id="middenstuk">

    <a class="terug-knop" href="<?= $back[$product['category'] ?? -1] ?? 'index.php' ?>">
        &larr; Terug naar producten
    </a>

    <?php if ($product) { ?>

        <div class="product-detail">

            <img src="detail/images/<?= htmlspecialchars($product['image']) ?>"
                 alt="<?= htmlspecialchars($product['name']) ?>">

            <div class="detail-info">

                <h2><?= htmlspecialchars($product['name']) ?></h2>

                <p class="detail-price">
                    &euro; <?= number_format($product['price'], 2, ',', '.') ?>
                </p>

                <p><?= htmlspecialchars($product['description']) ?></p>

                <a class="bestel-knop" href="bestellen.php?id=<?= $product['id'] ?>">
                    Bestellen
                </a>

            </div>

        </div>

    <?php } else { ?>

        <p>Dit product bestaat niet.</p>

    <?php } ?>

</div>

<div id="onderstuk">

<?php require_once __DIR__ . '/includes/footer.php'; ?>