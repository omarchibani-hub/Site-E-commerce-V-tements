<?php
session_start();
include("db.php");

$email = $_POST['email'];
$password = $_POST['password'];

$sql = "SELECT id, prenom FROM users WHERE email='$email' AND password='$password'";
$result = mysqli_query($conn, $sql);

if ($row = mysqli_fetch_assoc($result)) {
    $_SESSION['user_id'] = $row['id'];
    $_SESSION['user_name'] = $row['prenom'];
    header("Location: dashboard.php");
    exit();
} else {
    echo "Identifiants incorrects. <a href='login.html'>Retour</a>";
}
mysqli_close($conn);
?>