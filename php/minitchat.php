<?php
session_start();

if (!isset($_SESSION["email_conn"]) && !isset($_SESSION["email_regist"])) {
    header('Location: /Mini_tchat/index.php');
    exit();
}

if (isset($_SESSION["email_conn"])) {
    $email = $_SESSION["email_conn"];
} elseif (isset($_SESSION["email_regist"])) {
    $email = $_SESSION["email_regist"];
} else {
    echo "error.";
}

require_once "connexion_bdd.php";

$stmt = mysqli_prepare(
    $con,
    "SELECT name FROM utilisateur WHERE email = ?"
);

if (!$stmt) {
    die("Erreur SQL : " . mysqli_error($con));
}

mysqli_stmt_bind_param($stmt, "s", $email);

if (!mysqli_stmt_execute($stmt)) {
    die("Erreur d'exécution : " . mysqli_stmt_error($stmt));
}

$result = mysqli_stmt_get_result($stmt);

if (!$result) {
    die("Erreur de résultat : " . mysqli_stmt_error($stmt));
}

$row = mysqli_fetch_assoc($result);

$name = $row["name"] ?? null;

$_SESSION['name'] = $name;

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        <?= $name ?> - TchatBox
    </title>

    <link rel="stylesheet" href="../css/tchat.css">
</head>

<body>
    <!-- navbar -->
    <nav class="custom-navbar">

        <div class="audio-controller">
            <img src="../img/audio_off.png" id="audioButton" alt="Audio Control" />

            <audio id="audioPlayer">
                Votre navigateur ne supporte pas la lecture audio.
            </audio>
        </div>

        <a class="navbar-brand" href="index.php">
            <img src="../img/logo1.png" alt="Logo">
        </a>

    </nav>

    <div class="TchatBox">
        <div class="TchatBox__header">
            <p><?= $name ?></p>
            <a href="deconnexion.php">Déconnexion</a>
        </div>
        <div class="TchatBox__Main">Chargement...</div>

        <?php
        //envoi des messages
        if (isset($_POST['send'])) {
            //recuperons les messages
            $message = trim($_POST['message'] ?? '');
            //connexion à la bdd
            include "connexion_bdd.php";
            //verifions si le champs n'est pas vide
            if (isset($message) && $message != "") {
                // Récupérer l'identifiant de l'utilisateur
                $stmt = mysqli_prepare(
                    $con,
                    "SELECT id_u FROM utilisateur WHERE email = ?"
                );

                mysqli_stmt_bind_param($stmt, "s", $email);
                mysqli_stmt_execute($stmt);

                $result = mysqli_stmt_get_result($stmt);
                $row = mysqli_fetch_assoc($result);

                if ($row) {

                    $id_u = $row['id_u'];

                    // Insérer le message
                    $stmt = mysqli_prepare(
                        $con,
                        "INSERT INTO messages (id_u, msg) VALUES (?, ?)"
                    );

                    mysqli_stmt_bind_param($stmt, "is", $id_u, $message);

                    mysqli_stmt_execute($stmt);
                }
            }
            header('Location:minitchat.php');
        }
        ?>
        <form action="#" method="post" class="TchatBox__form">
            <textarea name="message" rows="1" id="message" placeholder="Votre message..."></textarea>
            <input type="submit" value="Envoyer" name="send" class="btn">
        </form>

    </div>

    <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>

    <script src="../js/tchat.js"></script>
    <script src="../js/bootstrap.bundle.min.js"></script>
</body>

</html>