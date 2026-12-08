<?php
// product_apply.php — form + processor on one page

$conn = new mysqli('localhost', 'root', '', 'shop', 3307);

if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

$errors = [];

// Get categories from database
$categories = $conn->query(
    "SELECT id, category_name FROM category ORDER BY category_name"
);

if (!$categories) {
    die('Category query failed: ' . $conn->error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $product_name = trim($_POST['product_name'] ?? '');
    $price        = filter_input(INPUT_POST, 'price', FILTER_VALIDATE_FLOAT);
    $quantity     = filter_input(INPUT_POST, 'quantity', FILTER_VALIDATE_INT);
    $description  = trim($_POST['description'] ?? '');
    $category_id  = filter_input(INPUT_POST, 'category_id', FILTER_VALIDATE_INT);

    // Validation
    if ($product_name === '') {
        $errors[] = 'Product name is required.';
    }

    if ($price === false || $price <= 0) {
        $errors[] = 'Price must be positive.';
    }

    if ($quantity === false || $quantity < 0) {
        $errors[] = 'Quantity must be 0 or more.';
    }

    if ($category_id === false || $category_id <= 0) {
        $errors[] = 'Choose a category.';
    }

    // Insert product
    if (empty($errors)) {

        $stmt = $conn->prepare(
            "INSERT INTO products
            (product_name, price, quantity, description, category_id)
            VALUES (?, ?, ?, ?, ?)"
        );

        if (!$stmt) {
            die('Prepare failed: ' . $conn->error);
        }

        $stmt->bind_param(
            'sdisi',
            $product_name,
            $price,
            $quantity,
            $description,
            $category_id
        );

        if ($stmt->execute()) {

            $new_id = $conn->insert_id;

            echo '<p style="color: green;">
                    Product inserted successfully!
                    Product ID: ' . $new_id . '
                  </p>';

        } else {

            echo '<p style="color: red;">
                    Insert failed: ' . htmlspecialchars($stmt->error) . '
                  </p>';
        }

        $stmt->close();

    } else {

        foreach ($errors as $error) {
            echo '<p style="color: red;">
                    Validation error: ' . htmlspecialchars($error) . '
                  </p>';
        }
    }
}
?>

<form action="product_apply.php" method="post">

    <p>
        <input
            type="text"
            name="product_name"
            placeholder="Product name"
        >
    </p>

    <p>
        <input
            type="number"
            name="price"
            step="0.01"
            placeholder="Price"
        >
    </p>

    <p>
        <input
            type="number"
            name="quantity"
            placeholder="Quantity"
            value="0"
        >
    </p>

    <p>
        <select name="category_id">

            <option value="">-- choose category --</option>

            <?php while ($cat = $categories->fetch_assoc()): ?>

                <option value="<?php echo $cat['id']; ?>">
                    <?php echo htmlspecialchars($cat['category_name']); ?>
                </option>

            <?php endwhile; ?>

        </select>
    </p>

    <p>
        <textarea
            name="description"
            rows="3"
            cols="40"
            placeholder="Description"
        ></textarea>
    </p>

    <p>
        <button type="submit">Save</button>
    </p>

</form>