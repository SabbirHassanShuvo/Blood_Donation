<?php
include 'includes/config.php';

$id = $_GET['id'] ?? null;

if (!$id) {
    header("Location: donator.php");
    exit();
}

$stmt = $conn->prepare("SELECT * FROM donator WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$donor = $result->fetch_assoc();

if (!$donor) {
    header("Location: donator.php");
    exit();
}

$name = $donor['name'];
$email = $donor['email'];
$phone = $donor['phone'];
$date = $donor['date'];
$blood_group = $donor['blood_group'];
$error = "";
$success = "";

// Update logic
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name         = trim($_POST['name']);
    $email        = trim($_POST['email']);
    $phone        = trim($_POST['phone']);
    $date         = trim($_POST['date']);
    $blood_group  = trim($_POST['blood_group']);

    if (empty($name) || empty($phone) || empty($date) || empty($blood_group)) {
        $error = "Name, phone number, date, and blood group are required!";
    } elseif (!preg_match('/^01[3-9]\d{8}$/', $phone)) {
        $error = "Invalid Bangladeshi phone number!";
    } elseif (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format!";
    } else {
        $stmt = $conn->prepare("UPDATE donator SET name = ?, email = ?, phone = ?, date = ?, blood_group = ? WHERE id = ?");
        $stmt->bind_param("sssssi", $name, $email, $phone, $date, $blood_group, $id);

        if ($stmt->execute()) {
            $success = "✅ Donator updated successfully!";
            echo "<script>
                    setTimeout(function(){
                        window.location.href = 'donator.php';
                    }, 2000); // 2 seconds delay
                  </script>";
        } else {
            $error = "Failed to update donator. Please try again.";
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
    <title>Edit Donator - Blood Donation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to right, #ffebee, #fff);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .add-donator-box {
            background-color: #fff;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
        }

        .add-donator-box h4 {
            text-align: center;
            color: #c62828;
            font-weight: bold;
            margin-bottom: 25px;
        }

        .form-control {
            border-radius: 12px;
        }

        .btn-add {
            background-color: #c62828;
            border: none;
            border-radius: 10px;
            padding: 10px 25px;
            font-weight: bold;
            color: white;
        }

        .btn-add:hover {
            background-color: #b71c1c;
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
                <div class="add-donator-box">
                    <h4>Edit Donator</h4>

                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger"><?= $error; ?></div>
                    <?php endif; ?>

                    <?php if (!empty($success)): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <?= $success ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>

                    <form method="POST" novalidate>
                        <input name="name" class="form-control my-2" placeholder="Full Name" required value="<?= htmlspecialchars($name) ?>">
                        <input type="email" name="email" class="form-control my-2" placeholder="Email (optional)" value="<?= htmlspecialchars($email) ?>">
                        <input type="text" name="phone" class="form-control my-2" placeholder="Phone Number (e.g. 017XXXXXXXX)" required value="<?= htmlspecialchars($phone) ?>">
                        <input type="date" name="date" class="form-control my-2" required value="<?= htmlspecialchars($date) ?>">

                        <select name="blood_group" class="form-control my-2" required>
                            <option value="">Select Blood Group</option>
                            <?php
                            $bloodGroups = ['A+', 'A-', 'B+', 'B-', 'O+', 'O-', 'AB+', 'AB-'];
                            foreach ($bloodGroups as $group) {
                                $selected = $blood_group == $group ? 'selected' : '';
                                echo "<option value=\"$group\" $selected>$group</option>";
                            }
                            ?>
                        </select>

                        <button type="submit" class="btn btn-add w-100">Update Donator</button>
                    </form>

                    <div class="text-end mt-3">
                        <a href="donator.php" class="btn btn-outline-secondary">← Back</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>

</html>