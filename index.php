<?php
session_start();
$message_regist = $_SESSION['message_register'] ?? null;

unset($_SESSION['message_register']);
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Authentification</title>

    <link rel="stylesheet" href="css/bootstrap.css">
    <link rel="stylesheet" href="css/auth.css">
</head>


<?php
$ouvrir_connexion = false;
$ouvrir_inscription = false;

function verifId($con, $email_conn, $psswrd_conn)
{
    $stmt = mysqli_prepare(
        $con,
        "SELECT mdp FROM utilisateur WHERE email = ?"
    );

    mysqli_stmt_bind_param($stmt, "s", $email_conn);
    mysqli_stmt_execute($stmt);

    $resultat = mysqli_stmt_get_result($stmt);

    if ($utilisateur = mysqli_fetch_assoc($resultat)) {

        if (password_verify($psswrd_conn, $utilisateur['mdp'])) {

            return true;

        } else {

            return "password";
        }

    } else {

        return "email";
    }
}

function register($con, $user, $email_regist, $confirm_psswrd_regist)
{
    $stmt = mysqli_prepare(
        $con,
        "SELECT*FROM utilisateur WHERE email = ?"
    );

    mysqli_stmt_bind_param($stmt, "s", $email_regist);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) > 0) {
        mysqli_stmt_close($stmt);
        return "existe";
    } else {
        $stmt = mysqli_prepare(
            $con,
            "INSERT INTO utilisateur (name, email, mdp) VALUES (?, ?, ?)"
        );

        if (!$stmt) {
            return "erreur";
        }

        $mdp_hash = password_hash($confirm_psswrd_regist, PASSWORD_DEFAULT);

        mysqli_stmt_bind_param(
            $stmt,
            "sss",
            $user,
            $email_regist,
            $mdp_hash
        );

        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            return true;
        }
    }

    return "erreur";
}

if (isset($_POST['btn_con'])) {

    require_once "php/connexion_bdd.php";

    extract($_POST);

    if (
        isset($email_conn, $psswrd_conn)
        && $email_conn != ""
        && $psswrd_conn != ""
    ) {
        $verification = verifId(
            $con,
            $email_conn,
            $psswrd_conn
        );

        if ($verification === true) {

            $_SESSION["email_conn"] = $email_conn;

            header('Location: /Mini_tchat/php/minitchat.php');
            exit();

        } elseif ($verification === "password") {

            $ouvrir_connexion = true;
            $error_conn = "Mot de passe incorrect.";

        } else {

            $ouvrir_connexion = true;
            $error_conn = "Email incorrect ou inexistant.";
        }

    } else {

        $error_conn = "Veuillez remplir tous les champs !";
        $ouvrir_connexion = true;
    }
} else if (isset($_POST['btn_reg'])) {
    //Si le formulaire d'inscription est envoyé
    //Se connecter à la base
    include "php/connexion_bdd.php";
    //extraire les infos du formulaire
    extract($_POST);
    //verifions si les champs sont vides
    if (
        isset($user, $email_regist, $psswrd_regist, $confirm_psswrd_regist)
        && $user != ""
        && $email_regist != ""
        && $psswrd_regist != ""
        && $confirm_psswrd_regist != ""
    ) {
        if ($psswrd_regist !== $confirm_psswrd_regist) {

            $error_reg = "Les mots de passe ne correspondent pas.";
            $ouvrir_inscription = true;

        } else {

            $resultat = register($con, $user, $email_regist, $confirm_psswrd_regist);

            if ($resultat === true) {

                $_SESSION["email_regist"] = $email_regist;

                header('Location: /Mini_tchat/php/minitchat.php');

                exit();
            } elseif ($resultat === "existe") {

                $_SESSION['message_register'] = "Cette adresse e-mail est déjà utilisée.";
                $ouvrir_inscription = true;

            } else {

                $_SESSION['message_register'] = "Une erreur est survenue lors de l'inscription.";
                $ouvrir_inscription = true;
            }
        }

    } else {
        //si les champs obligatoires sont vides
        $error_reg = "Veuillez remplir tous les champs !";
        $ouvrir_inscription = true;
    }
}
?>

