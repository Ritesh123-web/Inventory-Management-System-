<?php
session_start();
include "config/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

/* GET PRODUCTS */
$products = mysqli_query($conn, "SELECT * FROM products");
?>

<!DOCTYPE html>
<html>
<head>
    <title>POS Billing</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-4">

    <h3 class="mb-4">🧾 POS Billing System</h3>
    <!-- CUSTOMER NAME -->
<div class="mb-3">
    <label class="form-label fw-bold">Customer Name</label>
    <input type="text" id="customer_name" class="form-control" placeholder="Enter customer name">
</div>


    <!-- PRODUCT SELECT -->
    <div class="row g-2 mb-3">
        <div class="col-md-5">
            <select id="product" class="form-select">
                <option value="">Select Product</option>
                <?php while($p = mysqli_fetch_assoc($products)) { ?>
                    <option
                       value="<?= $p['id'] ?>"
                        data-name="<?= $p['product_name'] ?>"
                         data-price="<?= $p['price'] ?>">
                      <?= $p['product_name'] ?> (₹<?= $p['price'] ?>)
                    </option>

                <?php } ?>
            </select>
        </div>

        <div class="col-md-3">
            <input type="number" id="qty" class="form-control" placeholder="Quantity" min="1">
        </div>

        <div class="col-md-2">
            <button class="btn btn-primary w-100" onclick="addProductToCart()">Add</button>
        </div>
    </div>

    <!-- CART TABLE -->
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Product</th>
                <th>Price</th>
                <th>Qty</th>
                <th>Total</th>
                <th>Remove</th>
            </tr>
        </thead>
        <tbody id="cart-body"></tbody>

    </table>

    <h4 class="text-end">Grand Total: ₹<span id="grand-total">0</span></h4>

    <div class="text-end mt-3">
        <button class="btn btn-success" onclick="saveOrder()">Save Order</button>
    </div>

</div>

<script>
let cart = [];
let grandTotal = 0;

function addProductToCart() {

    const productSelect = document.getElementById("product");
    const qtyInput = document.getElementById("qty");

    const option = productSelect.options[productSelect.selectedIndex];

    const name = option.getAttribute("data-name");
    const price = parseFloat(option.getAttribute("data-price"));
    const qty = parseInt(qtyInput.value);

    if (!name || !price || !qty || qty <= 0) {
        alert("Select product and quantity");
        return;
    }

    const total = price * qty;

    cart.push({ name, price, qty, total });
    grandTotal += total;

    renderCart();
}

function renderCart() {

    // ✅ FIXED IDs
    const tbody = document.getElementById("cart-body");
    const totalBox = document.getElementById("grand-total");

    tbody.innerHTML = "";

    cart.forEach((item, index) => {
        tbody.innerHTML += `
        <tr>
            <td>${item.name}</td>
            <td>₹${item.price}</td>
            <td>${item.qty}</td>
            <td>₹${item.total}</td>
            <td>
                <button class="btn btn-danger btn-sm" onclick="removeItem(${index})">X</button>
            </td>
        </tr>`;
    });

    totalBox.innerText = grandTotal;
}

function removeItem(index) {
    grandTotal -= cart[index].total;
    cart.splice(index, 1);
    renderCart();
}

function saveOrder() {

    const customerName = document.getElementById("customer_name").value.trim();

    if (customerName === "") {
        alert("Please enter customer name");
        return;
    }

    if (cart.length === 0) {
        alert("Cart is empty");
        return;
    }

    fetch("save_order.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({
            customer_name: customerName,
            cart: cart,
            grandTotal: grandTotal
        })
    })
    .then(res => res.text())
    .then(msg => {
        alert(msg);

        // 🔥 Redirect to appropriate dashboard
        window.location.href = "<?= $_SESSION['role'] === 'admin' ? 'admindashboard.php' : 'staffdashboard.php' ?>";

    });
}

</script>



</body>
</html>
