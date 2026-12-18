
<?php
$universeImage = [
    'Donjon et Dragon' => 'img/univers_dnd.webp',
    'Aria' => 'img/univers_aria.webp',
    'Vampire La Mascarade' => 'img/univers_vampire.webp',
];

$universe = $game['tags']['Univers'] ?? '';
$image = $universeImage[$universe] ?? 'img/body_background.webp';
$date = new \DateTime($game['game_start_date']);
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Atkinson+Hyperlegible:wght@400;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="style/style_home.css">
    <link rel="stylesheet" href="style/style_game.css">

    <script src="script/script_login.js" defer></script>

    <title>Last Roll - <?= htmlspecialchars($game['game_name']) ?></title>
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

    <main class="game_page">

        <a class="game_back" href="index.php?page=games">
            ← Retour aux annonces
        </a>

        <article class="game_panel">

            <img class="game_banner"
                 src="<?= htmlspecialchars($image) ?>"
                 alt="">

            <div class="game_body">

                <h1><?= htmlspecialchars($game['game_name']) ?></h1>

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

                <section class="game_information">

                    <h2>Informations sur la partie</h2>

                    <dl>
                        <div>
                            <dt>Date et heure</dt>
                            <dd><?= $date->format('d/m/Y à H\hi') ?></dd>
                        </div>

                        <div>
                            <dt>Capacité maximale</dt>
                            <dd><?= (int) $game['max_player'] ?> joueurs</dd>
                        </div>
                    </dl>

                </section>

                <section class="game_description">

                    <h2>Description de la partie</h2>

                    <p><?= htmlspecialchars($game['game_description']) ?></p>

                </section>

                <?php if (isset($_SESSION['id_user']) && (int) $_SESSION['id_user'] === (int) $game['id_game_master']):?>
                        <a href="index.php?page=edit-game&amp;id=<?= (int) $game['id_game'] ?>" class="game_details">
                            Modifier la partie
                        </a>
                <?php endif; ?>

                <div class="game_participation">

                    <button type="button" disabled>
                        Rejoindre la partie
                    </button>

                    <p>Les inscriptions seront prochainement disponibles.</p>

                </div>

            </div>

        </article>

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