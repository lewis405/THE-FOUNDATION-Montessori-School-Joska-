<?php
// Set response type to JSON
header("Content-Type: application/json");

// Use InfinityFree database credentials here
$host     = "sqlXXX.infinityfree.com";     // Replace with your actual DB host
$db_user  = "epiz_12345678";               // Replace with your actual DB username
$db_pass  = "yourInfinityFreePassword";    // Replace with your DB password
$db_name  = "epiz_12345678_schooldb";      // Replace with your actual DB name

// Connect to database
$conn = new mysqli($host, $db_user, $db_pass, $db_name);

// Check connection
if ($conn->connect_error) {
    echo json_encode([
        "success" => false,
        "message" => "Database connection failed: " . $conn->connect_error
    ]);
    exit;
}

// Sanitize input
function sanitize($input) {
    return htmlspecialchars(trim($input));
}

// Get and sanitize form data
$fullName    = sanitize($_POST['fullName'] ?? '');
$gradeForm   = sanitize($_POST['gradeForm'] ?? '');
$school      = sanitize($_POST['school'] ?? '');
$subjects    = sanitize($_POST['subjects'] ?? '');
$parentName  = sanitize($_POST['parentName'] ?? '');
$contact     = sanitize($_POST['contact'] ?? '');
$email       = sanitize($_POST['email'] ?? '');

// Validate email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode([
        "success" => false,
        "message" => "Invalid email format."
    ]);
    exit;
}

// Insert data into table
$sql = "INSERT INTO registration_form (full_Name, grade_Form, school, subjects, parent_Name, contact, email)
        VALUES (?, ?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    echo json_encode([
        "success" => false,
        "message" => "Error preparing query: " . $conn->error
    ]);
    exit;
}

$stmt->bind_param("sssssss", $fullName, $gradeForm, $school, $subjects, $parentName, $contact, $email);

if ($stmt->execute()) {
    echo json_encode([
        "success" => true,
        "message" => "Registration successful."
    ]);
} else {
    echo json_encode([
        "success" => false,
        "message" => "Error saving data: " . $stmt->error
    ]);
}

$stmt->close();
$conn->close();
?>
