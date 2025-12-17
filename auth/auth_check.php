<?php
require_once __DIR__ . "/../includes/config.php";

// Si pas connecté -> login
if (!isset($_SESSION['user_id'], $_SESSION['role'])) {
     header("Location: ../auth/login.php");
    exit;
}

?>