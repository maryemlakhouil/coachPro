<?php
//Pour éviter les problèmes de chemins relatifs
require_once __DIR__ . "/config.php";

// Si l'utilisateur n'est pas connecté -> login

if (!isset($_SESSION['user_id'])) {
    header("Location: /coachPro/auth/login.php");
    exit;
}
?>