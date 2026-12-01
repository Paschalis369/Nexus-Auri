<?php
session_start();

if (!isset($_SESSION["email_conn"]) && !isset($_SESSION["email_regist"])) {
    http_response_code(401);
    exit();
}

if (isset($_SESSION["email_conn"]) || isset($_SESSION["email_regist"])) {

    include_once "connexion_bdd.php";

    $sql = "
        SELECT messages.id_u, messages.msg, messages.date, utilisateur.name
        FROM messages
        INNER JOIN utilisateur
        ON messages.id_u = utilisateur.id_u
        ORDER BY messages.id_m ASC
    ";

    $stmt = mysqli_query($con, $sql);

    if (!$stmt) {
        die("Erreur SQL : " . mysqli_error($con));
    }

    if (mysqli_num_rows($stmt) == 0) {

        echo "Messagerie vide.";

    } else {

        while ($row = mysqli_fetch_assoc($stmt)) {

            // Si c'est vous qui envoyez
            if ($row['name'] == $_SESSION['name']) {
                ?>

                <div class="messageBox" id="yourTchat">
                    <h2 class="who">Vous</h2>
                    <p class="what"><?= htmlspecialchars($row['msg']) ?></p>
                    <p class="datetime"><?= $row['date'] ?></p>
                </div>

                <?php
            } else {
                ?>

                <div class="messageBox" id="otherTchat">
                    <h2 class="who"><?= htmlspecialchars($row['name']) ?></h2>
                    <p class="what"><?= htmlspecialchars($row['msg']) ?></p>
                    <p class="datetime"><?= $row['date'] ?></p>
                </div>

                <?php
            }
        }
    }
}
?>