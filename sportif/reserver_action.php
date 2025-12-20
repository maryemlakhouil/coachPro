<?php
require_once "../includes/config.php";
require_once "../auth/auth_check.php";

if ($_SESSION['role'] !== 'sportif') {
    header("Location: ../index.php");
    exit;
}

$sportif_id = $_SESSION['user_id'];
$coach_id = (int) $_POST['coach_id'];
$availability_id = (int) $_POST['availability_id'];

/* ==========================
   Vérifier si déjà réservé
========================== */
$check = mysqli_prepare(
    $conn,
    "SELECT id FROM reservations
     WHERE sportif_id = ? AND coach_id = ? AND availability_id = ?"
);
mysqli_stmt_bind_param($check, "iii",
    $sportif_id,
    $coach_id,
    $availability_id
);
mysqli_stmt_execute($check);
$result = mysqli_stmt_get_result($check);

if (mysqli_num_rows($result) > 0) {
    // Déjà réservé
    header("Location: reserver.php?error=deja_reserve");
    exit;
}

/* ==========================
   Insérer la réservation
========================== */
$sql = "INSERT INTO reservations (sportif_id, coach_id, availability_id)
        VALUES (?, ?, ?)";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "iii",
    $sportif_id,
    $coach_id,
    $availability_id
);

if (mysqli_stmt_execute($stmt)) {

    // Mettre le créneau en réservé
    $update = mysqli_prepare(
        $conn,
        "UPDATE disponibilites SET status = 'reserve' WHERE id = ?"
    );
    mysqli_stmt_bind_param($update, "i", $availability_id);
    mysqli_stmt_execute($update);
}

header("Location: reserver.php?success=1");
exit;
?>