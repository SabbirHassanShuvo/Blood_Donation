<?php
include 'includes/config.php';
if (!isset($_SESSION['users'])) header("Location: login.php");
$password = $confirm_password = "";
$error = "";

// Server-side validation
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if (empty($password) || empty($confirm_password)) {
        $error = "Both password fields are required!";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match!";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters!";
    } else {
        $hash = password_hash($password, PASSWORD_BCRYPT);

        // Ensure user is logged in and session is set
        if (!isset($_SESSION['user_id'])) {
            $error = "You must be logged in to change your password.";
        } else {
            $userId = $_SESSION['user_id'];

            // Prepare SQL statement to update the password
            $stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
            $stmt->bind_param("si", $hash, $userId);

            if ($stmt->execute()) {
                header("Location: profile.php?success=1");
                exit();
            } else {
                $error = "Failed to change password: " . mysqli_error($conn);
            }

            $stmt->close();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change Password - Blood Donation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to right, #f8f9fa, #fff);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
        }

        .change-password-box {
            background-color: #fff;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
        }

        .change-password-box h4 {
            text-align: center;
            color: #d32f2f;
            font-weight: bold;
            margin-bottom: 25px;
        }

        .form-control {
            border-radius: 12px;
        }

        .btn-change {
            background-color: #d32f2f;
            border: none;
            border-radius: 10px;
            padding: 10px 25px;
            font-weight: bold;
            color: white;
        }

        .btn-change:hover {
            background-color: #b71c1c;
        }

        .toggle-btn {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
        }

        .position-relative {
            position: relative;
        }

        .alert {
            border-radius: 10px;
        }
    </style>
</head>

<body>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-sm-10 col-md-8 col-lg-6 col-xl-5">
                <div class="change-password-box">
                    <h4>Change Your Password</h4>

                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger"><?= $error; ?></div>
                    <?php elseif (isset($_GET['success'])): ?>
                        <div class="alert alert-success">✅ Password changed successfully!</div>
                    <?php endif; ?>

                    <form method="POST" novalidate>
                        <div class="position-relative my-2">
                            <input type="password" name="password" id="password" class="form-control" placeholder="New Password" required>
                            <span class="toggle-btn" onclick="togglePassword('password')">👁️</span>
                        </div>

                        <div class="position-relative my-2">
                            <input type="password" name="confirm_password" id="confirm_password" class="form-control" placeholder="Confirm New Password" required>
                            <span class="toggle-btn" onclick="togglePassword('confirm_password')">👁️</span>
                        </div>

                        <button type="submit" class="btn btn-change w-100">Change Password</button>
                    </form>

                    <div class="text-end mt-3">
                        <a href="dashboard.php" class="btn btn-outline-secondary">← Back</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function togglePassword(id) {
            const input = document.getElementById(id);
            input.type = input.type === 'password' ? 'text' : 'password';
        }
    </script>

</body>

</html>