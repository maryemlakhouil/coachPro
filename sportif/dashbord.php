<?php
require_once __DIR__ . "/../auth/auth_check.php";

// Vérifier que seul le sportif peut accéder
if ($_SESSION['role'] !== 'sportif') {
    header("Location: ../auth/login.php");
    exit;
}

require_once __DIR__ . "/../includes/config.php";

$sportif_id = $_SESSION['user_id'];

// Séances réservées
$sql_reserved = "SELECT COUNT(*) AS total FROM reservations WHERE sportif_id = ? AND status = 'acceptee'";
$stmt = mysqli_prepare($conn, $sql_reserved);
mysqli_stmt_bind_param($stmt, "i", $sportif_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$reserved = mysqli_fetch_assoc($result)['total'];

// Séances en attente
$sql_pending = "SELECT COUNT(*) AS total FROM reservations WHERE sportif_id = ? AND status = 'en_attente'";
$stmt = mysqli_prepare($conn, $sql_pending);
mysqli_stmt_bind_param($stmt, "i", $sportif_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$pending = mysqli_fetch_assoc($result)['total'];

?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Dashboard Sportif</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<div class="max-w-7xl mx-auto py-10 px-6">
    <h1 class="text-3xl font-bold mb-8 text-green-700">
        Dashboard Sportif
    </h1>

    <div class="grid md:grid-cols-2 gap-6">
        <div class="bg-white shadow rounded-xl p-6">
            <p class="text-gray-500">Séances réservées</p>
            <p class="text-4xl font-bold text-green-600"><?= $reserved ?></p>
        </div>

        <div class="bg-white shadow rounded-xl p-6">
            <p class="text-gray-500">Demandes en attente</p>
            <p class="text-4xl font-bold text-yellow-600"><?= $pending ?></p>
        </div>
    </div>
</div>

</body>
</html>
