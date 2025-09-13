<?php
session_start();
include(__DIR__ . "/../admin/includes/db.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['table_no'])) {
    $table_no = intval($_POST['table_no']);
    $_SESSION['table_no'] = $table_no; // ✅ store table number in session
    
    if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
        echo "<script>alert('Cart is empty!'); window.location.href='cart.php';</script>";
        exit;
    }

    // Calculate total
    $total_amount = 0;
    foreach ($_SESSION['cart'] as $item) {
        $total_amount += $item['price'] * $item['quantity'];
    }

    // Find next order number for this table
    $stmt = $conn->prepare("SELECT COUNT(*) as cnt FROM orders WHERE table_no = ?");
    $stmt->bind_param("i", $table_no);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();
    $order_no = $result['cnt'] + 1;

    // Generate customer_name like "Table 2 - Order 3"
    $order_name = "Table $table_no - Order $order_no";

    // Insert into orders
    $stmt = $conn->prepare("INSERT INTO orders (customer_name, table_no, total_amount, status) VALUES (?, ?, ?, 'Pending')");
    $stmt->bind_param("sid", $order_name, $table_no, $total_amount);
    $stmt->execute();
    $order_id = $stmt->insert_id;

    // Insert into order_items
    $stmt_item = $conn->prepare("INSERT INTO order_items (order_id, dish_name, quantity, price) VALUES (?, ?, ?, ?)");
    foreach ($_SESSION['cart'] as $item) {
        $stmt_item->bind_param("isid", $order_id, $item['name'], $item['quantity'], $item['price']);
        $stmt_item->execute();
    }

    // Clear cart
    unset($_SESSION['cart']);

    // Success alert and redirect
    echo "<script>
        alert('Order for Table $table_no placed successfully!');
        window.location.href = 'order_status.php';
    </script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Place Order - Dan's Place</title>
    <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css' rel='stylesheet'>
</head>
<body class="bg-light">
    <!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container">
        <a class="navbar-brand" href="#">🍽 Dan's Place</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="menu.php">Menu</a></li>
                <li class="nav-item"><a class="nav-link active" href="cart.php">Cart</a></li>
                <li class="nav-item"><a class="nav-link" href="place_order.php">Place Order</a></li>
                <li class="nav-item"><a class="nav-link" href="order_status.php">Order Status</a></li>
            </ul>
        </div>
    </div>
</nav>
<div class="container py-5">
    <h1 class="text-center mb-4">Place Your Order</h1>
    <form method="POST">
        <div class="mb-3">
            <label for="table_no" class="form-label">Table Number</label>
            <input type="number" name="table_no" id="table_no" class="form-control" required min="1">
        </div>
        <button type="submit" class="btn btn-success w-100">Confirm Order</button>
    </form>
</div>
<footer class="bg-dark text-light text-center py-3 mt-5">
    <p class="mb-0">&copy; <?php echo date("Y"); ?> Dan's Place | Developed by Dharmesh Chavda</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
