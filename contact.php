<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Envoi Message</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; text-align: center; margin-top: 50px; }
        .conteneur { width: 500px; margin: 0 auto; background: white; padding: 20px; border: 1px solid #ccc; border-radius: 8px; }
        .erreur { color: red; font-weight: bold; margin-bottom: 10px; text-align: left; }
        .succes { color: green; font-weight: bold; font-size: 20px; margin-bottom: 15px; }
        a { text-decoration: none; color: blue; font-weight: bold; }
    </style>
</head>
<body>

<div class="conteneur">

<?php
// 1. Connexion à la base de données (Comme dans TP7)
include "db.php";

// 2. Création du tableau d'erreurs (Comme dans formulaire-valid.php)
$erreurs = array();

// 3. Récupération des données du formulaire
$name = $_POST["name"];
$email = $_POST["email"];
$message = $_POST["message"];

// 4. Vérification si les champs sont vides
if (empty($name)) {
    $erreurs[] = "Le nom est obligatoire.";
}
if (empty($email)) {
    $erreurs[] = "L'email est obligatoire.";
}
if (empty($message)) {
    $erreurs[] = "Le message ne peut pas être vide.";
}

// 5. Affichage des erreurs s'il y en a
if (count($erreurs) > 0) {
    echo "<h2>Erreur d'envoi</h2>";
    foreach ($erreurs as $erreur) {
        echo "<div class='erreur'>- " . $erreur . "</div>";
    }
    echo "<br><a href='contact.html'>Retour au formulaire</a>";
} 
else {
    // 6. S'il n'y a pas d'erreur, on insère le message dans la base
    // Requête SQL simple (Standard TP7)
    $sql = "INSERT INTO messages (name, email, message) VALUES ('$name', '$email', '$message')";
    
    $resultat = mysqli_query($conn, $sql);

    // 7. Vérification du succès
    if ($resultat == true) {
        echo "<div class='succes'>Merci $name ! Votre message a été envoyé.</div>";
        echo "<a href='shop.html'>Retour à la boutique</a>";
    } else {
        echo "<div class='erreur'>Erreur : Impossible d'envoyer le message.</div>";
        echo "<br><a href='contact.html'>Réessayer</a>";
    }
}

// 8. Fermeture de la connexion
mysqli_close($conn);
?>

</div>

</body>
</html>