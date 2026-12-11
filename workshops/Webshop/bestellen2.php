<?php
$dir = "";
include "includes/db.php";
$id = $_GET['id'] ?? 0;

$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();
?>
<?php include "includes/header.php"; ?>

<div id="middenstuk">
<a href="consoles.php">&larr; Terug naar alle sneakers</a>

<?php if ($product) { ?>
    <div class="detail">
        <img src="detail/images/<?php echo$product['image']; ?>" alt="<?php echo$product['name']; ?> "width= 400px" ?>
        <div class="info">
            <h2><?php echo $product['name']; ?></h2>
            <p class="prijs">&euro; <?php echo number_format($product['price'], 2, ',', '.'); ?></p>
            <div id="beschrijving">
                <p><?php echo $product['description']; ?></p>
            </div>
            <a href="bestellen.php?id=<?php echo$product['id']; ?>" class="knop">Bestellen</a>
        </div>
    </div>
</div>
<?php } else { ?>
    <p>Dit product bestaat niet.</p>
<?php } ?>
<div id="onderstuk">

<?php
include "includes/footer.php";
?>