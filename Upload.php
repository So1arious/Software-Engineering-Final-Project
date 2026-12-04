<?php
// Upload.php - Helper function for admin.php
function uploadProductImage($fileInput) {
    // Return empty string if no file was selected
    if (!isset($fileInput) || $fileInput['error'] === UPLOAD_ERR_NO_FILE) {
        return "";
    }

    if ($fileInput['error'] !== UPLOAD_ERR_OK) {
        return false;
    }

    $target_dir = "Images/";
    $file_name  = time() . "_" . basename($fileInput["name"]); // Prevents duplicate names overwriting
    $target_file = $target_dir . $file_name;
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    // Verify it is a real image
    $check = getimagesize($fileInput["tmp_name"]);
    if ($check === false) {
        return false;
    }

    // Allow common image formats
    if (!in_array($imageFileType, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
        return false;
    }

    if (move_uploaded_file($fileInput["tmp_name"], $target_file)) {
        return $target_file; // Returns e.g. "Images/1733340000_guitar.png"
    }

    return false;
}
?>
