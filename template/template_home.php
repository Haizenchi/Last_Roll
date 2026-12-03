<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Trouvez, proposez et rejoignez des parties de jeux de rôle sur table avec Last Roll.">
    <link rel="stylesheet" href="style/style_home.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Atkinson+Hyperlegible:ital,wght@0,400;0,700;1,400;1,700&display=swap" rel="stylesheet">
    <script src="script/script_login.js" defer></script>
    <title>Last Roll - Accueil</title>
</head>

<body>

    <header>

        <a href="index.php?page=home">
            <img id="logo" src="img/logo_lastroll.webp" alt="Last Roll - Accueil">
        </a>

        <button id="menuButton" aria-label="Ouvrir le menu">☰</button>

        <nav id="mainNav">

            <a href="index.php?page=home">Accueil</a>
            <a href="#">Trouver une Table</a>

            <?php if (isset($_SESSION['id_user'])): ?>

                <form action="index.php?page=logout" method="post">

                    <?php /* Implementation des tokens CSRF
                    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                    */ ?>

                    <button type="submit">Se Déconnecter</button>
                </form>

            <?php else: ?>

                <a href="index.php?page=signup">Créer un Compte</a>
                <a href="index.php?page=login">Se Connecter</a>

            <?php endif; ?>

        </nav>

    </header>

    <main>

    </main>

    <footer>

        <nav>
            <a href="#">Trouver une Table</a>
            <a href="#">À Propos</a>
            <a href="index.php?page=faq">FAQ</a>
            <a href="index.php?page=legal">Mentions légales</a>
        </nav>

        <p>Last Roll© 2026</p>

    </footer>
    
</body>

</html>