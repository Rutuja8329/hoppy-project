<!-- <?php
session_start();

// Initialize variables
$accessDeniedMessage = '';
$joinedCommunities = [];
$selectedCommunityId = null;
$selectedCommunityName = null;
$communityPosts = [];
$postSuccessMessage = '';

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    $accessDeniedMessage = '<div class="access-denied">
        <h2>Access Denied: Please log in to view this page.</h2>
        <p>Don\'t have an account? <a href="signup.php">Sign up here</a> | Already have an account? <a href="login.php">Login here</a></p>
    </div>';
} else {
    $userId = $_SESSION['user_id'];
    $conn = new mysqli('localhost', 'root', '', 'hobby'); // Adjust database credentials
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Fetch the list of joined communities
    $stmt = $conn->prepare("SELECT c.id AS community_id, c.community_name FROM communities c
                            JOIN users_communities uc ON c.id = uc.community_id
                            WHERE uc.user_id = ?");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $joinedCommunities[] = $row;
    }
    $stmt->close();

    // Handle post creation
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['post_content']) && isset($_POST['community_id'])) {
        $content = trim($_POST['post_content']);
        $selectedCommunityId = $_POST['community_id'];  // Ensure community_id is passed
        $imagePath = null;

        // Handle file upload (optional)
        if (isset($_FILES['post_image']) && $_FILES['post_image']['error'] == UPLOAD_ERR_OK) {
            $targetDir = "uploads/";
            $targetFile = $targetDir . basename($_FILES["post_image"]["name"]);
            if (move_uploaded_file($_FILES["post_image"]["tmp_name"], $targetFile)) {
                $imagePath = $targetFile;
            }
        }

        if ($content && $selectedCommunityId) {
            $stmt = $conn->prepare("INSERT INTO posts (user_id, community_id, content, path, created_at) VALUES (?, ?, ?, ?, NOW())");
            $stmt->bind_param("iiss", $userId, $selectedCommunityId, $content, $imagePath);
            if ($stmt->execute()) {
                $postSuccessMessage = "Post created successfully!";
            } else {
                $postSuccessMessage = "Error creating post. Please try again.";
            }
            $stmt->close();
        } else {
            $postSuccessMessage = "Please select a community and write content.";
        }
    }

    // Check if a specific community is selected
    if (isset($_GET['community_id'])) {
        $selectedCommunityId = intval($_GET['community_id']);
        $stmt = $conn->prepare("SELECT community_name FROM communities WHERE id = ?");
        $stmt->bind_param("i", $selectedCommunityId);
        $stmt->execute();
        $stmt->bind_result($selectedCommunityName);
        $stmt->fetch();
        $stmt->close();

        // Fetch posts for the selected community
       
$stmt = $conn->prepare("SELECT p.id, p.content, p.path, u.name AS username, 
(SELECT COUNT(*) FROM likes WHERE likes.post_id = p.id) AS like_count,
(SELECT COUNT(*) FROM comments WHERE comments.post_id = p.id) AS comment_count,
(SELECT GROUP_CONCAT(content SEPARATOR ', ') FROM comments WHERE comments.post_id = p.id) AS comments
FROM posts p 
JOIN users u ON p.user_id = u.id
WHERE p.community_id = ?
ORDER BY p.created_at DESC");

        $stmt->bind_param("i", $selectedCommunityId);
        $stmt->execute();
        $result = $stmt->get_result();
        while ($row = $result->fetch_assoc()) {
            $communityPosts[] = $row;
        }
        $stmt->close();
    }

    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Community Page</title>
    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="css/community.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        /* Your existing styles */
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
            margin: 0;
        }

        .community-layout {
            display: flex;
            width: 100%;
            height: 100vh;
            padding-top: 60px;
            position: relative;
        }

        .community-bar {
            position: fixed;
            top: 0;
            right: 0;
            width: 30%;
            height: 100vh;
            background-color: #fff;
            box-shadow: -4px 0 6px rgba(0, 0, 0, 0.1);
            padding: 20px;
            overflow-y: auto;
        }

        .community-list {
            list-style-type: none;
            padding: 0;
        }

        .community-list li {
            margin-bottom: 10px;
        }

        .community-list li a {
            text-decoration: none;
            color: #333;
            padding: 8px 12px;
            display: block;
            border-radius: 4px;
            background-color: #f0f0f0;
        }

        .community-list li a:hover {
            background-color: #d4d4d4;
        }

        .community-content-area {
            width: 60%;
            padding: 20px;
            overflow-y: auto;
            max-height: calc(100vh - 60px);
            margin-right: 5%;
            box-sizing: border-box;
        }

        .post-item {
            background-color: #fff;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .post-item img {
            max-width: 100%;
            border-radius: 8px;
            margin-top: 10px;
        }

        .post-actions {
            display: flex;
            margin-top: 10px;
        }

        .post-actions button {
            background: none;
            border: none;
            color: #007bff;
            cursor: pointer;
            display: flex;
            align-items: center;
        }

        .post-actions i {
            margin-left: 20px;
            margin-right: 5px;
        }

        .post-actions button:hover {
            text-decoration: underline;
            color: #0056b3;
        }

        .community-content-area::-webkit-scrollbar {
            display: none;
        }

        .create-post-btn {
            background-color: #007bff;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 20px;
            display: block;
            text-align: center;
            visibility: visible; /* Make sure the button is visible */
        }

        .create-post-btn:hover {
            background-color: #0056b3;
        }

        .popup-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(0, 0, 0, 0.5);
            justify-content: center;
            align-items: center;
            z-index: 1000;
        }

        .popup-content {
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            max-width: 500px;
            width: 100%;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>

<body>
    <?php include('nav1.php'); ?>

    <div class="main">
        <?php if (!isset($_SESSION['user_id'])): ?>
            <?php echo $accessDeniedMessage; ?>
        <?php else: ?>
            <div class="community-layout">
                <aside class="community-bar">
                    <h3>Joined Communities</h3>
                    <ul class="community-list">
                        <?php foreach ($joinedCommunities as $community): ?>
                            <li>
                                <a href="?community_id=<?php echo $community['community_id']; ?>" 
                                   class="<?php echo $community['community_id'] == $selectedCommunityId ? 'active' : ''; ?>">
                                   <?php echo htmlspecialchars($community['community_name']); ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </aside>

                <div class="community-content-area" id="community-content">
                    <?php if ($selectedCommunityId): ?>
                        <h2><?php echo htmlspecialchars($selectedCommunityName); ?></h2>
                        <button class="create-post-btn" onclick="document.getElementById('upload-popup').style.display='flex'">Create Post</button>

                        <div id="community-posts" class="posts-grid">
                            <?php if (!empty($communityPosts)): ?>
                                <?php foreach ($communityPosts as $post): ?>
                                    <div class="post-item" id="post-<?php echo $post['id']; ?>">
    <strong><?php echo htmlspecialchars($post['username']); ?></strong>
    <p><?php echo htmlspecialchars($post['content']); ?></p>
    <?php if ($post['path']): ?>
        <img src="<?php echo htmlspecialchars($post['path']); ?>" alt="Post Image">
    <?php endif; ?>

    <div class="post-actions">
    <button onclick="likePost(<?php echo $post['id']; ?>)">
        <i class="fas fa-thumbs-up"></i> Like (<span id="like-count-<?php echo $post['id']; ?>"><?php echo $post['like_count']; ?></span>)
    </button>
    <button onclick="toggleCommentSection(<?php echo $post['id']; ?>)">
        <i class="fas fa-comment"></i> Comment (<span id="comment-count-<?php echo $post['id']; ?>"><?php echo $post['comment_count']; ?></span>)
    </button>
    <button onclick="sharePost(<?php echo $post['id']; ?>)">
        <i class="fas fa-share"></i> Share
    </button>
    <?php if ($post['path']): ?>
        <button onclick="downloadImage('<?php echo htmlspecialchars($post['path']); ?>')">
            <i class="fas fa-download"></i> Download
        </button>
    <?php endif; ?>
</div>



    <div class="comment-section" id="comment-section-<?php echo $post['id']; ?>" style="display: none;">
        <ul id="comments-list-<?php echo $post['id']; ?>">
            <?php if ($post['comments']): ?>
                <?php foreach (explode(',', $post['comments']) as $comment): ?>
                    <li><?php echo htmlspecialchars($comment); ?></li>
                <?php endforeach; ?>
            <?php endif; ?>
        </ul>
        <textarea id="comment-input-<?php echo $post['id']; ?>" placeholder="Write a comment..."></textarea>
        <button id="submit-comment-<?php echo $post['id']; ?>" onclick="commentPost(<?php echo $post['id']; ?>)">Post</button>
    </div>
</div>

                                <?php endforeach; ?>
                            <?php else: ?>
                                <p>No posts yet in this community.</p>
                            <?php endif; ?>
                        </div>
                    <?php else: ?>
                        <h2>Select a community to view its content.</h2>
                    <?php endif; ?>

                    <!-- Create Post Popup -->
                    <div id="upload-popup" class="popup-overlay">
                        <div class="popup-content">
                            <h3>Create Post</h3>
                            <?php if ($postSuccessMessage): ?>
                                <p><?php echo $postSuccessMessage; ?></p>
                            <?php endif; ?>
                            <form action="" method="POST" enctype="multipart/form-data">
                                <textarea name="post_content" placeholder="Write something..." required></textarea>
                                <input type="file" name="post_image" accept="image/*">
                                <input type="hidden" name="community_id" value="<?php echo $selectedCommunityId; ?>">
                                <button type="submit">Post</button>
                                <button type="button" onclick="document.getElementById('upload-popup').style.display='none'">Cancel</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <script>
        // JavaScript functions for like, comment, share, and download actions
          // Your existing JavaScript code
         // Handle the like, comment, share, and download actions (same as your existing code)
         function likePost(postId) {
            fetch('like_post.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `post_id=${postId}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    const likeCountElem = document.getElementById(`like-count-${postId}`);
                    likeCountElem.textContent = data.like_count;

                    // Change the like button text or icon based on like status
                    const likeButton = document.querySelector(`#post-${postId} .post-actions button`);
                    if (data.like_status === 'added') {
                        likeButton.innerHTML = `<i class="fas fa-thumbs-up"></i> Liked (<span id="like-count-${postId}">${data.like_count}</span>)`;
                    } else {
                        likeButton.innerHTML = `<i class="fas fa-thumbs-up"></i> Like (<span id="like-count-${postId}">${data.like_count}</span>)`;
                    }
                } else {
                    alert('Error liking the post.');
                }
            })
            .catch(error => console.error('Error:', error));
        }


        function toggleCommentSection(postId) {
    const section = document.getElementById(`comment-section-${postId}`);
    section.style.display = section.style.display === 'none' ? 'block' : 'none';
}

