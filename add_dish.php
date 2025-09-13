<?php
include(__DIR__ . "/includes/db.php");

// Fetch categories for dropdown
$catResult = $conn->query("SELECT * FROM categories");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Add Dish</title>
  <!-- ✅ Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
  <div class="card shadow p-4">
    <h2 class="mb-4">🍴 Add New Dish</h2>

    <form action="save_dish.php" method="POST" enctype="multipart/form-data">
      <!-- Dish Name -->
      <div class="mb-3">
        <label class="form-label">Dish Name</label>
        <input type="text" name="name" class="form-control" required>
      </div>

      <!-- Price -->
      <div class="mb-3">
        <label class="form-label">Price (₹)</label>
        <input type="number" name="price" class="form-control" required>
      </div>

      <!-- Category -->
      <div class="mb-3">
        <label class="form-label">Category</label>
        <select name="category_id" class="form-select" required>
          <option value="">-- Select Category --</option>
          <?php while($cat = $catResult->fetch_assoc()): ?>
            <option value="<?php echo $cat['id']; ?>">
              <?php echo $cat['name']; ?>
            </option>
          <?php endwhile; ?>
        </select>
      </div>

      <!-- Dish Image -->
      <div class="mb-3">
        <label class="form-label">Dish Image</label>
        <input type="file" name="image" class="form-control">
      </div>

      <!-- Submit -->
      <button type="submit" class="btn btn-success">✅ Add Dish</button>
    </form>
  </div>
</div>

<!-- ✅ Bootstrap JS (optional, for dropdowns, modals, etc.) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
