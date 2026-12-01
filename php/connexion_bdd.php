<?php
//Connexion à la base de données
$con = mysqli_connect("localhost","","",""); //("adresse de la base", "utilisateur mysql", "mot de passe", "nom de la base")
//gérer les accents et autres caractères spéciaux
if (!$con) {
    die("Connexion échouée : " . mysqli_connect_error());
}

// Gérer les accents et caractères spéciaux
mysqli_set_charset($con, "utf8mb4");
?>
