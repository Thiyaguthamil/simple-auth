<?php
// =====================================
// STEP 1: Start the session
// =====================================
session_start();

// =====================================
// STEP 2: Check if the user is logged in
// =====================================

if ( ! isset($_SESSION["username"]) ) {
    header("Location: index.php");
    exit;
}

// =====================================
// STEP 3: Handle LOGOUT
// =====================================

if (isset($_POST["logout"])) {
    session_unset();
    session_destroy();
    header("Location: index.php");
    exit;
}

$logged_in_user = $_SESSION["username"];
date_default_timezone_set("Asia/Kolkata");

// =====================================
// STEP 4: Weather API setup
// =====================================

// Get a FREE API key from: https://openweathermap.org/api
// (the free plan gives 60 calls/minute — plenty for learning)
$api_key = "7d2b3aee1daf96c986393573b412ffc5";

$weather_data = null;
$error_message = "";

// =====================================
// STEP 5: Handle weather search
// =====================================

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["search_weather"])) {

    $city = trim($_POST["city"]);

    if (empty($city)) {

        $error_message = "Please enter a city name.";

    } else {

        // Build the API URL
        // units=metric gives Celsius; use imperial for Fahrenheit
        $city_encoded = urlencode($city);
        $url = "https://api.openweathermap.org/data/2.5/weather?q={$city_encoded}&appid={$api_key}&units=metric";

        // Fetch data from OpenWeatherMap
        // file_get_contents needs allow_url_fopen enabled in php.ini
        $response = @file_get_contents($url);

        if ($response === false) {

            $error_message = "Could not reach the weather service. Check your API key or internet connection.";

        } else {

            $weather_data = json_decode($response, true);

            // "cod" = 200 means success
            if ( ! isset($weather_data["cod"]) || $weather_data["cod"] != 200) {

                $error_message = "City not found. Please try again.";
                $weather_data = null;

            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Weather App</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <!-- =====================================
         Top bar: welcome + logout
         ===================================== -->
    <div class="top-bar">
        <span class="greeting">Welcome, <?php echo htmlspecialchars($logged_in_user); ?>!</span>
        <form method="POST" action="welcome.php" class="logout-form-inline">
            <button type="submit" name="logout" class="btn-small logout-btn-small">Logout</button>
        </form>
    </div>

    <!-- =====================================
         Main weather card
         ===================================== -->
    <div class="card weather-card">

        <h2>🌤 Weather App</h2>

        <!-- Search form -->
        <form method="POST" action="welcome.php" class="weather-form">
            <input type="text" name="city" class="city-input"
                   placeholder="Enter city name (e.g. London)"
                   value="<?php if (isset($_POST["city"])) echo htmlspecialchars($_POST["city"]); ?>"
                   required>
            <button type="submit" name="search_weather" class="btn search-btn">Search</button>
        </form>

        <!-- Error message -->
        <?php if ($error_message !== "") { ?>
            <div class="message error"><?php echo htmlspecialchars($error_message); ?></div>
        <?php } ?>

        <!-- Weather results -->
        <?php if ($weather_data !== null) { ?>

            <div class="weather-result">

                <div class="city-name">
                    <?php
                    echo htmlspecialchars($weather_data["name"]);
                    if (isset($weather_data["sys"]["country"])) {
                        echo ", " . htmlspecialchars($weather_data["sys"]["country"]);
                    }
                    ?>
                </div>

                <div class="weather-main">
                    <img src="https://openweathermap.org/img/wn/<?php echo $weather_data["weather"][0]["icon"]; ?>@2x.png"
                         alt="<?php echo htmlspecialchars($weather_data["weather"][0]["description"]); ?>"
                         class="weather-icon">
                    <span class="temperature">
                        <?php echo round($weather_data["main"]["temp"]); ?>°C
                    </span>
                </div>

                <div class="weather-description">
                    <?php echo htmlspecialchars(ucfirst($weather_data["weather"][0]["description"])); ?>
                </div>

                <div class="weather-details">
                    <div class="detail-item">
                        <span class="detail-label">Feels like</span>
                        <span class="detail-value"><?php echo round($weather_data["main"]["feels_like"]); ?>°C</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Humidity</span>
                        <span class="detail-value"><?php echo $weather_data["main"]["humidity"]; ?>%</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Wind</span>
                        <span class="detail-value"><?php echo $weather_data["wind"]["speed"]; ?> m/s</span>
                    </div>
                </div>

            </div>

        <?php } elseif ($error_message === "" && ! isset($_POST["search_weather"])) { ?>

            <!-- Shown when the page first loads (no search yet) -->
            <p class="hint-text">Enter a city name above to see the current weather.</p>

        <?php } ?>

    </div>

</div>

</body>
</html>
