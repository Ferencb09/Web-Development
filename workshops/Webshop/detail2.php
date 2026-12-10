<?php
include "includes/db2.php";
$id = $_GET['id'] ?? 0;

$stmt = $pdo->prepare("SELECT * FROM console WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();
$dir = "";
?>
<div id="middenstuk">
<?php include "includes/header.php"; ?>
<div class="content">
<a href="consoles.php">&larr; Back to consoles</a>

<?php if ($product) { ?>
    <div class="detail">
        <img src="detail/images/<?php echo$product['image']; ?>" alt="<?php echo$product['name']; ?> "width= 400px" ?>
        <div class="info">
            <h2><?php echo $product['name']; ?></h2>
            <p class="prijs">&euro; <?php echo number_format($product['price'], 2, ',', '.'); ?></p>
            <div id="beschrijving">
                <p><?php echo $product['description']; ?></p>
            </div>
            <a href="bestellen2.php?id=<?php echo$product['id']; ?>" class="knop">Bestellen</a>
        </div>
    </div>
</div>
<?php } else { ?>
    <p>Dit product bestaat niet.</p>
<?php } ?>
</div>
<div id="onderstuk">
    
<?php include "includes/footer.php"; ?>
</div>