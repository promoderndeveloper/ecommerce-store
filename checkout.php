<?php
// Include database connection
include "db.php";

// Initialize confirmation state and error message
$order_confirmed = false;
$order_id = 0;
$error_message = "";

// Handle form submission when order is posted
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Read and sanitize POST inputs for database insertion
    $customer_name = mysqli_real_escape_string($conn, trim($_POST["customer_name"] ?? ""));
    $phone = mysqli_real_escape_string($conn, trim($_POST["phone"] ?? ""));
    $address = mysqli_real_escape_string($conn, trim($_POST["address"] ?? ""));
    $payment_method = mysqli_real_escape_string($conn, trim($_POST["payment_method"] ?? "Cash on Delivery"));
    $items = mysqli_real_escape_string($conn, trim($_POST["items"] ?? ""));
    $total_price = (float)($_POST["total_price"] ?? 0);

    // Check that all required order details are present
    if ($customer_name !== "" && $phone !== "" && $address !== "" && $items !== "") {
        // Insert new order into the orders table
        $insert_sql = "INSERT INTO orders (customer_name, phone, address, payment_method, total_price, items)
                       VALUES ('$customer_name', '$phone', '$address', '$payment_method', $total_price, '$items')";

        if (mysqli_query($conn, $insert_sql)) {
            $order_confirmed = true;
            $order_id = mysqli_insert_id($conn);
        } else {
            $error_message = "Database error: " . mysqli_error($conn);
        }
    } else {
        $error_message = "Please fill in all fields and make sure your cart is not empty.";
    }
}

