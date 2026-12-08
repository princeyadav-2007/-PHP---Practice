```php
<?php

// Database connection
$pdo = new PDO(
    'mysql:host=localhost;port=3307;dbname=mart;charset=utf8mb4',
    'root',
    ''
);

$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);


// Default values
$category = '';
$min = '';
$max = '';
$term = '';

$products = [];


// Form submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Get form values
    $category = $_POST['category'] ?? '';
    $min = $_POST['min'] ?? '';
    $max = $_POST['max'] ?? '';
    $term = $_POST['search'] ?? '';


    // Default price values
    if ($min === '') {
        $min = 0;
    }

    if ($max === '') {
        $max = 999999;
    }


    // PDO query
    $stmt = $pdo->prepare(
        "SELECT id, name, category, price, stock, description
         FROM products
         WHERE category = :category
           AND price BETWEEN :min AND :max
           AND (
                name LIKE :term1
                OR description LIKE :term2
           )
         ORDER BY price ASC"
    );


    // Execute query
    $stmt->execute([
        'category' => $category,
        'min'      => $min,
        'max'      => $max,
        'term1'    => '%' . $term . '%',
        'term2'    => '%' . $term . '%'
    ]);


    // Get results
    $products = $stmt->fetchAll();
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Product Filter</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
            background: #f5f5f5;
        }

        .container {
            width: 900px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 8px;
        }

        h2 {
            margin-bottom: 20px;
        }

        .filter-form {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 25px;
        }

        input,
        select,
        button {
            padding: 10px;
            font-size: 15px;
        }

        button {
            background: #007bff;
            color: white;
            border: none;
            cursor: pointer;
            border-radius: 4px;
        }

        button:hover {
            background: #0056b3;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }

        th {
            background: #333;
            color: white;
        }

        tr:nth-child(even) {
            background: #f2f2f2;
        }

        .no-result {
            color: red;
            margin-top: 20px;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Product Filter</h2>

    <!-- Filter Form -->
    <form method="post" class="filter-form">

        <!-- Category -->
        <select name="category" required>

            <option value="">Choose Category</option>

            <option value="Accessories"
                <?= $category === 'Accessories' ? 'selected' : '' ?>>
                Accessories
            </option>

            <option value="Electronics"
                <?= $category === 'Electronics' ? 'selected' : '' ?>>
                Electronics
            </option>

            <option value="Clothing"
                <?= $category === 'Clothing' ? 'selected' : '' ?>>
                Clothing
            </option>

            <option value="Furniture"
                <?= $category === 'Furniture' ? 'selected' : '' ?>>
                Furniture
            </option>

        </select>


        <!-- Minimum Price -->
        <input
            type="number"
            name="min"
            placeholder="Min Price"
            value="<?= htmlspecialchars($min) ?>"
        >


        <!-- Maximum Price -->
        <input
            type="number"
            name="max"
            placeholder="Max Price"
            value="<?= htmlspecialchars($max) ?>"
        >


        <!-- Product Search -->
        <input
            type="text"
            name="search"
            placeholder="Search product"
            value="<?= htmlspecialchars($term) ?>"
        >


        <!-- Submit -->
        <button type="submit">
            Filter Products
        </button>

    </form>


    <?php if ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>

        <?php if (count($products) > 0): ?>

            <h3>
                <?= count($products) ?> Product(s) Found
            </h3>

            <!-- Results Table -->
            <table>

                <tr>
                    <th>ID</th>
                    <th>Product Name</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Description</th>
                </tr>


                <?php foreach ($products as $p): ?>

                    <tr>

                        <td>
                            <?= htmlspecialchars($p['id']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($p['name']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($p['category']) ?>
                        </td>

                        <td>
                            $<?= htmlspecialchars($p['price']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($p['stock']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($p['description']) ?>
                        </td>

                    </tr>

                <?php endforeach; ?>

            </table>

        <?php else: ?>

            <p class="no-result">
                No products found.
            </p>

        <?php endif; ?>

    <?php endif; ?>

</div>

</body>
</html>
```
