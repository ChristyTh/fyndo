<?php
require_once 'database.php';

session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit'])) {
    $business_name = $_POST['business_name'];
    $description = $_POST['description'];
    $website_link = $_POST['website_link'];
    $google_review_link = $_POST['google_review_link'];
    $facebook_link = $_POST['facebook_link'];
    $instagram_link = $_POST['instagram_link'];

    // Insert new business into the database
    $stmt = $pdo->prepare("INSERT INTO business (business_name, description) VALUES (?, ?)");
    $stmt->execute([$business_name, $description]);

    // Get the ID of the newly inserted business
    $business_id = $pdo->lastInsertId();

    // Assign permissions to the user for the new business
    $user_id = $_SESSION['user_id'];
    $stmt = $pdo->prepare("INSERT INTO user_permissions (user_id, business_id) VALUES (?, ?)");
    $stmt->execute([$user_id, $business_id]);

    $_SESSION['business_added'] = true; // Set session variable for success message
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add New Business</title>

    <link rel="icon" type="image/x-icon" href="images/rr_favicon.png">
    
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
    <div class = "form-container">
        <form method="post" action="">
            <label for="business_name">Business Name</label>
            <input type="text" id="business_name" name="business_name" required>

            <label for="description">Description</label>
            <input type="text" id="description" name="description" required>

            <button type="submit" name="submit" class="btn btn-primary">Add a New Business</button>
        
        </form>
    </div>

    <!-- JavaScript for showing popup and redirecting after delay -->
    <script>
        // Check if the session variable is set for business added
        <?php if (isset($_SESSION['business_added']) && $_SESSION['business_added']): ?>
            // Show green popup for success message
            alert("Business added successfully!");

            // Remove the session variable
            <?php unset($_SESSION['business_added']); ?>

            // Redirect to dashboard after 2 seconds
            setTimeout(function() {
                window.location.href = "dashboard.php";
            }, 2000);
        <?php endif; ?>
    </script>

</body>
<script src="assets/dist/js/bootstrap.bundle.min.js"></script>
</html>
