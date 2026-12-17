
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Consultez les mentions légales et les informations relatives aux données personnelles de Last Roll.">

    <link rel="stylesheet" href="style/style_home.css">
    <link rel="stylesheet" href="style/style_legal.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Atkinson+Hyperlegible:ital,wght@0,400;0,700;1,400;1,700&display=swap" rel="stylesheet">

    <script src="script/script_login.js" defer></script>

    <title>Last Roll - Mentions légales</title>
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

    <main class="legal">

        <h1>Mentions légales</h1>

        <p class="legal_intro">
            Informations relatives à l'édition du site,
            à son fonctionnement et à la protection des données personnelles.
        </p>

        <section class="legal_section">

            <h2>1. Édition du site</h2>

            <p>
                Last Roll est un projet pédagogique réalisé dans
                le cadre de la préparation au titre professionnel
                Développeur Web et Web Mobile.
            </p>

            <p>
                Cette version est destinée au développement
                et aux démonstrations pédagogiques.
            </p>

            <p>
                Les coordonnées de l'éditeur seront complétées
                avant la publication du site.
            </p>

        </section>

        <section class="legal_section">

            <h2>2. Hébergement</h2>

            <p>
                Last Roll fonctionne actuellement dans un environnement
                de développement local.
            </p>

            <p>
                Les informations relatives à l'hébergeur seront
                renseignées lors du déploiement du site.
            </p>

        </section>

        <section class="legal_section">

            <h2>3. Objet du site</h2>

            <p>
                Last Roll a pour objectif de faciliter la mise en relation
                des joueurs et des meneurs de jeu de rôle sur table.
            </p>

            <p>
                La plateforme est destinée à permettre la publication,
                la consultation et la recherche d'annonces de parties,
                ainsi que la gestion des inscriptions.
            </p>

        </section>

        <section class="legal_section">

            <h2>4. Propriété intellectuelle</h2>

            <p>
                Les contenus originaux de Last Roll sont soumis aux
                dispositions applicables en matière de propriété
                intellectuelle.
            </p>

            <p>
                Les marques, univers de jeu et ressources appartenant
                à des tiers restent la propriété de leurs titulaires
                respectifs.
            </p>

        </section>

        <section class="legal_section">

            <h2>5. Données personnelles</h2>

            <p>
                Dans sa version actuelle, Last Roll enregistre les
                informations nécessaires à la création et à
                l'authentification des comptes utilisateurs :
            </p>

            <ul>
                <li>Le pseudonyme.</li>
                <li>L'adresse e-mail.</li>
                <li>Le hash du mot de passe.</li>
            </ul>

            <p>
                Les mots de passe ne sont pas enregistrés en clair
                dans la base de données.
            </p>

            <p>
                L'identité du responsable du traitement, les bases
                légales, les destinataires des données, les durées
                de conservation et les modalités d'exercice des droits
                seront précisés avant la mise en service publique.
            </p>

        </section>

        <section class="legal_section">

            <h2>6. Cookies et sessions</h2>

            <p>
                Last Roll utilise un cookie de session permettant
                d'associer le navigateur de l'utilisateur à sa
                session côté serveur.
            </p>

            <p>
                Ce cookie est utilisé pour assurer le fonctionnement
                de l'authentification et maintenir l'état de connexion
                de l'utilisateur.
            </p>

        </section>

        <section class="legal_section">

            <h2>7. Droits des utilisateurs</h2>

            <p>
                Conformément à la réglementation applicable à la
                protection des données personnelles, les utilisateurs
                disposent notamment de droits d'accès, de rectification,
                d'effacement et de limitation du traitement,
                selon les conditions prévues par la réglementation.
            </p>

            <p>
                Les utilisateurs peuvent également introduire une
                réclamation auprès de la Commission nationale de
                l'informatique et des libertés (CNIL).
            </p>

            <p>
                Site officiel :
                <a href="https://www.cnil.fr/">www.cnil.fr</a>
            </p>

        </section>

        <section class="legal_section">

            <h2>8. Services et liens externes</h2>

            <p>
                Last Roll utilise une police chargée depuis Google Fonts.
                La plateforme pourra également proposer des liens
                vers Discord et d'autres services de jeu de rôle.
            </p>

            <p>
                Ces services tiers disposent de leurs propres conditions
                d'utilisation et politiques de confidentialité.
            </p>

        </section>

        <p class="legal_update">
            Version provisoire — Dernière mise à jour :
            <time datetime="2026-12-03">3 décembre 2026</time>.
        </p>

    </main>

    <footer>

        <nav aria-label="Pied de page">
            <a href="index.php?page=games">Trouver une Table</a>

            <?php if (isset($_SESSION['id_user'])): ?>
                <a href="index.php?page=create-game">Créer une table</a>
            <?php endif; ?>

            <a href="#">À Propos</a>
            <a href="index.php?page=faq">FAQ</a>
            <a href="index.php?page=legal" aria-current="page">Mentions légales</a>
        </nav>

        <p>Last Roll© 2026</p>

    </footer>

</body>

</html>
