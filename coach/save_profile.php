<?php
require_once "../includes/config.php";

$user_id = $_SESSION['user_id'];

//telecharger photo pathinfo : separer nom de fichier et leur extention 
// coach 5 => photo5.ext

$photo_ext = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
$photo = "coach_" . $user_id . "." . $photo_ext;

move_uploaded_file(
    $_FILES['photo']['tmp_name'],
    "../uploads/photos/" . $photo
);

//telecharger certification

$cert_ext = pathinfo($_FILES['certificat']['name'], PATHINFO_EXTENSION);
$certification = "certification_" . $user_id . "." . $cert_ext;

move_uploaded_file(
    $_FILES['certificat']['tmp_name'],
    "../uploads/certificats/" . $certification
);

// inserer coach 
$sql = "INSERT INTO coach_profiles (user_id, photo, certification, biographie)
        VALUES (?, ?, ?, ?)";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param(
    $stmt,
    "isss",
    $user_id,
    $photo,
    $certification,
    $_POST['biographie']
);

mysqli_stmt_execute($stmt);

/* sports de coach */

foreach ($_POST['sports'] as $sport_id) {
    $sql = "INSERT INTO coach_sports (coach_id, sport_id)
            VALUES (?, ?)";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ii", $user_id, $sport_id);
    mysqli_stmt_execute($stmt);
}

header("Location: ../coach/dashbord.php");
exit;
?>