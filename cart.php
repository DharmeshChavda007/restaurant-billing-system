<?php
session_start();

// ✅ Add to cart
if (isset($_POST['add_to_cart'])) {
    $dish_id = $_POST['dish_id'];
    $dish_name = $_POST['dish_name'];
    $dish_price = $_POST['dish_price'];
    $quantity = (int)$_POST['quantity'];

    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    if (isset($_SESSION['cart'][$dish_id])) {
        $_SESSION['cart'][$dish_id]['quantity'] += $quantity;
    } else {
        $_SESSION['cart'][$dish_id] = [
            'id' => $dish_id,
            'name' => $dish_name,
            'price' => $dish_price,
            'quantity' => $quantity
        ];
    }

    header("Location: cart.php");
    exit;
}

// ✅ Remove single item
if (isset($_GET['remove'])) {
    $remove_id = $_GET['remove'];
    if (isset($_SESSION['cart'][$remove_id])) {
        unset($_SESSION['cart'][$remove_id]);
    }
    header("Location: cart.php");
    exit;
}

// ✅ Clear all cart
if (isset($_GET['clear'])) {
    unset($_SESSION['cart']);
    header("Location: cart.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Cart - Dan's Place</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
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
    <h1 class="text-center mb-4">🛒 Your Cart</h1>

    <?php if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])): ?>
        <div class="table-responsive">
            <table class="table table-bordered align-middle text-center">
                <thead class="table-dark">
                    <tr>
                        <th>Dish</th>
                        <th>Price (₹)</th>
                        <th>Quantity</th>
                        <th>Total (₹)</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $grand_total = 0;
                    foreach ($_SESSION['cart'] as $item): 
                        $total = $item['price'] * $item['quantity'];
                        $grand_total += $total;
                    ?>
                    <tr>
                        <td><?php echo $item['name']; ?></td>
                        <td><?php echo $item['price']; ?></td>
                        <td><?php echo $item['quantity']; ?></td>
                        <td><?php echo $total; ?></td>
                        <td>
                            <a href="cart.php?remove=<?php echo $item['id']; ?>" class="btn btn-danger btn-sm">Remove</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <tr class="table-secondary">
                        <td colspan="3"><strong>Grand Total</strong></td>
                        <td colspan="2"><strong>₹<?php echo $grand_total; ?></strong></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-between">
            <a href="cart.php?clear=1" class="btn btn-warning">Clear Cart</a>
            <a href="place_order.php" class="btn btn-success">Proceed to Checkout</a>
        </div>
    <?php else: ?>
        <p class="text-center text-muted fs-5">Your cart is empty.  
            <a href="menu.php" class="btn btn-primary btn-sm ms-2">Go to Menu</a>
        </p>
    <?php endif; ?>
</div>

<footer class="bg-dark text-light text-center py-3 mt-5">
    <p class="mb-0">&copy; <?php echo date("Y"); ?> Dan's Place | Developed by Dharmesh Chavda</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
