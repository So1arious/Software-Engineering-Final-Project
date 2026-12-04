<?php
session_start();
include('connect.php');

// Filter by category using $_GET
if (isset($_GET['category']) && $_GET['category'] != "") {
    $category = mysqli_real_escape_string($conn, $_GET['category']);
    $sql = "SELECT * FROM products WHERE category='$category'";
} else {
    $sql = "SELECT * FROM products";
}

$result = mysqli_query($conn, $sql);
$selected_category = isset($_GET['category']) ? $_GET['category'] : '';
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Solfege Music Shop</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="nav">
    <a href="shop.php">
        <img src="https://see.fontimg.com/api/rf5/aAzK/ZjQyYmFjMGI5YWI1NDlhYzgwYTVlNjJjMzEyNjk1OTUudHRm/U29sZmVnZSBNdXNpYyBTaG9w/alphamusicman.png?r=fs&h=65&w=1000&fg=000000&bg=FFFFFF&tb=1&s=65" alt="Solfege Music Shop" style="max-height: 45px; width: auto;">
    </a>
    <a href="cart.php">Cart (<?php echo isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0; ?>)</a>
    <a href="admin.php">
        <img src="https://see.fontimg.com/api/rf5/yYOEm/YjA0ZjI2YTZlZDUzNGJlZmIzY2Q1NjA3Yzk5Y2RlZDUudHRm/QWRtaW5pc3RyYXRpb24g/sonali-regular.png?r=fs&h=52&w=1000&fg=000000&bg=FFFFFF&tb=1&s=52" alt="Administration" style="max-height: 40px; width: auto;">
    </a>
</div>

<div class="intro-box">
    <h1>Music Instrument Shop</h1>

    <!-- Category Filter Form using $_GET -->
    <form method="GET" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
        Filter by Category:
        <select name="category">
            <option value="" <?php if ($selected_category == '') echo 'selected'; ?>>All Instruments</option>
            <!-- Clarinet, Flutes, and Saxophone -->
            <option value="Woodwinds" <?php if ($selected_category == 'Woodwinds') echo 'selected'; ?>>Woodwinds</option>
            <!-- Trumpets, Trombone -->
            <option value="Brass" <?php if ($selected_category == 'Brass') echo 'selected'; ?>>Brass</option>
            <!-- Guitars, Violin -->
            <option value="Strings" <?php if ($selected_category == 'Strings') echo 'selected'; ?>>Strings</option>
            <!-- Drums -->
            <option value="Percussion" <?php if ($selected_category == 'Percussion') echo 'selected'; ?>>Percussion</option>
            <!-- Keyboards -->
            <option value="Keyboards" <?php if ($selected_category == 'Keyboards') echo 'selected'; ?>>Keyboards</option>
        </select>
        <input type="submit" value="Filter">
    </form>
</div>

<!-- Product Cards -->
<?php if ($result && mysqli_num_rows($result) > 0): ?>
    <?php while ($row = mysqli_fetch_assoc($result)): ?>
        <div class="product">
            <?php if (!empty($row['image_url'])): ?>
                <img src="<?php echo htmlspecialchars($row['image_url']); ?>" alt="<?php echo htmlspecialchars($row['name']); ?>">
            <?php endif; ?>
            <h3><?php echo htmlspecialchars($row['name']); ?></h3>
            <p>Category: <?php echo htmlspecialchars($row['category']); ?></p>
            <p><?php echo htmlspecialchars($row['description']); ?></p>
            <p><strong>Price: $<?php echo number_format((float)$row['price'], 2); ?></strong></p>
            <p>In Stock: <?php echo (int)$row['stock_quantity']; ?></p>

            <?php if ((int)$row['stock_quantity'] > 0): ?>
                <form method="POST" action="cart.php">
                    <input type="hidden" name="product_id" value="<?php echo (int)$row['id']; ?>">
                    <input type="submit" name="add" value="Add to Cart">
                </form>
            <?php else: ?>
                <p style="color:red; font-weight:bold;">Out of Stock</p>
            <?php endif; ?>
        </div>
    <?php endwhile; ?>
<?php else: ?>
    <p>No instruments found in this category.</p>
<?php endif; ?>

<?php mysqli_close($conn); ?>
</body>
</html>


