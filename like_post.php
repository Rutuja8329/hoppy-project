<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'User not logged in']);
    exit;
}

$userId = $_SESSION['user_id'];
$postId = $_POST['post_id'];

$conn = new mysqli('localhost', 'root', '', 'hobby'); // Adjust database credentials
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if the user has already liked the post
$stmt = $conn->prepare("SELECT id FROM likes WHERE post_id = ? AND user_id = ?");
$stmt->bind_param("ii", $postId, $userId);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    // User has already liked, remove the like
    $stmt = $conn->prepare("DELETE FROM likes WHERE post_id = ? AND user_id = ?");
    $stmt->bind_param("ii", $postId, $userId);
    $stmt->execute();
    $status = 'removed';
} else {
    // User has not liked, add the like
    $stmt = $conn->prepare("INSERT INTO likes (post_id, user_id) VALUES (?, ?)");
    $stmt->bind_param("ii", $postId, $userId);
    $stmt->execute();
    $status = 'added';
}

// Fetch the new like count
$stmt = $conn->prepare("SELECT COUNT(*) FROM likes WHERE post_id = ?");
$stmt->bind_param("i", $postId);
$stmt->execute();
$stmt->bind_result($likeCount);
$stmt->fetch();

// Close connection
$stmt->close();
$conn->close();

echo json_encode(['status' => 'success', 'like_count' => $likeCount, 'like_status' => $status]);
?>
