<?php
require 'config.php';

$json = '[{"name":"Tea","price":2.50,"quantity":30},
 {"name":"Milk","price":1.20,"quantity":15}]';

// JSON text to PHP array
$products = json_decode($json, true);

foreach ($products as $p) {
    $name     = $conn->real_escape_string($p['name']);
    $price    = (float) $p['price'];
    $quantity = (int) $p['quantity'];

    $conn->query("INSERT INTO products (name, price, quantity)
                  VALUES ('$name', $price, $quantity)");
}

echo "Products imported";
$conn->close();
