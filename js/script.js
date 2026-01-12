/* =====================
JEJAK SHOES - SCRIPT.JS
Handles Add to Cart functionality
===================== */


// Get existing cart data from localStorage or create empty cart
let cart = JSON.parse(localStorage.getItem("cart")) || [];


// Function to add item to cart
function addToCart(productName, productPrice) {
const product = {
name: productName,
price: productPrice
};


cart.push(product);
localStorage.setItem("cart", JSON.stringify(cart));


alert(productName + " has been added to your cart!");
}


// Function to display cart items (for cart.html)
function displayCart() {
const cartItems = document.getElementById("cart-items");
const cartTotal = document.getElementById("cart-total");


if (!cartItems || !cartTotal) return;


cartItems.innerHTML = "";
let total = 0;


cart.forEach((item, index) => {
const row = document.createElement("div");
row.classList.add("cart-row");


row.innerHTML = `
<p>${item.name}</p>
<p>RM ${item.price}</p>
<button onclick="removeItem(${index})">Remove</button>
`;


cartItems.appendChild(row);
total += item.price;
});


cartTotal.textContent = "RM " + total;
}


// Remove item from cart
function removeItem(index) {
cart.splice(index, 1);
localStorage.setItem("cart", JSON.stringify(cart));
displayCart();
}


// Clear entire cart
function clearCart() {
localStorage.removeItem("cart");
cart = [];
displayCart();
}


// Load cart when page opens
document.addEventListener("DOMContentLoaded", displayCart);

function processPayment() {
    const cart = JSON.parse(localStorage.getItem("cart")) || [];

    localStorage.setItem("order", JSON.stringify(cart));
    localStorage.removeItem("cart");

    window.location.href = "order-summary.html";
}
