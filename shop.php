<?php
session_start();
include('connect.php');

$selected_category = isset($_GET['category']) ? $_GET['category'] : '';
$selected_sort     = isset($_GET['sort']) ? $_GET['sort'] : '';

// safety
$where_sql = "";
if ($selected_category !== "") {
    $category  = mysqli_real_escape_string($conn, $selected_category);
    $where_sql = " WHERE category = '$category'";
}

// Sort
switch ($selected_sort) {
    case 'price_asc':
        $order_sql = " ORDER BY price ASC";
        break;
    case 'price_desc':
        $order_sql = " ORDER BY price DESC";
        break;
    case 'name_asc':
        $order_sql = " ORDER BY name ASC";
        break;
    case 'name_desc':
        $order_sql = " ORDER BY name DESC";
        break;
    default:
        $order_sql = " ORDER BY id ASC";
        break;
}

$sql    = "SELECT * FROM products" . $where_sql . $order_sql;
$result = mysqli_query($conn, $sql);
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
    <a href="admin.php">Admin</a>
    <a href="cart.php">Cart (<?php echo isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0; ?>)</a>
</div>

<div class="intro-box">
    <h1><i>Solfege Instrument Shop</i></h1>
    <!-- Category Filter & Sort Form using $_GET -->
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

        Sort by:
        <select name="sort">
            <option value="" <?php if ($selected_sort == '') echo 'selected'; ?>>Default</option>
            <option value="price_asc" <?php if ($selected_sort == 'price_asc') echo 'selected'; ?>>Price: Low to High</option>
            <option value="price_desc" <?php if ($selected_sort == 'price_desc') echo 'selected'; ?>>Price: High to Low</option>
            <option value="name_asc" <?php if ($selected_sort == 'name_asc') echo 'selected'; ?>>Name: A to Z</option>
            <option value="name_desc" <?php if ($selected_sort == 'name_desc') echo 'selected'; ?>>Name: Z to A</option>
        </select>

        <input type="submit" value="Apply">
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

