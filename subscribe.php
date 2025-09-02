<?php
// subscribe.php

// Database configuration
$host = "localhost";   // Change if needed
$user = "root";        // DB username
$pass = "";            // DB password
$dbname = "ajintha_times"; // Database name

// Connect to MySQL
$conn = new mysqli($host, $user, $pass, $dbname);

// Check connection
if ($conn->connect_error) {
    die("❌ Database connection failed: " . $conn->connect_error);
}

// Get email from POST
if (isset($_POST['email'])) {
    $email = trim($_POST['email']);

    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "❌ Invalid email format.";
        exit;
    }

    // Check if email already exists
    $stmt = $conn->prepare("SELECT id FROM subscribers WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        echo "⚠️ You are already subscribed!";
    } else {
        // Insert new subscriber
        $stmt = $conn->prepare("INSERT INTO subscribers (email, subscribed_at) VALUES (?, NOW())");
        $stmt->bind_param("s", $email);

        if ($stmt->execute()) {
            echo "✅ Thank you for subscribing!";
        } else {
            echo "❌ Subscription failed. Please try again.";
        }
    }

    $stmt->close();
} else {
    echo "❌ No email received.";
}

$conn->close();
?>
