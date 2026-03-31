<?php
require_once 'database.php';

if (session_status() == PHP_SESSION_NONE) {
    session_start();
  }

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

function resizeImage($source, $destination, $max_width, $max_height, $imageFileType) {
    list($orig_width, $orig_height) = getimagesize($source);
    $width = $orig_width;
    $height = $orig_height;

    // Calculate the scaling factor
    $width_ratio = $max_width / $orig_width;
    $height_ratio = $max_height / $orig_height;

    // Determine the new dimensions
    if ($width_ratio < $height_ratio) {
        $height = $width_ratio * $orig_height;
        $width = $max_width;
    } else {
        $width = $height_ratio * $orig_width;
        $height = $max_height;
    }

    // Create a new true color image
    $image_p = imagecreatetruecolor($width, $height);

    // Load the source image
    switch ($imageFileType) {
        case 'jpg':
        case 'jpeg':
            $image = imagecreatefromjpeg($source);
            break;
        case 'png':
            $image = imagecreatefrompng($source);
            // Preserve transparency for PNG images
            imagecolortransparent($image_p, imagecolorallocatealpha($image_p, 0, 0, 0, 127));
            imagealphablending($image_p, false);
            imagesavealpha($image_p, true);
            break;
        case 'gif':
            $image = imagecreatefromgif($source);
            break;
        default:
            return false; // Unsupported format
    }

    // Copy and resize the old image into the new image
    imagecopyresampled($image_p, $image, 0, 0, 0, 0, $width, $height, $orig_width, $orig_height);

    // Output the image to file
    switch ($imageFileType) {
        case 'jpg':
        case 'jpeg':
            imagejpeg($image_p, $destination, 90); // Adjust the quality parameter as needed (0-100)
            break;
        case 'png':
            imagepng($image_p, $destination);
            break;
        case 'gif':
            imagegif($image_p, $destination);
            break;
    }
    
    // Free up memory
    imagedestroy($image_p);
    imagedestroy($image);
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit'])) {
    $business_id = $_POST['business_id'];
    $target_dir = "uploads/logos/";
    $image_name = uniqid() . '_' . basename($_FILES["logo"]["name"]);
    $target_file = $target_dir . $image_name;
    $uploadOk = 1;
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    // Check if image file is an actual image or fake image
    if(isset($_POST["submit"])) {
        $check = getimagesize($_FILES["logo"]["tmp_name"]);
        if($check !== false) {
            $uploadOk = 1;
        } else {
            echo "File is not an image.";
            $uploadOk = 0;
        }
    }

    // Check if file already exists
    if (file_exists($target_file)) {
        echo "Sorry, file already exists.";
        $uploadOk = 0;
    }

    // Allow certain file formats
    if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg"
    && $imageFileType != "gif" ) {
        echo "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
        $uploadOk = 0;
    }

    // Check if $uploadOk is set to 0 by an error
    if ($uploadOk == 0) {
        echo "Sorry, your file was not uploaded.";
    // if everything is ok, try to upload file
    } else {
        $temp_file = $_FILES["logo"]["tmp_name"];
        list($orig_width, $orig_height) = getimagesize($temp_file);

        // Only resize if the original dimensions are larger than the maximum allowed
        if ($orig_width > 800 || $orig_height > 800) {
            $resized_file = $target_dir . 'resized_' . $image_name;

            // Resize the image
            resizeImage($temp_file, $resized_file, 800, 800, $imageFileType); // Resize to 800x800 pixels

            // Move the resized image to the final destination
            if (rename($resized_file, $target_file)) {
                $stmt = $pdo->prepare("INSERT INTO images (business_id, image_path) VALUES (?, ?)");
                $stmt->execute([$business_id, $target_file]);
                $image_id = $pdo->lastInsertId();
                $stmt = $pdo->prepare("UPDATE business SET logo_id = ? WHERE id = ?");
                $stmt->execute([$image_id, $business_id]);
                header('Location: edit_business.php?id=' . $business_id);
                exit;
            } else {
                echo "Sorry, there was an error uploading your file.";
            }
        } else {
            // Move the original image to the final destination
            if (move_uploaded_file($temp_file, $target_file)) {
                $stmt = $pdo->prepare("INSERT INTO images (business_id, image_path) VALUES (?, ?)");
                $stmt->execute([$business_id, $target_file]);
                $image_id = $pdo->lastInsertId();
                $stmt = $pdo->prepare("UPDATE business SET logo_id = ? WHERE id = ?");
                $stmt->execute([$image_id, $business_id]);
                header('Location: edit_business.php?id=' . $business_id);
                exit;
            } else {
                echo "Sorry, there was an error uploading your file.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Logo</title>
</head>
<body>
    <h2>Add Logo</h2>
    <form method="post" enctype="multipart/form-data">
        <input type="hidden" name="business_id" value="<?php echo $_GET['business_id']; ?>">
        <label>Select image to upload:</label><br>
        <input type="file" name="logo" id="logo" required><br><br>
        <input type="submit" name="submit" value="Upload Logo">
    </form>
</body>
</html>
