<?php

namespace App\Service;

use App\Entity\Game;
use App\Repository\GameRepository;
use App\Repository\TagRepository;
use Lemmon\Validator\Validator;

class GameService
{
    private function validateGameData(array $data): array
    {
        $tagRepository = new TagRepository();

        $schema = Validator::isAssociative([
            'game_name' => Validator::isString()
                ->pipe('trim')
                ->between(1, 50)
                ->required(),

            'game_start_date' => Validator::isString()
                ->satisfies(fn(string $value): bool => $this->isValidGameDate($value))
                ->required(),

            'max_player' => Validator::isInt()
                ->coerce()
                ->between(1, 100)
                ->required(),

            'game_description' => Validator::isString()
                ->pipe('trim')
                ->between(1, 5000)
                ->required(),

            'univers_tag' => Validator::isInt()
                ->coerce()
                ->between(1, 2147483647)
                ->satisfies(fn(int $id): bool => $tagRepository->existsByIdAndCategory($id, 'Univers'))
                ->required(),

            'format_tag' => Validator::isInt()
                ->coerce()
                ->between(1, 2147483647)
                ->satisfies(fn(int $id): bool => $tagRepository->existsByIdAndCategory($id, 'Format'))
                ->required(),

            'difficulty_tag' => Validator::isInt()
                ->coerce()
                ->between(1, 2147483647)
                ->satisfies(fn(int $id): bool => $tagRepository->existsByIdAndCategory($id, 'Difficulté'))
                ->required(),

            'discord_link' => Validator::isString()
                ->pipe('trim')
                ->url()
                ->maxLength(2048)
                ->regex('~\A(?i:https://)(?:(?i:discord\.gg)(?::443)?/[a-zA-Z0-9_-]+|(?i:discord\.com)(?::443)?/invite/[a-zA-Z0-9_-]+)(?:[?#][^\s]*)?\z~')
                ->required(),

            'platform_link' => Validator::isString()
                ->pipe('trim')
                ->url()
                ->maxLength(2048)
                ->regex('~\A(?i:https://(?:[a-z0-9](?:[a-z0-9-]*[a-z0-9])?\.)*(?:roll20\.net|lets-role\.com|forge-vtt\.com))(?::443)?(?:[/?#][^\s]*)?\z~')
                ->required(),
        ]);

        return $schema->tryValidate($data);
    }

    public function store(array $data, int $gameMasterId): string
    {
        [$valid, $validatedData] = $this->validateGameData($data);

        if (!$valid) {
            return 'invalid';
        }

        $gameName = $validatedData['game_name'];
        $gameStartDate = $validatedData['game_start_date'];
        $maxPlayer = $validatedData['max_player'];
        $gameDescription = $validatedData['game_description'];
        $universeTag = $validatedData['univers_tag'];
        $formatTag = $validatedData['format_tag'];
        $difficultyTag = $validatedData['difficulty_tag'];
        $discordLink = $validatedData['discord_link'];
        $platformLink = $validatedData['platform_link'];

        // Conversion de la date au format MySQL.
        $gameStartDate = str_replace('T', ' ', $gameStartDate) . ':00';

        // Instanciation et hydratation de l'entité Game.
        $game = new Game();

        $game->setGameName($gameName);
        $game->setGameStartDate($gameStartDate);
        $game->setGameDescription($gameDescription);
        $game->setMaxPlayer($maxPlayer);
        $game->setDiscordLink($discordLink);
        $game->setPlatformLink($platformLink);
        $game->setGameMasterId($gameMasterId);

        // Transmission des données au Repository.
        $tagIds = [$universeTag, $formatTag, $difficultyTag];

        $repository = new GameRepository();
        $repository->createWithTags($game, $tagIds);

        return 'success';
    }

    public function update(array $data, int $id, int $gameMasterId): string
    {
        unset($data['id_game']);

        [$valid, $validatedData] = $this->validateGameData($data);

        if (!$valid) {
            return 'invalid';
        }

        $gameName = $validatedData['game_name'];
        $gameStartDate = $validatedData['game_start_date'];
        $maxPlayer = $validatedData['max_player'];
        $gameDescription = $validatedData['game_description'];
        $universeTag = $validatedData['univers_tag'];
        $formatTag = $validatedData['format_tag'];
        $difficultyTag = $validatedData['difficulty_tag'];
        $discordLink = $validatedData['discord_link'];
        $platformLink = $validatedData['platform_link'];

        $gameStartDate = str_replace('T', ' ', $gameStartDate) . ':00';

        $game = new Game();

        $game->setGameName($gameName);
        $game->setGameStartDate($gameStartDate);
        $game->setGameDescription($gameDescription);
        $game->setMaxPlayer($maxPlayer);
        $game->setDiscordLink($discordLink);
        $game->setPlatformLink($platformLink);
        $game->setGameMasterId($gameMasterId);

        $tagIds = [$universeTag, $formatTag, $difficultyTag];

        $repository = new GameRepository();

        $update = $repository->updateWithTags($id, $game, $tagIds);

        if (!$update) {
            return 'not_found';
        }

        return 'success';
    }

    private function isValidGameDate(string $value): bool
    {
        $timezone = new \DateTimeZone('Europe/Paris');

        if (str_contains($value, "\0")) {
            return false;
        }

        $date = \DateTimeImmutable::createFromFormat(
            '!Y-m-d\TH:i',
            $value,
            $timezone
        );

        if ($date === false) {
            return false;
        }

        if ($date->format('Y-m-d\TH:i') !== $value) {
            return false;
        }

        $now = new \DateTimeImmutable('now', $timezone);

        return $date > $now;
    }
}