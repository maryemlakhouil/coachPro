<?php
require_once "../includes/config.php";
require_once "../auth/auth_check.php";

// Sécurité : uniquement coach
if ($_SESSION['role'] !== 'coach') {
    header("Location: ../index.php");
    exit;
}

$coach_id = $_SESSION['user_id'];
$error = "";
$success = "";

/*Ajouter une desponibilites de coach*/

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $date = $_POST['date'] ?? '';
    $heure_debut = $_POST['heure_debut'] ?? '';
    $heure_fin = $_POST['heure_fin'] ?? '';

    if (empty($date) || empty($heure_debut) || empty($heure_fin)) {
        $error = "Tous les champs sont obligatoires";
    } elseif ($heure_debut >= $heure_fin) {
        $error = "L'heure de fin doit être supérieure à l'heure de début";
    } else {

        $sql = "INSERT INTO disponibilites (coach_id, date, heure_debut, heure_fin)
                VALUES (?, ?, ?, ?)";

        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "isss",$coach_id,$date,$heure_debut,$heure_fin);

        if (mysqli_stmt_execute($stmt)) {
            $success = "Créneau ajouté avec succès";
        } else {
            $error = "Ce créneau existe déjà";
        }
    }
}

/* liste de disponibilites */

$sql = "SELECT * FROM disponibilites
        WHERE coach_id = ?
        ORDER BY date, heure_debut";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $coach_id);
mysqli_stmt_execute($stmt);
$dispos = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Mes disponibilités</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen">

<div class="max-w-5xl mx-auto py-10 px-6">

    <h1 class="text-3xl font-bold text-purple-700 mb-8">
        Mes disponibilités
    </h1>

    <!-- Messages -->
    <?php if ($error): ?>
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
            <?= htmlspecialchars($success) ?>
        </div>
    <?php endif; ?>

    <!-- FORMULAIRE -->
    <form method="POST" class="bg-white p-6 rounded-xl shadow mb-10 grid md:grid-cols-4 gap-4">

        <input type="date" name="date" class="border p-3 rounded-lg" required>

        <input type="time" name="heure_debut" class="border p-3 rounded-lg" required>

        <input type="time" name="heure_fin" class="border p-3 rounded-lg" required>

        <button class="bg-purple-600 text-white rounded-lg font-semibold hover:bg-purple-700">
            Ajouter
        </button>

    </form>

    <!-- TABLE -->
    <div class="bg-white rounded-xl shadow overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="p-4 text-left">Date</th>
                    <th class="p-4 text-left">Début</th>
                    <th class="p-4 text-left">Fin</th>
                    <th class="p-4 text-left">Statut</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($dispos) === 0): ?>
                    <tr>
                        <td colspan="4" class="p-6 text-center text-gray-500">
                            Aucun créneau ajouté
                        </td>
                    </tr>
                <?php endif; ?>

                <?php while ($row = mysqli_fetch_assoc($dispos)): ?>
                    <tr class="border-t">
                        <td class="p-4"><?= htmlspecialchars($row['date']) ?></td>
                        <td class="p-4"><?= htmlspecialchars($row['heure_debut']) ?></td>
                        <td class="p-4"><?= htmlspecialchars($row['heure_fin']) ?></td>
                        <td class="p-4">
                            <span class="px-3 py-1 rounded-full text-sm
                                <?= $row['status'] === 'libre'
                                    ? 'bg-green-100 text-green-700'
                                    : 'bg-red-100 text-red-700' ?>">
                                <?= $row['status'] ?>
                            </span>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
    <a href="dashbord.php"
            class="block text-center text-gray-500 hover:text-purple-600 mt-2">
                Retour au dashboard
            </a>

</div>

</body>
</html>
