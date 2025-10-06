<?php
include 'includes/config.php';

$token = $_GET['token'] ?? '';
$error = $success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['token'];
    $password = $_POST['password'];
    $confirm = $_POST['confirm'];

    if (empty($password) || empty($confirm)) {
        $error = "All fields are required!";
    } elseif ($password !== $confirm) {
        $error = "Passwords do not match!";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters!";
    } else {
        $stmt = $conn->prepare("SELECT * FROM users WHERE reset_token = ?");
        $stmt->bind_param("s", $token);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $update = $conn->prepare("UPDATE users SET password = ?, reset_token = NULL WHERE reset_token = ?");
            $update->bind_param("ss", $hashedPassword, $token);
            $update->execute();

            $success = "Password updated successfully!";
            header("Refresh: 2; URL=login.php");
        } else {
            $error = "Invalid or expired token!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to right, #ffebee, #ffffff);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .reset-box {
            background-color: #ffffff;
            padding: 40px 30px;
            border-radius: 25px;
            box-shadow: 0 12px 25px rgba(220, 0, 0, 0.2);
            width: 100%;
            max-width: 450px;
            animation: fadeIn 0.5s ease-in-out;
        }

        h2 {
            color: #d32f2f;
            font-weight: bold;
            text-align: center;
            margin-bottom: 25px;
        }

        .form-control {
            border-radius: 12px;
            padding: 12px;
            margin-bottom: 15px;
        }

        .btn-reset {
            background-color: #d32f2f;
            color: white;
            border: none;
            font-weight: bold;
            border-radius: 12px;
            padding: 12px;
            transition: background 0.3s ease;
        }

        .btn-reset:hover {
            background-color: #b71c1c;
        }

        .toggle-password {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
        }

        .alert {
            font-size: 14px;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>

<body>

    <div class="reset-box">
        <h2>Reset Password</h2>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Error!</strong> <?= htmlspecialchars($error); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if (!empty($success)): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong>Success!</strong> <?= htmlspecialchars($success); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>


        <form method="POST">
            <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">

            <div class="mb-3 position-relative">
                <input type="password" id="password" name="password" class="form-control" placeholder="New Password (min 6 characters)">
                <span class="toggle-password" onclick="togglePassword()">👁️</span>
            </div>

            <div class="mb-3 position-relative">
                <input type="password" id="confirm" name="confirm" class="form-control" placeholder="Confirm Password">
                <span class="toggle-password" onclick="togglePassword()">👁️</span>
            </div>

            <button class="btn btn-reset w-100">Update Password</button>
        </form>
    </div>

    <script>
        function togglePassword() {
            const passwordField = document.getElementById("password");
            const confirmField = document.getElementById("confirm");
            const toggleIcon = document.querySelectorAll(".toggle-password");

            if (passwordField.type === "password") {
                passwordField.type = "text";
                confirmField.type = "text";
                toggleIcon.forEach(icon => icon.textContent = "🙈");
            } else {
                passwordField.type = "password";
                confirmField.type = "password";
                toggleIcon.forEach(icon => icon.textContent = "👁️");
            }
        }
    </script>

</body>

</html>