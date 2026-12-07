<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Créez votre annonce de partie de jeu de rôle sur Last Roll.">

    <link rel="stylesheet" href="style/style_home.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Atkinson+Hyperlegible:ital,wght@0,400;0,700;1,400;1,700&display=swap" rel="stylesheet">

    <script src="script/script_login.js" defer></script>

    <title>Last Roll - Créer une partie</title>
</head>

<body>

    <header>

        <a href="index.php?page=home">
            <img id="logo" src="img/logo_lastroll.webp" alt="Last Roll - Accueil">
        </a>

        <button id="menuButton" aria-expanded="false" aria-label="Menu principal" aria-controls="mainNav">☰</button>

        <nav id="mainNav" aria-label="Principale">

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

    <main class="create_game">

        <h1>Créer une partie</h1>

        <!-- Formulaire de création d'une annonce -->
         <form action="index.php?page=store-game" method="post">

            <fieldset>
                <legend>Informations générales</legend>

                <label for="game_name">Nom de la partie</label>
                <input type="text" id="game_name" name="game_name" maxlength="50" required>

                <label for="game_start_date">Date et heure de la partie</label>
                <input type="datetime-local" id="game_start_date" name="game_start_date" required>

                <label for="max_player">Nombre maximal de joueurs</label>
                <input type="number" id="max_player" name="max_player" min="1" required>

            </fieldset>

            <fieldset>
                <legend>Description de l'aventure</legend>

                <label for="univers_tag">Univers</label>
                <select id="univers_tag" name="univers_tag" required>
                    <option value="">Choisir un univers</option>
                </select>

                <label for="format_tag">Format</label>
                <select id="format_tag" name="format_tag" required>
                    <option value="">Choisir un format</option>
                </select>

                <label for="difficulty_tag">Difficulté</label>
                <select id="difficulty_tag" name="difficulty_tag" required>
                    <option value="">Choisir une difficulté</option>
                </select>

                <label for="game_description">Description de la partie</label>
                <textarea id="game_description" name="game_description" rows="8" required></textarea>

            </fieldset>

            <fieldset>
                <legend>Organisation</legend>

                <label for="discord_link">Lien Discord</label>
                <input type="url" id="discord_link" name="discord_link" maxlength="2048" required>

                <label for="platform_link">Lien de la plateforme de jeu</label>
                <input type="url" id="platform_link" name="platform_link" maxlength="2048" required>

            </fieldset>

            <button type="submit">Publier la partie</button>

        </form>

    </main>

    <footer>

        <nav aria-label="Pied de page">
            <a href="#">Trouver une Table</a>
            <a href="#">À Propos</a>
            <a href="index.php?page=faq">FAQ</a>
            <a href="index.php?page=legal">Mentions légales</a>
        </nav>

        <p>Last Roll© 2026</p>

    </footer>

</body>

</html>