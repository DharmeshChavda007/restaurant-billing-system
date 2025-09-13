<?php
session_start();
include(__DIR__ . "/../admin/includes/db.php");

// ✅ First try to get from URL
if (isset($_GET['table_no'])) {
    $table_no = (int)$_GET['table_no'];
    $_SESSION['table_no'] = $table_no; // save to session for later use
} elseif (isset($_SESSION['table_no'])) {
    $table_no = (int)$_SESSION['table_no'];
} else {
    $table_no = 1; // default fallback
}


// ✅ Fetch only pending/making orders
$sql = "SELECT * FROM orders WHERE table_no = ? AND status != 'Served' ORDER BY id DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $table_no);
$stmt->execute();
$orders = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Status - Dan's Place</title>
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
                <li class="nav-item"><a class="nav-link" href="cart.php">Cart</a></li>
                <li class="nav-item"><a class="nav-link" href="place_order.php">Place Order</a></li>
                <li class="nav-item"><a class="nav-link active" href="order_status.php">Order Status</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="container py-5">
    <h1 class="text-center mb-4">📋 Your Active Orders - Table <?php echo $table_no; ?></h1>

    <?php if ($orders->num_rows > 0): ?>
        <?php while ($order = $orders->fetch_assoc()): ?>
            <div class="card mb-4 shadow-sm">
                <div class="card-header bg-dark text-white">
                    Order #<?php echo $order['id']; ?> | <?php echo $order['customer_name']; ?> 
                    <span class="badge bg-<?php echo ($order['status'] == 'Making' ? 'warning text-dark' : 'secondary'); ?> float-end">
                        <?php echo $order['status']; ?>
                    </span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-bordered mb-0 text-center align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Dish</th>
                                    <th>Quantity</th>
                                    <th>Price (₹)</th>
                                    <th>Total (₹)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $item_sql = "SELECT * FROM order_items WHERE order_id = ?";
                                $stmt_item = $conn->prepare($item_sql);
                                $stmt_item->bind_param("i", $order['id']);
                                $stmt_item->execute();
                                $items = $stmt_item->get_result();
                                $order_total = 0;
                                while ($item = $items->fetch_assoc()):
                                    $line_total = $item['price'] * $item['quantity'];
                                    $order_total += $line_total;
                                ?>
                                <tr>
                                    <td><?php echo $item['dish_name']; ?></td>
                                    <td><?php echo $item['quantity']; ?></td>
                                    <td><?php echo $item['price']; ?></td>
                                    <td><?php echo $line_total; ?></td>
                                </tr>
                                <?php endwhile; ?>
                                <tr class="table-secondary">
                                    <td colspan="3"><strong>Total</strong></td>
                                    <td><strong>₹<?php echo $order_total; ?></strong></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p class="text-center text-muted fs-5">✅ All your orders have been served.</p>
    <?php endif; ?>
</div>

<footer class="bg-dark text-light text-center py-3 mt-5">
    <p class="mb-0">&copy; <?php echo date("Y"); ?> Dan's Place | Developed by Dharmesh Chavda</p>
</footer>

</body>
</html>
