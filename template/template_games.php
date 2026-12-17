<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Trouvez votre prochaine partie de jeu de rôle sur Last Roll.">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Atkinson+Hyperlegible:wght@400;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="style/style_home.css">
    <link rel="stylesheet" href="style/style_games.css">

    <script src="script/script_login.js" defer></script>

    <title>Last Roll - Trouver une table</title>
</head>

<body>

    <header>

        <a href="index.php?page=home">
            <img id="logo" src="img/logo_lastroll.webp" alt="Last Roll - Accueil">
        </a>

        <button id="menuButton" aria-expanded="false"
                aria-label="Menu principal" aria-controls="mainNav">☰</button>

        <nav id="mainNav" aria-label="Principale">

            <a href="index.php?page=home">Accueil</a>
            <a href="index.php?page=games" aria-current="page">Trouver une Table</a>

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

    <main class="games">

        <section class="games_intro">

            <h1>Trouvez votre prochaine table</h1>

            <p>Découvrez les aventures proposées par la communauté Last Roll.</p>

        </section>

        <section class="games_filters" aria-labelledby="filters_title">

            <h2 id="filters_title">Filtres de recherche</h2>

            <form>

                <fieldset class="filters_fields" disabled>

                    <div class="filter_field">
                        <label for="universe">Univers</label>
                        <select id="universe" name="universe">
                            <option>Tous les univers</option>
                        </select>
                    </div>

                    <div class="filter_field">
                        <label for="genre">Genre</label>
                        <select id="genre" name="genre">
                            <option>Tous les genres</option>
                        </select>
                    </div>

                    <div class="filter_field">
                        <label for="format">Format</label>
                        <select id="format" name="format">
                            <option>Tous les formats</option>
                        </select>
                    </div>

                    <div class="filter_field">
                        <label for="difficulty">Difficulté</label>
                        <select id="difficulty" name="difficulty">
                            <option>Tous les niveaux</option>
                        </select>
                    </div>

                    <div class="filter_field">
                        <label for="date">Date</label>
                        <input type="date" id="date" name="date">
                    </div>

                    <div class="filter_field">
                        <label for="availability">Disponibilité</label>
                        <select id="availability" name="availability">
                            <option>Toutes les tables</option>
                        </select>
                    </div>

                </fieldset>

                <div class="filters_actions">

                    <button type="reset" class="filters_reset" disabled>
                        Réinitialiser les filtres
                    </button>

                    <button type="submit" class="filters_submit" disabled>
                        Rechercher
                    </button>

                </div>

            </form>

            <p class="filters_notice">Filtres prochainement disponibles.</p>

        </section>

        <p class="games_count">
            <?= count($games) ?> partie(s) trouvée(s)
        </p>

        <section class="games_list" aria-label="Liste des annonces">

            <?php
            $universeImage = [
                'Donjon et Dragon' => 'img/univers_dnd.webp',
                'Aria' => 'img/univers_aria.webp',
                'Vampire La Mascarade' => 'img/univers_vampire.webp',
            ];
            ?>

            <?php if (empty($games)): ?>

                <p class="games_empty">
                    Aucune partie disponible actuellement.
                </p>

            <?php endif; ?>

            <?php foreach ($games as $game): ?>

                <?php
                $date = new \DateTime($game['game_start_date']);
                $universe = $game['tags']['Univers'] ?? '';
                $image = $universeImage[$universe] ?? 'img/body_background.webp';
                ?>

                <article class="game_card">

                    <img class="game_image"
                         src="<?= htmlspecialchars($image) ?>"
                         alt=""
                         loading="lazy">

                    <div class="game_content">

                        <h2><?= htmlspecialchars($game['game_name']) ?></h2>

                        <p class="game_master">
                            Maître du jeu :
                            <strong><?= htmlspecialchars($game['nickname']) ?></strong>
                        </p>

                        <div class="game_tags">

                            <?php foreach ($game['tags'] as $tag): ?>

                                <span class="game_tag">
                                    <?= htmlspecialchars($tag) ?>
                                </span>

                            <?php endforeach; ?>

                        </div>

                        <p class="game_description">
                            <?= htmlspecialchars($game['game_description']) ?>
                        </p>

                        <div class="game_information">

                            <p>
                                <strong>Date :</strong>
                                <?= $date->format('d/m/Y à H\hi') ?>
                            </p>

                            <p>
                                <strong>Capacité :</strong>
                                <?= (int) $game['max_player'] ?> joueurs maximum
                            </p>

                        </div>

                        <div class="game_actions">

                            <a href="index.php?page=game&amp;id=<?= (int) $game['id_game'] ?>" class="game_details">
                                Consulter la partie
                            </a>

                        </div>

                    </div>

                </article>

            <?php endforeach; ?>

        </section>

    </main>

    <footer>

        <nav aria-label="Pied de page">

            <a href="index.php?page=games" aria-current="page">Trouver une Table</a>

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