<?php
session_start();
include('connect.php');

// Filter by category using $_GET (Lecture: PHP SQL Data Filtering)
if (isset($_GET['category']) && $_GET['category'] != "") {
    $category = mysqli_real_escape_string($conn, $_GET['category']);
    $sql = "SELECT * FROM products WHERE category='$category'";
} else {
    $sql = "SELECT * FROM products";
}

$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html>
<body>
<div class="intro-box">
    <title>Solfage Music Shop</title>
    <link rel="stylesheet" href="style.css">
</div>		

<div class="nav"> <!-- Changed from "nav" to "navbar" and moved into body -->
    <a href="https://www.fontspace.com/category/music"><img src="https://see.fontimg.com/api/rf5/aAzK/ZjQyYmFjMGI5YWI1NDlhYzgwYTVlNjJjMzEyNjk1OTUudHRm/U29sZmVnZSBNdXNpYyBTaG9w/alphamusicman.png?r=fs&h=65&w=1000&fg=000000&bg=FFFFFF&tb=1&s=65" alt="Music fonts"></a>
    <a href="http://localhost/SE-Final-Project/cart.php">Cart (<?php echo isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0; ?>)</a>
	<a href="http://localhost/SE-Final-Project/admin.php"><img src="https://see.fontimg.com/api/rf5/yYOEm/YjA0ZjI2YTZlZDUzNGJlZmIzY2Q1NjA3Yzk5Y2RlZDUudHRm/QWRtaW5pc3RyYXRpb24g/sonali-regular.png?r=fs&h=52&w=1000&fg=000000&bg=FFFFFF&tb=1&s=52" alt="Administration"></a>
</div>

<h1>Music Instrument Shop</h1>

<!-- Category Filter Form using $_GET -->
<form method="GET" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
    Filter by Category:
    <select name="category">
        <option value="">All Instruments</option>
            <!-- Clarinet,Flutes,and Saxophone -->
            <option value="Woodwinds">Woodwinds</option>
            <!-- Trumpts,Trombone -->
            <option value="Brass">Brass</option>
            <!-- Guitars,Violin -->
            <option value="Strings">Strings</option>
            <!-- Drums -->
            <option value="Percussion">Percussion</option>
            <!-- Keyboards -->
            <option value="Keyboards">Keyboards</option>
    </select>
    <input type="submit" value="Filter">
</form>
<br>

<!-- product-card template -->
<div class="product">
    <img src="" alt="">
    <?php if ($result && $result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
            <div class="product-card">
                <?php if (!empty($row['image_url'])): ?>
                    <img src="<?php echo htmlspecialchars($row['image_url']); ?>" alt="<?php echo htmlspecialchars($row['name']); ?>">
                <?php endif; ?>
                <h3 class="product-title"><?php echo htmlspecialchars($row['name']); ?></h3>
                <p class="product-category">Category: <?php echo htmlspecialchars($row['category']); ?></p>
                <p class="product-description"><?php echo htmlspecialchars($row['description']); ?></p>
                <p class="product-price"><strong>Price: $<?php echo number_format((float)$row['price'], 2); ?></strong></p>
                <p class="product-stock">In Stock: <?php echo (int)$row['stock_quantity']; ?></p>

                <form method="POST" action="cart.php">
                    <input type="hidden" name="product_id" value="<?php echo (int)$row['id']; ?>">
                    <input type="submit" name="add" value="Add to Cart" <?php if ((int)$row['stock_quantity'] <= 0) echo 'disabled'; ?>>
                </form>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p>No instruments found in this category.</p>
    <?php endif; ?>
</div>

<?php
// Display products using mysqli_num_rows and mysqli_fetch_assoc
if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<div class='product'>";
        if (!empty($row['image_url'])) {
            echo "<img src='" . $row['image_url'] . "' alt='Instrument'>";
        }
        echo "<h3>" . $row["name"] . "</h3>";
        echo "<p>Category: " . $row["category"] . "</p>";
        echo "<p>" . $row["description"] . "</p>";
        echo "<p><strong>Price: $" . $row["price"] . "</strong></p>";
        echo "<p>In Stock: " . $row["stock_quantity"] . "</p>";

        if ($row["stock_quantity"] > 0) {
            echo "<form method='POST' action='cart.php'>";
            echo "<input type='hidden' name='product_id' value='" . $row["id"] . "'>";
            echo "<input type='submit' name='add' value='Add to Cart'>";
            echo "</form>";
        } else {
            echo "<p style='color:red;'>Out of Stock</p>";
        }
        echo "</div>";
    }
} else {
    echo "0 results";
}
mysqli_close($conn);
?>

</body>
</html>



