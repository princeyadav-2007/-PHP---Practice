<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</head>
<body>
    <div class="container mt-5">
    <div class="row">
        <div class="col-md-6 offset-md-3">

            <form action="product_insert2.php" method="post" class="border p-4 shadow rounded">

                <h2 class="text-center mb-4">Product Insert form</h2>

                <div class="mb-3">
                    <label class="form-label">Product Name:</label>
                    <input type="text" name="product_name" class="form-control" id="product_name" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Price</label>
                    <input type="number" step="0.01" name="price" id="price" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Quantity</label>
                    <input type="number" name="quantity" id="quantity" value="0" required>
                </div>

                <div class="mb-3">
                   <label for="description">Description:</label>
            <textarea name="description" id="description" rows="4" cols="40" class="form-control"></textarea>
                </div>

                <input type="submit" name="submit" value="Register" class="btn btn-success w-100">

            </form>

        </div>
    </div>
</div>
</body>
</html>