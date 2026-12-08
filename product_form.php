<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Product</title>
</head>
<body>
    <h1>Add New Product</h1>
    <form action="product_insert.php" method="post">
        <p>
            <label for="product_name">Product Name:</label>
            <input type="text" name="product_name" id="product_name" required>
        </p>
<p>
            <label for="price">Price:</label>
            <input type="number" step="0.01" name="price" id="price" required>
        </p>
<p>
            <label for="quantity">Quantity:</label>
            <input type="number" name="quantity" id="quantity" value="0">
        </p>
<p>
            <label for="description">Description:</label>
            <textarea name="description" id="description" rows="4" cols="40"></textarea>
        </p>
<p>
            <button type="submit">Save Product</button>
        </p>
    </form>
</body>
</html>