function commentPost(postId) {
    const commentText = document.getElementById(`comment-input-${postId}`).value.trim();
    const submitButton = document.getElementById(`submit-comment-${postId}`);

    if (commentText === '') {
        alert('Please enter a comment!');
        return;
    }

    submitButton.disabled = true; // Disable to prevent multiple clicks

    // Prepare the request data
    const data = new URLSearchParams();
    data.append('post_id', postId);
    data.append('comment_text', commentText);

    fetch('add_comment.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: data.toString()
    })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                const commentList = document.getElementById(`comments-list-${postId}`);
                const newComment = document.createElement('li');
                newComment.textContent = commentText; // Add the entered comment to the list
                commentList.appendChild(newComment);

                // Update the comment count
                const commentCountElem = document.getElementById(`comment-count-${postId}`);
                commentCountElem.textContent = parseInt(commentCountElem.textContent) + 1;

                // Clear the input field
                document.getElementById(`comment-input-${postId}`).value = '';
            } else {
                alert(data.message || 'Failed to add the comment.');
            }
        })
        .catch(error => console.error('Error:', error))
        .finally(() => {
            submitButton.disabled = false; // Re-enable the button
        });
}






        // Share Post Functionality
        function sharePost(postId) {
            const postContent = document.querySelector(`#post-${postId} p`).textContent; // Get post content
            const postImage = document.querySelector(`#post-${postId} img`) ? document.querySelector(`#post-${postId} img`).src : null; // Get post image URL

            // If the browser supports the Web Share API
            if (navigator.share) {
                navigator.share({
                    title: 'Check out this post!',
                    text: postContent,
                    url: window.location.href // Share the current page URL
                })
                .then(() => console.log('Post shared successfully!'))
                .catch((error) => console.log('Error sharing post: ', error));
            } else {
                alert('Sharing is not supported on your browser.');
            }
        }

        function downloadImage(imageUrl) {
            const link = document.createElement('a');
            link.href = imageUrl;
            link.download = imageUrl.split('/').pop();
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        }
    </script>
</body>

</html> -->
