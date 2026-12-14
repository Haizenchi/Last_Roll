<?php
namespace App\Entity;

class Game
{
    private string $gameName;
    private string $gameStartDate;
    private string $gameDescription;
    private int $maxPlayer;
    private string $discordLink;
    private string $platformLink;
    private int $gameMasterId;

    public function getGameName(): string
    {
        return $this->gameName;
    }

    public function setGameName(string $gameName): void
    {
        $this->gameName = $gameName;
    }

    public function getGameStartDate(): string
    {
        return $this->gameStartDate;
    }

    public function setGameStartDate(string $gameStartDate): void
    {
        $this->gameStartDate = $gameStartDate;
    }

    public function getGameDescription(): string
    {
        return $this->gameDescription;
    }

    public function setGameDescription(string $gameDescription): void
    {
        $this->gameDescription = $gameDescription;
    }

    public function getMaxPlayer(): int
    {
        return $this->maxPlayer;
    }

    public function setMaxPlayer(int $maxPlayer): void
    {
        $this->maxPlayer = $maxPlayer;
    }

    public function getDiscordLink(): string
    {
        return $this->discordLink;
    }

    public function setDiscordLink(string $discordLink): void
    {
        $this->discordLink = $discordLink;
    }

    public function getPlatformLink(): string
    {
        return $this->platformLink;
    }

    public function setPlatformLink(string $platformLink): void
    {
        $this->platformLink = $platformLink;
    }

    public function getGameMasterId(): int
    {
        return $this->gameMasterId;
    }

    public function setGameMasterId(int $gameMasterId): void
    {
        $this->gameMasterId = $gameMasterId;
    }

}
