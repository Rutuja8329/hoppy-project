<?php
header('Content-Type: application/json');
$communityId = $_GET['community_id'];

$conn = new mysqli('localhost', 'root', '', 'hobby');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$stmt = $conn->prepare("
    SELECT p.post_id, p.content, p.path, p.created_at, u.username
    FROM posts p
    JOIN users u ON p.user_id = u.user_id
    WHERE p.community_id = ?
    ORDER BY p.created_at DESC
");
$stmt->bind_param("i", $communityId);
$stmt->execute();
$result = $stmt->get_result();

$posts = [];
while ($row = $result->fetch_assoc()) {
    $posts[] = [
        'post_id' => $row['post_id'],
        'content' => $row['content'],
        'image' => $row['path'],
        'created_at' => $row['created_at'],
        'username' => $row['username']
    ];
}

echo json_encode(['community_name' => 'Community Title', 'posts' => $posts]);

$stmt->close();
$conn->close();
?>
