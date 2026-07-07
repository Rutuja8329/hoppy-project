<?php
session_start();
require_once 'db_connect.php';  // Include the database connection

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Get the user id from session
$user_id = $_SESSION['user_id'];

// Initialize variables for profile photo, name, email, and password
$name = isset($_POST['name']) ? $_POST['name'] : '';  // Optional name update
$email = isset($_POST['email']) ? $_POST['email'] : '';  // Optional email update
$password = isset($_POST['password']) ? $_POST['password'] : '';   // Optional password update
$profile_photo = isset($_FILES['profile_photo']['name']) ? $_FILES['profile_photo']['name'] : ''; // Optional profile photo

// Start building the query
$sql = "UPDATE users SET";

// Create the query dynamically based on what is being updated
$updateFields = [];

if ($name) {
    $updateFields[] = "name = ?"; // Update 'name' column in the database
}

if ($email) {
    $updateFields[] = "email = ?";
}

if ($profile_photo) {
    $updateFields[] = "profile_photo = ?";
}

if ($password) {
    $updateFields[] = "password = ?";
}

// Check if there are fields to update
if (count($updateFields) > 0) {
    $sql .= " " . implode(", ", $updateFields);
    $sql .= " WHERE id = ?";  // Ensure we only update the logged-in user's record

    // Prepare the SQL statement using $conn
    $stmt = $conn->prepare($sql);

    // Bind the parameters for the prepared statement dynamically
    $bindParams = [];
    $types = '';  // For parameter types (s for string, i for integer)

    if ($name) {
        $bindParams[] = $name;  // Use the updated name
        $types .= 's';  // 's' for string
    }

    if ($email) {
        $bindParams[] = $email;
        $types .= 's';  // 's' for string
    }

    if ($profile_photo) {
        // Handle file upload
        $target_dir = "uploads/";
        $target_file = $target_dir . basename($_FILES["profile_photo"]["name"]);

        if (move_uploaded_file($_FILES["profile_photo"]["tmp_name"], $target_file)) {
            // Set the profile photo filename in the database
            $bindParams[] = basename($_FILES["profile_photo"]["name"]);
            $types .= 's';  // 's' for string

            // Also update the session with the new profile photo path
            $_SESSION['profile_photo'] = basename($_FILES["profile_photo"]["name"]);
        } else {
            echo "Error uploading file.";
            exit;
        }
    }

    if ($password) {
        $bindParams[] = password_hash($password, PASSWORD_DEFAULT);  // Hash the password before storing
        $types .= 's';  // 's' for string
    }

    // Add the user ID as the last parameter for the WHERE clause
    $bindParams[] = $user_id;
    $types .= 'i';  // 'i' for integer (user_id)

    // Bind the parameters
    $stmt->bind_param($types, ...$bindParams);

    // Execute the statement
    if ($stmt->execute()) {
        // If password was updated, log the user out and prompt them to log in again
        if ($password) {
            session_destroy();  // Destroy the session to force the user to log in with the new password
            header('Location: login.php');
            exit;
        }

        // Update session data with new details if name or profile photo were updated
        if ($name) {
            $_SESSION['name'] = $name;
        }

        // Redirect to profile page or another page after successful update
        header('Location: index.php');
        exit;
    } else {
        echo "Error: " . $stmt->error;
    }

    // Close the prepared statement
    $stmt->close();
} else {
    echo "No fields to update.";
}

// Close the database connection
$conn->close();
?>
