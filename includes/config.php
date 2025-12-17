<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Connexion MySQLi procédurale
$host = "localhost";
$user = "root";
$pass = "";
$db   = "coachPro";

$conn = mysqli_connect($host, $user, $pass, $db);

// Vérification connexion
if (!$conn) {
    die(" Erreur connexion DB : " . mysqli_connect_error());
}
?>