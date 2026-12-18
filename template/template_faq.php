
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Retrouvez les réponses aux questions fréquentes concernant Last Roll et le jeu de rôle sur table.">

    <link rel="stylesheet" href="style/style_home.css">
    <link rel="stylesheet" href="style/style_faq.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Atkinson+Hyperlegible:ital,wght@0,400;0,700;1,400;1,700&display=swap" rel="stylesheet">

    <script src="script/script_login.js" defer></script>

    <title>Last Roll - FAQ</title>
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

            <?php if (isset($_SESSION['id_user'])): ?>

                <a href="index.php?page=create-game">Créer une table</a>

                <form action="index.php?page=logout" method="post">
                    <button type="submit">Se Déconnecter</button>
                </form>

            <?php else: ?>

                <a href="index.php?page=signup">Créer un Compte</a>
                <a href="index.php?page=login">Se Connecter</a>

            <?php endif; ?>

        </nav>

    </header>

    <main class="faq">

        <h1>Foire aux questions</h1>

        <p class="faq_intro">
            Retrouvez les réponses aux questions les plus fréquentes
            concernant Last Roll.
        </p>

        <section class="faq_section">

            <h2>À propos de Last Roll</h2>

            <details>
                <summary>Qu'est-ce que Last Roll ?</summary>
                <p>
                    Last Roll est une plateforme destinée à mettre en
                    relation les joueurs et les meneurs de jeu de rôle
                    sur table.
                </p>
            </details>

            <details>
                <summary>Qu'est-ce qu'un jeu de rôle sur table ?</summary>
                <p>
                    Le jeu de rôle sur table est une activité dans laquelle
                    les participants incarnent des personnages et vivent
                    ensemble une aventure, généralement dirigée par un
                    meneur de jeu.
                </p>
            </details>

            <details>
                <summary>Dois-je être expérimenté pour jouer ?</summary>
                <p>
                    Non. Le jeu de rôle est accessible aux débutants
                    comme aux joueurs expérimentés.
                </p>
            </details>

        </section>

        <section class="faq_section">

            <h2>Mon compte</h2>

            <details>
                <summary>Comment créer un compte ?</summary>
                <p>
                    Accédez à la page de création de compte et renseignez
                    votre pseudo, votre adresse e-mail et votre mot de passe.
                </p>
            </details>

            <details>
                <summary>Comment me connecter ?</summary>
                <p>
                    Accédez à la page de connexion et renseignez
                    votre pseudo ainsi que votre mot de passe.
                </p>
            </details>

            <details>
                <summary>Comment me déconnecter ?</summary>
                <p>
                    Cliquez sur le bouton Se Déconnecter présent
                    dans le menu de navigation.
                </p>
            </details>

            <details>
                <summary>Comment mon mot de passe est-il conservé ?</summary>
                <p>
                    Votre mot de passe est enregistré sous forme de hash
                    dans la base de données, et non en clair.
                </p>
            </details>

        </section>

        <section class="faq_section">

            <h2>Les parties de jeu de rôle</h2>

            <details>
                <summary>Comment trouver une partie ?</summary>
                <p>
                    La recherche de parties selon leur univers, leur format
                    et leur difficulté est une fonctionnalité prévue
                    dans une prochaine version.
                </p>
            </details>

            <details>
                <summary>Comment proposer une partie ?</summary>
                <p>
                    La publication d'annonces par les meneurs de jeu
                    est en cours de développement.
                </p>
            </details>

            <details>
                <summary>Quelle est la différence entre un One-Shot et une campagne ?</summary>
                <p>
                    Un One-Shot est une aventure indépendante généralement
                    jouée en une seule séance. Une campagne est une aventure
                    qui se déroule sur plusieurs séances.
                </p>
            </details>

        </section>

    </main>

    <footer>

        <nav aria-label="Pied de page">
            <a href="index.php?page=games">Trouver une Table</a>

            <?php if (isset($_SESSION['id_user'])): ?>
                <a href="index.php?page=create-game">Créer une table</a>
            <?php endif; ?>

            <a href="#">À Propos</a>
            <a href="index.php?page=faq" aria-current="page">FAQ</a>
            <a href="index.php?page=legal">Mentions légales</a>
        </nav>

        <p>Last Roll© 2026</p>

    </footer>

</body>

</html>
