<?php
require_once 'database.php';

session_start();

// Check if user is not logged in, redirect to login page
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];
$fName = $_SESSION['fName'];

// Fetch businesses the user has access to
$stmt = $pdo->prepare("
    SELECT 
        business.id,
        business.business_name,
        images.image_path AS logo_path
    FROM business 
    JOIN user_permissions ON business.id = user_permissions.business_id 
    JOIN images ON business.logo_id = images.id
    WHERE user_permissions.user_id = ?
");
$stmt->execute([$user_id]);
$businesses = $stmt->fetchAll();

// Fetch user's profile image path
$stmt = $pdo->prepare("
    SELECT 
        images.image_path AS profile_image_path
    FROM images
    WHERE images.id = (
        SELECT users.profile_id
        FROM users
        WHERE users.id = ?
    )
");
$stmt->execute([$user_id]);
$profile_image_path = $stmt->fetchColumn();

// Use the $profile_image_path in your page

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $username; ?> | Dashboard </title>

    <link rel="icon" type="image/x-icon" href="images/rr_favicon.png">
    
    <link href="assets/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Main content styles */
        .main-content {
            margin-top: 75px !important; /* Adjust this margin to prevent content from being hidden behind the top bar */
            padding: 15px;
        }

        /* Custom table styles */
        .table-no-border tr td {
            border: none;
            border-bottom: 1px solid #dee2e6;
        }

        .table-no-border tr:last-child td {
            border-bottom: none;
        }

        .table-row-hover:hover {
            background-color: rgba(0, 0, 0, 0.05);
            transition: background-color 0.3s ease;
        }

        .table-heading {
            border: 1px solid #dee2e6;
            border-radius: 10px 10px 0 0;
            padding: 10px;
            background-color: #f8f9fa;
        }

        .table-footer {
            border: 1px solid #dee2e6;
            border-radius: 0 0 10px 10px;
            padding: 10px;
            background-color: #f8f9fa;
        }

        td img {
            max-width: 50px;
            max-height: 50px;
        }

        /* Set a fixed height for the table cells containing the images */
        .table-no-border tr td:nth-child(2) {
            height: 55px; /* Adjust the height as needed */
            vertical-align: middle; /* Center the image vertically */
        }


    </style>
</head>
<body>
    <?php include 'top-bar.php'; ?>
    <div class="container mt-5 main-content">
        <div class="table-heading mb-3">
            <div class="d-flex justify-content-between align-items-center">
                <h3 class="mb-0">Table Heading</h3>
                <div>
    <button class="btn btn-primary" onclick="window.location.href = 'add_business.php';">Add a New Business</button>
</div>

            </div>
        </div>
        <table class="table table-no-border table-hover">
            <thead>
                <tr>
                    <th><h5>Business Name</h5></th>
                    <th><h5>Logo</h5></th>
                    <th><h5>Actions</h5></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($businesses as $business): ?>
                    <tr class="table-row-hover">
                        <td><?php echo $business['business_name']; ?></td>
                        <td><img src="<?php echo $business['logo_path']; ?>" alt="Logo"></td>
                        <td>
                            <a href="edit_business.php?id=<?php echo $business['id']; ?>">Edit</a>
                            <a href="profile.php?id=<?php echo $business['id']; ?>" target="_blank">View Profile</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <div class="table-footer mt-3">
            <div class="row">
                <div class="col-4">
                    <button class="btn btn-secondary">Previous</button>
                </div>
                <div class="col-4 text-center">
                    Displaying 1-3 of 3
                </div>
                <div class="col-4 text-end">
                    <button class="btn btn-secondary">Next</button>
                </div>
            </div>
        </div>
    </div>
    <script src="assets/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>