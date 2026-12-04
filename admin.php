<?php
session_start();
include('connect.php');

// Hardcoded Admin Credentials
$admin_user = "admin";
$admin_pass = "music123";

// Handle Logout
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
if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] == true) {
    if (isset($_POST['add_product'])) {
        $name = $_POST['name'];
        $category = $_POST['category'];
        $description = $_POST['description'];
        $price = $_POST['price'];
        $stock = $_POST['stock_quantity'];
        $image_url = $_POST['image_url']; // Default to manual URL if typed
        $uploadOk = 1;

        // Check if an image file was uploaded
        if (isset($_FILES["fileToUpload"]) && $_FILES["fileToUpload"]["error"] === 0) {
            $target_dir = "uploads/";
            $file_name = time() . "_" . basename($_FILES["fileToUpload"]["name"]); // Prefix timestamp to avoid overwrite
            $target_file = $target_dir . $file_name;
            $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

            // Validate actual image
            $check = getimagesize($_FILES["fileToUpload"]["tmp_name"]);
            if ($check === false) {
                $msg = "Error: File is not a valid image.";
                $uploadOk = 0;
            } elseif ($_FILES["fileToUpload"]["size"] > 2000000) { // 2MB limit
                $msg = "Error: File is too large (max 2MB).";
                $uploadOk = 0;
            } elseif (!in_array($imageFileType, ["jpg", "jpeg", "png", "gif"])) {
                $msg = "Error: Only JPG, JPEG, PNG & GIF files are allowed.";
                $uploadOk = 0;
            }

            // Move file into uploads/ folder and set $image_url to its path
            if ($uploadOk == 1) {
                if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file)) {
                    $image_url = $target_file;
                } else {
                    $msg = "Error: Failed to move uploaded file. Make sure the 'uploads/' folder exists.";
                    $uploadOk = 0;
                }
            }
        }

        // Only insert into database if upload succeeded (or no file was attached)
        if ($uploadOk == 1) {
            $sql = "INSERT INTO products (name, category, description, price, stock_quantity, image_url)
                    VALUES ('$name', '$category', '$description', $price, $stock, '$image_url')";

            if ($conn->query($sql) === TRUE) {
                $msg = "New instrument added successfully!";
            } else {
                $msg = "Database Error: " . $conn->error;
            }
        }
    }

    // Handle Delete Instrument
    if (isset($_GET['delete'])) {
        $del_id = $_GET['delete'];
        $sql = "DELETE FROM products WHERE id=$del_id";
        if ($conn->query($sql) === TRUE) {
            $msg = "Instrument deleted successfully!";
        } else {
            $msg = "Error deleting record: " . $conn->error;
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel - Music Shop</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { border-collapse: collapse; width: 80%; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
    </style>
</head>
<body class="admin-page">

<a href="shop.php">&larr; Back to Shop</a>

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

    <h3>Add New Instrument</h3>
    <!-- Added enctype="multipart/form-data" (no leading space!) -->
    <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" enctype="multipart/form-data">
        Name: <input type="text" name="name" required><br><br>
        Category:
        <select name="category">
            <option value="">All Instruments</option>
            <!-- Fixed: added value attributes to Woodwinds and Brass -->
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

        Upload Image: <input type="file" name="fileToUpload" accept="image/*"><br><br>
        Or Image URL (optional): <input type="text" name="image_url"><br><br>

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
                    echo "<img src='" . htmlspecialchars($row["image_url"]) . "' width='50' alt='Instrument'>";
                } else {
                    echo "No Image";
                }
                echo "</td>";
                echo "<td>" . $row["name"] . "</td>";
                echo "<td>" . $row["category"] . "</td>";
                echo "<td>$" . $row["price"] . "</td>";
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
