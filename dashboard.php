<?php
include 'includes/config.php';
if (!isset($_SESSION['users'])) header("Location: login.php");

$email = $_SESSION['users'];
$user_result = $conn->query("SELECT name FROM users WHERE email = '$email'");
$user_data = $user_result->fetch_assoc();
$username = $user_data['name'] ?? 'User';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - Blood Donation</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f6fa;
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
            padding: 0;
        }

        .dashboard-wrapper {
            max-width: 1000px;
            margin: 50px auto;
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
        }

        .dashboard-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .dashboard-header h2 {
            font-weight: bold;
            color: #2c3e50;
            font-size: 1.8rem;
        }

        .btn-logout {
            background: #e74c3c;
            color: white;
            font-weight: 600;
            border-radius: 8px;
            padding: 8px 16px;
        }

        .btn-logout:hover {
            background: #c0392b;
        }

        .card-box {
            margin-top: 40px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 20px;
        }

        .dashboard-card {
            padding: 30px 20px;
            border-radius: 15px;
            background: linear-gradient(to right, #ff6a6a, #f06292);
            color: white;
            font-weight: bold;
            text-align: center;
            transition: 0.3s;
            text-decoration: none;
        }

        .dashboard-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.15);
        }

        .dashboard-card i {
            font-size: 2rem;
            margin-bottom: 10px;
        }

        .dashboard-card:nth-child(2) {
            background: linear-gradient(to right, #42a5f5, #478ed1);
        }

        .dashboard-card:nth-child(3) {
            background: linear-gradient(to right, #66bb6a, #43a047);
        }

        @media (max-width: 768px) {
            .dashboard-wrapper {
                margin: 30px 15px;
                padding: 25px 20px;
            }

            .dashboard-header h2 {
                font-size: 1.5rem;
                text-align: center;
                width: 100%;
            }

            .dashboard-header {
                flex-direction: column;
                align-items: flex-start;
            }

            .card-box {
                grid-template-columns: 1fr;
            }

            .dashboard-card {
                font-size: 1rem;
                padding: 20px 15px;
            }
        }

        @media (max-width: 480px) {
            .dashboard-card i {
                font-size: 1.5rem;
            }

            .dashboard-card {
                font-size: 0.95rem;
            }

            .btn-logout {
                width: 100%;
                text-align: center;
            }
        }
    </style>
</head>

<body>

    <div class="dashboard-wrapper">
        <div class="dashboard-header">
            <h2>Welcome to Dashboard <?= htmlspecialchars($username) ?> 👋</h2>
            <a href="logout.php" class="btn btn-logout">
                <i class="fas fa-sign-out-alt me-1"></i> Logout
            </a>
        </div>

        <div class="card-box">
            <a href="profile.php" class="dashboard-card">
                <i class="fas fa-user-cog"></i>
                <div>Manage Profile</div>
            </a>
            <a href="user.php" class="dashboard-card">
                <i class="fas fa-users"></i>
                <div>Manage Members</div>
            </a>
            <a href="donator.php" class="dashboard-card">
                <i class="fas fa-hand-holding-medical"></i>
                <div>Manage Donations</div>
            </a>
        </div>
    </div>

</body>

</html>