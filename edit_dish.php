<?php
// ✅ Correct include path
include 'includes/db.php';

// ✅ Get dish details
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $result = $conn->query("SELECT * FROM menu WHERE id = $id");
    $dish = $result->fetch_assoc();
}

// ✅ Get all categories for dropdown
$categories = $conn->query("SELECT * FROM categories");

// ✅ Handle update
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = intval($_POST['id']);
    $name = $_POST['name'];
    $price = $_POST['price'];
    $category = $_POST['category']; // selected category

    if (!empty($_FILES['image']['name'])) {
        $image = $_FILES['image']['name'];
        $target = "uploads/" . basename($image);
        move_uploaded_file($_FILES['image']['tmp_name'], $target);

        $conn->query("UPDATE menu 
                      SET name='$name', price='$price', category='$category', image='$image' 
                      WHERE id=$id");
    } else {
        $conn->query("UPDATE menu 
                      SET name='$name', price='$price', category='$category' 
                      WHERE id=$id");
    }

    header("Location: menu.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Dish</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="container mt-5">
    <h2>Edit Dish</h2>

    <form method="POST" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?php echo $dish['id']; ?>">

        <div class="mb-3">
            <label class="form-label">Dish Name</label>
            <input type="text" name="name" class="form-control" value="<?php echo $dish['name']; ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Price</label>
            <input type="number" step="0.01" name="price" class="form-control" value="<?php echo $dish['price']; ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Category</label>
            <select name="category" class="form-control" required>
                <option value="">-- Select Category --</option>
                <?php while($cat = $categories->fetch_assoc()): ?>
                    <option value="<?php echo $cat['name']; ?>" 
                        <?php if($cat['name'] == $dish['category']) echo "selected"; ?>>
                        <?php echo $cat['name']; ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Current Image</label><br>
            <img src="uploads/<?php echo $dish['image']; ?>" width="100" class="mb-2">
            <input type="file" name="image" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary">Update Dish</button>
        <a href="menu.php" class="btn btn-secondary">Cancel</a>
    </form>
</body>
</html>
