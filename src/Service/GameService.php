<?php

namespace App\Service;

use App\Repository\TagRepository;
use Lemmon\Validator\Validator;
use App\Entity\Game;
use App\Repository\GameRepository;


class GameService
{
    public function store(array $data, int $gameMasterId): string
    {
        $schema = Validator::isAssociative([
            'game_name' => Validator::isString()->pipe('trim')->between(1, 50)->required(),
            'game_start_date' => Validator::isString()->required(),
            'max_player' => Validator::isInt()->coerce()->between(1, 100)->required(),
            'game_description' => Validator::isString()->pipe('trim')->between(1,5000)->required(),
            'univers_tag' => Validator::isInt()->coerce()->between(1, 2147483647)->required(),
            'format_tag' => Validator::isInt()->coerce()->between(1, 2147483647)->required(),
            'difficulty_tag' => Validator::isInt()->coerce()->between(1, 2147483647)->required(),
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

        $tagRepository = new TagRepository();

        $validUniverse = $tagRepository->existsByIdAndCategory($universeTag, 'Univers');

        if (!$validUniverse) {
            return 'invalid';
        }

        $validFormat = $tagRepository->existsByIdAndCategory($formatTag, 'Format');

        if (!$validFormat) {
            return 'invalid';
        }

        $validDifficulty = $tagRepository->existsByIdAndCategory($difficultyTag, 'Difficulté');

        if (!$validDifficulty) {
            return 'invalid';
        }

        $discordUrl = \Uri\WhatWg\Url::parse($discordLink);

        if ($discordUrl === null) {
            return 'invalid';
        }

        $discordScheme = $discordUrl->getScheme();

        if ($discordScheme !== 'https') {
            return 'invalid';
        }

        $discordHost = $discordUrl->getAsciiHost();

        if ($discordHost !== 'discord.gg' && $discordHost !== 'discord.com') {
            return 'invalid';
        }

        $discordPath = $discordUrl->getPath();

        if ($discordHost === 'discord.gg') {
            $validDiscordPath = preg_match('~^/[a-zA-Z0-9_-]+$~D', $discordPath);

            if ($validDiscordPath !== 1) {
                return 'invalid';
            }
        }

        if ($discordHost === 'discord.com') {
            $validDiscordPath = preg_match('~^/invite/[a-zA-Z0-9_-]+$~D', $discordPath);

            if ($validDiscordPath !== 1) {
                return 'invalid';
            }
        }

        $discordUsername = $discordUrl->getUsername();
        $discordPassword = $discordUrl->getPassword();

        if ($discordUsername !== null || $discordPassword !== null) {
            return 'invalid';
        }

        $discordPort = $discordUrl->getPort();

        if ($discordPort !== null) {
            return 'invalid';
        }

        $platformUrl = \Uri\WhatWg\Url::parse($platformLink);

        if ($platformUrl === null) {
            return 'invalid';
        }

        $platformScheme = $platformUrl->getScheme();

        if ($platformScheme !== 'https') {
            return 'invalid';
        }

        $platformHost = $platformUrl->getAsciiHost();

        if ($platformHost === null) {
            return 'invalid';
        }

        $allowedDomains = ['roll20.net', 'lets-role.com', 'forge-vtt.com'];

        $validPlatformHost = false;

        foreach ($allowedDomains as $domain) {
            if ($platformHost === $domain || str_ends_with($platformHost, '.' . $domain)) {
                $validPlatformHost = true;
                break;
            }
        }

        if (!$validPlatformHost) {
            return 'invalid';
        }

        $platformUsername = $platformUrl->getUsername();
        $platformPassword = $platformUrl->getPassword();

        if ($platformUsername !== null || $platformPassword !== null) {
            return 'invalid';
        }

        $platformPort = $platformUrl->getPort();

        if ($platformPort !== null) {
            return 'invalid';
        }

        $game = new Game();

        $game->setGameName($gameName);
        $game->setGameStartDate($date->format('Y-m-d H:i:s'));
        $game->setGameDescription($gameDescription);
        $game->setMaxPlayer($maxPlayer);
        $game->setDiscordLink($discordLink);
        $game->setPlatformLink($platformLink);
        $game->setGameMasterId($gameMasterId);

        $tagIds = [$universeTag, $formatTag, $difficultyTag];

        $repository = new GameRepository();

        $repository->createWithTags($game, $tagIds);

        return 'success';
    }
}
