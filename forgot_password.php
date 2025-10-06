<?php
include 'includes/config.php';
include 'includes/mail_config.php';

$error = $success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);

    if (empty($email)) {
        $error = "Email is required!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format!";
    } else {
        $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows == 1) {
            $token = bin2hex(random_bytes(50));
            $conn->query("UPDATE users SET reset_token='$token' WHERE email='$email'");
            if (sendResetEmail($email, $token)) {
                $success = "Reset link has been sent to your email.";
            } else {
                $error = "Failed to send email. Try again.";
            }
        } else {
            $error = "No account found with that email!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Forgot Password</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to right, #fce4ec, #ffffff);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .card {
            max-width: 420px;
            width: 100%;
            background-color: #fff;
            border-radius: 20px;
            padding: 30px 25px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        }

        .card h3 {
            font-size: 1.8rem;
        }

        .card p {
            font-size: 0.9rem;
        }

        .input-group-text {
            border-radius: 10px 0 0 10px;
        }

        .form-control {
            border-radius: 0 10px 10px 0;
        }

        .btn {
            border-radius: 10px;
        }

        @media (max-width: 480px) {
            .card {
                padding: 25px 20px;
            }

            .card h3 {
                font-size: 1.6rem;
            }

            .form-control,
            .input-group-text {
                font-size: 0.95rem;
            }

            .btn {
                font-size: 0.95rem;
            }
        }
    </style>
</head>

<body>

    <div class="card">
        <div class="text-center mb-4">
            <div class="bg-danger bg-gradient p-3 rounded-circle d-inline-block">
                <i class="bi bi-droplet-fill fs-2 text-white"></i>
            </div>
            <h3 class="mt-3 text-danger fw-bold">Forgot Password</h3>
            <p class="text-muted">We’ll send you a link to reset your password</p>
        </div>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php elseif (!empty($success)): ?>
            <div class="alert alert-success"><?= $success ?></div>
        <?php endif; ?>

        <form method="POST" novalidate>
            <div class="mb-3">
                <label for="email" class="form-label fw-semibold">Email Address</label>
                <div class="input-group">
                    <span class="input-group-text bg-light">
                        <i class="bi bi-envelope-fill text-muted"></i>
                    </span>
                    <input name="email" id="email" type="email" class="form-control" placeholder="you@example.com" required>
                </div>
            </div>

            <button class="btn btn-danger w-100 fw-semibold shadow-sm" type="submit">
                <i class="bi bi-link-45deg"></i> Send Reset Link
            </button>
        </form>

        <div class="mt-4 text-center">
            <a href="login.php" class="text-decoration-none text-dark">
                <i class="bi bi-arrow-left-circle"></i> Back to Login
            </a>
        </div>
    </div>

</body>

</html>