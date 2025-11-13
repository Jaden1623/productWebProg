<?php
include 'db/db_conn.php';

//Handle form submission
if ($_SERVER['REQUEST_METHOD']=='POST') {
    $product_code = $_POST['product_code'];
    $product_name = $_POST['product_name'];
    $category = $_POST['category'];
    $quantity = $_POST['quantity'];

        // Check if student number already exist
    $check_sql = "SELECT * FROM products WHERE product_code = '$product_code'";
    $check_result = mysqli_query($conn, $check_sql);

    if (mysqli_num_rows($check_result) > 0) {
        echo "<div class='alert alert-warning text-center'>
        Product Code <b>$product_code</b> already exists.</div>;";
    } else {
        //Insert Query 
        $sql = "INSERT INTO products (product_code, product_name, category, quantity)
                VALUES ('$product_code', '$product_name', '$category', '$quantity')";

        if (mysqli_query($conn, $sql)) {
            echo "<div class='alert alert-success text-center'>Product Successfully added!</div>";
        } else {
            echo "<div class='alert alert-danger text-center'>Error: " . mysqli_error($conn) . "</div>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create Student</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow-lg">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Add New Product</h4>
        </div>
        <div class="card-body">
            <form method="POST">
                <!-- Student Number -->
                <div class="mb-3">
                    <label class="form-label">Product Code</label>
                    <input type="text" name="product_code" class="form-control" required>
                </div>

                <!-- Fullname -->
                <div class="mb-3">
                    <label class="form-label">Product Name</label>
                    <input type="text" name="product_name" class="form-control" required>
                </div>

                <!-- Course (Dropdown) -->
                <div class="mb-3">
                    <label class="form-label">Category</label>
                    <select name="category" class="form-select" required>
                        <option value="">-- Select Category --</option>
                        <option value="snack">Snack</option>
                        <option value="cravings">Cravings ni Mojacko</option>
                        <option value="dessert">Dessert</option>
                    </select>
                </div>

                <!-- Year Level -->
                <div class="mb-3">
                    <label class="form-label">Quantity</label>
                    <input type="text" name="quantity" class="form-control" placeholder="Enter Quantity" required>
                </div>

                <!-- Buttons -->
                <div class="d-flex justify-content-between">
                    <a href="index.php" class="btn btn-secondary">Back</a>
                    <button type="submit" class="btn btn-success">Add Product</button>
                </div>
            </form>
        </div>
    </div>
</div>

</body>
</html>