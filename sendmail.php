<?php
// Database connection settings
$servername = "localhost";
$username = "root"; // Change if not using default XAMPP/WAMP
$password = "";     // Change if you have a password
$dbname = "wallet_connect";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $message = htmlspecialchars($_POST['message']);
    $name = isset($_POST['name']) ? htmlspecialchars($_POST['name']) : '';
    $ip = $_SERVER['REMOTE_ADDR'];
    $created_at = date('Y-m-d H:i:s');

    // Insert into database
    $stmt = $conn->prepare("INSERT INTO wallet_submissions (email, message, name, ip, created_at) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $email, $message, $name, $ip, $created_at);
    $stmt->execute();
    $stmt->close();



    echo "<html><body style='font-family:sans-serif;background:#f7fafd;color:#232946;padding:2rem;text-align:center;'><h2>Thank you!</h2><p>Your message has been sent and saved.</p><a href='index15a0.html' style='display:inline-block;margin-top:1.5rem;padding:0.7rem 1.5rem;background:#00bcd4;color:#fff;border-radius:1rem;text-decoration:none;font-weight:600;'>Back to Wallet</a></body></html>";
} else {
    echo "Invalid request.";
}
$conn->close();
?>