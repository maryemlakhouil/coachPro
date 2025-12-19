<?php
require_once "../includes/config.php";
require_once "../auth/auth_check.php";

/* checker securite */

if ($_SESSION['role'] !== 'coach') {
    header("Location: ../index.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$error = "";
$success = "";

/* recuperer le profile de coach */

$sql = "SELECT * FROM coach_profile WHERE user_id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$profile = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$profile) {
    header("Location: complete_profile.php");
    exit;
}

/* pour les sports de coach */

$sportsCoach = [];
$res = mysqli_query($conn, "SELECT sport_id FROM coach_sports WHERE coach_id = $user_id");
while ($row = mysqli_fetch_assoc($res)) {
    $sportsCoach[] = $row['sport_id'];
}

/* traitement de la formulaire  */

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $biographie = trim($_POST['biographie']);
    $experience = (int) $_POST['experience'];
    $photo = trim($_POST['photo']);

    $sports = $_POST['sports'] ?? [];

    if ($biographie === "" || $experience <= 0 || empty($sports)) {
        $error = "Tous les champs sont obligatoires";
    } else {

        /* modifie la certificat (optionnel) */

        if (!empty($_FILES['certificat']['name'])) {
            $certificat = time() . "_" . $_FILES['certificat']['name'];
            move_uploaded_file(
                $_FILES['certificat']['tmp_name'],
                "../uploads/certificats/" . $certificat
            );

            mysqli_query(
                $conn,
                "UPDATE coach_profile 
                 SET certification='$certificat' 
                 WHERE user_id=$user_id"
            );
        }

        /* Update profil */
        $sql = "UPDATE coach_profile
                SET biographie=?, experience=?, photo=?
                WHERE user_id=?";

        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "sisi",
            $biographie,
            $experience,
            $photo,
            $user_id
        );
        mysqli_stmt_execute($stmt);

        /* Update sports */
        mysqli_query($conn, "DELETE FROM coach_sports WHERE coach_id=$user_id");
        foreach ($sports as $sport_id) {
            mysqli_query(
                $conn,
                "INSERT INTO coach_sports (coach_id, sport_id)
                 VALUES ($user_id, $sport_id)"
            );
        }

        $success = "Son Profil mis à jour avec succès";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
    <head>
    <meta charset="UTF-8">
    <title>Mon Profil Coach</title>
    <script src="https://cdn.tailwindcss.com"></script>
    </head>

    <body class="bg-gray-100 min-h-screen">

        <div class="max-w-3xl mx-auto py-10 px-6">

            <h1 class="text-3xl font-bold text-purple-600 mb-6 text-center">
                Modifier Mon Profil
            </h1>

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

            <form method="POST" enctype="multipart/form-data" class="bg-white p-6 rounded-xl shadow space-y-4">

                <label class="block font-semibold text-[#360185]">Biographie</label>
                <textarea name="biographie" class="w-full border p-3 rounded-lg" rows="4">
                    <?= htmlspecialchars($profile['biographie']) ?>
                </textarea>

                <label class="block font-semibold text-[#360185]">Années d'expérience</label>
                <input type="number" name="experience" value="<?= $profile['experience'] ?>" class="w-full border p-3 rounded-lg">

                <label class="block font-semibold text-[#360185]">Photo (URL)</label>
                <input type="text" id="photo" name="photo" oninput="previewPhoto()" value="<?= htmlspecialchars($profile['photo']) ?>" class="w-full border p-3 rounded-lg">
                <img id="photoPreview" src="https://via.placeholder.com/150" alt="Aperçu photo" class="w-32 h-32 object-cover rounded-full mx-auto mt-4 border">
                
                <label class="block font-semibold text-[#360185]">Certificat (PDF || Image)</label>
                <input type="file" name="certificat" accept=".pdf,.jpg,.png" class="w-full border p-3 rounded-lg">

                <label class="block font-semibold mt-4 text-[#360185]">Disciplines sportives</label>
                <div class="grid grid-cols-2 gap-2">
                    <?php
                    $sports = mysqli_query($conn, "SELECT * FROM sports");
                    while ($sport = mysqli_fetch_assoc($sports)):
                    ?>
                    <label class="flex items-center gap-2 text-[#360185]">
                        <input type="checkbox"
                            name="sports[]"
                            value="<?= $sport['id'] ?>"
                            <?= in_array($sport['id'], $sportsCoach) ? 'checked' : '' ?>>
                        <?= htmlspecialchars($sport['sport_nom']) ?>
                    </label>
                    <?php endwhile; ?>
                </div>

                <button class="w-full bg-purple-600 hover:bg-purple-700 text-white py-3 rounded-lg font-semibold mt-6">
                    Enregistrer les modifications
                </button>

                <a href="dashbord.php"
                class="block text-center text-gray-500 hover:text-purple-600 mt-2">
                    Retour au dashboard
                </a>

            </form>

        </div>
        <script>
            function previewPhoto() {
                const url = document.getElementById('photo').value;
                const img = document.getElementById('photoPreview');

                if (url.trim() !== "") {
                    img.src = url;
                } else {
                    img.src = "https://via.placeholder.com/150";
                }

                img.onerror = () => {
                    img.src = "https://via.placeholder.com/150";
                };
            }
</script>

</body>
</html>

