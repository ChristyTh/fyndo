<?php
require_once 'database.php';

session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit'])) {
    $business_id = $_POST['business_id'];
    $business_name = $_POST['business_name'];
    $description = $_POST['description'];
    $google_review_link = $_POST['google_review_link'];
    $website_link = $_POST['website_link'];
    $facebook_link = $_POST['facebook_link'];
    $instagram_link = $_POST['instagram_link'];

    // Update the business details in the database
    $stmt = $pdo->prepare("UPDATE business SET business_name = ?, description = ?, google_review_link = ?, website_link = ?, facebook_link = ?, instagram_link = ? WHERE id = ?");
    $stmt->execute([$business_name, $description, $google_review_link, $website_link, $facebook_link, $instagram_link, $business_id]);

    echo "Business updated successfully!";
}

// Fetch business details
if (isset($_GET['id'])) {
    $business_id = $_GET['id'];
    $stmt = $pdo->prepare("SELECT * FROM business WHERE id = ?");
    $stmt->execute([$business_id]);
    $business = $stmt->fetch();
}

// Fetch logo details
$logo_id = $business['logo_id'];
$stmt = $pdo->prepare("SELECT * FROM images WHERE id = ?");
$stmt->execute([$logo_id]);
$logo = $stmt->fetch();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Business</title>
    <!-- Include Bootstrap CSS -->
    <link href="assets/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* General styles */
        body {
            font-family: Arial, sans-serif;
            background-color: #f2f2f2;
            margin: 0;
            padding: 0;
        }
        
        h2 {
            text-align: center;
            margin-top: 20px;
        }

        /* Styling for the form */
        .form-container {
            width: 500px; /* Increased width */
            margin: 0 auto;
            margin-top: 75px;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            background-color: #fff;
        }

        /* Styling for form elements */
        .form-container input,
        .form-container textarea {
            display: block;
            margin-bottom: 15px;
            padding: 10px;
            border-radius: 5px;
            border: 1px solid #ccc;
            width: 100%; /* Full width on mobile */
            box-sizing: border-box;
        }

        .form-container label {
            font-size: 14px;
            color: #666;
            margin-bottom: 5px;
            display: block;
            text-align: left; /* Align labels to the left */
        }

        .form-container input:focus + label,
        .form-container textarea:focus + label,
        .form-container input:not(:placeholder-shown) + label,
        .form-container textarea:not(:placeholder-shown) + label {
            color: #0d6dfe;
        }

        .form-container button {
            display: inline-block; /* Display buttons inline */
            margin-right: 10px; /* Add space between buttons */
            padding: 10px 20px;
            border-radius: 5px;
            background-color: #0d6dfe;
            color: white;
            border: none;
            cursor: pointer;
            font-size: 16px;
            transition: background-color 0.3s; /* Add hover effect */
        }

        .form-container button:hover {
            background-color: #0056b3;
        }

        /* Additional styling for form buttons */
        .form-container .btn-secondary {
            background-color: #ccc;
            color: #333;
        }

        /* Adjusted styling for buttons */
        .form-container .btn-group {
            text-align: center; /* Center align button group */
            margin-bottom: 15px; /* Add space below button group */
        }

        .form-container .btn-group button {
            margin-right: 10px; /* Add space between buttons */
        }
    </style>
</head>
<body>
<?php include 'top-bar.php'; ?>
    <div class="form-container">
        <?php if ($logo): ?>
            <img src="<?php echo $logo['image_path']; ?>" alt="Logo" style="width: 100px; height: 100px;"><br><br>
        <?php endif; ?>
        <form method="post" action="">
            <input type="hidden" name="business_id" value="<?php echo $business['id']; ?>">
            <label for="business_name">Business Name</label>
            <input type="text" id="business_name" name="business_name" value="<?php echo $business['business_name']; ?>" required>
            
            <label for="description">Description</label>
            <textarea id="description" name="description" rows="4" cols="50" required><?php echo $business['description']; ?></textarea>
            
            <label for="google_review_link">Google Review Link</label>
            <input type="text" id="google_review_link" name="google_review_link" value="<?php echo $business['google_review_link']; ?>">
            
            <label for="website_link">Website Link</label>
            <input type="text" id="website_link" name="website_link" value="<?php echo $business['website_link']; ?>">
            
            <label for="facebook_link">Facebook Link</label>
            <input type="text" id="facebook_link" name="facebook_link" value="<?php echo $business['facebook_link']; ?>">
            
            <label for="instagram_link">Instagram Link</label>
            <input type="text" id="instagram_link" name="instagram_link" value="<?php echo $business['instagram_link']; ?>">
            
            <div class="btn-group">
    <?php if ($logo_id == 1): ?>
        <button type="button" onclick="location.href='add_logo.php?business_id=<?php echo $business['id']; ?>'" class="btn btn-secondary">Add logo</button>
    <?php else: ?>
        <button type="button" onclick="location.href='add_logo.php?business_id=<?php echo $business['id']; ?>'" class="btn btn-secondary">Change Logo</button>
    <?php endif; ?>
    <button type="submit" name="submit" class="btn btn-primary">Update Business</button>
    <button type="button" onclick="location.href='dashboard.php'" class="btn btn-primary">Back to Dashboard</button>
    <button type="button" onclick="window.open('profile.php?id=<?php echo $business['id']; ?>', '_blank');" class="btn btn-primary">View Profile</button>
</div>

        </form>
    </div>
</body>
<script src="assets/dist/js/bootstrap.bundle.min.js"></script>
</html>






