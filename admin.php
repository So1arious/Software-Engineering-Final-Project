<?php
session_start();
include('connect.php');

// Hardcoded Admin Credentials (Lecture: Login Page Example)
$admin_user = "admin";
$admin_pass = "music123";

// Handle Logout (Lecture: Destroying a Session)
if (isset($_GET['logout'])) {
    session_unset();
    session_destroy();
    header("location: admin.php");
    exit();
}

// Handle Login
$login_error = "";
if (isset($_POST['login'])) {
    if ($_POST['username'] == $admin_user && $_POST['password'] == $admin_pass) {
        $_SESSION['loggedin'] = true;
    } else {
        $login_error = "Username or password is incorrect";
    }
}

// Handle Add Instrument + Image Upload
$msg = "";
$error_msg = "";
if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] == true) {
    if (isset($_POST['add_product'])) {
        $name = $_POST['name'];
        $category = $_POST['category'];
        $description = $_POST['description'];
        $price = $_POST['price'];
        $stock = $_POST['stock_quantity'];
        $image_url = $_POST['image_url']; // Fallback if an external URL is typed

        // Check if an image file was uploaded
        if (isset($_FILES['product_image']) && $_FILES['product_image']['error'] === 0) {
            $target_dir = "uploads/";
            // Prefix with timestamp so duplicate filenames don't overwrite each other
            $filename = time() . "_" . basename($_FILES["product_image"]["name"]);
            $target_file = $target_dir . $filename;
            $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

            // Validate image type
            $check = getimagesize($_FILES["product_image"]["tmp_name"]);
            if ($check !== false && in_array($imageFileType, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
                if (move_uploaded_file($_FILES["product_image"]["tmp_name"], $target_file)) {
                    $image_url = $target_file; // Save "uploads/12345_guitar.png" to database
                } else {
                    $error_msg = "Error moving uploaded file. Make sure the 'uploads/' folder exists.";
                }
            } else {
                $error_msg = "Invalid image file. Only JPG, JPEG, PNG, GIF, and WEBP are allowed.";
            }
        }

        // Insert into database if no upload errors occurred
        if ($error_msg == "") {
            $sql = "INSERT INTO products (name, category, description, price, stock_quantity, image_url)
                    VALUES ('$name', '$category', '$description', $price, $stock, '$image_url')";

            if ($conn->query($sql) === TRUE) {
                $msg = "New instrument added successfully!";
            } else {
                $error_msg = "Database Error: " . $conn->error;
            }
        }
    }

    // Handle Delete Instrument (Lecture: DELETE FROM ... WHERE)
    if (isset($_GET['delete'])) {
        $del_id = $_GET['delete'];
        $sql = "DELETE FROM products WHERE id=$del_id";
        if ($conn->query($sql) === TRUE) {
            $msg = "Instrument deleted successfully!";
        } else {
            $error_msg = "Error deleting record: " . $conn->error;
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel - Music Shop</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { border-collapse: collapse; width: 85%; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        img.thumb { width: 60px; height: 60px; object-fit: cover; border-radius: 4px; }
    </style>
</head>
<body>

<a href="http://localhost/SE-Final-Project/shop.php">&larr; Back to Shop</a>

<?php if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] == false): ?>

    <h2>Admin Login</h2>
    <?php if ($login_error != "") echo "<p style='color:red;'>$login_error</p>"; ?>
    <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
        Username:<br>
        <input type="text" name="username" required><br><br>
        Password:<br>
        <input type="password" name="password" required><br><br>
        <input type="submit" name="login" value="Login">
    </form>

<?php else: ?>

    <h1>Admin Inventory Management</h1>
    <p><a href="admin.php?logout=true">Logout</a></p>
    <?php if ($msg != "") echo "<p style='color:green; font-weight:bold;'>$msg</p>"; ?>
    <?php if ($error_msg != "") echo "<p style='color:red; font-weight:bold;'>$error_msg</p>"; ?>

    <h3>Add New Instrument</h3>
    <!-- Added enctype="multipart/form-data" so file uploads work -->
    <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" enctype="multipart/form-data">
        Name: <input type="text" name="name" required><br><br>
        Category:
        <select name="category" required>
            <option value="">-- Select Category --</option>
            <option value="Woodwinds">Woodwinds</option>
            <option value="Brass">Brass</option>
            <option value="Strings">Strings</option>
            <option value="Percussion">Percussion</option>
            <option value="Keyboards">Keyboards</option>
        </select><br><br>
        Description:<br>
        <textarea name="description" required></textarea><br><br>
        Price: <input type="number" step="0.01" name="price" required><br><br>
        Stock Quantity: <input type="number" name="stock_quantity" required><br><br>
        
        Upload Product Image: <input type="file" name="product_image" accept="image/*"><br><br>
        Or Image URL (optional): <input type="text" name="image_url" placeholder="https://..."><br><br>
        
        <input type="submit" name="add_product" value="Add Instrument">
    </form>

    <h3>Current Inventory</h3>
    <table>
        <tr>
            <th>ID</th>
            <th>Image</th>
            <th>Name</th>
            <th>Category</th>
            <th>Price</th>
            <th>Stock</th>
            <th>Action</th>
        </tr>
        <?php
        $sql = "SELECT * FROM products";
        $result = $conn->query($sql);
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $row["id"] . "</td>";
                echo "<td>";
                if (!empty($row["image_url"])) {
                    echo "<img src='" . htmlspecialchars($row["image_url"]) . "' class='thumb' alt='Product'>";
                } else {
                    echo "No Image";
                }
                echo "</td>";
                echo "<td>" . htmlspecialchars($row["name"]) . "</td>";
                echo "<td>" . htmlspecialchars($row["category"]) . "</td>";
                echo "<td>$" . number_format($row["price"], 2) . "</td>";
                echo "<td>" . $row["stock_quantity"] . "</td>";
                echo "<td><a href='admin.php?delete=" . $row["id"] . "'>Delete</a></td>";
                echo "</tr>";
            }
        }
        ?>
    </table>

<?php endif; $conn->close(); ?>

</body>
</html>
