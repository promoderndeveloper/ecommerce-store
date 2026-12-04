<?php
// Include database connection
include "db.php";
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Page metadata and external stylesheet -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-commerce Store</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <!-- Top header with store title and navigation links -->
    <header class="head">
        <p class="head-text">welcome to e-commerce store</p>
        <nav class="nav-links">
            <a href="index.php">Store</a>
            <a href="admin.php">Admin</a>
            <a href="calculator.php">Calculator</a>
        </nav>
    </header>

    <!-- Shopping cart summary box -->
    <div class="cart-div">
        <div class="cart-box">
            <p class="cart-text">Items in Cart: <strong id="cart-count">0</strong></p>
            <p class="cart-text">Total Price: <strong>EGP <span id="cart-total">0</span></strong></p>
            <div id="cart-items" class="cart-items"></div>
            <div class="cart-actions">
                <button class="clear-btn" onclick="clearCart()">Clear Cart</button>
                <button class="checkout-btn" onclick="goToCheckout()">Checkout</button>
            </div>
        </div>
    </div>

    <!-- Product catalog container -->
    <div class="parent">
        <?php
        // Render a category section with product cards from a SQL query
        function renderCategorySection($conn, $query, $title) {
            echo '<section class="section">';
            echo '<h2 class="section-title">' . htmlspecialchars($title, ENT_QUOTES, 'UTF-8') . '</h2>';

            // Execute product query for this category
            $result = mysqli_query($conn, $query);
            if ($result && mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    $name = htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8');
                    $image = htmlspecialchars($row['image'], ENT_QUOTES, 'UTF-8');
                    $price_display = number_format((float)$row['price']);
                    $price_js = (float)$row['price'];
                    $name_js = htmlspecialchars(json_encode($row['name']), ENT_QUOTES, 'UTF-8');

                    echo '<div class="card">';
                    echo '<img class="photo" src="' . $image . '" alt="' . $name . '">';
                    echo '<h3>' . $name . '</h3>';
                    echo '<h4>EGP ' . $price_display . '</h4>';
                    echo '<button class="add_to_cart_button" onclick="addToCart(' . $name_js . ', ' . $price_js . ')">Add to Cart</button>';
                    echo '</div>';
                }
            }

            echo '</section>';
        }

        // Render Tech and Cloth product sections
        renderCategorySection($conn, "SELECT * FROM products WHERE category = 'tech'", "Tech Section");
        renderCategorySection($conn, "SELECT * FROM products WHERE category = 'cloth'", "Cloth Section");

        // Close database connection
        mysqli_close($conn);
        ?>
    </div>

    <!-- External persistent cart script -->
    <script src="cart.js"></script>

</body>

</html>
