<?php
session_start();
include(__DIR__ . "/includes/db.php");

// ✅ Update status
if (isset($_POST['update_status'])) {
    $order_id = (int)$_POST['order_id'];
    $status = $_POST['status'];

    $stmt = $conn->prepare("UPDATE orders SET status=? WHERE id=?");
    $stmt->bind_param("si", $status, $order_id);

    if ($stmt->execute()) {
        echo "<script>
                alert('Status has been changed to \"$status\" successfully.');
                window.location.href = 'order.php';
              </script>";
        exit;
    } else {
        echo "<script>
                alert('Error updating status: " . addslashes($conn->error) . "');
                window.location.href = 'order.php';
              </script>";
        exit;
    }
}

// ✅ Add order to bill
if (isset($_POST['add_to_bill'])) {
    $order_id = (int)$_POST['order_id'];
    $stmt = $conn->prepare("UPDATE orders SET added_to_bill=1 WHERE id=?");
    $stmt->bind_param("i", $order_id);

    if ($stmt->execute()) {
        echo "<script>
                alert('Order #$order_id has been added to the bill.');
                window.location.href = 'order.php';
              </script>";
        exit;
    } else {
        echo "<script>
                alert('Error adding order to bill: " . addslashes($conn->error) . "');
                window.location.href = 'order.php';
              </script>";
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Management - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container">
        <a class="navbar-brand" href="#">🍽 Dan's Place - Admin</a>
        <ul class="navbar-nav ms-auto">
            <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
            <li class="nav-item"><a class="nav-link active" href="menu.php">Menu</a></li>
            <li class="nav-item"><a class="nav-link active" href="order.php">Orders</a></li>
            <li class="nav-item"><a class="nav-link" href="bill.php">Bill</a></li>
        </ul>
    </div>
</nav>

<div class="container py-5">
    <h1 class="text-center mb-4">📋 Order Management</h1>

    <?php
    // 🔥 Show only orders that are NOT added to bill
    $orders = $conn->query("SELECT * FROM orders WHERE added_to_bill = 0 ORDER BY table_no, id DESC");
    if ($orders->num_rows > 0):
        while ($order = $orders->fetch_assoc()):
    ?>
        <div class="card mb-4 shadow-sm">
            <div class="card-header bg-dark text-white">
                Table <?php echo $order['table_no']; ?> - Order #<?php echo $order['id']; ?>
                <span class="badge bg-<?php echo ($order['status'] == 'Served' ? 'success' : ($order['status'] == 'Making' ? 'warning text-dark' : 'secondary')); ?> float-end">
                    <?php echo $order['status']; ?>
                </span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered mb-0 text-center align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Dish</th>
                                <th>Qty</th>
                                <th>Price (₹)</th>
                                <th>Total (₹)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $items = $conn->query("SELECT * FROM order_items WHERE order_id=".$order['id']);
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
            <div class="card-footer text-center">
                <!-- Change Status -->
                <form method="POST" class="d-inline">
                    <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                    <select name="status" class="form-select d-inline w-auto">
                        <option value="Pending" <?php if($order['status']=='Pending') echo "selected"; ?>>Pending</option>
                        <option value="Making" <?php if($order['status']=='Making') echo "selected"; ?>>Making</option>
                        <option value="Served" <?php if($order['status']=='Served') echo "selected"; ?>>Served</option>
                    </select>
                    <button type="submit" name="update_status" class="btn btn-primary btn-sm">Update</button>
                </form>

                <!-- Add to Bill -->
                <form method="POST" class="d-inline">
                    <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                    <button type="submit" name="add_to_bill" class="btn btn-success btn-sm">Add to Bill</button>
                </form>
            </div>
        </div>
    <?php endwhile; else: ?>
        <p class="text-center text-muted fs-5">No orders available.</p>
    <?php endif; ?>
</div>

<!-- Footer -->
<footer class="bg-dark text-light text-center py-3 mt-5">
    <p class="mb-0">&copy; <?php echo date("Y"); ?> Dan's Place | Developed by Dharmesh Chavda</p>
</footer>
</body>
</html>
