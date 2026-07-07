<?php
session_start(); // Start the session at the top

include 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Collect form data
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $role = $_POST['role']; // Role: user or admin

    // Validate password and confirm password
    if ($password !== $confirm_password) {
        $error_message = "Passwords do not match. Please try again.";
    } else {
        // Hash the password
        $hashed_password = password_hash($password, PASSWORD_BCRYPT);

        // Insert user data into the users table
        $sql = "INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssss", $name, $email, $hashed_password, $role);

        if ($stmt->execute()) {
            // After signup, set session variables
            $_SESSION['user_id'] = $stmt->insert_id; // Get the last inserted user ID
            $_SESSION['user_name'] = $name; // Set user name
            $_SESSION['user_initial'] = strtoupper(substr($name, 0, 1)); // First letter of the user's name

            // Redirect based on role
if ($role === 'admin') {
    header("Location: ./admin/admin.php"); // Make sure this is correct
} else {
    header("Location: community.php");
}
exit(); // Ensure no further code executes

        } else {
            $error_message = "Error: " . $stmt->error;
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
    <title>Signup</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="css/styles.css">
    <style>
        body {
            background-color: #f4f7fc;
            font-family: 'Arial', sans-serif;
        }

        .signup-container {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            padding: 20px;
        }

        .signup-card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            padding: 40px;
            width: 100%;
            max-width: 500px;
        }

        .signup-card h3 {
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
            .signup-card {
                padding: 25px;
                width: 90%;
            }
        }
    </style>
</head>
<body>
<?php include('nav1.php'); ?>

<div class="signup-container">
    <div class="signup-card">
        <h3>Sign Up</h3>

        <!-- Display error message if any -->
        <?php if (isset($error_message)): ?>
            <div class="error">
                <?= htmlspecialchars($error_message) ?>
            </div>
        <?php endif; ?>

        <!-- User Signup Form -->
        <div id="user-signup-form">
            <form action="signup.php" method="POST">
                <input type="hidden" name="role" value="user">
                <input type="text" class="form-control" name="name" placeholder="Your Name" required>
                <input type="email" class="form-control" name="email" placeholder="Your Email" required>
                <input type="password" class="form-control" name="password" placeholder="Choose a Password" required>
                <input type="password" class="form-control" name="confirm_password" placeholder="Confirm Password" required>
                <button type="submit" class="btn btn-primary">Sign Up as User</button>
            </form>
        </div>

        <!-- Admin Signup Form -->
        <div id="admin-signup-form" style="display: none;">
            <form action="signup.php" method="POST">
                <input type="hidden" name="role" value="admin">
                <input type="text" class="form-control" name="name" placeholder="Admin Name" required>
                <input type="email" class="form-control" name="email" placeholder="Admin Email" required>
                <input type="password" class="form-control" name="password" placeholder="Choose a Password" required>
                <input type="password" class="form-control" name="confirm_password" placeholder="Confirm Password" required>
                <button type="submit" class="btn btn-secondary">Sign Up as Admin</button>
            </form>
        </div>

        <!-- Toggle Buttons -->
        <div class="toggle-btn-container">
            <button class="btn btn-secondary" id="show-admin-form">Admin Signup</button>
            <button class="btn btn-primary" id="show-user-form">User Signup</button>
        </div>

        <p class="text-center mt-3">Already have an account? <a href="login.php">Login here</a>.</p>
    </div>
</div>

<!-- JavaScript for form toggle -->
<script>
    const userForm = document.getElementById('user-signup-form');
    const adminForm = document.getElementById('admin-signup-form');
    const showAdminFormBtn = document.getElementById('show-admin-form');
    const showUserFormBtn = document.getElementById('show-user-form');

    // Initially show user signup form
    userForm.style.display = 'block';
    adminForm.style.display = 'none';

    // Show admin signup form when "Admin Signup" is clicked
    showAdminFormBtn.addEventListener('click', () => {
        adminForm.style.display = 'block';
        userForm.style.display = 'none';
    });

    // Show user signup form when "User Signup" is clicked
    showUserFormBtn.addEventListener('click', () => {
        userForm.style.display = 'block';
        adminForm.style.display = 'none';
    });
</script>

</body>
</html>
