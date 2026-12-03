<?php
$dir = "";
include "includes/db.php";
// Haal alle producten uit de database
$producten = $pdo->query("SELECT * FROM products")->fetchAll();
?>
<?php include "includes/header.php"; ?>


    <div id="middenstuk">
        
        <div class = "productenmenu">
            <div class="entry"><a href= "iphones.php">iPhones</a></div>
            <div class="entry"><a href= "consoles.php">Consoles</a></div>
            <div class="entry"><a href= "games.php">Games</a></div>
        </div>
        <div id="images">
           <a href="iphones.php"> <img src="detail/images/iphone15.jpg" alt="Iphones"> </a>
           <a href="consoles.php"> <img src="detail/images/ps5.png" alt="ps5"> </a>
           <a href="games.php"> <img src="detail/images/gta6.png" alt="ps5"> </a>
        </div>
    </div>
    <div id="onderstuk">

<?php
include "includes/footer.php";
?>