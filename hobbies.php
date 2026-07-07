<?php
session_start();
$conn = new mysqli('localhost', 'root', '', 'hobby');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch hobbies
$hobbies = [];
$hobbyResult = $conn->query("SELECT id, hobby_name FROM hobbies");
if ($hobbyResult->num_rows > 0) {
    while ($row = $hobbyResult->fetch_assoc()) {
        $hobbies[] = $row;
    }
}

// Fetch communities based on hobby_id (if set)
$communities = [];
$communityQuery = "SELECT id, community_name, description, members_count, hobby_id FROM communities";

if (isset($_GET['hobby_id'])) {
    $hobby_id = $_GET['hobby_id'];
    $communityQuery .= " WHERE hobby_id = $hobby_id";  // Filter communities by hobby_id
}

$communityResult = $conn->query($communityQuery);
if ($communityResult->num_rows > 0) {
    while ($row = $communityResult->fetch_assoc()) {
        $communities[] = $row;
    }
}

// Check if user is logged in
$user_logged_in = isset($_SESSION['user_id']); // Assuming user_id is stored in session when logged in

// Close the connection at the end of the script
// $conn->close();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hobbies Community</title>
    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="css/hobbies.css">
</head>
<body>
<?php include('nav1.php'); ?>
<div class="main">
    <!-- Hobbies Section -->
    <section id="hobbies" class="hobbies">
        <div class="container">
            <div class="hobbies-layout">
                <!-- Left Side: Hobbies List -->
                <div class="hobbies-list">
                    <h2>Popular Hobbies</h2>
                    <ul>
                        <?php if (!empty($hobbies)): ?>
                            <?php foreach ($hobbies as $hobby): ?>
                                <li><a href="hobbies.php?hobby_id=<?php echo $hobby['id']; ?>" class="hobby-link"><?php echo htmlspecialchars($hobby['hobby_name']); ?></a></li>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <li>No hobbies available.</li>
                        <?php endif; ?>
                    </ul>
                </div>

                <!-- Right Side: Communities -->
                <div class="hobbies-community">
                    <h2>Communities</h2>

                    <!-- Button to create community -->
                    <button id="createCommunityBtn" class="btn create-btn">Create Community</button>

                    <!-- Community creation form (hidden by default) -->
                    <div id="createCommunityForm" style="display: none;">
                        <h3>Create a New Community</h3>
                        <form id="createCommunityFormSubmit">
                            <input type="text" id="communityName" placeholder="Community Name" required><br>
                            <textarea id="communityDescription" placeholder="Community Description" required></textarea><br>
                            <label for="hobbySelect">Select Hobby:</label>
                            <select id="hobbySelect" required>
                                <?php foreach ($hobbies as $hobby): ?>
                                    <option value="<?php echo $hobby['id']; ?>" <?php echo isset($hobby_id) && $hobby_id == $hobby['id'] ? 'selected' : ''; ?>><?php echo htmlspecialchars($hobby['hobby_name']); ?></option>
                                <?php endforeach; ?>
                            </select><br>
                            <button type="submit" class="btn">Create Community</button>
                        </form>
                        <div id="errorMessage" style="color: red;"></div>
                    </div>

                    <!-- Community List -->
                    <div class="other-communities">
                        <h3>Communities</h3>
                        <ul id="communityList">
                            <?php if (!empty($communities)): ?>
                                <?php foreach ($communities as $community): ?>
                                    <li id="community-<?php echo $community['id']; ?>">
                                        <strong><?php echo htmlspecialchars($community['community_name']); ?></strong> - <?php echo $community['members_count']; ?> members
                                        <p><?php echo htmlspecialchars($community['description']); ?></p>

                                        <?php if ($user_logged_in): ?>
                                            <!-- Check if the user is already a member -->
                                            <?php
                                            $community_id = $community['id'];
                                            $user_id = $_SESSION['user_id'];
                                            $checkMembershipQuery = "SELECT * FROM users_communities WHERE user_id = $user_id AND community_id = $community_id";
                                            $membershipResult = $conn->query($checkMembershipQuery);
                                            ?>

                                            <?php if ($membershipResult->num_rows > 0): ?>
                                                <!-- Show "Joined" button if already a member -->
                                                <button class="btn joined-btn" disabled>Joined</button>
                                            <?php else: ?>
                                                <!-- Show "Join" button if not a member -->
                                                <button class="btn join-btn" onclick="joinCommunity(<?php echo $community['id']; ?>)">Join</button>
                                            <?php endif; ?>

                                        <?php else: ?>
                                            <!-- Show "Join" button and prompt to login -->
                                            <button class="btn join-btn" onclick="redirectToLogin()">Join</button>
                                        <?php endif; ?>
                                    </li>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <li>No communities found for this hobby. Be the first to create one!</li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<script>
    // Toggle the community creation form
    document.getElementById("createCommunityBtn").addEventListener("click", function() {
        var form = document.getElementById("createCommunityForm");
        form.style.display = form.style.display === "none" ? "block" : "none";
    });

    // Handle form submission via AJAX
    document.getElementById("createCommunityFormSubmit").addEventListener("submit", function(event) {
        event.preventDefault();

        var name = document.getElementById("communityName").value;
        var description = document.getElementById("communityDescription").value;
        var hobbyId = document.getElementById("hobbySelect").value; // Get selected hobby_id

        // Validate inputs
        if (name.trim() === "" || description.trim() === "") {
            document.getElementById("errorMessage").innerText = "All fields are required!";
            return;
        }

        var formData = new FormData();
        formData.append("community_name", name);
        formData.append("description", description);
        formData.append("hobby_id", hobbyId); // Send hobby_id with the request

        // Send AJAX request to create community
        var xhr = new XMLHttpRequest();
        xhr.open("POST", "createcommunity.php", true);
        xhr.onload = function() {
            if (xhr.status === 200) {
                var response = xhr.responseText;
                if (response === "success") {
                    // On success, update the community list dynamically
                    alert("Community created successfully!");
                    addCommunityToList(name, description, hobbyId); // Add to list with hobby info
                    document.getElementById("createCommunityForm").style.display = "none";
                    document.getElementById("communityName").value = "";
                    document.getElementById("communityDescription").value = "";
                } else {
                    document.getElementById("errorMessage").innerText = response;
                }
            }
        };
        xhr.send(formData);
    });

    // Function to dynamically add the new community to the list
    function addCommunityToList(name, description, hobbyId) {
        var communityList = document.getElementById("communityList");
        var newCommunityItem = document.createElement("li");

        newCommunityItem.innerHTML = `
            <strong>${name}</strong> - 0 members
            <p>${description}</p>
            <p>Hobby: ${hobbyId}</p>  <!-- Display hobby ID (or name if you prefer) -->
            <button class="btn join-btn" onclick="joinCommunity()">Join</button>
        `;
        communityList.appendChild(newCommunityItem);
    }

    // Join Community functionality
    function joinCommunity(communityId) {
        var xhr = new XMLHttpRequest();
        xhr.open("POST", "join_community.php", true);
        xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
        xhr.onload = function() {
            if (xhr.status === 200) {
                var response = xhr.responseText;
                if (response === "success") {
                    // Update the community list with the new member count
                    var communityItem = document.getElementById("community-" + communityId);
                    var membersCount = communityItem.querySelector("strong").innerText.split('-')[1];
                    membersCount = parseInt(membersCount) + 1;
                    communityItem.querySelector("strong").innerText = communityItem.querySelector("strong").innerText.split('-')[0] + " - " + membersCount + " members";
                    alert("You have successfully joined the community!");
                } else {
                    alert("Error joining the community: " + response);
                }
            }
        };
        xhr.send("community_id=" + communityId);
    }

    // Redirect user to login page
    function redirectToLogin() {
        alert("You need to log in first!");
        window.location.href = "login.php"; // Redirect to login page
    }
</script>
</body>
</html>
