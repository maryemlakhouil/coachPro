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

    $bio = trim($_POST['biographie']?? '');
    $experience = (int) $_POST['experience'];
    $sports = $_POST['sports'] ?? [];

    if ($bio ===''|| $experience<=0 || count($sports)===0) {
        $error = "Tous les champs sont obligatoires";
    } else {

        // Photo (URL)
        $photo = trim($_POST['photo']);
        
        // Certificat upload
        $certificat_name = $_FILES['certificat']['name'];
        $tmp_name = $_FILES['certificat']['tmp_name'];

        if (empty($certificat_name)) {
            $error = "Le certificat est obligatoire";
        } else {

        // Déplacer le fichier
        move_uploaded_file(
            $tmp_name,
            "../uploads/certificats/" . $certificat_name
        );
        
            // Insert profil coach
        $sql = "INSERT INTO coach_profile 
            (user_id, biographie, experience, certification, photo)
            VALUES (?, ?, ?, ?, ?)";

        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "isiss",
            $user_id,
            $bio,
            $experience,
            $certificat_name,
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
}

?>

<!-- La partie front End -->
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
    
    <form method="POST" enctype="multipart/form-data" class="space-y-4">

    <textarea name="biographie" placeholder="Biographie"
    class="w-full border p-3 rounded-lg"></textarea>

    <input type="number" name="experience"
    placeholder="Années d'expérience"
    class="w-full border p-3 rounded-lg">

    <!-- Photo URL -->
    <input
        type="text"
        name="photo"
        id="photo"
        placeholder="URL de la photo"
        class="w-full border p-3 rounded-lg"
        oninput="previewPhoto()"
    >

    <!-- Aperçu de la photo -->
    <img
        id="photoPreview"
        src="https://via.placeholder.com/150"
        alt="Aperçu photo"
        class="w-32 h-32 object-cover rounded-full mx-auto mt-4 border"
    >

    <!-- Certificat upload -->
    <input type="file" name="certificat"
    accept=".pdf,.jpg,.png"
    class="w-full border p-3 rounded-lg">

    <div>
    <p class="font-semibold mb-2">Disciplines sportives</p>

    <label class="flex items-center gap-2">
        <input type="checkbox" name="sports[]" value="1">
        Football
    </label>

    <label class="flex items-center gap-2">
        <input type="checkbox" name="sports[]" value="2">
        Tennis
    </label>

    <label class="flex items-center gap-2">
        <input type="checkbox" name="sports[]" value="3">
        Natation
    </label>
</div>


    <button class="w-full bg-purple-600 text-white py-3 rounded-lg">
        Enregistrer
    </button>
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
