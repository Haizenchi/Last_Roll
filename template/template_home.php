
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
    <script src="script/script_home.js" defer></script>

    <title>Last Roll - Accueil</title>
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

    <main class="home">

        <!-- Présentation de Last Roll -->

        <section class="home_intro">

            <h1>Votre prochaine aventure commence ici.</h1>

            <p>
                Trouvez votre table. Rencontrez vos compagnons.
                Écrivez votre histoire.
            </p>

        </section>


        <!-- Carrousel des univers -->

        <section class="home_univers" aria-labelledby="univers_title">

            <h2 id="univers_title">Explorez de nouveaux univers</h2>

            <div class="carousel" id="universCarousel">

                <article class="carousel_slide">

                    <img src="img/univers_dnd.webp"
                         alt="Un guerrier armé d'une épée et d'un bouclier affrontant un imposant dragon rouge"
                         width="1280" height="720">

                    <div class="carousel_description">

                        <h3>Donjons &amp; Dragons</h3>

                        <p>
                            Des royaumes fantastiques, des créatures
                            légendaires et des aventures épiques.
                        </p>

                    </div>

                </article>

                <article class="carousel_slide">

                    <img src="img/univers_vampire.webp"
                         alt="Un groupe de vampires aux apparences variées dans une ambiance gothique et sombre"
                         width="1280" height="720"
                         loading="lazy">

                    <div class="carousel_description">

                        <h3>Vampire : la Mascarade</h3>

                        <p>
                            Plongez dans un monde de ténèbres,
                            d'intrigues et de luttes de pouvoir.
                        </p>

                    </div>

                </article>

                <article class="carousel_slide">

                    <img src="img/univers_aria.webp"
                         alt="Une vaste cité médiévale portuaire dominée par un château aux hautes tours"
                         width="1280" height="720"
                         loading="lazy">

                    <div class="carousel_description">

                        <h3>Aria</h3>

                        <p>
                            Explorez des contrées mystérieuses,
                            découvrez leurs secrets et façonnez votre destin.
                        </p>

                    </div>

                </article>


                <!-- Commandes du carrousel -->

                <div class="carousel_controls" hidden>

                    <button type="button" id="carouselPrevious"
                            aria-label="Univers précédent">
                        &#10094;
                    </button>

                    <button type="button" id="carouselNext"
                            aria-label="Univers suivant">
                        &#10095;
                    </button>

                </div>

                <p id="carouselStatus" aria-live="polite"></p>

            </div>

        </section>


        <!-- Actions principales -->

        <div class="home_actions">

            <a class="home_button home_button_primary"
                href="index.php?page=games">
                Trouver une table
            </a>

            <button class="home_button home_button_secondary"
                    type="button" disabled>
                Proposer une partie
            </button>

        </div>

        <p class="home_availability">
            Les inscriptions aux parties seront prochainement disponibles.
        </p>


        <!-- Présentation des différents publics -->

        <section class="home_public">

            <h2>Une plateforme pour tous les rôlistes</h2>

            <div class="home_cards">

                <article class="home_card">

                    <h3>Joueurs</h3>

                    <p>
                        Trouvez des compagnons d'aventure et rejoignez
                        des parties adaptées à vos envies.
                    </p>

                </article>

                <article class="home_card">

                    <h3>Meneurs de jeu</h3>

                    <p>
                        Donnez vie à vos histoires, proposez vos parties
                        et rassemblez vos futurs joueurs.
                    </p>

                </article>

                <article class="home_card">

                    <h3>Débutants</h3>

                    <p>
                        Découvrez le jeu de rôle sur table et vivez
                        votre première aventure.
                    </p>

                </article>

            </div>

        </section>


        <!-- Fonctionnement de la plateforme -->

        <section class="home_steps">

            <h2>Comment ça marche ?</h2>

            <ol class="home_steps_list">

                <li>

                    <span>1</span>

                    <div>
                        <h3>Créez votre compte</h3>
                        <p>Rejoignez la communauté Last Roll.</p>
                    </div>

                </li>

                <li>

                    <span>2</span>

                    <div>
                        <h3>Trouvez votre partie</h3>
                        <p>
                            Choisissez un univers, un format
                            et un niveau de difficulté.
                        </p>
                    </div>

                </li>

                <li>

                    <span>3</span>

                    <div>
                        <h3>Commencez votre aventure</h3>
                        <p>
                            Rejoignez votre table et partagez
                            votre passion du jeu de rôle.
                        </p>
                    </div>

                </li>

            </ol>

        </section>


        <!-- Accès à la FAQ -->

        <section class="home_help">

            <h2>Des questions ?</h2>

            <p>
                Retrouvez les réponses aux questions les plus fréquentes
                concernant Last Roll et le jeu de rôle sur table.
            </p>

            <a class="home_button home_button_primary"
               href="index.php?page=faq">
                Consulter la FAQ
            </a>

        </section>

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
