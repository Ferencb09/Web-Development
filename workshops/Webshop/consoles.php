<?php
$dir = "";
require_once __DIR__ . '/includes/header.php';
?>

    <?php
require_once __DIR__ . '/includes/db.php';
$stmt = $pdo->query("SELECT * FROM products WHERE category = 2");
$producten = $stmt->fetchAll();

?>

  <div id="middenstuk">
   <h1>Console's </h1>

  <div class="naastelkaar">
 
     <?php foreach ($producten as $product) { ?>
        <div class="product">
            <img src="detail/images/<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>" width="260">
            <h3><?php echo $product['name']; ?></h3>
            <p class="prijs">&euro; <?php echo number_format($product['price'], 2, ',', '.'); ?></p>
            <a class="bekijk-knop" href="detail.php?id=<?= $product['id'] ?>">
            Bekijk
            </a>
        </div>
    <?php } ?>
    </div>
  </div>
   <div id="onderstuk">

<?php require_once __DIR__ . '/includes/footer.php' ?>