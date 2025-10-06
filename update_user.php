<?php
include 'includes/config.php';

$name = $email = $phone = $blood = "";
$error = "";
$success = "";

// Get user data by ID
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$user) {
        die("User not found!");
    }

    $name = $user['name'];
    $email = $user['email'];
    $phone = $user['phone'];
    $blood = $user['blood_group'];
} else {
    die("Invalid request!");
}

// Update on form submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $blood = $_POST['blood_group'];

    if (empty($name) || empty($phone) || empty($blood)) {
        $error = "Name, Phone, and Blood Group are required!";
    } elseif (!preg_match('/^01[3-9]\d{8}$/', $phone)) {
        $error = "Invalid Bangladeshi phone number!";
    } elseif (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format!";
    } else {
        $stmt = $conn->prepare("UPDATE users SET name=?, email=?, phone=?, blood_group=? WHERE id=?");
        $stmt->bind_param("ssssi", $name, $email, $phone, $blood, $id);

        if ($stmt->execute()) {
            $success = "✅ User updated successfully!";
            // Delay JavaScript redirect
            echo "<script>
                    setTimeout(function() {
                        window.location.href = 'user.php?updated=1';
                    }, 2000);
                  </script>";
        } else {
            $error = "Failed to update user!";
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Update User - Blood Donation</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(to right, #ffe5e5, #fff);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .add-user-box {
            background-color: #fff;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(211, 47, 47, 0.2);
            width: 100%;
            max-width: 500px;
            transition: all 0.3s ease-in-out;
        }

        .add-user-box h4 {
            text-align: center;
            color: #c62828;
            font-weight: 700;
            margin-bottom: 25px;
        }

        .form-control {
            border-radius: 12px;
        }

        .btn-update {
            background-color: #d32f2f;
            border: none;
            border-radius: 10px;
            padding: 12px;
            font-weight: bold;
            font-size: 16px;
            transition: background 0.3s ease;
        }

        .btn-update:hover {
            background-color: #b71c1c;
        }

        .btn-outline-secondary {
            border-radius: 10px;
        }

        @media (max-width: 576px) {
            .add-user-box {
                padding: 20px;
            }

            .btn-update {
                font-size: 15px;
            }
        }
    </style>
</head>

<body>

    <div class="add-user-box">
        <h4><i class="fas fa-user-edit me-1"></i> Edit Member</h4>

        <?php if (!empty($success)): ?>
            <div class="alert alert-success text-center"><?= $success; ?></div>
        <?php elseif (!empty($error)): ?>
            <div class="alert alert-danger text-center"><?= $error; ?></div>
        <?php endif; ?>


        <form method="POST" novalidate>
            <input name="name" class="form-control my-2" placeholder="Full Name" required value="<?= htmlspecialchars($name) ?>">
            <input type="email" name="email" class="form-control my-2" placeholder="Email (optional)" value="<?= htmlspecialchars($email) ?>">
            <input type="text" name="phone" class="form-control my-2" placeholder="Phone Number" required value="<?= htmlspecialchars($phone) ?>">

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

            <button type="submit" class="btn btn-update w-100">Update Member</button>
        </form>

        <div class="text-end mt-3">
            <a href="user.php" class="btn btn-outline-secondary">← Back</a>
        </div>
    </div>

    <!-- Font Awesome -->
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
</body>

</html>