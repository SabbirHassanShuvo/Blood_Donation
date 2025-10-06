<?php
include 'includes/config.php';

$name = $email = $phone = $blood = $password = $confirm_password = "";
$error = "";

// Server-side validation
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $blood = $_POST['blood_group'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if (empty($name) || empty($phone) || empty($blood) || empty($password) || empty($confirm_password)) {
        $error = "All fields except email are required!";
    } elseif (!preg_match('/^01[3-9]\d{8}$/', $phone)) {
        $error = "Invalid Bangladeshi phone number!";
    } elseif (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format!";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match!";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters!";
    } else {
        $hash = password_hash($password, PASSWORD_BCRYPT);

        $stmt = $conn->prepare("INSERT INTO users(name, email, phone, blood_group, password) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $name, $email, $phone, $blood, $hash);

        if ($stmt->execute()) {
            header("Location: add_user.php?success=1");
            exit();
        } else {
            $error = "Failed to add user. Please try again.";
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New User - Blood Donation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to right, #f8f9fa, #fff);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .add-user-box {
            background-color: #fff;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
        }

        .add-user-box h4 {
            text-align: center;
            color: #d32f2f;
            font-weight: bold;
            margin-bottom: 25px;
        }

        .form-control {
            border-radius: 12px;
        }

        .btn-add {
            background-color: #d32f2f;
            border: none;
            border-radius: 10px;
            padding: 10px 25px;
            font-weight: bold;
            color: white;
        }

        .btn-add:hover {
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
                <div class="add-user-box">
                    <h4>Add New Member</h4>

                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger"><?= $error; ?></div>
                    <?php elseif (isset($_GET['success'])): ?>
                        <div class="alert alert-success">✅ Member added successfully!</div>
                    <?php endif; ?>

                    <form method="POST" novalidate>
                        <input name="name" class="form-control my-2" placeholder="Full Name" required value="<?= htmlspecialchars($name) ?>">
                        <input type="email" name="email" class="form-control my-2" placeholder="Email (optional)" value="<?= htmlspecialchars($email) ?>">
                        <input type="text" name="phone" class="form-control my-2" placeholder="Phone Number (e.g. 017XXXXXXXX)" required value="<?= htmlspecialchars($phone) ?>">

                        <select name="blood_group" class="form-control my-2" required>
                            <option value="" disabled <?= $blood === "" ? 'selected' : '' ?>>-- Select Blood Group --</option>
                            <?php
                            $groups = ["A+", "B+", "O+", "AB+", "A-", "B-", "O-", "AB-"];
                            foreach ($groups as $group) {
                                $selected = $blood === $group ? 'selected' : '';
                                echo "<option $selected>$group</option>";
                            }
                            ?>
                        </select>

                        <div class="position-relative my-2">
                            <input type="password" name="password" id="password" class="form-control" placeholder="Password" required>
                            <span class="toggle-btn" onclick="togglePassword('password')">👁️</span>
                        </div>

                        <div class="position-relative my-2">
                            <input type="password" name="confirm_password" id="confirm_password" class="form-control" placeholder="Confirm Password" required>
                            <span class="toggle-btn" onclick="togglePassword('confirm_password')">👁️</span>
                        </div>

                        <button type="submit" class="btn btn-add w-100">Add Member</button>
                    </form>

                    <div class="text-end mt-3">
                        <a href="user.php" class="btn btn-outline-secondary">← Back</a>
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