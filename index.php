<?php
include 'config.php';

$result = mysqli_query($conn, "SELECT * FROM products");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Product Inventory System</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-header bg-primary text-white">
            <h3>Product Inventory System</h3>
        </div>

        <div class="card-body">

            <form action="insert.php" method="POST">

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Product Name</label>
                        <input type="text" name="product_name" class="form-control" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Category</label>
                        <input type="text" name="category" class="form-control" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Price</label>
                        <input type="number" step="0.01" name="price" class="form-control" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Quantity</label>
                        <input type="number" name="quantity" class="form-control" required>
                    </div>

                    <div class="col-md-12 mb-3">
                        <label class="form-label">Supplier</label>
                        <input type="text" name="supplier" class="form-control" required>
                    </div>

                </div>

                <button type="submit" class="btn btn-success">
                    Add Product
                </button>

            </form>

        </div>

    </div>

    <br>

    <div class="card shadow">

        <div class="card-header bg-dark text-white">
            <h4>Inventory List</h4>
        </div>

        <div class="card-body">

            <table class="table table-bordered table-striped">

                <thead class="table-primary">

                <tr>
                    <th>ID</th>
                    <th>Product Name</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Supplier</th>
                </tr>

                </thead>

                <tbody>

                <?php

                if(mysqli_num_rows($result) > 0){

                    while($row = mysqli_fetch_assoc($result)){

                        ?>

                        <tr>

                            <td><?php echo $row['id']; ?></td>

                            <td><?php echo $row['product_name']; ?></td>

                            <td><?php echo $row['category']; ?></td>

                            <td>₱<?php echo number_format($row['price'],2); ?></td>

                            <td><?php echo $row['quantity']; ?></td>

                            <td><?php echo $row['supplier']; ?></td>

                        </tr>

                        <?php

                    }

                }else{

                    ?>

                    <tr>
                        <td colspan="6" class="text-center">
                            No products found.
                        </td>
                    </tr>

                    <?php
                }

                ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

</body>
</html>