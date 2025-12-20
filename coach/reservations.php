<?php
require_once "../includes/config.php";
require_once "../auth/auth_check.php";

// Sécurité : uniquement coach
if ($_SESSION['role'] !== 'coach') {
    header("Location: ../index.php");
    exit;
}

$coach_id = $_SESSION['user_id'];

// =====================
// ACTION : accepter / refuser
// =====================
if (isset($_POST['action'], $_POST['reservation_id'])) {

    $reservation_id = (int) $_POST['reservation_id'];

    // Récupérer availability_id
    $get = mysqli_prepare(
        $conn,
        "SELECT availability_id FROM reservations WHERE id = ? AND coach_id = ?"
    );
    mysqli_stmt_bind_param($get, "ii", $reservation_id, $coach_id);
    mysqli_stmt_execute($get);
    $res = mysqli_stmt_get_result($get);
    $row = mysqli_fetch_assoc($res);

    if ($row) {
        $availability_id = $row['availability_id'];

        if ($_POST['action'] === 'accepter') {

            // Accepter la réservation
            $updateRes = mysqli_prepare(
                $conn,
                "UPDATE reservations SET status = 'acceptee' WHERE id = ?"
            );
            mysqli_stmt_bind_param($updateRes, "i", $reservation_id);
            mysqli_stmt_execute($updateRes);

            // Bloquer le créneau
            $updateDispo = mysqli_prepare(
                $conn,
                "UPDATE disponibilites SET status = 'reserve' WHERE id = ?"
            );
            mysqli_stmt_bind_param($updateDispo, "i", $availability_id);
            mysqli_stmt_execute($updateDispo);

        } elseif ($_POST['action'] === 'refuser') {

            $updateRes = mysqli_prepare(
                $conn,
                "UPDATE reservations SET status = 'refusee' WHERE id = ?"
            );
            mysqli_stmt_bind_param($updateRes, "i", $reservation_id);
            mysqli_stmt_execute($updateRes);
        }
    }

    header("Location: reservations.php");
    exit;
}

// =====================
// DEMANDES EN ATTENTE
// =====================
$sql_pending = "
    SELECT r.id, u.nom, u.prenom, d.date, d.heure_debut, d.heure_fin
    FROM reservations r
    JOIN users u ON r.sportif_id = u.id
    JOIN disponibilites d ON r.availability_id = d.id
    WHERE r.coach_id = ? AND r.status = 'en_attente'
    ORDER BY d.date ASC
";

$stmt = mysqli_prepare($conn, $sql_pending);
mysqli_stmt_bind_param($stmt, "i", $coach_id);
mysqli_stmt_execute($stmt);
$pending = mysqli_stmt_get_result($stmt);

// =====================
// SEANCES ACCEPTEES
// =====================
$sql_accepted = "
    SELECT u.nom, u.prenom, d.date, d.heure_debut, d.heure_fin
    FROM reservations r
    JOIN users u ON r.sportif_id = u.id
    JOIN disponibilites d ON r.availability_id = d.id
    WHERE r.coach_id = ? AND r.status = 'acceptee'
    ORDER BY d.date ASC
";

$stmt = mysqli_prepare($conn, $sql_accepted);
mysqli_stmt_bind_param($stmt, "i", $coach_id);
mysqli_stmt_execute($stmt);
$accepted = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Réservations Coach</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen p-8">

<div class="max-w-6xl mx-auto">

    <h1 class="text-3xl font-bold text-purple-700 mb-8">
        Gestion des réservations
    </h1>

    <!-- ================= DEMANDES EN ATTENTE ================= -->
    <section class="bg-white rounded-xl shadow p-6 mb-10">
        <h2 class="text-xl font-semibold mb-4 text-gray-700">
            Demandes en attente
        </h2>

        <?php if (mysqli_num_rows($pending) === 0): ?>
            <p class="text-gray-500">Aucune demande en attente</p>
        <?php else: ?>
        <table class="w-full text-left">
            <thead>
                <tr class="border-b">
                    <th>Sportif</th>
                    <th>Date</th>
                    <th>Heure</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
            <?php while ($row = mysqli_fetch_assoc($pending)): ?>
                <tr class="border-b">
                    <td><?= htmlspecialchars($row['nom'].' '.$row['prenom']) ?></td>
                    <td><?= $row['date'] ?></td>
                    <td><?= $row['heure_debut'].' - '.$row['heure_fin'] ?></td>
                    <td class="flex gap-2 py-2">
                        <form method="POST">
                            <input type="hidden" name="reservation_id" value="<?= $row['id'] ?>">
                            <button name="action" value="accepter"
                                class="bg-green-600 hover:bg-green-700 text-white px-3 py-1 rounded">
                                Accepter
                            </button>
                        </form>

                        <form method="POST">
                            <input type="hidden" name="reservation_id" value="<?= $row['id'] ?>">
                            <button name="action" value="refuser"
                                class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded">
                                Refuser
                            </button>
                        </form>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </section>

    <!-- ================= SEANCES ACCEPTEES ================= -->
    <section class="bg-white rounded-xl shadow p-6">
        <h2 class="text-xl font-semibold mb-4 text-gray-700">
            Séances acceptées
        </h2>

        <?php if (mysqli_num_rows($accepted) === 0): ?>
            <p class="text-gray-500">Aucune séance planifiée</p>
        <?php else: ?>
        <table class="w-full text-left">
            <thead>
                <tr class="border-b">
                    <th>Sportif</th>
                    <th>Date</th>
                    <th>Heure</th>
                </tr>
            </thead>
            <tbody>
            <?php while ($row = mysqli_fetch_assoc($accepted)): ?>
                <tr class="border-b">
                    <td><?= htmlspecialchars($row['nom'].' '.$row['prenom']) ?></td>
                    <td><?= $row['date'] ?></td>
                    <td><?= $row['heure_debut'].' - '.$row['heure_fin'] ?></td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </section>
    <a href="dashbord.php"
            class="block text-center text-gray-500 hover:text-purple-600 mt-2">
                Retour au dashboard
            </a>

</div>

</body>
</html>
