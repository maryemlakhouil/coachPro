<?php
require_once "../includes/config.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'coach') {
    header("Location: ../auth/login.php");
    exit;
}

// Récupérer les sports

$sports = mysqli_query($conn, "SELECT * FROM sports");

?>

<!DOCTYPE html>
<html>
    <head>
        <title>Compléter profil coach</title>
        <script src="https://cdn.tailwindcss.com"></script>
    </head>
    
    <body class="bg-gray-100 flex justify-center items-center min-h-screen">

        <form action="save_profile.php" method="POST" enctype="multipart/form-data"
            class="bg-white p-8 rounded-xl shadow w-full max-w-lg space-y-4">

            <h2 class="text-2xl font-bold text-purple-600">Profil Coach</h2>

            <input type="file" name="photo" required class="w-full">
            <input type="file" name="certificat" required class="w-full">

            <textarea name="biographie" placeholder="Votre biographie"
                    class="w-full border p-3 rounded"></textarea>

            <div>
                <p class="font-semibold mb-2">Disciplines</p>
                <?php while ($s = mysqli_fetch_assoc($sports)) : ?>
                    <label class="block">
                        <input type="checkbox" name="sports[]" value="<?= $s['id'] ?>">
                        <?= $s['nom'] ?>
                    </label>
                <?php endwhile; ?>
            </div>

            <button class="w-full bg-purple-600 text-white py-3 rounded">
                Enregistrer
            </button>
        </form>

</body>
</html>
