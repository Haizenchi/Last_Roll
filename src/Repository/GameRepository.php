<?php
namespace App\Repository;

use App\Database\Mysql;
use App\Entity\Game;

class GameRepository
{
    private \PDO $connect;

    public function __construct()
    {
        $this->connect = (new Mysql())->connectBDD();
    }

    public function create(Game $game): int
    {
        $sql = 'INSERT INTO `game` (game_name, game_start_date, game_description, max_player, discord_link, platform_link, id_game_master) VALUES (:game_name, :game_start_date, :game_description, :max_player, :discord_link, :platform_link, :id_game_master)';

        $request = $this->connect->prepare($sql);

        $request->bindValue(':game_name', $game->getGameName());
        $request->bindValue(':game_start_date', $game->getGameStartDate());
        $request->bindValue(':game_description', $game->getGameDescription());
        $request->bindValue(':max_player', $game->getMaxPlayer(), \PDO::PARAM_INT);
        $request->bindValue(':discord_link', $game->getDiscordLink());
        $request->bindValue(':platform_link', $game->getPlatformLink());
        $request->bindValue(':id_game_master', $game->getGameMasterId(), \PDO::PARAM_INT);

        $request->execute();

        $gameId = $this->connect->lastInsertId();

        if ($gameId === false) {
            throw new \RuntimeException("Impossible de récupérer l'identifiant de la partie.");
        }

        return intval($gameId);
    }

    public function addTag(int $gameId, int $tagId): void
    {
        $sql = 'INSERT INTO game_tag (id_game, id_tag) VALUES (:id_game, :id_tag)';

        $request = $this->connect->prepare($sql);

        $request->bindValue(':id_game', $gameId, \PDO::PARAM_INT);
        $request->bindValue(':id_tag', $tagId, \PDO::PARAM_INT);

        $request->execute();
    }

    public function createWithTags(Game $game, array $tagIds): int
    {
        $this->connect->beginTransaction();

        try {
            $gameId = $this->create($game);

            foreach ($tagIds as $tagId) {
                $this->addTag($gameId, $tagId);
            } 

            $this->connect->commit();

            return $gameId;

        } catch (\Throwable $exception) {
            if ($this->connect->inTransaction()) {
                $this->connect->rollBack();
            }

            throw $exception;
        }
    }

    public function findAll(): array
    {
        $sql = 'SELECT game.id_game, game_name, game_start_date, game_description, max_player, id_game_master, user.nickname, tag.tag_name, tag.tag_category FROM `game` INNER JOIN `user` ON user.id_user = game.id_game_master INNER JOIN game_tag ON game.id_game = game_tag.id_game INNER JOIN tag ON game_tag.id_tag = tag.id_tag ORDER BY game_start_date ASC';
        $request = $this->connect->prepare($sql);
        $request->execute();

        $rows = $request->fetchAll(\PDO::FETCH_ASSOC);

        $games = [];

        foreach ($rows as $row) {
            $gameId = $row['id_game'];
            if (!isset($games[$gameId])) {
                $games[$gameId] = [
                    'id_game' => $row['id_game'],
                    'game_name' => $row['game_name'],
                    'game_start_date' => $row['game_start_date'],
                    'game_description' => $row['game_description'],
                    'max_player' => $row['max_player'],
                    'id_game_master' => $row['id_game_master'],
                    'nickname' => $row['nickname'],
                    'tags' => [],
                ];
            }

            $games[$gameId]['tags'][$row['tag_category']] = $row['tag_name'];
        }

        return $games;
    }

    public function findById(int $id): array | false
    {
        $sql = 'SELECT game.id_game, game_name, game_start_date, game_description, max_player, id_game_master, user.nickname, tag.tag_name, tag.tag_category FROM `game` INNER JOIN `user` ON user.id_user = game.id_game_master INNER JOIN game_tag ON game.id_game = game_tag.id_game INNER JOIN tag ON game_tag.id_tag = tag.id_tag WHERE game.id_game = :id_game';
        $request = $this->connect->prepare($sql);
        $request->bindValue(':id_game', $id, \PDO::PARAM_INT);
        $request->execute();
        $rows = $request->fetchAll(\PDO::FETCH_ASSOC);

        if (empty($rows)) {
            return false;
        }

        $row = $rows[0];

        $game = [
            'id_game' => $row['id_game'],
            'game_name' => $row['game_name'],
            'game_start_date' => $row['game_start_date'],
            'game_description' => $row['game_description'],
            'max_player' => $row['max_player'],
            'id_game_master' => $row['id_game_master'],
            'nickname' => $row['nickname'],
            'tags' => [],
        ];

        foreach ($rows as $row) {
            $game['tags'][$row['tag_category']] = $row['tag_name'];
        }

        return $game;
    }

