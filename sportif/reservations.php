<?php
require_once "../includes/config.php";
require_once "../auth/auth_check.php";

// Sécurité : sportif seulement
if ($_SESSION['role'] !== 'sportif') {
    header("Location: ../index.php");
    exit;
}

$sportif_id = $_SESSION['user_id'];

/* ==========================
   LISTE DES COACHS
========================== */
$sql = "SELECT u.id, u.nom, u.prenom, cp.photo, cp.biographie
        FROM users u
        JOIN coach_profile cp ON cp.user_id = u.id
        WHERE u.role = 'coach'";

$coachs = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Réserver une séance</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen">

<div class="max-w-6xl mx-auto py-10 px-6">

    <h1 class="text-3xl font-bold text-purple-700 mb-8">
        Réserver une séance
    </h1>

    <!-- LISTE DES COACHS -->
    <div class="grid md:grid-cols-3 gap-8">

        <?php while ($coach = mysqli_fetch_assoc($coachs)): ?>
            <div class="bg-white rounded-xl shadow p-6">
                <img
                    src="<?= htmlspecialchars($coach['photo'] ?: 'https://via.placeholder.com/150') ?>"
                    class="w-32 h-32 object-cover rounded-full mx-auto mb-4"
                >

                <h3 class="text-xl font-bold text-center">
                    <?= htmlspecialchars($coach['prenom'] . ' ' . $coach['nom']) ?>
                </h3>

                <p class="text-gray-600 text-sm text-center mt-2">
                    <?= htmlspecialchars($coach['biographie']) ?>
                </p>

                <a href="?coach_id=<?= $coach['id'] ?>"
                   class="block text-center mt-4 bg-purple-600 text-white py-2 rounded-lg">
                    Voir disponibilités
                </a>
            </div>
        <?php endwhile; ?>

    </div>

    <!-- ==========================
       DISPONIBILITÉS
    ========================== -->
    <?php if (isset($_GET['coach_id'])): ?>

        <?php
        $coach_id = (int) $_GET['coach_id'];

        $sql = "SELECT * FROM disponibilites
                WHERE coach_id = ?
                AND status = 'libre'
                AND date >= CURDATE()
                ORDER BY date, heure_debut";

        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "i", $coach_id);
        mysqli_stmt_execute($stmt);
        $dispos = mysqli_stmt_get_result($stmt);
        ?>

        <h2 class="text-2xl font-bold mt-12 mb-6">
            Créneaux disponibles
        </h2>

        <div class="bg-white rounded-xl shadow overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="p-4">Date</th>
                        <th class="p-4">Début</th>
                        <th class="p-4">Fin</th>
                        <th class="p-4">Action</th>
                    </tr>
                </thead>
                <tbody>

                <?php if (mysqli_num_rows($dispos) === 0): ?>
                    <tr>
                        <td colspan="4" class="p-6 text-center text-gray-500">
                            Aucun créneau disponible
                        </td>
                    </tr>
                <?php endif; ?>

                <?php while ($d = mysqli_fetch_assoc($dispos)): ?>
                    <tr class="border-t">
                        <td class="p-4"><?= $d['date'] ?></td>
                        <td class="p-4"><?= $d['heure_debut'] ?></td>
                        <td class="p-4"><?= $d['heure_fin'] ?></td>
                        <td class="p-4">

                            <form method="POST" action="reserver_action.php">
                                <input type="hidden" name="availability_id" value="<?= $d['id'] ?>">
                                <input type="hidden" name="coach_id" value="<?= $coach_id ?>">
                                <button class="bg-green-600 text-white px-4 py-2 rounded">
                                    Réserver
                                </button>
                            </form>

                        </td>
                    </tr>
                <?php endwhile; ?>

                </tbody>
            </table>
        </div>

    <?php endif; ?>

</div>

</body>
</html>
