<?php
require_once __DIR__ . "/connexion_bdd.php";

// Récupérer les utilisateurs
$req = mysqli_query($con, "SELECT id_u, mdp FROM utilisateur");

while ($utilisateur = mysqli_fetch_assoc($req)) {

    $mdp = $utilisateur['mdp'];

    // Vérifier si le mot de passe est déjà haché
    $infos = password_get_info($mdp);

    if ($infos['algoName'] === 'unknown') {

        // Hacher le mot de passe
        $nouveau_hash = password_hash($mdp, PASSWORD_DEFAULT);

        // Mettre à jour la base de données
        $stmt = mysqli_prepare(
            $con,
            "UPDATE utilisateur SET mdp = ? WHERE id_u = ?"
        );

        mysqli_stmt_bind_param(
            $stmt,
            "si",
            $nouveau_hash,
            $utilisateur['id_u']
        );

        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }
}

echo "Migration terminée !";
?>