// Close database connection
mysqli_close($conn);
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

    <div class="checkout-container">
        <?php if ($order_confirmed === true) { ?>

            <!-- Order confirmation box displayed after successful insert -->
            <div class="confirm-box">
                <h2>Order Confirmed Successfully! Your Order ID is #<?php echo $order_id; ?></h2>
                <p>Thank you for your order.</p>
                <a href="index.php" class="checkout-btn">Back to Store</a>
            </div>
            <script>
                // Clear saved cart from localStorage after order confirmation
                localStorage.removeItem("cart");
            </script>

        <?php } else { ?>

            <!-- Order summary populated from localStorage -->
            <div class="checkout-box">
                <h2>Order Summary</h2>
                <div id="summary-items" class="cart-items"></div>
                <p class="summary-total">Total Price: <strong>EGP <span id="summary-total">0</span></strong></p>
            </div>

            <!-- Customer details and payment simulation form -->
            <div class="checkout-box">
                <h2>Checkout Details</h2>

                <?php if ($error_message !== "") { ?>
                    <p class="error-msg"><?php echo htmlspecialchars($error_message, ENT_QUOTES, 'UTF-8'); ?></p>
                <?php } ?>

                <form id="checkoutForm" class="checkout-form" method="POST" action="checkout.php">
                    <label for="customer_name">Customer Name</label>
                    <input type="text" id="customer_name" name="customer_name" placeholder="Enter your full name">

                    <label for="phone">Phone Number</label>
                    <input type="text" id="phone" name="phone" placeholder="Enter your phone number">

                    <label for="address">Shipping Address</label>
                    <textarea id="address" name="address" placeholder="Enter your shipping address"></textarea>

                    <label>Payment Method</label>
                    <div class="payment-options">
                        <label for="pay_cod">
                            <input type="radio" id="pay_cod" name="payment_method" value="Cash on Delivery" checked>
                            Cash on Delivery
                        </label>
                        <label for="pay_card">
                            <input type="radio" id="pay_card" name="payment_method" value="Credit Card (Simulation)">
                            Credit Card (Simulation)
                        </label>
                    </div>

                    <!-- Simulated credit card inputs shown only when Credit Card is selected -->
                    <div id="card-details" style="display: none;">
                        <div class="card-fields">
                            <label for="card_number">Card Number</label>
                            <input type="text" id="card_number" maxlength="16" placeholder="16-digit card number">

                            <label for="card_expiry">Expiry Date</label>
                            <input type="text" id="card_expiry" placeholder="MM/YY">

                            <label for="card_cvv">CVV</label>
                            <input type="text" id="card_cvv" maxlength="3" placeholder="3-digit CVV">
                        </div>
                    </div>

                    <!-- Hidden inputs filled by JavaScript from localStorage -->
                    <input type="hidden" id="items_input" name="items">
                    <input type="hidden" id="total_input" name="total_price">

                    <input type="submit" value="Confirm Order" class="checkout-btn">
                </form>
            </div>

            <script>
                // Load cart items from localStorage
                let cart = [];
                const savedCart = localStorage.getItem("cart");
                if (savedCart !== null) {
                    cart = JSON.parse(savedCart);
                }

                // Calculate total price and populate summary box and hidden form inputs
                let totalPrice = 0;
                let summaryHTML = "";
                let itemsText = "";

                for (let i = 0; i < cart.length; i++) {
                    totalPrice = totalPrice + cart[i].price;
                    summaryHTML += '<div class="cart-item-row">';
                    summaryHTML += '<span>' + cart[i].name + '</span>';
                    summaryHTML += '<span>EGP ' + cart[i].price + '</span>';
                    summaryHTML += '</div>';

                    if (i > 0) {
                        itemsText += ", ";
                    }
                    itemsText += cart[i].name + " (EGP " + cart[i].price + ")";
                }

                if (cart.length === 0) {
                    summaryHTML = "<p>Your cart is empty.</p>";
                }

                document.getElementById("summary-items").innerHTML = summaryHTML;
                document.getElementById("summary-total").innerHTML = totalPrice;
                document.getElementById("items_input").value = itemsText;
                document.getElementById("total_input").value = totalPrice;

                // Show or hide simulated card inputs when payment method changes
                const paymentRadios = document.getElementsByName("payment_method");
                const cardDetails = document.getElementById("card-details");

                if (document.getElementById("pay_card").checked === true) {
                    cardDetails.style.display = "block";
                }

                for (let i = 0; i < paymentRadios.length; i++) {
                    paymentRadios[i].addEventListener("change", function () {
                        if (this.value === "Credit Card (Simulation)") {
                            cardDetails.style.display = "block";
                        } else {
                            cardDetails.style.display = "none";
                        }
                    });
                }

                // Validate form fields before submitting order
                const checkoutForm = document.getElementById("checkoutForm");
                checkoutForm.addEventListener("submit", function (event) {
                    if (cart.length === 0) {
                        event.preventDefault();
                        alert("Your cart is empty!");
                        return;
                    }

                    const customerName = document.getElementById("customer_name").value.trim();
                    const phone = document.getElementById("phone").value.trim();
                    const address = document.getElementById("address").value.trim();

                    // Check required shipping fields
                    if (customerName === "" || phone === "" || address === "") {
                        event.preventDefault();
                        alert("Please fill in Customer Name, Phone Number, and Shipping Address.");
                        return;
                    }

                    // Check simulated credit card fields when Credit Card is selected
                    const payCard = document.getElementById("pay_card");
                    if (payCard.checked === true) {
                        const cardNumber = document.getElementById("card_number").value.trim();
                        const cardExpiry = document.getElementById("card_expiry").value.trim();
                        const cardCvv = document.getElementById("card_cvv").value.trim();

                        if (cardNumber.length !== 16 || isNaN(cardNumber)) {
                            event.preventDefault();
                            alert("Please enter a valid 16-digit card number.");
                            return;
                        }
                        if (cardExpiry === "") {
                            event.preventDefault();
                            alert("Please enter the card expiry date.");
                            return;
                        }
                        if (cardCvv.length !== 3 || isNaN(cardCvv)) {
                            event.preventDefault();
                            alert("Please enter a valid 3-digit CVV.");
                            return;
                        }
                    }
                });
            </script>

        <?php } ?>
    </div>

</body>

</html>
