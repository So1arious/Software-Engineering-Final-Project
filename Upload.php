<?php
include('dbconnection.php');

if (isset($_POST['submit'])) {
    // 1. Fixed $_FILES (plural) and matched name="image"
    $file_name = basename($_FILES['image']['name']);
    $tempname  = $_FILES['image']['tmp_name'];
    $folder    = 'Images/' . $file_name;

    // 2. Fixed column name to match your table structure ('filename')
    $query = mysqli_query($con, "INSERT INTO images (filename) VALUES ('$file_name')");

    if ($query && move_uploaded_file($tempname, $folder)) {
        echo "<h2>File uploaded successfully</h2>";
    } else {
        echo "<h2>File not uploaded: " . mysqli_error($con) . "</h2>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Image Upload</title>
</head>
<body>
  <form method="POST" enctype="multipart/form-data">
    <!-- 3. Changed type="image" to type="file" and name="image" -->
    <input type="file" name="image" accept="image/*" required />
    <br /><br />
    <!-- 4. Fixed </button> typo -->
    <button type="submit" name="submit">Submit</button>
  </form>

  <div>
      <?php
        $res = mysqli_query($con, "SELECT * FROM images");
        while ($row = mysqli_fetch_assoc($res)) {
      ?>    
      <!-- 5. Changed $row['image'] to $row['filename'] -->
      <img src="Images/<?php echo htmlspecialchars($row['filename']); ?>" style="max-width: 200px; margin: 10px;" />
      <?php } ?>    
  </div>
</body>
</html>
