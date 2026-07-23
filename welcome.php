<?php
// =====================================
// STEP 1: Start the session
// =====================================
session_start();

// =====================================
// STEP 2: Check if the user is logged in
// =====================================

// If there is NO "username" stored in the session,
// it means the user is not logged in.
// Send them back to the login page.
if ( ! isset($_SESSION["username"]) ) {
    header("Location: index.php");
    exit;
}

// =====================================
// STEP 3: Handle LOGOUT
// =====================================

// If the user clicked the "Logout" button
if (isset($_POST["logout"])) {

    // Remove all session data
    session_unset();

    // Destroy the session completely
    session_destroy();

    // Go back to the login / signup page
    header("Location: index.php");
    exit;
}

// =====================================
// STEP 4: Get data to show on the page
// =====================================

// Grab the logged-in user's name from the session
$logged_in_user = $_SESSION["username"];

// Show the current date and time (change this to your timezone if needed)
date_default_timezone_set("Asia/Kolkata");
$current_date_time = date("l, F j, Y - h:i A");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <div class="card welcome-card">

        <h2>Welcome, <?php echo htmlspecialchars($logged_in_user); ?>!</h2>

        <p class="success-text">You have successfully logged in.</p>

        <p class="datetime">
            <?php echo htmlspecialchars($current_date_time); ?>
        </p>

        <form method="POST" action="welcome.php">
            <button type="submit" name="logout" class="btn logout-btn">
                Logout
            </button>
        </form>

    </div>

</div>

</body>
</html>
