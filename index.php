<?php include 'includes/config.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Welcome - Blood Donation</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <style>
        body {
            margin: 0;
            padding: 0;
            background: linear-gradient(to right, #ffebee, #ffffff);
            height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .welcome-box {
            background-color: white;
            padding: 40px;
            border-radius: 25px;
            box-shadow: 0 15px 35px rgba(244, 67, 54, 0.3);
            text-align: center;
            width: 90%;
            max-width: 600px;
            z-index: 2;
        }

        .welcome-box h1 {
            font-size: 2.3rem;
            color: #c62828;
            margin-bottom: 30px;
            font-weight: 700;
        }

        .btn-custom {
            background-color: #c62828;
            color: white;
            padding: 12px 30px;
            font-size: 1.1rem;
            border-radius: 12px;
            text-decoration: none;
            transition: background-color 0.3s ease;
        }

        .btn-custom:hover {
            background-color: #b71c1c;
        }

        /* Blood drop effect */
        .blood-drop {
            width: 60px;
            height: 60px;
            background: #d32f2f;
            border-radius: 50% 50% 50% 50% / 60% 60% 40% 40%;
            position: absolute;
            animation: drop 3s infinite ease-in-out;
            opacity: 0.6;
        }

        .blood-drop:nth-child(1) {
            top: 10%;
            right: 5%;
        }

        .blood-drop:nth-child(2) {
            top: 20%;
            right: 15%;
            width: 40px;
            height: 40px;
            animation-delay: 1s;
        }

        .blood-drop:nth-child(3) {
            top: 30%;
            left: 10%;
            width: 50px;
            height: 50px;
            animation-delay: 2s;
        }

        @keyframes drop {
            0% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(20px);
            }

            100% {
                transform: translateY(0);
            }
        }

        /* Responsive Tweaks */
        @media (max-width: 576px) {
            .welcome-box {
                padding: 30px 20px;
            }

            .welcome-box h1 {
                font-size: 1.8rem;
            }

            .btn-custom {
                padding: 10px 20px;
                font-size: 1rem;
            }

            .blood-drop {
                display: none;
                /* hide drops on small screens for better UX */
            }
        }
    </style>
</head>

<body>

    <!-- Floating Blood Drops -->
    <div class="blood-drop"></div>
    <div class="blood-drop"></div>
    <div class="blood-drop"></div>

    <!-- Welcome Box -->
    <div class="welcome-box">
        <h1>Welcome to <br> Bhaduria Blood Bank</h1>
        <a href="login.php" class="btn btn-custom">🩸 Admin Login</a>
    </div>

</body>

</html>