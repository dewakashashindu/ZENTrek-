<?php
// Start the session
session_start();

// Connect to the database
$conn = new mysqli('localhost', 'root', '', 'zentrek');

// Check if the connection was successful
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get the form data sent via POST method
$guide = $_POST['guide'];
$date = $_POST['date'];
$time = $_POST['time'];

// Check availability using a prepared statement
$stmt_check = $conn->prepare("SELECT * FROM bookings WHERE guide=? AND date=? AND time=?");
$stmt_check->bind_param("sss", $guide, $date, $time);
$stmt_check->execute();
$result = $stmt_check->get_result();

if ($result->num_rows > 0) {
    // If there is already a booking for the selected date and time
    $message = "Sorry, the guide is not available on $date at $time.";
} else {
    // Guide is available
    $message = "Great news! The guide is available on $date at $time.";
}

// Close the database connection
$conn->close();

// Return the message as a JSON response
echo json_encode(['message' => $message]);
?>