<body>
    <div class="main">
        <!-- navbar -->
        <nav class="navbar navbar-expand-lg custom-navbar fixed-top">
            <div class="container-fluid">
                <!-- audio controller -->
                <div class="audio-controller" style="transform: translateX(0px)">
                    <img src="img/audio_off.png" class="audio-controller--off" id="audioButton" alt="Audio Control" />
                    <audio id="audioPlayer">
                        Votre navigateur ne supporte pas la lecture audio.
                    </audio>
                </div>

                <a class="navbar-brand" href="index.php">
                    <img src="img/logo1.png" class="img-fluid" />
                </a>
                <div class="btnAuth-container">
                    <div type="button" class="btnAuth-popup">
                        <span class="textAuth">Connexion</span>
                        <ion-icon name="person-circle-outline" class="iconAuth"></ion-icon>
                    </div>
                </div>

            </div>
        </nav>

        <div class="wrapper">
            <span class="icon-close">
                <ion-icon name="close-outline"></ion-icon>
            </span>

            <div class="form-box login">
                <h2>Connexion</h2>
                <form action="" method="post">
                    <p class="message_error">
                        <!-- affichons l'erreur -->
                        <?php
                        if (isset($error_conn)) {
                            echo $error_conn;
                        }
                        ?>
                    </p>
                    <div class="input-box">
                        <span class="icon"><ion-icon name="mail-outline"></ion-icon></span>
                        <input type="email" name="email_conn" class="email_connect" placeholder=" " required>
                        <label>Email</label>
                    </div>
                    <div class="input-box">
                        <span class="icon"><ion-icon name="lock-closed-outline"></ion-icon></span>
                        <input type="password" name="psswrd_conn" class="psswrd_connect" placeholder=" " required />
                        <label>Mot de passe</label>
                    </div>
                    <div class="remember-forgot" id="nopaperasses">
                        <label><input type="checkbox" name="remember_conn" class="remember_connect" />
                            Se souvenir de moi
                        </label>
                        <a href="https://paoloebus-ayla.byethost24.com/html/Centre%20d'assistance.html">
                            Mot de passe oublié ?
                        </a>
                    </div>
                    <input type="submit" class="btn" value="Connexion" name="btn_con"></input>
                    <div class="login-register">
                        <p>
                            Vous n'avez pas de compte ?
                            <a href="#" class="register-link">Inscription</a>
                        </p>
                    </div>
                </form>
            </div>

            <div class="form-box register">
                <h2>Inscription</h2>
                <form action="" method="post">
                    <p class="message_error">
                        <!-- affichons l'erreur -->
                        <?php
                        if (isset($error_reg)) {
                            echo $error_reg;
                        }
                        if (isset($message_regist)) {
                            echo $message_regist;
                        }
                        ?>
                    </p>
                    <div class="input-box">
                        <span class="icon"><ion-icon name="person-outline"></ion-icon></span>
                        <input type="text" name="user" class="user" placeholder=" " required />
                        <label>Username</label>
                    </div>
                    <div class="input-box">
                        <span class="icon"><ion-icon name="mail-outline"></ion-icon></span>
                        <input type="email" name="email_regist" class="email_regist" placeholder=" " required />
                        <label>Email</label>
                    </div>
                    <div class="input-box">
                        <span class="icon"><ion-icon name="lock-closed-outline"></ion-icon></span>
                        <input type="password" name="psswrd_regist" class="psswrd_regist" placeholder=" " required />
                        <label>Mot de passe</label>
                    </div>
                    <div class="input-box">
                        <span class="icon"><ion-icon name="lock-closed-outline"></ion-icon></span>
                        <input type="password" name="confirm_psswrd_regist" class="confirm_psswrd_regist"
                            placeholder=" " required />
                        <label>Confimer le mot de passe</label>
                    </div>
                    <div class="remember-forgot" id="paperasses">
                        <label><input type="checkbox" name="remember_regist" class="remember_regist" required />
                            J'ai lu et accepté
                            <a href="html/Paperasses/Accord d'utilisateur.html">
                                Accord d'utilisateur
                            </a>
                            et
                            <a href="html/Paperasses/Politique de confidentialité.html">Politique de
                                confidentialité</a>.
                        </label>
                    </div>
                    <input type="submit" class="btn" value="Inscription" name="btn_reg"></input>
                    <div class="login-register">
                        <p>
                            Vous avez déjà un compte ?
                            <a href="#" class="login-link">connexion</a>
                        </p>
                    </div>
                </form>
            </div>
        </div>
        <!-- navbar -->

        <!-- poster -->
        <section class="hero">
            <div class="content">
                <p class="intro">Magister Solis vous souhaite la bienvenue sur</p>

                <h1 class="titre-site">Nexus Auri</h1>

                <p class="slogan">Un espace d'échanges propice pour développer vos relations</p>

                <div class="arrows">
                    <p>Connectez-vous pour accéder à la suite.</p>
                </div>
            </div>
        </section>
    </div>

    <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>

    <script src="js/auth.js"></script>
    <?php if ($ouvrir_connexion): ?>
        <script>
            document.querySelector('.wrapper').classList.add('active-popup');
        </script>
    <?php elseif ($ouvrir_inscription): ?>
        <script>
            document.querySelector('.wrapper').classList.add('active-popup', 'active');
        </script>
    <?php endif; ?>
    <script type="module" src="js/bootstrap.bundle.min.js"></script>
</body>

</html>