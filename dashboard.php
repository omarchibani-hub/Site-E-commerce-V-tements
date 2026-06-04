<?php
session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: login.html");
    exit();
}
include "db.php";
$user_id = $_SESSION["user_id"];

$sql = "SELECT prenom, nom, email, age, gender FROM users WHERE id = '$user_id'";
$res = mysqli_query($conn, $sql);
$user = mysqli_fetch_assoc($res);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Mon Profil - Bankai</title>
    <link rel="stylesheet" href="shopstyle.css">
</head>
<body style="background:#111; color:white; text-align:center; padding:50px;">
    <h1>Bienvenue, <?php echo $user['prenom']; ?> !</h1>
    <div style="background:#222; display:inline-block; padding:20px; border-radius:10px;">
        <p>Email: <?php echo $user['email']; ?></p>
        <p>Âge: <?php echo $user['age']; ?> ans</p>
        <p>Genre: <?php echo $user['gender']; ?></p>
    </div>
    <br><br>
    <a href="shop.html" class="btn">Aller à la boutique</a> | 
    <a href="logout.php" style="color:red;">Déconnexion</a>
</body>
</html>