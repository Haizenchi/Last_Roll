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
}
