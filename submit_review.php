<?php
// InfinityFree database credentials
$host     = "sqlXXX.infinityfree.com";     // Replace with your actual DB host
$db_user  = "epiz_12345678";               // Replace with your DB username
$db_pass  = "yourInfinityFreePassword";    // Replace with your DB password
$db_name  = "epiz_12345678_schooldb";      // Replace with your DB name

// Create connection
$conn = new mysqli($host, $db_user, $db_pass, $db_name);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get form values
$name = $_POST['reviewer_name'] ?? '';
$message = $_POST['review_message'] ?? '';
$date = date('Y-m-d H:i:s');

// Basic validation
if (!$name || !$message) {
    die("Please fill in all fields.");
}

// Insert review
$sql = "INSERT INTO send_review (date_time, reviewer_name, review_message) VALUES (?, ?, ?)";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("SQL prepare failed: " . $conn->error);
}

$stmt->bind_param("sss", $date, $name, $message);

// Execute and confirm
if ($stmt->execute()) {
    echo "✅ Review submitted successfully.";
} else {
    echo "❌ Error submitting review: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
