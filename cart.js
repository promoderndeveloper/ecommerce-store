// Load saved cart items from localStorage or start empty
let cart = [];
const savedCart = localStorage.getItem("cart");
if (savedCart !== null) {
    cart = JSON.parse(savedCart);
}

// Save the cart array to localStorage
function saveCart() {
    localStorage.setItem("cart", JSON.stringify(cart));
}

// Calculate totals and render cart items with Remove buttons
function renderCart() {
    let totalPrice = 0;
    let itemsHTML = "";

    // Loop through cart items to sum prices and build HTML rows
    for (let i = 0; i < cart.length; i++) {
        totalPrice = totalPrice + cart[i].price;
        itemsHTML += '<div class="cart-item-row">';
        itemsHTML += '<span>' + cart[i].name + ' (EGP ' + cart[i].price + ')</span>';
        itemsHTML += '<button class="remove-item-btn" onclick="removeFromCart(' + i + ')">Remove</button>';
        itemsHTML += '</div>';
    }

    // Update cart count, total price, and items container
    document.getElementById("cart-count").innerHTML = cart.length;
    document.getElementById("cart-total").innerHTML = totalPrice;
    document.getElementById("cart-items").innerHTML = itemsHTML;
}

// Add a product object to the cart and refresh storage and UI
function addToCart(name, price) {
    cart.push({ name: name, price: price });
    saveCart();
    renderCart();
}

// Remove one item by index and refresh storage and UI
function removeFromCart(index) {
    cart.splice(index, 1);
    saveCart();
    renderCart();
}

// Reset cart array to empty and refresh storage and UI
function clearCart() {
    cart = [];
    saveCart();
    renderCart();
}

// Redirect to checkout page if cart is not empty
function goToCheckout() {
    if (cart.length === 0) {
        alert("Your cart is empty!");
    } else {
        window.location.href = "checkout.php";
    }
}

// Render saved cart items when the page loads
renderCart();
