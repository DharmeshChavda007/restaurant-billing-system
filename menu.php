<?php
// Include database connection
include(__DIR__ . "/../admin/includes/db.php");

// Get selected category (if any)
$selected_category = isset($_GET['category']) ? $_GET['category'] : '';

// Fetch categories from categories table
$category_sql = "SELECT id, name FROM categories";
$category_result = $conn->query($category_sql);

// Fetch dishes with category join
if (!empty($selected_category)) {
    $sql = "SELECT m.id, m.name, m.price, m.image, c.name AS category_name 
            FROM menu m 
            JOIN categories c ON m.category_id = c.id 
            WHERE m.category_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $selected_category);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $sql = "SELECT m.id, m.name, m.price, m.image, c.name AS category_name 
            FROM menu m 
            JOIN categories c ON m.category_id = c.id";
    $result = $conn->query($sql);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dan's Place - Menu</title>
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
                <li class="nav-item"><a class="nav-link active" href="index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="menu.php">Menu</a></li>
                <li class="nav-item"><a class="nav-link" href="cart.php">Cart</a></li>
                <li class="nav-item"><a class="nav-link" href="place_order.php">Place Order</a></li>
                <li class="nav-item"><a class="nav-link" href="order_status.php">Order Status</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="container py-5">
    <h1 class="text-center mb-4">Our Menu</h1>

    <!-- Category Dropdown Filter -->
    <form method="GET" action="menu.php" class="d-flex justify-content-center mb-4">
        <select name="category" class="form-select w-auto me-2" onchange="this.form.submit()">
            <option value="">All Categories</option>
            <?php if ($category_result && $category_result->num_rows > 0): ?>
                <?php while ($cat = $category_result->fetch_assoc()): ?>
                    <option value="<?php echo $cat['id']; ?>" 
                        <?php echo ($selected_category == $cat['id']) ? 'selected' : ''; ?>>
                        <?php echo $cat['name']; ?>
                    </option>
                <?php endwhile; ?>
            <?php endif; ?>
        </select>
    </form>

    <!-- Menu Items -->
    <div class="row g-4">
        <?php if ($result && $result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <div class="col-md-4">
                    <div class="card shadow-sm h-100">
                        <!-- Dish Image -->
                        <?php if (!empty($row['image'])): ?>
                           <img src="../uploads/<?php echo $row['image']; ?>" 
                                    class="card-img-top" 
                                    style="height:200px; object-fit:cover;" 
                                    alt="<?php echo $row['name']; ?>">
                        <?php else: ?>
                            <img src="../uploads/default.jpg" 
                                class="card-img-top" 
                                style="height:200px; object-fit:cover;" 
                                alt="No image">
                        <?php endif; ?>

                        <!-- Dish Details -->
                        <div class="card-body text-center">
                            <h5 class="card-title"><?php echo $row['name']; ?></h5>
                            <p class="text-muted">Category: <?php echo $row['category_name']; ?></p>
                            <p class="card-text text-muted">₹<?php echo $row['price']; ?></p>
                        </div>

                        <!-- Add to Cart -->
                        <div class="card-footer text-center">
                            <form method="POST" action="cart.php">
                                <input type="hidden" name="dish_id" value="<?php echo $row['id']; ?>">
                                <input type="hidden" name="dish_name" value="<?php echo $row['name']; ?>">
                                <input type="hidden" name="dish_price" value="<?php echo $row['price']; ?>">
                                <input type="number" name="quantity" value="1" min="1" class="form-control mb-2">
                                <button type="submit" name="add_to_cart" class="btn btn-success btn-sm">
                                    Add to Cart 🛒
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p class="text-center text-muted">No dishes found in this category.</p>
        <?php endif; ?>
    </div>
</div>

<!-- Footer -->
<footer class="bg-dark text-light text-center py-3 mt-5">
    <p class="mb-0">&copy; <?php echo date("Y"); ?> Dan's Place | Developed by Dharmesh Chavda</p>
</footer>

</body>
</html>
