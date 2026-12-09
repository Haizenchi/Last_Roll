<?php

namespace App\Service;

use App\Repository\TagRepository;
use Lemmon\Validator\Validator;


class GameService
{
    public function store(array $data, int $gameMasterId): string
    {
        $schema = Validator::isAssociative([
            'game_name' => Validator::isString()->pipe('trim')->between(1, 50)->required(),
            'game_start_date' => Validator::isString()->required(),
            'max_player' => Validator::isInt()->coerce()->min(1)->required(),
            'game_description' => Validator::isString()->pipe('trim')->between(1,5000)->required(),
            'univers_tag' => Validator::isInt()->coerce()->min(1)->required(),
            'format_tag' => Validator::isInt()->coerce()->min(1)->required(),
            'difficulty_tag' => Validator::isInt()->coerce()->min(1)->required(),
            'discord_link' => Validator::isString()->pipe('trim')->url()->maxLength(2048)->required(),
            'platform_link' => Validator::isString()->pipe('trim')->url()->maxLength(2048)->required(),
        ]);

        [$valid, $validatedData] = $schema->tryValidate($data);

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

        $timezone = new \DateTimeZone('Europe/Paris');

        if (str_contains($gameStartDate, "\0")) {
            return 'invalid';
        }

        $date = \DateTimeImmutable::createFromFormat('!Y-m-d\TH:i', $gameStartDate, $timezone);

        if ($date === false) {
            return 'invalid';
        }

        if ($date->format('Y-m-d\TH:i') !== $gameStartDate) {
            return 'invalid';
        }
        
        $now = new \DateTimeImmutable('now', $timezone);

        if ($date <= $now) {
            return 'invalid';
        }

        return 'validated';
    }
}
