<?php
// Configuration
$db_host = 'localhost';
$db_user = 'root';
$db_pass = 'cindy@58'; // Default XAMPP/MariaDB password is often empty
$db_name = 'school_db';

// Create connection
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect and sanitize input data
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $phone = $conn->real_escape_string($_POST['phone']);
    $subject = $conn->real_escape_string($_POST['subject']);
    $message = $conn->real_escape_string($_POST['message']);

    // Prepare SQL statement
    $sql = "INSERT INTO contact_messages (name, email, phone, subject, message)
            VALUES ('$name', '$email', '$phone', '$subject', '$message')";

    if ($conn->query($sql) === TRUE) {
        // Success message for AJAX
        echo "Message sent successfully!";
    } else {
        // Error message for AJAX
        http_response_code(500);
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

$conn->close();
?>
