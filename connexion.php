<?php
$host = 'localhost';
$dbname = "ecole";
$user = 'root';
$pass = '2001';
$conn = mysqli_connect($host, $user, $pass, $dbname);

// Vérification de la connexion
if (!$conn) {
    die("Échec de connexion : " . mysqli_connect_error());
}
mysqli_set_charset($conn, "utf8mb4");
?>