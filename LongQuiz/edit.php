<?php
include 'db/db_conn.php';

if(isset($_GET['id'])) {
    $id =$_GET['id'];

    $sql = "SELECT * FROM products WHERE id = $id";
    $result = $conn->query($sql);

    if($result->num_rows >0) {
        $product = $result->fetch_assoc();
    } else {
        echo "<div class='alert alert-danger text-center'>Product not found.</div>";
        exit;
    }
}

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $product_code = $_POST['product_code'];
    $product_name = $_POST['product_name'];
    $category = $_POST['category'];
    $quantity = $_POST['quantity'];

    $sql = "UPDATE products SET product_code='$product_code', product_name='$product_name', category='$category', quantity='$quantity' WHERE id=$id";

    if($conn->query($sql) === TRUE) {
        echo "<div class='alert alert-success text-center'>Product Successfully updated!</div>";
    } else {
        echo "<div class='alert alert-danger text-center'>Error: " . $conn->error . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Product</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow-lg">
        <div class="card-header bg-warning text-dark">
            <h4 class="mb-0">Edit Product</h4>
        </div>
        <div class="card-body">
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Student No.</label>
                    <input type="text" name="product_code" class="form-control" value="<?php echo $product['product_code']; ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Product Name</label>
                    <input type="text" name="product_name" class="form-control" value="<?php echo $product['product_name']; ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Category</label>
                    <select name="category" class="form-select" required>
                        <option value="">-- Select Category --</option>
                        <option value="snack" <?php if($product['category'] == 'snack') echo 'selected'; ?>>Snack</option>
                        <option value="cravings" <?php if($product['category'] == 'cravings') echo 'selected'; ?>>Cravings ni Mojacko</option>
                        <option value="dessert" <?php if($product['category'] == 'dessert') echo 'selected'; ?>>Dessert</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Quantity</label>
                    <input type="text" name="quantity" class="form-control" value="<?php echo $product['quantity']; ?>" required>
                </div>
                
                <div class="d-flex justify-content-between">
                    <a href="index.php" class="btn btn-secondary">Back</a>
                    <button type="submit" class="btn btn-primary">Update Product</button>
                </div>
            </form>
        </div>
    </div>
</div>

</body>
</html>