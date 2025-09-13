<?php
// index.php
session_start();

// Optional: redirect to login if not logged in
// if (!isset($_SESSION['username'])) {
//     header('Location: login.php');
//     exit();
// }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restaurant Billing System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f8f9fa;
            font-family: Arial, sans-serif;
        }
        .navbar-brand {
            font-weight: bold;
            font-size: 1.4rem;
            color: #ffffffff;
        }
        .card {
            transition: transform 0.2s;
            border-radius: 12px;
        }
        .card:hover {
            transform: scale(1.03);
        }
       .dashboard-header {
    background: url("../uploads/Header_img.jpg") no-repeat center center;
    background-size: cover;
    height: 400px;
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 20px;   /* 🔹 Rounded corners */
    overflow: hidden;      /* 🔹 Ensures image doesn't overflow outside the rounded corners */
}


.dashboard-header .overlay {
    background: rgba(0, 0, 0, 0.4); /* Transparent dark layer */
    padding: 40px;
    border-radius: 12px;
}


        .dashboard {
            padding: 40px 0;
        }
        footer {
            background: #1e2329ff;
            color: #ffffffff;
            padding: 15px 0;
            text-align: center;
            margin-top: 40px;
        }
        

.parent {
    display: grid;
    grid-template-columns: repeat(6, 1fr);
    grid-template-rows: repeat(5, 1fr);
    gap: 8px;
}
    
.div3 {
    grid-column: span 3 / span 3;
    grid-row: span 5 / span 5;
}

.div4 {
    grid-column: span 3 / span 3;
    grid-row: span 5 / span 5;
    grid-column-start: 4;
}
    
.parent {
    display: grid;
    grid-template-columns: repeat(6, 1fr);
    grid-template-rows: repeat(5, 1fr);
    gap: 8px;
}
    
.div3 {
    grid-column: span 3 / span 3;
    grid-row: span 5 / span 5;
}

.div4 {
    grid-column: span 3 / span 3;
    grid-row: span 5 / span 5;
    grid-column-start: 4;
}
            
        
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container">
        <a class="navbar-brand" href="#">🍽 Dan's Place</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link active" href="#">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="menu.php">Menu</a></li>
                <li class="nav-item"><a class="nav-link" href="order.php">Cart</a></li>
                <li class="nav-item"><a class="nav-link" href="place_order.php">Place Order</a></li>
                <li class="nav-item"><a class="nav-link" href="order_status.php">Order Status</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- Dashboard -->
<div class="container dashboard">
    <!-- Dashboard -->
<div class="container-fluid dashboard-header text-center mb-5">
    <div class="overlay">
        <h1 class="fw-bold text-white">Welcome To Dan's Place</h1>
        <p class="text-light">Where Every Bite Feels Like Home</p>
    </div>
</div>
<center><h4>--------------- LATATEST DISHISES --------------</h4></center>
    <div class="row g-4 mt-3">
    <!-- Dish 1 -->
    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-body text-center">
                <img src="../uploads/dish1.jpg" alt="Dish 1" 
                     class="img-fluid rounded mb-3" 
                     style="height: 200px; width: 100%; object-fit: cover;">
                <h5 class="card-title">Ratatouille</h5>
                <p class="text-success fw-bold">₹250</p> <!-- 🔹 Price -->
            </div>
        </div>
    </div>

    <!-- Dish 2 -->
    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-body text-center">
                <img src="../uploads/dish2.jpg" alt="Dish 2" 
                     class="img-fluid rounded mb-3" 
                     style="height: 200px; width: 100%; object-fit: cover;">
                <h5 class="card-title">Spaghetti</h5>
                <p class="text-success fw-bold">₹180</p> <!-- 🔹 Price -->
            </div>
        </div>
    </div>

    <!-- Dish 3 -->
    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-body text-center">
                <img src="../uploads/dish3.jpg" alt="Dish 3" 
                     class="img-fluid rounded mb-3" 
                     style="height: 200px; width: 100%; object-fit: cover;">
                <h5 class="card-title">Cheeseburger</h5>
                <p class="text-success fw-bold">₹220</p> <!-- 🔹 Price -->
            </div>
        </div>
    </div>
</div>


<div class="parent">
        <div class="div3 mt-5">Welcome to Dan’s Place, a cozy dine-in restaurant where flavor meets comfort.
Nestled in the heart of the city, we’re passionate about serving dishes that bring people together. From homestyle classics to chef-inspired specials, every plate is crafted with fresh ingredients, authentic recipes, and a touch of creativity.</div>
    <div class="div4 mt-5"><img src="../uploads/img1.jpg" alt="Dan's" class="img-fluid rounded mb-3" 
                     style="height: 200px; width: 100%; object-fit: cover;"></div>
</div>
    
<div class="parent">
        <div class="div3 mt-5"><img src="../uploads/img2.jpg" alt="Dan's" class="img-fluid rounded mb-3" 
                     style="height: 200px; width: 100%; object-fit: cover;"></div>
    <div class="div4 mt-5 ">What makes us special?

Fresh & Local Ingredients – we believe great taste starts with quality produce.

Signature Dishes – try our famous Ratatouille, creamy Spaghetti, and juicy Cheeseburger.

Warm Ambience – designed for families, friends, and foodies to feel at home.

Affordable Luxury – gourmet flavors without breaking the bank.</div>
</div>
    <div class="parent">
        <div class="div3 mt-5">Whether you’re here for a quick lunch, a romantic dinner, or a weekend celebration, our team is ready to make your dining experience memorable. At Dan’s Place, you don’t just eat food — you share moments, laughter, and good vibes.</div>
    <div class="div4 mt-5"><img src="../uploads/img3.jpg" alt="Dan's" class="img-fluid rounded mb-3" 
                     style="height: 200px; width: 100%; object-fit: cover;"></div>
</div>
    
<!-- Footer -->
<footer>
    <p class="mb-0">&copy; <?php echo date("Y"); ?> Dan's Place | Developed by Dharmesh Chavda</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
