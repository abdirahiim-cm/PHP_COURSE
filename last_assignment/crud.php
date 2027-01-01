<?php
require 'config.php';

// Makes text safe before it is put inside SQL
function clean($conn, $key) {
    return $conn->real_escape_string(trim($_POST[$key] ?? ''));
}

// CREATE
function CreateProduct($conn) {
    $name     = clean($conn, 'name');
    $category = clean($conn, 'category');
    $price    = (float) ($_POST['price'] ?? 0);
    $quantity = (int) ($_POST['quantity'] ?? 0);

    if ($name == '') {
        return ['status' => false, 'message' => 'Name is required'];
    }
    if ($price <= 0) {
        return ['status' => false, 'message' => 'Price must be more than 0'];
    }
    if ($quantity < 0) {
        return ['status' => false, 'message' => 'Quantity cannot be less than 0'];
    }

    $check = $conn->query("SELECT id FROM products WHERE name = '$name'");
    if ($check->num_rows > 0) {
        return ['status' => false, 'message' => 'Product already exists'];
    }

    $sql = "INSERT INTO products (name, category, price, quantity)
            VALUES ('$name', '$category', $price, $quantity)";

    if ($conn->query($sql)) {
        return ['status' => true, 'message' => 'Product added successfully',
                'data' => ['id' => $conn->insert_id]];
    }
    return ['status' => false, 'message' => 'Insert failed'];
}

// UPDATE
function UpdateProduct($conn) {
    $id       = (int) ($_POST['id'] ?? 0);
    $name     = clean($conn, 'name');
    $category = clean($conn, 'category');
    $price    = (float) ($_POST['price'] ?? 0);
    $quantity = (int) ($_POST['quantity'] ?? 0);

    if ($id == 0 || $name == '') {
        return ['status' => false, 'message' => 'ID and name are required'];
    }
    if ($price <= 0) {
        return ['status' => false, 'message' => 'Price must be more than 0'];
    }
    if ($quantity < 0) {
        return ['status' => false, 'message' => 'Quantity cannot be less than 0'];
    }

    $check = $conn->query("SELECT id FROM products WHERE id = $id");
    if ($check->num_rows == 0) {
        return ['status' => false, 'message' => 'Product not found'];
    }

    $sql = "UPDATE products SET name = '$name', category = '$category',
            price = $price, quantity = $quantity WHERE id = $id";

    if ($conn->query($sql)) {
        return ['status' => true, 'message' => 'Product updated successfully'];
    }
    return ['status' => false, 'message' => 'Update failed'];
}

// DELETE
function DeleteProduct($conn) {
    $id = (int) ($_POST['id'] ?? 0);

    $check = $conn->query("SELECT id FROM products WHERE id = $id");
    if ($check->num_rows == 0) {
        return ['status' => false, 'message' => 'Product not found'];
    }

    if ($conn->query("DELETE FROM products WHERE id = $id")) {
        return ['status' => true, 'message' => 'Product deleted'];
    }
    return ['status' => false, 'message' => 'Delete failed'];
}

// READ one by ID
function readone($conn) {
    $id = (int) ($_POST['id'] ?? 0);

    $result = $conn->query("SELECT id, name, category, price, quantity
                            FROM products WHERE id = $id");
    if ($result->num_rows == 0) {
        return ['status' => false, 'message' => 'Product not found'];
    }
    return ['status' => true, 'message' => 'Product found',
            'data' => $result->fetch_assoc()];
}

// READ all
function ReadAll($conn) {
    $result = $conn->query("SELECT id, name, category, price, quantity
                            FROM products ORDER BY id");
    $products = [];
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
    return ['status' => true,
            'message' => $result->num_rows . ' products found',
            'data' => $products];
}

// Task 4: find by name
function readname($conn) {
    $name = clean($conn, 'name');

    if ($name == '') {
        return ['status' => false, 'message' => 'Name is required'];
    }

    $result = $conn->query("select * from products where name like '%$name%'");
    $products = [];
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
    if ($result->num_rows == 0) {
        return ['status' => false, 'message' => 'Product not found'];
    }
    return ['status' => true,
            'message' => $result->num_rows . ' products found',
            'data' => $products];
}

// Task 5: sell a product
function SellProduct($conn) {
    $id   = (int) ($_POST['id'] ?? 0);
    $sold = (int) ($_POST['quantity'] ?? 0);

    $result = $conn->query("SELECT quantity FROM products WHERE id = $id");
    if ($result->num_rows == 0) {
        return ['status' => false, 'message' => 'Product not found'];
    }
    $stock = (int) $result->fetch_assoc()['quantity'];

    if ($sold <= 0) {
        return ['status' => false, 'message' => 'Quantity sold must be more than 0'];
    }
    if ($sold > $stock) {
        return ['status' => false, 'message' => 'Not enough stock'];
    }

    if ($conn->query("UPDATE products SET quantity = quantity - $sold WHERE id = $id")) {
        return ['status' => true, 'message' => 'Product sold',
                'data' => ['remaining' => $stock - $sold]];
    }
    return ['status' => false, 'message' => 'Sale failed'];
}

// Task 6: stock report
function StockReport($conn) {
    $sql = "SELECT COUNT(*) AS products,
                   SUM(quantity) AS items,
                   SUM(price * quantity) AS total_value,
                   MAX(price) AS highest_price
            FROM products";
    $result = $conn->query($sql);

    return ['status' => true, 'message' => 'Stock report',
            'data' => $result->fetch_assoc()];
}

// POST part: runs only when a button in the form is clicked
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    header('Content-Type: application/json');
    $action = $_POST['action'] ?? '';

    if ($action == 'createproduct') {
        $response = CreateProduct($conn);
    } elseif ($action == 'updateproduct') {
        $response = UpdateProduct($conn);
    } elseif ($action == 'deleteproduct') {
        $response = DeleteProduct($conn);
    } elseif ($action == 'readone') {
        $response = readone($conn);
    } elseif ($action == 'readall') {
        $response = ReadAll($conn);
    } elseif ($action == 'readname') {
        $response = readname($conn);
    } elseif ($action == 'sellproduct') {
        $response = SellProduct($conn);
    } elseif ($action == 'report') {
        $response = StockReport($conn);
    } else {
        $response = ['status' => false, 'message' => 'Invalid action'];
    }

    echo json_encode([$action => $response], JSON_PRETTY_PRINT);
    $conn->close();
}
