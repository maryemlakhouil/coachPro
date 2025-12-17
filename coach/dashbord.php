<?php
require_once __DIR__ . '/../auth/auth_check.php';
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/checker.php';

// Vérifier que seul le coach peut accéder
if ($_SESSION['role'] !== 'coach') {
    header("Location: ../auth/login.php");
    exit;
}

// Réservations en attente
$coach_id = $_SESSION['user_id'];

$sql_pending = "
SELECT COUNT(*) AS total
FROM reservations
WHERE coach_id = ? AND status = 'en_attente'
";

$stmt = mysqli_prepare($conn, $sql_pending);
mysqli_stmt_bind_param($stmt, "i", $coach_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$pending = mysqli_fetch_assoc($result)['total'];

// Nombre de séances validées pour la journée.

$sql_today = "
SELECT COUNT(*) AS total
FROM reservations r
JOIN disponibilites d ON r.availability_id = d.id
WHERE r.coach_id = ?
AND r.status = 'acceptee'
AND d.date = CURDATE()
";

$stmt = mysqli_prepare($conn, $sql_today);
mysqli_stmt_bind_param($stmt, "i", $coach_id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$today = mysqli_fetch_assoc($res)['total'];

// Nombre de séances validées pour le lendemain.
$sql_tomorrow = "
SELECT COUNT(*) AS total
FROM reservations r
JOIN disponibilites d ON r.availability_id = d.id
WHERE r.coach_id = ?
AND r.status = 'acceptee'
AND d.date = CURDATE() + INTERVAL 1 DAY
";

$stmt = mysqli_prepare($conn, $sql_tomorrow);
mysqli_stmt_bind_param($stmt, "i", $coach_id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$tomorrow = mysqli_fetch_assoc($res)['total'];

?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Dashboard Coach</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

<div class="max-w-7xl mx-auto py-10 px-6">
    <h1 class="text-3xl font-bold mb-8 text-purple-700">
        Dashboard Coach
    </h1>

    <div class="grid md:grid-cols-3 gap-6">

        <div class="bg-white shadow rounded-xl p-6">
            <p class="text-gray-500">Demandes en attente</p>
            <p class="text-4xl font-bold text-purple-600"><?= $pending ?></p>
        </div>

        <div class="bg-white shadow rounded-xl p-6">
            <p class="text-gray-500">Séances aujourd'hui</p>
            <p class="text-4xl font-bold text-green-600"><?= $today ?></p>
        </div>

        <div class="bg-white shadow rounded-xl p-6">
            <p class="text-gray-500">Séances demain</p>
            <p class="text-4xl font-bold text-blue-600"><?= $tomorrow ?></p>
        </div>

    </div>
</div>

</body>
</html>

