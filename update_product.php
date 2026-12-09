<?php
// Database connection file include karein
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Form se aaye huye data ko collect aur sanitize karein
    $id           = intval($_POST['id']);
    $product_name = trim($_POST['product_name']);
    $price        = floatval($_POST['price']);
    $quantity     = intval($_POST['quantity']);

    // Check karein ki koi field khaali to nahi hai
    if (!empty($id) && !empty($product_name) && $price >= 0 && $quantity >= 0) {
        
        // SQL Prepared Statement (Security ke liye)
        $sql = "UPDATE products SET product_name = ?, price = ?, quantity = ? WHERE id = ?";
        
        if ($stmt = mysqli_prepare($mysqli, $sql)) {
            // Parameters bind karein ('s' = string, 'd' = double/decimal, 'i' = integer)
            mysqli_stmt_bind_param($stmt, "sdii", $product_name, $price, $quantity, $id);
            
            // Query execute karein
            if (mysqli_stmt_execute($stmt)) {
                // Success alert aur redirect
                echo "<script>
                        alert('Product successfully update ho gaya!');
                        window.location.href = 'edit_update.php?id=" . $id . "';
                      </script>";
            } else {
                echo "Error executing query: " . mysqli_error($conn);
            }

            mysqli_stmt_close($stmt);
        } else {
            echo "Error preparing statement: " . mysqli_error($conn);
        }
    } else {
        echo "<script>
                alert('Kripya sabhi fields sahi se bharein!');
                window.history.back();
              </script>";
    }
} else {
    // Agar koi direct browser se is page ko kholne ki koshish kare
    header("Location: edit_update.php");
    exit();
}
?>