<?php
// Start session
session_start();

// Include database connection
include './db_connect.php';

// Handle form submission for user login
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['user_login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Query to fetch user by email
    $sql = "SELECT * FROM users WHERE email = ? AND role = 'user'"; // User login
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        // Verify password
        if (password_verify($password, $user['password'])) {
            // Set session variables
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_initial'] = strtoupper(substr($user['name'], 0, 1)); // First letter of the user's name
            $_SESSION['profile_photo'] = $user['profile_photo']; // Store profile photo in session

            // Regenerate session ID for security
            session_regenerate_id(true);

            // Redirect to community page
            header("Location: community.php");
            exit();
        } else {
            $error_message = "Invalid email or password.";
        }
    } else {
        $error_message = "No account found with this email.";
    }

    $stmt->close();
    $conn->close();
}

// Handle form submission for admin login
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['admin_login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Query to fetch admin by email
    $sql = "SELECT * FROM users WHERE email = ? AND role = 'admin'"; // Admin login
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $admin = $result->fetch_assoc();

        // Verify password
        if (password_verify($password, $admin['password'])) {
            // Set session variables for admin
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_name'] = $admin['name'];

            // Regenerate session ID for security
            session_regenerate_id(true);

            // Redirect to admin panel
            header("Location: ./admin/admin.php");
            exit();
        } else {
            $error_message = "Invalid email or password.";
        }
    } else {
        $error_message = "No account found with this email.";
    }

    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <!-- Link to Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="css/styles.css">
    <style>
      body {
    font-family: 'Arial', sans-serif;
    margin: 0;
    padding: 0;
    position: relative;
}

body::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: url(./assets/desk-workspace-with-various-elements.jpg) no-repeat center center fixed;
    background-size: cover;
    filter: blur(7px); 
    z-index: -1; 
}

.login-container {
    position: relative;
    z-index: 1; 
}


        
        .login-container {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            padding: 20px;
        }

        .login-card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            padding: 40px;
            width: 100%;
            max-width: 400px;
        }

        .login-card h3 {
            text-align: center;
            margin-bottom: 30px;
        }

        .form-control {
            border-radius: 25px;
            margin-bottom: 20px;
        }

        .btn {
            border-radius: 25px;
            padding: 12px 20px;
            width: 100%;
            font-size: 16px;
            font-weight: bold;
        }

        .btn-primary {
            background-color: #4CAF50;
            border: none;
        }

        .btn-primary:hover {
            background-color: #45a049;
        }

        .btn-secondary {
            background-color: #2d3e50;
            border: none;
        }

        .btn-secondary:hover {
            background-color: #1f2a34;
        }

        .toggle-btn-container {
            display: flex;
            justify-content: space-between;
            margin-top: 20px;
        }

        .toggle-btn-container button {
            width: 48%;
            font-size: 14px;
            padding: 10px;
            border-radius: 20px;
        }

        .error {
            color: red;
            font-weight: bold;
            text-align: center;
        }

        @media (max-width: 576px) {
            .login-card {
                padding: 25px;
                width: 90%;
            }
        }
    </style>
</head>
<body>
<?php include('nav1.php'); ?>

<div class="login-container">
    <div class="login-card">
        <h3>Login</h3>

        <!-- Display error message if any -->
        <?php if (isset($error_message)): ?>
            <div class="error">
                <?= htmlspecialchars($error_message) ?>
            </div>
        <?php endif; ?>

        <!-- User Login Form -->
        <div id="user-login-form">
            <form action="login.php" method="POST">
                <input type="email" class="form-control" name="email" placeholder="Email" required>
                <input type="password" class="form-control" name="password" placeholder="Password" required>
                <button type="submit" name="user_login" class="btn btn-primary">Login as User</button>
            </form>
        </div>

        <!-- Admin Login Form -->
        <div id="admin-login-form" style="display: none;">
            <form action="login.php" method="POST">
                <input type="email" class="form-control" name="email" placeholder="Admin Email" required>
                <input type="password" class="form-control" name="password" placeholder="Admin Password" required>
                <button type="submit" name="admin_login" class="btn btn-secondary">Login as Admin</button>
            </form>
        </div>

        <!-- Toggle Buttons -->
        <div class="toggle-btn-container">
            <button class="btn btn-secondary" id="show-admin-form">Admin Login</button>
            <button class="btn btn-primary" id="show-user-form">User Login</button>
        </div>

        <p class="text-center mt-3">Don't have an account? <a href="signup.php">Sign up here</a>.</p>
    </div>
</div>

<!-- JavaScript for form toggle -->
<script>
    const userForm = document.getElementById('user-login-form');
    const adminForm = document.getElementById('admin-login-form');
    const showAdminFormBtn = document.getElementById('show-admin-form');
    const showUserFormBtn = document.getElementById('show-user-form');

    // Initially show user login form
    userForm.style.display = 'block';
    adminForm.style.display = 'none';

    // Show admin login form when "Admin Login" is clicked
    showAdminFormBtn.addEventListener('click', () => {
        adminForm.style.display = 'block';
        userForm.style.display = 'none';
    });

    // Show user login form when "User Login" is clicked
    showUserFormBtn.addEventListener('click', () => {
        userForm.style.display = 'block';
        adminForm.style.display = 'none';
    });
</script>

</body>
</html>
