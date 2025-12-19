<?php
require_once "../includes/config.php";
require_once "../auth/auth_check.php";

// Sécurité : uniquement coach
if ($_SESSION['role'] !== 'coach') {
    header("Location: ../index.php");
    exit;
}

$coach_id = $_SESSION['user_id'];
$action_error = "";

//Gestion accept/refuse de reservation 
if (isset($_GET['action'], $_GET['id'])) {
    $res_id = (int) $_GET['id'];
    $action = $_GET['action'];
    if ($action === 'accepter') {
        $stmt = mysqli_prepare($conn, "UPDATE reservations SET status='acceptee' WHERE id=? AND coach_id=?");
    } elseif ($action === 'refuser') {
        $stmt = mysqli_prepare($conn, "UPDATE reservations SET status='refusee' WHERE id=? AND coach_id=?");
    }

    if (isset($stmt)) {
        mysqli_stmt_bind_param($stmt, "ii", $res_id, $coach_id);
        if (!mysqli_stmt_execute($stmt)) {
            $action_error = "Impossible de mettre à jour la réservation";
        }
    }

    header("Location: reservations.php");
    exit;
}

// Récupérer toutes les demandes on utilisant jointure 


$sql =" select r.id , r.status,r.cree_a,u.nom,u.prenom 
        from reservations r 
        join users u on r.sportif_id = u.id
         WHERE r.coach_id = ?
        order by r.cree_a ";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $coach_id);
mysqli_stmt_execute($stmt);
$reservations = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html lang="fr">
    <head>
    <meta charset="UTF-8">
    <title>Gestion des réservations | CoachPro</title>
    <script src="https://cdn.tailwindcss.com"></script>
    </head>

    <body class="bg-gray-100 min-h-screen">

    <div class="max-w-5xl mx-auto py-10 px-6">
    <h1 class="text-3xl font-bold mb-6 text-purple-600">Demandes de Séances</h1>

    <?php if ($action_error): ?>
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4"><?= htmlspecialchars($action_error) ?></div>
    <?php endif; ?>

    <table class="w-full bg-white shadow rounded-lg overflow-hidden">
        <thead class="bg-purple-600 text-white">
            <tr>
                <th class="p-3 text-left">Nom</th>
                <th class="p-3 text-left">Prénom</th>
                <th class="p-3 text-left">Date</th>
                <th class="p-3 text-left">Heure</th>
                <th class="p-3 text-left">Status</th>
                <th class="p-3 text-left">Action</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = mysqli_fetch_assoc($reservations)): ?>
            <tr class="border-b">
            <td class="p-3"><?= htmlspecialchars($row['nom']) ?></td>
            <td class="p-3"><?= htmlspecialchars($row['prenom']) ?></td>
            <td class="p-3"><?= htmlspecialchars($row['date']) ?></td>
            <td class="p-3"><?= htmlspecialchars($row['heure']) ?></td>
            <td class="p-3">
                <?php if ($row['status'] ===  'en_attente'): ?>
                <span class="text-yellow-600 font-semibold">En attente</span>
                <?php elseif ($row['status'] === 'acceptee'): ?>
                <span class="text-green-600 font-semibold">Acceptée</span>
                <?php else: ?>
                <span class="text-red-600 font-semibold">Refusée</span>
                <?php endif; ?>
            </td>
    <td class="p-3 space-x-2">
    <?php if ($row['status'] === 'en_attente'): ?>
    <a href="?action=accepter&id=<?= $row['id'] ?>" class="bg-green-600 text-white px-3 py-1 rounded">Accepter</a>
    <a href="?action=refuser&id=<?= $row['id'] ?>" class="bg-red-600 text-white px-3 py-1 rounded">Refuser</a>
    <?php endif; ?>
    </td>
    </tr>
    <?php endwhile; ?>
    </tbody>
    </table>

</div>
</body>
</html>
