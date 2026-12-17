<?php
$date = new \DateTime($game['game_start_date']);
?>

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
    <link rel="stylesheet" href="style/style_home.css">
    <link rel="stylesheet" href="style/style_create_game.css">

    <script src="script/script_login.js" defer></script>

    <title>Last Roll - Modifier une partie</title>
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

        <h1>Modifier une partie</h1>

        <p class="create_game_intro">
            Modifiez les informations de votre partie et enregistrez vos changements.
        </p>

        <?php
        $status = $_GET['status'] ?? '';

        if ($status === 'success') {
            echo '<p role="status">Partie créée avec succès.</p>';
        } elseif ($status === 'invalid') {
            echo '<p role="status">Les informations du formulaire sont invalides.</p>';
        } elseif ($status === 'error') {
            echo '<p role="status">Une erreur est survenue lors de la création de la partie.</p>';
        }
        ?>

        <p class="required_notice">Tous les champs sont obligatoires.</p>

        <form action="index.php?page=update-game" method="post">

            <input type="hidden" name="id_game" value="<?= (int) ($game['id_game']) ?>">

            <fieldset>
                <legend>Informations générales</legend>

                <div class="form_field">
                    <label for="game_name">Nom de la partie</label>
                    <input type="text" id="game_name" name="game_name"
                        maxlength="50" required
                        placeholder="Choisissez le nom de votre partie" value="<?= htmlspecialchars($game['game_name']) ?>">
                </div>

                <div class="form_grid_two">

                    <div class="form_field">
                        <label for="game_start_date">Date et heure</label>
                        <input type="datetime-local" id="game_start_date"
                            name="game_start_date" value="<?= $date->format('Y-m-d\TH:i') ?>" required>
                    </div>

                    <div class="form_field">
                        <label for="max_player">Nombre de places</label>
                        <input type="number" id="max_player" name="max_player"
                            min="1" required placeholder="4" value="<?= htmlspecialchars($game['max_player']) ?>">
                    </div>

                </div>

            </fieldset>

            <fieldset>
                <legend>Votre aventure</legend>

                <div class="form_field">
                    <label for="game_description">Description de la partie</label>
                    <textarea id="game_description" name="game_description"
                            rows="6" required
                            placeholder="Présentez votre scénario, votre univers et les attentes de votre table..."><?= htmlspecialchars($game['game_description']) ?></textarea>
                </div>

                <div class="form_grid_three">

                    <div class="form_field">
                        <label for="univers_tag">Univers</label>
                        <select id="univers_tag" name="univers_tag" required>
                            <option value="">Choisir un univers</option>

                            <?php foreach ($universes as $universe) { ?>

                            <option value="<?= (int) $universe['id_tag'] ?>"
                                <?php if ($universe['id_tag'] == $game['tags']['Univers']) { echo 'selected'; } ?>>
                                <?= htmlspecialchars($universe['tag_name']) ?>
                            </option>

                            <?php } ?>

                        </select>
                    </div>

                    <div class="form_field">
                        <label for="format_tag">Format</label>
                        <select id="format_tag" name="format_tag" required>
                            <option value="">Choisir un format</option>

                            <?php foreach ($formats as $format) { ?>

                            <option value="<?= (int) $format['id_tag'] ?>"
                                <?php if ($format['id_tag'] == $game['tags']['Format']) { echo 'selected'; } ?>>
                                <?= htmlspecialchars($format['tag_name']) ?>
                            </option>

                            <?php } ?>

                        </select>
                    </div>

                    <div class="form_field">
                        <label for="difficulty_tag">Difficulté</label>
                        <select id="difficulty_tag" name="difficulty_tag" required>
                            <option value="">Choisir une difficulté</option>

                            <?php foreach ($difficulties as $difficulty) { ?>

                            <option value="<?= (int) $difficulty['id_tag'] ?>"
                                <?php if ($difficulty['id_tag'] == $game['tags']['Difficulté']) { echo 'selected'; } ?>>
                                <?= htmlspecialchars($difficulty['tag_name']) ?>
                            </option>

                            <?php } ?>

                        </select>
                    </div>

                </div>

            </fieldset>

            <fieldset>
                <legend>Organisation de la partie</legend>

                <div class="form_field">
                    <label for="discord_link">Lien Discord</label>
                    <input type="url" id="discord_link" name="discord_link"
                        maxlength="2048" required
                        placeholder="https://discord.gg/..." value="<?= htmlspecialchars($game['discord_link']) ?>">
                </div>

                <div class="form_field">
                    <label for="platform_link">Lien de la plateforme de jeu</label>
                    <input type="url" id="platform_link" name="platform_link"
                        maxlength="2048" required
                        placeholder="https://..." value="<?= htmlspecialchars($game['platform_link']) ?>">
                </div>

            </fieldset>

            <div class="form_actions">

                <button type="submit" disabled>Enregistrer les modifications</button>

                <a href="index.php?page=game&amp;id=<?= (int) $game['id_game'] ?>">Annuler</a>

            </div>

        </form>

    </main>

    <footer>

        <nav aria-label="Pied de page">
            <a href="index.php?page=games">Trouver une Table</a>

            <?php if (isset($_SESSION['id_user'])): ?>
                <a href="index.php?page=create-game">Créer une table</a>
            <?php endif; ?>

            <a href="#">À Propos</a>
            <a href="index.php?page=faq">FAQ</a>
            <a href="index.php?page=legal">Mentions légales</a>
        </nav>

        <p>Last Roll© 2026</p>

    </footer>

</body>

</html>