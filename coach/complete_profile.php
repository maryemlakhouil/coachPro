<?php
require_once "../includes/config.php";
require_once "../auth/auth_check.php";

// Sécurité : uniquement coach
if ($_SESSION['role'] !== 'coach') {
    header("Location: ../index.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$error = "";

// Vérifier si le profil existe déjà

$check = mysqli_prepare($conn, "SELECT id FROM coach_profile WHERE user_id = ?");
mysqli_stmt_bind_param($check, "i", $user_id);
mysqli_stmt_execute($check);
$res = mysqli_stmt_get_result($check);

if (mysqli_num_rows($res) > 0) {
    header("Location: ../coach/dashbord.php");
    exit;
}

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $bio = trim($_POST['biographie']);
    $experience = (int) $_POST['experience'];
    $sports = $_POST['sports'] ?? [];

    if (empty($bio) || empty($experience) || empty($sports)) {
        $error = "Tous les champs sont obligatoires";
    } else {

        // Photo (URL simple)
        $photo = trim($_POST['photo']);

        // Certificat (URL simple)
        $certificat = trim($_POST['certificat']);

        // Insert profil coach
        $sql = "INSERT INTO coach_profile (user_id, biographie, experience, certification, photo)
                VALUES (?, ?, ?, ?, ?)";

        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "isiss",
            $user_id,
            $bio,
            $experience,
            $certificat,
            $photo
        );

        if (mysqli_stmt_execute($stmt)) {

            // Insert sports
            foreach ($sports as $sport_id) {
                $insertSport = mysqli_prepare(
                    $conn,
                    "INSERT INTO coach_sports (coach_id, sport_id) VALUES (?, ?)"
                );
                mysqli_stmt_bind_param($insertSport, "ii", $user_id, $sport_id);
                mysqli_stmt_execute($insertSport);
            }

            header("Location: dashbord.php");
            exit;

        } else {
            $error = "Erreur lors de la création du profil";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Compléter Profil Coach</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen flex items-center justify-center">

<div class="bg-white p-8 rounded-xl shadow-lg w-full max-w-lg">

    <h2 class="text-2xl font-bold text-center text-purple-600 mb-6">
        Compléter votre profil
    </h2>

    <?php if ($error): ?>
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <form method="POST" class="space-y-4">

        <textarea name="biographie" placeholder="Biographie"
        class="w-full border p-3 rounded-lg" rows="4"></textarea>

        <input type="number" name="experience" min="0"
        placeholder="Années d'expérience"
        class="w-full border p-3 rounded-lg">

        <input type="text" name="photo"
        placeholder="URL de la photo"
        class="w-full border p-3 rounded-lg">

        <input type="text" name="certificat"
        placeholder="URL du certificat"
        class="w-full border p-3 rounded-lg">

        <div>
            <p class="font-medium mb-2">Disciplines sportives</p>
            <div class="grid grid-cols-2 gap-2">
                <?php
                $sports = mysqli_query($conn, "SELECT * FROM sports");
                while ($sport = mysqli_fetch_assoc($sports)):
                ?>
                <label class="flex items-center gap-2">
                    <input type="checkbox" name="sports[]" value="<?= $sport['id'] ?>">
                    <?= htmlspecialchars($sport['sport_nom']) ?>
                </label>
                <?php endwhile; ?>
            </div>
        </div>

        <button class="w-full bg-purple-600 hover:bg-purple-700 text-white py-3 rounded-lg font-semibold">
            Enregistrer le profil
        </button>

    </form>

</div>

</body>
</html>
