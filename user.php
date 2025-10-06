<?php
include 'includes/config.php';
if (!isset($_SESSION['users'])) header("Location: login.php");

// Pagination Setup
$limit = 8;
$page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
$offset = ($page - 1) * $limit;

$search = $_GET['search'] ?? '';
$searchSql = "WHERE name LIKE '%$search%' OR email LIKE '%$search%' OR blood_group LIKE '%$search%'";

// Total count for pagination
$totalRes = $conn->query("SELECT COUNT(*) AS total FROM users $searchSql");
$totalUsers = $totalRes->fetch_assoc()['total'];
$totalPages = ceil($totalUsers / $limit);

// Fetch paginated result
$sql = "SELECT * FROM users $searchSql LIMIT $limit OFFSET $offset";
$res = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Blood Admin Panel</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
        }

        .wrapper {
            display: flex;
        }

        /* Sidebar toggle icon (Three Bar) */
        .sidebar-toggle {
            font-size: 24px;
            color: #dc3545;
            margin-top: 10px;
            margin-bottom: 10px;
        }

        /* Sidebar styles */
        .sidebar {
            width: 250px;
            background-color: #f8f9fa;
            min-height: 100vh;
            overflow-y: auto;
            transition: transform 0.3s ease;
            position: relative;
        }

        /* Sidebar header */
        .sidebar-header {
            background: linear-gradient(135deg, #c82333, #dc3545);
            border-bottom: 1px solid #fff2f2;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(220, 53, 69, 0.2);
            padding: 15px;
            position: sticky;
            top: 0;
            z-index: 10;
        }

        .sidebar-header h4 {
            color: #fff;
            font-weight: 600;
            font-size: 20px;
            letter-spacing: 0.5px;
        }

        .sidebar-header i {
            color: #fff;
        }

        .sidebar a {
            display: block;
            margin-bottom: 10px;
            text-decoration: none;
            color: #333;
        }

        .sidebar a.active {
            font-weight: bold;
        }

        .main-content {
            flex: 1;
            padding: 20px;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #fff;
            color: #333;
        }

        .sidebar {
            background: linear-gradient(to bottom, #dc3545, #c82333);
            color: #fff;
        }

        .sidebar a {
            color: #fff;
            padding: 10px 15px;
            border-radius: 8px;
            transition: 0.3s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background-color: rgba(255, 255, 255, 0.1);
            font-weight: bold;
        }

        .sidebar-header h4 {
            color: #fff;
        }

        .main-content h3 {
            color: #c82333;
            font-weight: 700;
        }

        .table.custom-table {
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(220, 53, 69, 0.1);
        }

        .table.custom-table th {
            background-color: #ffe5e5;
            color: #dc3545;
        }

        .table.custom-table td {
            vertical-align: middle;
        }

        .table.custom-table tr:hover {
            background-color: #fff5f5;
        }

        .btn-danger,
        .btn-success {
            border-radius: 8px;
            padding: 8px 20px;
            font-weight: 600;
            box-shadow: 0 4px 10px rgba(220, 53, 69, 0.3);
        }

        .pagination .page-item.active .page-link {
            background-color: #dc3545;
            border-color: #dc3545;
            color: #fff;
        }

        .action-icons a {
            color: #dc3545;
            margin-right: 10px;
            font-size: 18px;
            transition: 0.2s;
        }

        .action-icons a:hover {
            color: #a71d2a;
            transform: scale(1.1);
        }


        /* Responsive Sidebar */
        @media (max-width: 768px) {
            .sidebar {
                position: fixed;
                top: 0;
                left: 0;
                transform: translateX(-100%);
                z-index: 999;
                height: 100%;
                box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .sidebar-toggle {
                position: fixed;
                top: 15px;
                left: 15px;
                z-index: 1000;
            }

            #toggleBtnContainer button {
                background: linear-gradient(135deg, #c82333, #dc3545);
                color: #fff;
                border: none;
                font-size: 20px;
                transition: all 0.2s ease-in-out;
            }

            #toggleBtnContainer button:hover {
                background: linear-gradient(135deg, #a71d2a, #bd2130);
                transform: scale(1.1);
                box-shadow: 0 0 10px rgba(220, 53, 69, 0.5);
            }

            #closeSidebar {
                font-size: 24px;
                color: #dc3545;
                cursor: pointer;
            }

            .custom_css {
                padding: 7px;
            }
        }
    </style>
</head>

<body>

    <!-- Sidebar Toggle Button (not fixed, will scroll with page) -->
    <div class="sidebar-toggle d-md-none" id="toggleBtnContainer">
        <button id="openSidebar" class="btn btn-danger shadow-sm rounded-circle custom_css">
            <i class="fas fa-bars"></i>
        </button>
    </div>

    <div class="wrapper">
        <!-- Sidebar -->
        <div class="sidebar" id="sidebar">
            <div class="sidebar-header d-flex justify-content-between align-items-center px-3 py-3 mb-3 bg-danger rounded shadow-sm">
                <h4 class="m-0 text-white d-flex align-items-center">
                    <i class="fas fa-hand-holding-droplet me-2 fs-4"></i>
                    <span>Blood Admin</span>
                </h4>
                <i class="fas fa-times d-md-none text-white fs-4" id="closeSidebar" style="cursor: pointer;"></i>
            </div>


            <a href="dashboard.php" class="active"><i class="fas fa-home me-2"></i> Dashboard</a>
            <a href="user.php"><i class="fas fa-users me-2"></i> Members</a>
            <a href="donator.php"><i class="fas fa-tint me-2"></i> Donors</a>
            <a href="profile.php" class="d-flex align-items-center">
                <i class="fas fa-user me-2"></i> Profile
            </a>
            <a href="logout.php" class="d-flex align-items-center">
                <i class="fas fa-sign-out-alt me-2"></i> Logout
            </a>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <h3 class="mb-4 text-danger">🩸 Member List</h3>

            <form method="GET" class="search-box mb-3">
                <div class="input-group" style="max-width:400px;">
                    <input type="text" name="search" class="form-control" placeholder="Search by name, email, or blood group..." value="<?= htmlspecialchars($search) ?>">
                    <button class="btn btn-danger" type="submit"><i class="fas fa-search"></i></button>
                </div>
            </form>

            <a href="add_user.php" class="btn btn-success mb-3"><i class="fas fa-user-plus"></i> Add Member</a>

            <div class="table-responsive">
                <table class="table custom-table align-middle">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Blood Group</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($res->num_rows > 0): ?>
                            <?php while ($row = $res->fetch_assoc()): ?>
                                <tr>
                                    <td><?= htmlspecialchars($row['name']) ?></td>
                                    <td><?= htmlspecialchars($row['email']) ?></td>
                                    <td><?= htmlspecialchars($row['blood_group']) ?></td>
                                    <td class="action-icons">
                                        <a href="update_user.php?id=<?= $row['id'] ?>" title="Edit"><i class="fas fa-edit"></i></a>
                                        <a href="#"
                                            class="delete-user-btn"
                                            data-id="<?= $row['id'] ?>"
                                            title="Delete">
                                            <i class="fas fa-trash-alt"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" class="text-center text-muted">No users found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <!-- Delete Confirmation Modal -->
            <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content border-0 shadow-lg">
                        <div class="modal-header bg-danger text-white">
                            <h5 class="modal-title" id="deleteModalLabel">Confirm Deletion</h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body text-center">
                            <p class="fs-5">Are you sure you want to delete this user?</p>
                        </div>
                        <div class="modal-footer justify-content-center">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <a href="#" id="confirmDeleteBtn" class="btn btn-danger">Yes, Delete</a>
                        </div>
                    </div>
                </div>
            </div>


            <!-- Pagination -->
            <?php if ($totalPages > 1): ?>
                <nav>
                    <ul class="pagination justify-content-center mt-4">
                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                            <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
                                <a class="page-link" href="?search=<?= urlencode($search) ?>&page=<?= $i ?>"><?= $i ?></a>
                            </li>
                        <?php endfor; ?>
                    </ul>
                </nav>
            <?php endif; ?>
        </div>
    </div>

    <!-- JavaScript for Sidebar Toggle -->
    <script>
        const sidebar = document.getElementById('sidebar');
        const openBtn = document.getElementById('openSidebar');
        const closeBtn = document.getElementById('closeSidebar');
        const toggleBtnContainer = document.getElementById('toggleBtnContainer');

        openBtn.addEventListener('click', () => {
            sidebar.classList.add('show');
            toggleBtnContainer.style.display = 'none';
        });

        closeBtn.addEventListener('click', () => {
            sidebar.classList.remove('show');
            toggleBtnContainer.style.display = 'block';
        });

        const deleteButtons = document.querySelectorAll('.delete-user-btn');
        const confirmDeleteBtn = document.getElementById('confirmDeleteBtn');

        deleteButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                const userId = this.getAttribute('data-id');
                confirmDeleteBtn.setAttribute('href', `delete_user.php?id=${userId}`);
                const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
                deleteModal.show();
            });
        });
    </script>
    <!-- Bootstrap Bundle JS (includes Popper) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>