<?php
require_once __DIR__ . '/includes/db.php';

$dir = "";

$id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    die("Product not found.");
}

$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $quantity = (int)($_POST['quantity'] ?? 0);

    if ($quantity < 1 || $quantity > 99) {
        die("Invalid quantity.");
    }

    $total = $product['price'] * $quantity;
    $success = true;
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="order-page">

    <?php if ($success): ?>

        <h1>Thank you for your purchase!</h1>

        <p>Product: <?= htmlspecialchars($product['name']) ?></p>
        <p>Quantity: <?= $quantity ?></p>
        <p>Total: €<?= number_format($total, 2) ?></p>

        <p>Made by Ferenc Bolkenbaas :).</p>

        <a href="index.php">Back to home</a>

    <?php else: ?>

        <h1>Complete your order</h1>

        <h2><?= htmlspecialchars($product['name']) ?></h2>

        <p>Price: €<?= $product['price'] ?></p>

        <form method="POST">

            <label>Full name</label>
            <input type="text" name="name" required>

            <label>Email</label>
            <input type="email" name="email" required>

            <label>Address</label>
            <input type="text" name="address" required>

            <label>Postal code</label>
            <input type="text" name="postal_code" required>

            <label>City</label>
            <input type="text" name="city" required>

            <label>Quantity</label>
            <input type="number" name="quantity"
                   min="1" max="99" value="1" required>

            <label>Payment method</label>
            <select name="payment">
                <option>iDEAL</option>
                <option>PayPal</option>
                <option>Credit card</option>
                <option>Blowjob ;) (women only!)</option>
            </select>

            <button type="submit">Place order</button>

        </form>

    <?php endif; ?>

</div>

<div id="onderstuk">
<?php require_once __DIR__ . '/includes/footer.php'; ?>