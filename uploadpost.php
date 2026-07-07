<?php
session_start();

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Check if the request is a POST request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userId = $_SESSION['user_id'];
    $communityId = $_POST['community_id'];
    $content = trim($_POST['content']); // Trim the content to remove unnecessary spaces
    $image = null;

    // Check if content is empty
    if (empty($content)) {
        $_SESSION['upload_error'] = "Content cannot be empty.";
        header("Location: community.php"); // Redirect back to the community page
        exit;
    }

    // Handle file upload if exists
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $imageTmp = $_FILES['image']['tmp_name'];
        $imageName = time() . '_' . basename($_FILES['image']['name']);
        $imagePath = 'uploads/' . $imageName;

        // Move the uploaded file to the uploads directory
        if (!move_uploaded_file($imageTmp, $imagePath)) {
            $_SESSION['upload_error'] = "Image upload failed.";
            header("Location: community.php"); // Redirect back to the community page
            exit;
        }

        $image = $imagePath;  // Store the image path
    }

    // Connect to the database and insert the post
    $conn = new mysqli('localhost', 'root', '', 'hobby');
    if ($conn->connect_error) {
        $_SESSION['upload_error'] = "Database connection failed.";
        header("Location: community.php");
        exit;
    }

    $stmt = $conn->prepare("INSERT INTO posts (user_id, community_id, content, image) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("iiss", $userId, $communityId, $content, $image);

    if ($stmt->execute()) {
        $_SESSION['upload_success'] = "Post successfully created.";
    } else {
        $_SESSION['upload_error'] = "Post creation failed. Please try again.";
    }

    $stmt->close();
    $conn->close();

    header("Location: community.php"); // Redirect back to the community page
    exit;
} else {
    // If not a POST request, redirect back
    header("Location: community.php");
    exit;
}
