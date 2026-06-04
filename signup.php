<?php
include "db.php";

$prenom = $_GET["prenom"] ?? "";
$nom = $_GET["nom"] ?? "";
$email = $_GET["email"] ?? "";
$password = $_GET["password"] ?? "";
$age = $_GET["age"] ?? "";
$gender = $_GET["gender"] ?? "";

$erreurs = array();

if ($prenom == "" || $email == "" || $password == "") {
    $erreurs[] = "Veuillez remplir tous les champs.";
}

if (count($erreurs) > 0) {
    foreach ($erreurs as $msg) {
        echo "<p style='color:red;'>$msg</p>";
    }
} else {
    $requete = "INSERT INTO users (prenom, nom, email, password, age, gender) 
                VALUES ('$prenom', '$nom', '$email', '$password', '$age', '$gender')";
    
    $ok = mysqli_query($conn, $requete);

    if ($ok) {
        echo "<p style='color:green;'>Succès ! Votre compte est créé.</p>";
    } else {
        echo "<p style='color:red;'>Erreur : inscription impossible.</p>";
    }
}

mysqli_close($conn);
?>