<?php
$host = "localhost";
$user = "root";
$password = "";
$dbname = "bankai_db"; 

// 1. Création de la connexion
$conn = mysqli_connect($host, $user, $password, $dbname);

// 2. Vérification de la connexion
if (!$conn) {
    die("Échec de la connexion : " . mysqli_connect_error());
}
?>