    public function findByIdForEdit(int $id, int $gameMasterId): array | false
    {
        $sql = 'SELECT game.id_game, game_name, game_start_date, game_description, max_player, id_game_master, user.nickname, tag.tag_name, tag.tag_category, game.discord_link, game.platform_link, tag.id_tag FROM `game` INNER JOIN `user` ON user.id_user = game.id_game_master INNER JOIN game_tag ON game.id_game = game_tag.id_game INNER JOIN tag ON game_tag.id_tag = tag.id_tag WHERE game.id_game = :id_game AND game.id_game_master = :id_game_master';
        $request = $this->connect->prepare($sql);
        $request->bindValue(':id_game', $id, \PDO::PARAM_INT);
        $request->bindValue(':id_game_master', $gameMasterId, \PDO::PARAM_INT);
        $request->execute();
        $rows = $request->fetchAll(\PDO::FETCH_ASSOC);

        if (empty($rows)) {
            return false;
        }

        $row = $rows[0];

        $game = [
            'id_game' => $row['id_game'],
            'game_name' => $row['game_name'],
            'game_start_date' => $row['game_start_date'],
            'game_description' => $row['game_description'],
            'max_player' => $row['max_player'],
            'id_game_master' => $row['id_game_master'],
            'nickname' => $row['nickname'],
            'discord_link' => $row['discord_link'],
            'platform_link' => $row['platform_link'],
            'tags' => [],
        ];

        foreach ($rows as $row) {
            $game['tags'][$row['tag_category']] = $row['id_tag'];
        }

        return $game;
    }

    public function updateWithTags(int $id, Game $game, array $tagIds): bool
    {
        $this->connect->beginTransaction();

        try {
            $sql = 'SELECT id_game FROM `game` WHERE game.id_game = :id_game AND game.id_game_master = :id_game_master FOR UPDATE';
            $request = $this->connect->prepare($sql);
            $request->bindValue(':id_game', $id, \PDO::PARAM_INT);
            $request->bindValue(':id_game_master', $game->getGameMasterId(), \PDO::PARAM_INT);
            $request->execute();
            $row = $request->fetch(\PDO::FETCH_ASSOC);

            if ($row === false) {
                $this->connect->rollBack();
                return false;
            }

            $sql = 'UPDATE `game` SET game_name = :game_name, game_start_date = :game_start_date, game_description = :game_description, max_player = :max_player, discord_link = :discord_link, platform_link = :platform_link WHERE game.id_game = :id_game AND game.id_game_master = :id_game_master';
            $request = $this->connect->prepare($sql);
            $request->bindValue(':game_name', $game->getGameName());
            $request->bindValue(':game_start_date', $game->getGameStartDate());
            $request->bindValue(':game_description', $game->getGameDescription());
            $request->bindValue(':max_player', $game->getMaxPlayer(), \PDO::PARAM_INT);
            $request->bindValue(':discord_link', $game->getDiscordLink());
            $request->bindValue(':platform_link', $game->getPlatformLink());
            $request->bindValue(':id_game_master', $game->getGameMasterId(), \PDO::PARAM_INT);
            $request->bindValue(':id_game', $id, \PDO::PARAM_INT);
            $request->execute();

            $sql = 'DELETE FROM `game_tag` WHERE id_game = :id_game';
            $request = $this->connect->prepare($sql);
            $request->bindValue(':id_game', $id, \PDO::PARAM_INT);
            $request->execute();

            foreach ($tagIds as $tagId) {
                $this->addTag($id, $tagId);
            }

            $this->connect->commit();

            return true;

        } catch (\Throwable $exception) {
            if ($this->connect->inTransaction()) {
                $this->connect->rollBack();
            }

            throw $exception;
        }
    }
}
