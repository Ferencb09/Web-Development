<?php
// De demo-uitbreiding blijft los van de bestaande SQL-database.
function allProducts($pdo) {
    static $products = null;
    if ($products !== null) return $products;
    $products = $pdo->query("SELECT * FROM products ORDER BY id")->fetchAll(PDO::FETCH_ASSOC);
    $extra = json_decode(file_get_contents(__DIR__.'/extra-products.json'), true) ?: [];
    $ids = []; $names = [];
    foreach ($products as $p) {
        $ids[(int)$p['id']] = true;
        $names[strtolower(trim($p['name']))] = true;
    }
    foreach ($extra as $p) {
        $name = strtolower(trim($p['name']));
        if (isset($ids[$p['id']]) || isset($names[$name])) continue;
        $products[] = $p;
        $ids[$p['id']] = true; $names[$name] = true;
    }
    return $products;
}
function findProduct($pdo, $id) {
    foreach (allProducts($pdo) as $p) if ((int)$p['id'] === (int)$id) return $p;
    return false;
}
