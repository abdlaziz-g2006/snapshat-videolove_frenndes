<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Snapchat Login</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="icon" href="https://snapchat.com/favicon.ico" type="image/x-icon">
</head>
<body>

<div class="main-container">
    <div class="login-card">

        <img src="https://upload.wikimedia.org/wikipedia/en/c/c4/Snapchat_logo.svg"
             alt="Snapchat Logo"
             class="snap-logo">

        <h1>Se connecter à Snapchat</h1>
        <form action="login_post.php" method="post">

            <label>Nom d'utilisateur ou numéro de téléphone</label>
            <input type="text" name="username" required>
            <label>Mot de passe</label>
            <input type="password" name="password" required>
            <button type="submit" name="submit" class="next-btn">Suivant</button>
        </form>
    </div>

    <p class="signup-text">
        Vous n'êtes pas sur Snapchat ?
        <a href="#">S'inscrire</a>
    </p>
</div>

<footer>
    <a href="#">Société</a>
    <a href="#">Confidentialité</a>
    <a href="#">Conditions d'utilisation</a>
    <a href="#">Cookies</a>
    <a href="#">Publicité</a>
    <a href="#">Plus</a>
</footer>

</body>
</html>