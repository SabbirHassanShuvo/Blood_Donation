<?php
include 'includes/config.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $conn->query("DELETE FROM users WHERE id = $id");
}

header("Location: user.php?deleted=1");
exit;
