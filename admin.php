<?php

include "db.php";
$message = "";

// Add a product
if ($_SERVER["REQUEST_METHOD"] === "POST" && ($_POST["action"] ?? "") === "add_product") {
    $name = mysqli_real_escape_string($conn, trim($_POST["name"] ?? ""));
    $price = (float)($_POST["price"] ?? 0);
    $category = mysqli_real_escape_string($conn, trim($_POST["category"] ?? ""));
    $image = mysqli_real_escape_string($conn, trim($_POST["image"] ?? ""));

    if ($name === "" || $price <= 0 || $category === "" || $image === "") {
        $message = "Please fill in all product fields.";
    } else {
        $sql = "INSERT INTO products (name, price, category, image)
                VALUES ('$name', $price, '$category', '$image')";

        if (mysqli_query($conn, $sql)) {
            $message = "Product added successfully.";
        } else {
            $message = "Could not add the product.";
        }
    }
}

// Delete  product
if ($_SERVER["REQUEST_METHOD"] === "POST" && ($_POST["action"] ?? "") === "delete_product") {
    $id = (int)($_POST["id"] ?? 0);
    mysqli_query($conn, "DELETE FROM products WHERE id = $id");
    $message = "Product deleted.";
}

// Delete  order
if ($_SERVER["REQUEST_METHOD"] === "POST" && ($_POST["action"] ?? "") === "delete_order") {
    $id = (int)($_POST["id"] ?? 0);
    mysqli_query($conn, "DELETE FROM orders WHERE id = $id");
    $message = "Order deleted.";
}

$products = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC");
$orders = mysqli_query($conn, "SELECT * FROM orders ORDER BY order_date DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Store Admin</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="head">
    <p class="head-text">Store Admin</p>
    <nav class="nav-links">
        <a href="index.php">Store</a>
        <a href="admin.php">Admin</a>
        <a href="calculator.php">Calculator</a>
    </nav>
</header>

<main class="admin-container">
    <?php if ($message !== "") { ?>
        <p class="admin-message"><?php echo htmlspecialchars($message, ENT_QUOTES, "UTF-8"); ?></p>
    <?php } ?>

    <section class="admin-box">
        <h2>Add a Product</h2>
        <form class="admin-form" method="POST" action="admin.php">
            <input type="hidden" name="action" value="add_product">

            <label for="name">Product Name</label>
            <input type="text" id="name" name="name">

            <label for="price">Price (EGP)</label>
            <input type="number" id="price" name="price" min="1" step="0.01">

            <label for="category">Category</label>
            <select id="category" name="category">
                <option value="tech">Tech</option>
                <option value="cloth">Cloth</option>
            </select>

            <label for="image">Image Path</label>
            <input type="text" id="image" name="image" placeholder="img/example.jpg">

            <button type="submit" class="checkout-btn">Add Product</button>
        </form>
    </section>

    <section class="admin-box">
        <h2>Products</h2>
        <div class="admin-table-wrapper">
            <table class="admin-table">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Price</th>
                    <th>Category</th>
                    <th>Action</th>
                </tr>
                <?php while ($product = mysqli_fetch_assoc($products)) { ?>
                    <tr>
                        <td><?php echo (int)$product["id"]; ?></td>
                        <td><?php echo htmlspecialchars($product["name"], ENT_QUOTES, "UTF-8"); ?></td>
                        <td>EGP <?php echo number_format((float)$product["price"], 2); ?></td>
                        <td><?php echo htmlspecialchars($product["category"], ENT_QUOTES, "UTF-8"); ?></td>
                        <td>
                            <form method="POST" action="admin.php" onsubmit="return confirm('Delete this product?')">
                                <input type="hidden" name="action" value="delete_product">
                                <input type="hidden" name="id" value="<?php echo (int)$product["id"]; ?>">
                                <button type="submit" class="delete-btn">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php } ?>
            </table>
        </div>
    </section>

    <section class="admin-box">
        <h2>Orders</h2>
        <div class="admin-table-wrapper">
            <table class="admin-table">
                <tr>
                    <th>ID</th>
                    <th>Customer</th>
                    <th>Phone</th>
                    <th>Total</th>
                    <th>Payment</th>
                    <th>Items</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>
                <?php while ($order = mysqli_fetch_assoc($orders)) { ?>
                    <tr>
                        <td><?php echo (int)$order["id"]; ?></td>
                        <td><?php echo htmlspecialchars($order["customer_name"], ENT_QUOTES, "UTF-8"); ?></td>
                        <td><?php echo htmlspecialchars($order["phone"], ENT_QUOTES, "UTF-8"); ?></td>
                        <td>EGP <?php echo number_format((float)$order["total_price"], 2); ?></td>
                        <td><?php echo htmlspecialchars($order["payment_method"], ENT_QUOTES, "UTF-8"); ?></td>
                        <td><?php echo htmlspecialchars($order["items"], ENT_QUOTES, "UTF-8"); ?></td>
                        <td><?php echo htmlspecialchars($order["order_date"], ENT_QUOTES, "UTF-8"); ?></td>
                        <td>
                            <form method="POST" action="admin.php" onsubmit="return confirm('Delete this order?')">
                                <input type="hidden" name="action" value="delete_order">
                                <input type="hidden" name="id" value="<?php echo (int)$order["id"]; ?>">
                                <button type="submit" class="delete-btn">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php } ?>
            </table>
        </div>
    </section>
</main>

</body>
</html>
<?php mysqli_close($conn); ?>