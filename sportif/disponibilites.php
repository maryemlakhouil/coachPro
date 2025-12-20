<?php
require_once "../includes/config.php";
require_once "../auth/auth_check.php";

// Sécurité
if ($_SESSION['role'] !== 'sportif') {
    header("Location: ../index.php");
    exit;
}

$sportif_id = $_SESSION['user_id'];
$error = "";
$success = "";

/* =======================
   TRAITEMENT RESERVATION
   ======================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $coach_id = (int) $_POST['coach_id'];
    $availability_id = (int) $_POST['availability_id'];

    mysqli_begin_transaction($conn);

    try {

        // Vérifier que le créneau est libre
        $checkDispo = "
            SELECT id FROM disponibilites
            WHERE id = ? AND coach_id = ? AND status = 'libre'
        ";
        $stmt = mysqli_prepare($conn, $checkDispo);
        mysqli_stmt_bind_param($stmt, "ii", $availability_id, $coach_id);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);

        if (mysqli_num_rows($res) === 0) {
            throw new Exception("Ce créneau n'est plus disponible");
        }

        // Vérifier si déjà réservé par ce sportif
        $checkRes = "
            SELECT id FROM reservations
            WHERE sportif_id = ? AND availability_id = ?
            AND status IN ('en_attente','acceptee')
        ";
        $stmt = mysqli_prepare($conn, $checkRes);
        mysqli_stmt_bind_param($stmt, "ii", $sportif_id, $availability_id);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);

        if (mysqli_num_rows($res) > 0) {
            throw new Exception("Vous avez déjà réservé ce créneau");
        }

        // Insérer réservation
        $insert = "
            INSERT INTO reservations (sportif_id, coach_id, availability_id)
            VALUES (?, ?, ?)
        ";
        $stmt = mysqli_prepare($conn, $insert);
        mysqli_stmt_bind_param($stmt, "iii",
            $sportif_id,
            $coach_id,
            $availability_id
        );
        mysqli_stmt_execute($stmt);

        // Mettre le créneau en réservé
        $update = "
            UPDATE disponibilites
            SET status = 'reserve'
            WHERE id = ?
        ";
        $stmt = mysqli_prepare($conn, $update);
        mysqli_stmt_bind_param($stmt, "i", $availability_id);
        mysqli_stmt_execute($stmt);

        mysqli_commit($conn);

        header("Location: disponibilites.php?coach_id=".$coach_id."&success=1");
        exit;

    } catch (Exception $e) {
        mysqli_rollback($conn);
        $error = $e->getMessage();
    }
}

/* =======================
   AFFICHAGE DISPONIBILITES
   ======================= */
if (!isset($_GET['coach_id'])) {
    header("Location: dashboard.php");
    exit;
}

$coach_id = (int) $_GET['coach_id'];

if (isset($_GET['success'])) {
    $success = "Séance réservée avec succès ✅";
}

// Infos coach
$sqlCoach = "
    SELECT u.nom, u.prenom, c.photo
    FROM users u
    JOIN coach_profile c ON u.id = c.user_id
    WHERE u.id = ?
";
$stmt = mysqli_prepare($conn, $sqlCoach);
mysqli_stmt_bind_param($stmt, "i", $coach_id);
mysqli_stmt_execute($stmt);
$coach = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$coach) {
    header("Location: dashboard.php");
    exit;
}

// Disponibilités libres
$sql = "
    SELECT id, date, heure_debut, heure_fin
    FROM disponibilites
    WHERE coach_id = ?
    AND status = 'libre'
    AND date >= CURDATE()
    ORDER BY date, heure_debut
";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $coach_id);
mysqli_stmt_execute($stmt);
$dispos = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Disponibilités</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen">

<div class="max-w-5xl mx-auto py-10 px-6">
    <div class="flex spase-between gap-5 mb-6">
        <a href="dashbord.php"
           class="text-3xl mb-4 text-purple-600">
           ←  
        </a>
        <h1 class="text-2xl font-bold text-purple-700">
            Disponibilités des coachs
        </h1>

    </div>

    <div class="flex items-center gap-4 mb-6">
        <img src="<?= htmlspecialchars($coach['photo']) ?>"
             class="w-20 h-20 rounded-full object-cover border">
        <h1 class="text-2xl font-bold text-purple-700">
            coach  <?= htmlspecialchars($coach['prenom'].' '.$coach['nom']) ?>
        </h1>
    </div>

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

    <?php if (mysqli_num_rows($dispos) === 0): ?>
        <p class="text-gray-600">Aucune disponibilité pour le moment.</p>
    <?php else: ?>

    <div class="bg-white rounded-xl shadow overflow-hidden">
        <table class="w-full">
            <thead class="bg-purple-600 text-white">
                <tr>
                    <th class="p-3 text-left">Date</th>
                    <th class="p-3 text-center">Heure</th>
                    <th class="p-3 text-center">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($dispos)): ?>
                <tr class="border-b">
                    <td class="p-3"><?= $row['date'] ?></td>
                    <td class="p-3 text-center">
                        <?= $row['heure_debut'] ?> - <?= $row['heure_fin'] ?>
                    </td>
                    <td class="p-3 text-center">
                        <form method="POST">
                            <input type="hidden" name="coach_id" value="<?= $coach_id ?>">
                            <input type="hidden" name="availability_id" value="<?= $row['id'] ?>">
                            <button
                                class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg">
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
