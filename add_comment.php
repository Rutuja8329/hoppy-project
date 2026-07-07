<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'User not logged in.']);
    exit();
}

$userId = $_SESSION['user_id'];
$postId = $_POST['post_id'] ?? null;
$commentText = $_POST['comment_text'] ?? null;

// Validate inputs
if (empty($postId) || empty($commentText)) {
    echo json_encode(['status' => 'error', 'message' => 'Post ID or Comment Text is missing.']);
    exit();
}

// Sanitize input
$commentText = htmlspecialchars(trim($commentText));

// Connect to database
$conn = new mysqli('localhost', 'root', '', 'hobby');
if ($conn->connect_error) {
    error_log("Connection failed: " . $conn->connect_error, 3, "errors.log");
    echo json_encode(['status' => 'error', 'message' => 'Database connection failed.']);
    exit();
}

// Check if post exists
$postCheck = $conn->prepare("SELECT COUNT(*) FROM posts WHERE id = ?");
$postCheck->bind_param("i", $postId);
$postCheck->execute();
$postCheck->bind_result($postExists);
$postCheck->fetch();
$postCheck->close();

if ($postExists == 0) {
    echo json_encode(['status' => 'error', 'message' => 'Post does not exist.']);
    exit();
}

// Insert the comment
$stmt = $conn->prepare("INSERT INTO comments (post_id, user_id, content, created_at) VALUES (?, ?, ?, NOW())");
$stmt->bind_param("iis", $postId, $userId, $commentText);

if ($stmt->execute()) {
    // Fetch the user's name
    $userQuery = $conn->prepare("SELECT name FROM users WHERE id = ?");
    $userQuery->bind_param("i", $userId);
    $userQuery->execute();
    $userQuery->bind_result($userName);
    $userQuery->fetch();
    $userQuery->close();

    // Return the comment details
    echo json_encode([
        'status' => 'success',
        'message' => 'Comment added.',
        'comment' => [
            'name' => $userName,
            'content' => $commentText,
            'created_at' => date('Y-m-d H:i:s')
        ]
    ]);
} else {
    error_log("Execute failed: " . $stmt->error . " - User ID: " . $userId . " - Post ID: " . $postId, 3, "errors.log");
    echo json_encode(['status' => 'error', 'message' => 'Failed to add comment.']);
}

$stmt->close();
$conn->close();
?>
