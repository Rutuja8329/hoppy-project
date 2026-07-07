<?php
session_start();
$conn = new mysqli('localhost', 'root', '', 'hobby');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Corrected to match the FormData key
    $community_name = $_POST['community_name'];
    $description = $_POST['description'];
    $hobby_id = $_POST['hobby_id']; // Ensure hobby_id is passed

    // Validate inputs
    if (empty($community_name) || empty($description) || empty($hobby_id)) {
        echo "All fields are required!";
        exit;
    }

    // Insert community into the database
    $stmt = $conn->prepare("INSERT INTO communities (community_name, description, hobby_id) VALUES (?, ?, ?)");
    $stmt->bind_param("ssi", $community_name, $description, $hobby_id); // Binding hobby_id as integer
    if ($stmt->execute()) {
        echo "success";
    } else {
        echo "Error creating community.";
    }

    $stmt->close();
    $conn->close();
}
?>
