<?php
require_once 'db.php';

$id = 2;

$stmt = $mysqli->prepare("SELECT id, product_name, price, quantity FROM products WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();

if (!$product) {
    exit('Product not found.');
}
?>


<h2>Edit Product #<?= htmlspecialchars($product['id']) ?></h2>

<form method="post" action="update_product.php">

    <input type="hidden" name="id" value="<?= htmlspecialchars($product['id']) ?>">

    <p>Name: 
        <input type="text" name="product_name"
        value="<?= htmlspecialchars($product['product_name']) ?>">
    </p>

    <p>Price: 
        <input type="text" name="price"
        value="<?= htmlspecialchars($product['price']) ?>">
    </p>

    <p>Quantity: 
        <input type="number" name="quantity"
        value="<?= htmlspecialchars($product['quantity']) ?>">
    </p>

    <button type="submit">Save Changes</button>
</form>