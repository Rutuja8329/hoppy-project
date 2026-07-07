<?php
session_start();
$conn = new mysqli('localhost', 'root', '', 'hobby');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Ensure the user is logged in
if (!isset($_SESSION['user_id'])) {
    echo "You must be logged in to join a community.";
    exit;
}

// Check if the community ID is provided
if (isset($_POST['community_id'])) {
    $community_id = $_POST['community_id'];
    $user_id = $_SESSION['user_id'];  // Assuming the user ID is stored in session

    // Check if the user has already joined the community
    $check_query = $conn->prepare("SELECT * FROM users_communities WHERE user_id = ? AND community_id = ?");
    $check_query->bind_param("ii", $user_id, $community_id);
    $check_query->execute();
    $result = $check_query->get_result();

    if ($result->num_rows > 0) {
        // If the user is already a member of this community
        echo "You have already joined this community!";
    } else {
        // Add the user to the community
        $stmt = $conn->prepare("INSERT INTO users_communities (user_id, community_id) VALUES (?, ?)");
        $stmt->bind_param("ii", $user_id, $community_id);

        if ($stmt->execute()) {
            // Optionally, update the members_count for the community
            $update_query = $conn->prepare("UPDATE communities SET members_count = members_count + 1 WHERE id = ?");
            $update_query->bind_param("i", $community_id);
            $update_query->execute();

            echo "success";  // Successfully joined the community
        } else {
            echo "Error joining community: " . $stmt->error;
        }

        $stmt->close();
    }
    $check_query->close();
} else {
    echo "Community ID is required.";
}

$conn->close();
?>
