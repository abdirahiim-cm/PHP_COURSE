<?php
require 'crud.php';

$response = ReadAll($conn);
$products = $response['data'];

// Task 2: count with SQL, add the total with foreach
$count = $conn->query("SELECT COUNT(*) AS total FROM products")->fetch_assoc()['total'];
$totalValue = 0;
foreach ($products as $p) {
    $totalValue += $p['price'] * $p['quantity'];
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Products</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="table-page">
    <div class="card">
    <p class="summary">Products: <?php echo $count; ?> | Total value: <?php echo number_format($totalValue, 2); ?></p>

    <table>
        <tr>
            <th>ID</th> <th>Name</th> <th>Category</th> <th>Price</th> <th>Quantity</th>
        </tr>
        <?php foreach ($products as $p) { ?>
            <tr <?php if ($p['quantity'] < 5) { echo 'class="low"'; } ?>>
                <td><?php echo $p['id']; ?></td>
                <td><?php echo $p['name']; ?></td>
                <td><?php echo $p['category']; ?></td>
                <td><?php echo $p['price']; ?></td>
                <td><?php echo $p['quantity']; ?></td>
            </tr>
        <?php } ?>
    </table>
    </div>
</body>
</html>
