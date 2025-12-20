<?php
require_once __DIR__ . '/../auth/auth_check.php';
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/checker.php';

if ($_SESSION['role'] !== 'coach') {
    header("Location: ../auth/login.php");
    exit;
}

$coach_id = $_SESSION['user_id'];

// Statistiques
$sql_pending = "SELECT COUNT(*) AS total FROM reservations WHERE coach_id = ? AND status = 'en_attente'";
$stmt = mysqli_prepare($conn, $sql_pending);
mysqli_stmt_bind_param($stmt, "i", $coach_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$pending = mysqli_fetch_assoc($result)['total'];

$sql_today = "SELECT COUNT(*) AS total FROM reservations r JOIN disponibilites d ON r.availability_id = d.id WHERE r.coach_id = ? AND r.status = 'acceptee' AND d.date = CURDATE()";
$stmt = mysqli_prepare($conn, $sql_today);
mysqli_stmt_bind_param($stmt, "i", $coach_id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$today = mysqli_fetch_assoc($res)['total'];

$sql_tomorrow = "SELECT COUNT(*) AS total FROM reservations r JOIN disponibilites d ON r.availability_id = d.id WHERE r.coach_id = ? AND r.status = 'acceptee' AND d.date = CURDATE() + INTERVAL 1 DAY";
$stmt = mysqli_prepare($conn, $sql_tomorrow);
mysqli_stmt_bind_param($stmt, "i", $coach_id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$tomorrow = mysqli_fetch_assoc($res)['total'];

// Prochaine séance confirmée
$sql_next = "
SELECT u.nom, u.prenom, d.date, d.heure_debut, d.heure_fin
FROM reservations r
JOIN users u ON r.sportif_id = u.id
JOIN disponibilites d ON r.availability_id = d.id
WHERE r.coach_id = ? AND r.status = 'acceptee' AND d.date >= CURDATE()
ORDER BY d.date ASC, d.heure_debut ASC
LIMIT 1
";
$stmt = mysqli_prepare($conn, $sql_next);
mysqli_stmt_bind_param($stmt, "i", $coach_id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$nextSession = mysqli_fetch_assoc($res);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Dashboard Coach</title>
<script src="https://cdn.tailwindcss.com"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body class="bg-gray-100 min-h-screen flex">

    <aside class="w-64 bg-[#C060A1] text-white flex flex-col p-6 ">

        <div class="p-6 text-2xl font-bold">
            CoachPro
        </div>

        <nav class="mt-6 flex flex-col gap-2 px-4">

            <a href="#" class="px-4 py-3 rounded hover:bg-[#C30E59]">
             Dashboard
            </a>

            <a href="profile.php"
            class="px-4 py-3 rounded hover:bg-[#C30E59]">
             Mon profil
            </a>

            <a href="disponibilites.php"
            class="px-4 py-3 rounded hover:bg-[#C30E59]">
             Disponibilités
            </a>

            <a href="reservations.php"
            class="px-4 py-3 rounded hover:bg-[#C30E59]">
             Réservations
            </a>

            <a href="../auth/logout.php"
            class="mt-6 bg-[#DE1A58] text-center py-2 rounded hover:bg-red-600">
             Déconnexion
            </a>

        </nav>
    </aside>

<main class=" flex-1 p-8 space-y-8">
    <h1 class="text-3xl font-bold mb-8 text-[#640D5F]">
        Dashboard Coach
    </h1>

    <div class="grid md:grid-cols-3 gap-6 mb-10">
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

    <!-- Graphique -->
    <div class="bg-white shadow rounded-xl p-6 mb-10">
        <h2 class="text-xl font-semibold text-gray-700 mb-4">Statistiques des séances</h2>
        <canvas id="statsChart" class="w-full h-64"></canvas>
    </div>

    <!-- Prochaine séance -->
    <div class="bg-white shadow rounded-xl p-6">
        <h2 class="text-xl font-semibold text-gray-700 mb-4">Prochaine séance</h2>
        <?php if ($nextSession): ?>
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-lg font-semibold text-purple-700">
                        <?= htmlspecialchars($nextSession['nom'] . ' ' . $nextSession['prenom']) ?>
                    </p>
                    <p class="text-gray-600"><?= $nextSession['date'] ?></p>
                    <p class="text-gray-600"><?= $nextSession['heure_debut'] ?> - <?= $nextSession['heure_fin'] ?></p>
                </div>
                <span class="bg-green-100 text-green-700 px-4 py-2 rounded-full text-sm font-medium">
                    Séance confirmée
                </span>
            </div>
        <?php else: ?>
            <p class="text-gray-500">Aucune séance confirmée à venir</p>
        <?php endif; ?>
    </div>
</main>

<script>
const ctx = document.getElementById('statsChart').getContext('2d');
const statsChart = new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['Demandes en attente', "Séances aujourd'hui", 'Séances demain'],
        datasets: [{
            label: 'Nombre de séances',
            data: [<?= $pending ?>, <?= $today ?>, <?= $tomorrow ?>],
            backgroundColor: ['#9f7aea','#F2AE66','#E8E7AB']
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display: false },
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: { precision:0 }
            }
        }
    }
});
</script>

</body>
</html>
