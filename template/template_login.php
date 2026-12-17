<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Connectez-vous à Last Roll pour retrouver vos parties de jeux de rôle et gérer vos inscriptions.">
    <link rel="stylesheet" href="style/style_login.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Atkinson+Hyperlegible:ital,wght@0,400;0,700;1,400;1,700&display=swap" rel="stylesheet">
    <script src="script/script_login.js" defer></script>
    <title>Se Connecter</title>
</head>

<body>

    <header>

        <a href="index.php?page=home">
            <img id="logo" src="img/logo_lastroll.webp" alt="Last Roll - Accueil">
        </a>

        <button id="menuButton" aria-expanded="false" aria-label="Menu principal" aria-controls="mainNav">☰</button>

        <nav id="mainNav" aria-label="Principale">
            <a href="index.php?page=home">Accueil</a>
            <a href="index.php?page=games">Trouver une Table</a>
            <a href="index.php?page=signup">Créer un Compte</a>
            <a href="index.php?page=login">Se Connecter</a>
        </nav>

    </header>

    <section class="login">

        <form id="loginForm" action="index.php?page=authenticate" method="post">

            <fieldset>

                <p><strong>Connexion</strong></p>

                <?php
                    $status = $_GET['status'] ?? '';

                    switch ($status) {
                        case 'invalid':
                            echo '<p>Veuillez remplir correctement les champs.</p>';
                            break;

                        case 'invalid_credentials':
                            echo '<p>Identifiant ou mot de passe incorrect.</p>';
                            break;

                        case 'error':
                            echo '<p>Une erreur technique est survenue.</p>';
                            break;
                    }
                ?>

                <label for="Identifiant">Identifiant</label>
                <input type="text" id="Identifiant" name="nickname" placeholder="Entrez votre identifiant" maxlength="20" minlength="4">
                <label for="Password">Mot de Passe</label>
                <input type="password" id="Password" name="password" placeholder="Entrez votre mot de passe" maxlength="24" minlength="6">
            
                <button>Se Connecter</button>

                <p class="signup-link"> Pas encore de compte ? <a href="index.php?page=signup"> Créer un compte </a></p>

            </fieldset>

        </form> 

    </section>

    <footer>

        <nav aria-label="Pied de page">
            <a href="index.php?page=games">Trouver une Table</a>
            <a href="#">À Propos</a>
            <a href="index.php?page=faq">FAQ</a>
            <a href="index.php?page=legal">Mentions légales</a>
        </nav>

        <p>Last Roll© 2026</p>

    </footer>
    
</body>

</html>