<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />

<nav class="vertical-nav">
    <ul>
        <li><a href="index.php"><i class="fas fa-home"></i> Home</a></li>
        <li><a href="about.php"><i class="fas fa-info-circle"></i> About</a></li>
        <li><a href="hobbies.php"><i class="fas fa-book"></i> Hobbies</a></li>
        <li><a href="community.php"><i class="fas fa-users"></i> Community</a></li>
        <li><a href="feedback.php"><i class="fas fa-phone-alt"></i> Contact</a></li>
        <?php if (isset($_SESSION['user_id'])): ?>
            <li class="profile-option">
                <div class="profile-container">
                    <!-- Display Profile Photo -->
                    <img src="<?php echo isset($_SESSION['profile_photo']) ? 'uploads/' . $_SESSION['profile_photo'] : 'uploads/profile.jpg'; ?>" 
     alt="Profile Photo" class="profile-photo">


                    <!-- Edit Icon -->
                    <i class="fas fa-edit edit-icon" id="edit-profile-btn"></i>
                </div>
                <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </li>
        <?php else: ?>
            <li><a href="login.php"><i class="fas fa-sign-in-alt"></i> Login</a></li>
            <li><a href="signup.php"><i class="fas fa-user-plus"></i> Sign Up</a></li>
        <?php endif; ?>
    </ul>
</nav>

<!-- Modal Popup -->
<div id="edit-profile-modal" class="modal">
    <div class="modal-content">
        <span class="close-btn">&times;</span>
        <h2>Edit Profile</h2>
        <form id="edit-profile-form" action="update_profile.php" method="POST" enctype="multipart/form-data">
    <label for="profile_photo">Profile Photo:</label>
    <input type="file" name="profile_photo" id="profile_photo">

    <label for="name">Name:</label>
<input type="text" name="name" id="name" value="<?php echo isset($_SESSION['name']) ? htmlspecialchars($_SESSION['name']) : ''; ?>">



    <label for="password">New Password:</label>
    <input type="password" name="password" id="password" placeholder="Leave blank to keep current password">

    <button type="submit">Save Changes</button>
</form>

    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const navLinks = document.querySelectorAll('nav ul li a');
        const currentPath = window.location.pathname.split('/').pop();
        let isActiveSet = false;

        navLinks.forEach(link => {
            const linkPath = link.getAttribute('href');
            if (currentPath === linkPath) {
                link.classList.add('active');
                isActiveSet = true;
            } else {
                link.classList.remove('active');
            }
        });

        if (!isActiveSet) {
            const homeLink = document.querySelector('nav ul li a[href="index.php"]');
            if (homeLink) homeLink.classList.add('active');
        }

        // Modal functionality
        const modal = document.getElementById('edit-profile-modal');
        const editBtn = document.getElementById('edit-profile-btn');
        const closeBtn = document.querySelector('.close-btn');

        editBtn.addEventListener('click', () => {
            modal.style.display = 'flex';
        });

        closeBtn.addEventListener('click', () => {
            modal.style.display = 'none';
        });

        window.addEventListener('click', (e) => {
            if (e.target === modal) {
                modal.style.display = 'none';
            }
        });
    });
</script>

<style>
/* Profile Container */
.profile-container {
    display: flex;
    align-items: center;
    position: relative;
}

.profile-photo {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    margin-left: 20px;
    object-fit: cover;
}

.edit-icon {
    position: absolute;
    right: 85px;
    font-size: 18px;
    color: #3498db;
    cursor: pointer;
    border-radius: 50%;
    padding: 2px;
}

/* Modal */
.modal {
    display: none;
    position: fixed;
    z-index: 1;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.5);
    justify-content: center;
    align-items: center;
}

.modal-content {
    background-color: #fff;
    padding: 20px;
    border-radius: 8px;
    width: 400px;
    text-align: center;
}

.close-btn {
    float: right;
    font-size: 20px;
    cursor: pointer;
}

.active {
    color: #3498db;
    font-weight: bold;
}
</style>
