<?php

//var_dump($GLOBALS);
if (isset($_POST['email']) && isset($_POST['password'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Si login et mdp s7a7 bech n9olou bienvenu
    if ($email == 'admin@gmail.com' && $password == "0000") {
        echo "Bienvenu";
    } else {
        // else bech n9olou vérifie tes credentials
        echo "Merci de vérifier vos credentials";
    }
} else {
    echo "Problème serveur";
}
