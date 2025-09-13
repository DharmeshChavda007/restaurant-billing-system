<?php
session_start();
include(__DIR__ . "/includes/db.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bill - Dan's Place</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom CSS for Bill Template -->
    <style>
        body {
            background-color: #f8f9fa;
        }
        .bill-card {
            border: 2px solid #333;
            border-radius: 10px;
            padding: 20px;
            background: #fff;
            font-family: 'Courier New', Courier, monospace;
        }
        .bill-header {
            text-align: center;
            border-bottom: 2px dashed #333;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }
        .bill-header h2 {
            font-weight: bold;
            margin: 0;
        }
        .bill-header p {
            margin: 0;
            font-size: 14px;
        }
        .bill-footer {
            border-top: 2px dashed #333;
            padding-top: 10px;
            margin-top: 15px;
            text-align: center;
        }
        .print-btn {
            display: block;
            margin: 20px auto;
        }
        @media print {
            .no-print {
                display: none !important;
            }
            body {
                background: #fff;
            }
            .bill-card {
                border: none;
                box-shadow: none;
            }
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm no-print">
    <div class="container">
        <a class="navbar-brand" href="#">🍽 Dan's Place - Admin</a>
        <ul class="navbar-nav ms-auto">
            <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
            <li class="nav-item"><a class="nav-link" href="menu.php">Menu</a></li>
            <li class="nav-item"><a class="nav-link" href="order.php">Orders</a></li>
            <li class="nav-item"><a class="nav-link active" href="bill.php">Bill</a></li>
        </ul>
    </div>
</nav>

<div class="container py-5">
    <h1 class="text-center mb-4">🧾 Bill Summary</h1>

    <?php
    // ✅ Fetch all orders that are added to bill (group by table)
    $orders = $conn->query("SELECT DISTINCT table_no FROM orders WHERE added_to_bill = 1 ORDER BY table_no ASC");

    if ($orders->num_rows > 0):
        while ($table = $orders->fetch_assoc()):
            $table_no = $table['table_no'];

            // Fetch all orders for this table
            $order_list = $conn->query("SELECT * FROM orders WHERE table_no = $table_no AND added_to_bill = 1 ORDER BY id ASC");

            $table_subtotal = 0;
    ?>
        <div class="bill-card mb-4 shadow-sm">
            <div class="bill-header">
                <h2>Dan's Place</h2>
                <p>123 Food Street, City Center</p>
                <p>Phone: +91 98765 43210</p>
                <hr>
                <h5>Table <?php echo $table_no; ?></h5>
                <p><small>Date: <?php echo date("d-m-Y H:i"); ?></small></p>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered text-center align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>Order #</th>
                            <th>Dish</th>
                            <th>Qty</th>
                            <th>Price (₹)</th>
                            <th>Total (₹)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        while ($order = $order_list->fetch_assoc()):
                            $items = $conn->query("SELECT * FROM order_items WHERE order_id=".$order['id']);
                            while ($item = $items->fetch_assoc()):
                                $line_total = $item['price'] * $item['quantity'];
                                $table_subtotal += $line_total;
                        ?>
                        <tr>
                            <td><?php echo $order['id']; ?></td>
                            <td><?php echo $item['dish_name']; ?></td>
                            <td><?php echo $item['quantity']; ?></td>
                            <td><?php echo $item['price']; ?></td>
                            <td><?php echo $line_total; ?></td>
                        </tr>
                        <?php endwhile; endwhile; ?>
                        <tr>
                            <td colspan="4" class="text-end"><strong>Subtotal</strong></td>
                            <td><strong>₹<?php echo $table_subtotal; ?></strong></td>
                        </tr>
                        <tr>
                            <td colspan="4" class="text-end"><strong>GST (5%)</strong></td>
                            <td><strong>₹<?php echo round($table_subtotal * 0.05, 2); ?></strong></td>
                        </tr>
                        <tr>
                            <td colspan="4" class="text-end"><strong>Grand Total</strong></td>
                            <td><strong>₹<?php echo round($table_subtotal * 1.05, 2); ?></strong></td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="bill-footer">
                <p>✨ Thank you for dining with us! ✨</p>
                <p><small>Visit again - Dan's Place</small></p>
            </div>
        </div>
    <?php endwhile; ?>

        <!-- Print Button -->
        <button onclick="printAndClear(<?php echo $table_no; ?>)" class="btn btn-primary btn-lg print-btn no-print">🖨 Print Bill</button>
    <?php else: ?>
        <p class="text-center text-muted fs-5">No bills available.</p>
    <?php endif; ?>
</div>

<!-- Footer -->
<footer class="bg-dark text-light text-center py-3 mt-5 no-print">
    <p class="mb-0">&copy; <?php echo date("Y"); ?> Dan's Place | Developed by Dharmesh Chavda</p>
</footer>

</body>
</html>
<script>
function printAndClear(tableNo) {
    // First Print
    window.print();

    // Then clear bill for this table using AJAX
    fetch("clear_bill.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },
        body: "table_no=" + tableNo
    })
    .then(response => response.text())
    .then(data => {
        console.log(data); // debug
        // Reload page after clearing
        location.reload();
    });
}
</script>
