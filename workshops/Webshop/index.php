<?php
$dir = "";
include "includes/db.php";
// Haal alle producten uit de database
$producten = $pdo->query("SELECT * FROM products")->fetchAll();
include "includes/header.php"; ?>


    <div id="middenstuk">
        <div class="category-grid">
            <div class="category-card">
                <a class="entry" href="iphones.php">iPhones</a>
                <a href="iphones.php">
                    <img src="detail/images/iphone15.jpg" alt="iPhones">
                </a>
            </div>

            <div class="category-card">
                <a class="entry" href="consoles.php">Consoles</a>
                <a href="consoles.php">
                    <img src="detail/images/ps5.png" alt="Consoles">
                </a>
            </div>

            <div class="category-card">
                <a class="entry" href="games.php">Games</a>
                <a href="games.php">
                    <img src="detail/images/gta6.png" alt="Games">
                </a>
            </div>
        </div>
    </div>
    <div id="onderstuk">

<?php
include "includes/footer.php";
?>