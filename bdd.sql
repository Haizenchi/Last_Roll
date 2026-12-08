-- Copie du schéma Last Roll.
-- Import à faire uniquement si la BDD n'existe pas encore.

CREATE DATABASE IF NOT EXISTS last_roll CHARACTER SET utf8mb4;
USE last_roll;

CREATE TABLE IF NOT EXISTS `user` (
    id_user INT PRIMARY KEY AUTO_INCREMENT,
    nickname VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    role VARCHAR(20) NOT NULL DEFAULT 'joueur',

    CONSTRAINT chk_user_role
        CHECK (role IN ('joueur', 'admin'))
);

CREATE TABLE IF NOT EXISTS `game` (
    id_game INT PRIMARY KEY AUTO_INCREMENT,
    game_name VARCHAR(50) NOT NULL,
    game_start_date DATETIME NOT NULL,
    game_description TEXT NOT NULL,
    max_player INT NOT NULL,
    discord_link VARCHAR(2048) NOT NULL,
    platform_link VARCHAR(2048) NOT NULL,
    id_game_master INT NOT NULL,
    CONSTRAINT fk_game_master
        FOREIGN KEY (id_game_master)
        REFERENCES `user`(id_user)
        ON DELETE CASCADE,
    CONSTRAINT chk_max_player
        CHECK (max_player > 0)
);

CREATE TABLE IF NOT EXISTS `tag` (
    id_tag INT PRIMARY KEY AUTO_INCREMENT,
    tag_name VARCHAR(50) NOT NULL,
    tag_category VARCHAR(50) NOT NULL,
    CONSTRAINT uq_tag_name_category UNIQUE (tag_name, tag_category),
    CONSTRAINT chk_tag_category
        CHECK (tag_category IN ('Univers', 'Format', 'Difficulté', 'Genre'))
);

CREATE TABLE IF NOT EXISTS registration (
    id_user INT,
    id_game INT,
    PRIMARY KEY (id_user, id_game),
    CONSTRAINT fk_to_user
        FOREIGN KEY (id_user) REFERENCES `user`(id_user) ON DELETE CASCADE,
    CONSTRAINT fk_to_game
        FOREIGN KEY (id_game) REFERENCES `game`(id_game) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS game_tag (
    id_game INT,
    id_tag INT,
    PRIMARY KEY (id_game, id_tag),
    CONSTRAINT fk_to_game_game
        FOREIGN KEY (id_game) REFERENCES `game`(id_game) ON DELETE CASCADE,
    CONSTRAINT fk_to_tag_game_tag
        FOREIGN KEY (id_tag) REFERENCES tag(id_tag) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS universe_genre (
    id_universe INT,
    id_genre INT,
    PRIMARY KEY (id_universe, id_genre),
    CONSTRAINT fk_universe_genre_universe
        FOREIGN KEY (id_universe) REFERENCES tag(id_tag) ON DELETE CASCADE,
    CONSTRAINT fk_universe_genre_genre
        FOREIGN KEY (id_genre) REFERENCES tag(id_tag) ON DELETE CASCADE
);

-- Insertion des tags de référence.
INSERT IGNORE INTO tag (tag_name, tag_category) VALUES
    ('One-Shot', 'Format'),
    ('Campagne', 'Format'),
    ('Débutant', 'Difficulté'),
    ('Confirmé', 'Difficulté'),
    ('Expert', 'Difficulté'),
    ('Donjon et Dragon', 'Univers'),
    ('Vampire La Mascarade', 'Univers'),
    ('Aria', 'Univers'),
    ('Médiéval-fantastique', 'Genre'),
    ('Fantastique contemporain', 'Genre'),
    ('Space opera', 'Genre'),
    ('Cyberpunk', 'Genre'),
    ('Horreur', 'Genre'),
    ('Historique', 'Genre'),
    ('Contemporain', 'Genre'),
    ('Steampunk', 'Genre'),
    ('Science-fiction', 'Genre'),
    ('Post-apocalyptique', 'Genre'),
    ('Super-héroïque', 'Genre');

-- Association de Donjon et Dragon et Aria au genre Médiéval-fantastique.
INSERT IGNORE INTO universe_genre (id_universe, id_genre)
SELECT u.id_tag, g.id_tag
FROM tag AS u
INNER JOIN tag AS g ON g.tag_name = 'Médiéval-fantastique'
WHERE u.tag_name IN ('Donjon et Dragon', 'Aria')
    AND u.tag_category = 'Univers'
    AND g.tag_category = 'Genre';

-- Association de Vampire La Mascarade aux genres
-- Fantastique contemporain et Horreur.
INSERT IGNORE INTO universe_genre (id_universe, id_genre)
SELECT u.id_tag, g.id_tag
FROM tag AS u
INNER JOIN tag AS g ON g.tag_name IN ('Fantastique contemporain', 'Horreur')
WHERE u.tag_name = 'Vampire La Mascarade'
    AND u.tag_category = 'Univers'
    AND g.tag_category = 'Genre';