<?php
// Include database connection and load all products for the dropdown
include "db.php";
$products = mysqli_query($conn, "SELECT name, price FROM products ORDER BY name");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Price Calculator</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* Style number inputs and dropdown like the text inputs */
        .calc-form input[type="number"],
        .calc-form select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccd5dd;
            border-radius: 6px;
            font-family: inherit;
            font-size: 14px;
        }

        .calc-form {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .calc-form label {
            font-weight: bold;
            color: rgb(58, 71, 84);
            font-size: 14px;
        }

        .calc-form .check-row {
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: normal;
        }

        /* Final total row is bigger */
        .total-row {
            font-size: 20px;
            font-weight: bold;
            color: rgb(21, 133, 151);
            padding-top: 10px;
        }
    </style>
</head>

<body>

    <header class="head">
        <p class="head-text">Price Calculator</p>
        <nav class="nav-links">
            <a href="index.php">Store</a>
            <a href="admin.php">Admin</a>
            <a href="calculator.php">Calculator</a>
        </nav>
    </header>

    <div class="checkout-container">

        <!-- Inputs -->
        <div class="checkout-box">
            <h2>Calculate Your Price</h2>
            <div class="calc-form">

                <label for="product">Product</label>
                <select id="product">
                    <option value="" data-price="0">-- Choose a product --</option>
                    <?php while ($p = mysqli_fetch_assoc($products)) { ?>
                        <!-- data-price stores the price so JavaScript can read it -->
                        <option value="<?php echo htmlspecialchars($p["name"], ENT_QUOTES, 'UTF-8'); ?>"
                            data-price="<?php echo (float)$p["price"]; ?>">
                            <?php echo htmlspecialchars($p["name"], ENT_QUOTES, 'UTF-8'); ?>
                            (EGP <?php echo number_format((float)$p["price"]); ?>)
                        </option>
                    <?php } ?>
                </select>

                <label for="qty">Quantity</label>
                <input type="number" id="qty" value="1" min="1">

                <label for="discount">Discount (%)</label>
                <input type="number" id="discount" value="0" min="0" max="100">

                <label for="shipping">Shipping (EGP)</label>
                <input type="number" id="shipping" value="0" min="0">

                <label class="check-row" for="vat">
                    <input type="checkbox" id="vat">
                    Add 14% VAT
                </label>
            </div>
        </div>

        <!-- Results (filled by JavaScript) -->
        <div class="checkout-box">
            <h2>Result</h2>
            <div class="cart-item-row"><span>Subtotal</span><span>EGP <span id="r-subtotal">0.00</span></span></div>
            <div class="cart-item-row"><span>Discount</span><span>- EGP <span id="r-discount">0.00</span></span></div>
            <div class="cart-item-row"><span>VAT</span><span>EGP <span id="r-vat">0.00</span></span></div>
            <div class="cart-item-row"><span>Shipping</span><span>EGP <span id="r-shipping">0.00</span></span></div>
            <div class="cart-item-row total-row"><span>Total</span><span>EGP <span id="r-total">0.00</span></span></div>
        </div>

    </div>

    <script>
        // Do all the math and show the results
        function calculate() {
            // 1. Read the selected product price from the data-price attribute
            const select = document.getElementById("product");
            const price = parseFloat(select.options[select.selectedIndex].getAttribute("data-price")) || 0;

            // 2. Read the other inputs (use safe defaults if empty or invalid)
            let qty = parseInt(document.getElementById("qty").value);
            if (isNaN(qty) || qty < 1) {
                qty = 1;
            }

            let discount = parseFloat(document.getElementById("discount").value);
            if (isNaN(discount) || discount < 0) {
                discount = 0;
            }
            if (discount > 100) {
                discount = 100;
            }

            let shipping = parseFloat(document.getElementById("shipping").value);
            if (isNaN(shipping) || shipping < 0) {
                shipping = 0;
            }

            // 3. The math
            const subtotal = price * qty;
            const discountAmount = subtotal * discount / 100;
            const afterDiscount = subtotal - discountAmount;
            let vatAmount = 0;
            if (document.getElementById("vat").checked) {
                vatAmount = afterDiscount * 0.14;
            }
            const total = afterDiscount + vatAmount + shipping;

            // 4. Show the results with 2 decimal places
            document.getElementById("r-subtotal").innerHTML = subtotal.toFixed(2);
            document.getElementById("r-discount").innerHTML = discountAmount.toFixed(2);
            document.getElementById("r-vat").innerHTML = vatAmount.toFixed(2);
            document.getElementById("r-shipping").innerHTML = shipping.toFixed(2);
            document.getElementById("r-total").innerHTML = total.toFixed(2);
        }

        // Recalculate every time the user changes any input
        const ids = ["product", "qty", "discount", "shipping", "vat"];
        for (let i = 0; i < ids.length; i++) {
            document.getElementById(ids[i]).addEventListener("input", calculate);
            document.getElementById(ids[i]).addEventListener("change", calculate);
        }

        // Run once when the page loads
        calculate();
    </script>

</body>

</html>
<?php mysqli_close($conn); ?>
