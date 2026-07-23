<?php
// =====================================
// STEP 1: Start the session
// =====================================
session_start();

// =====================================
// STEP 2: Connect to the database
// =====================================
require_once "connection.php";

// =====================================
// STEP 3: Set up default values
// =====================================

// Decide which form to show (login is the default)
if (isset($_GET["action"])) {
    $show_form = $_GET["action"];   // "login" or "signup"
} else {
    $show_form = "login";
}

// Message to show above the form (empty = no message)
$message = "";
// "error" or "success" — changes the color of the message
$message_type = "";

// =====================================
// STEP 4: Handle SIGN UP form
// =====================================

// This runs when the user clicks "Sign Up"
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["signup"])) {

    // Get what the user typed
    $username = trim($_POST["username"]);
    $password = trim($_POST["password"]);

    // Make sure both fields have something in them
    if (empty($username) || empty($password)) {

        $message      = "Username and password cannot be empty.";
        $message_type = "error";

    } else {

        // --- Check if this username is already taken ---

        // "?" is a placeholder — we fill it safely with $username
        $check_user = $conn->prepare("SELECT id FROM users WHERE username = ?");

        // "s" means the placeholder is a string
        $check_user->bind_param("s", $username);

        $check_user->execute();

        // Store the result so we can count the rows
        $check_user->store_result();

        if ($check_user->num_rows > 0) {

            // Username already in the database
            $message      = "User already exists.";
            $message_type = "error";

        } else {

            // --- Save the new user ---

            // Hash the password so we never store the real one
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // Insert the new user into the database
            $add_user = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");

            // "ss" means both placeholders are strings
            $add_user->bind_param("ss", $username, $hashed_password);

            if ($add_user->execute()) {

                $message      = "Registration successful. Please login.";
                $message_type = "success";

                // Switch to the login form so the user can log in
                $show_form = "login";

            } else {

                $message      = "Registration failed. Please try again.";
                $message_type = "error";

            }

            $add_user->close();
        }

        $check_user->close();
    }
}

// =====================================
// STEP 5: Handle LOGIN form
// =====================================

// This runs when the user clicks "Login"
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["login"])) {

    // Get what the user typed
    $username = trim($_POST["username"]);
    $password = trim($_POST["password"]);

    // Make sure both fields have something in them
    if (empty($username) || empty($password)) {

        $message      = "Username and password cannot be empty.";
        $message_type = "error";

    } else {

        // --- Look up the user in the database ---

        $find_user = $conn->prepare("SELECT id, username, password FROM users WHERE username = ?");
        $find_user->bind_param("s", $username);
        $find_user->execute();

        // Get the result as a table of rows
        $result = $find_user->get_result();

        if ($result->num_rows === 1) {

            // User found — grab their data
            $user_data = $result->fetch_assoc();

            // Check if the typed password matches the stored hash
            if (password_verify($password, $user_data["password"])) {

                // Password is correct — log the user in
                $_SESSION["username"] = $user_data["username"];

                // Go to the welcome page
                header("Location: welcome.php");
                exit;

            } else {

                // Password is wrong
                $message      = "Invalid username or password.";
                $message_type = "error";

            }

        } else {

            // Username not found in the database
            $message      = "Invalid username or password.";
            $message_type = "error";

        }

        $find_user->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simple Auth</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <!-- =====================================
         SIGN UP FORM
         ===================================== -->
    <?php if ($show_form === "signup") { ?>

        <div class="card">

            <h2>Sign Up</h2>

            <!-- Show a message if there is one -->
            <?php if ($message !== "") { ?>
                <div class="message <?php echo $message_type; ?>">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php } ?>

            <form method="POST" action="index.php?action=signup">

                <label for="signup-username">Username</label>
                <input type="text" id="signup-username" name="username"
                       placeholder="Enter your username" required>

                <label for="signup-password">Password</label>
                <input type="password" id="signup-password" name="password"
                       placeholder="Enter your password" required>

                <button type="submit" name="signup" class="btn">Sign Up</button>

            </form>

            <p class="switch-link">
                Already have an account?
                <a href="index.php?action=login">Login here</a>
            </p>

        </div>

    <!-- =====================================
         LOGIN FORM  (shown by default)
         ===================================== -->
    <?php } else { ?>

        <div class="card">

            <h2>Login</h2>

            <!-- Show a message if there is one -->
            <?php if ($message !== "") { ?>
                <div class="message <?php echo $message_type; ?>">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php } ?>

            <form method="POST" action="index.php?action=login">

                <label for="login-username">Username</label>
                <input type="text" id="login-username" name="username"
                       placeholder="Enter your username" required>

                <label for="login-password">Password</label>
                <input type="password" id="login-password" name="password"
                       placeholder="Enter your password" required>

                <button type="submit" name="login" class="btn">Login</button>

            </form>

            <p class="switch-link">
                Don't have an account?
                <a href="index.php?action=signup">Sign up here</a>
            </p>

        </div>

    <?php } ?>

</div>

</body>
</html>
