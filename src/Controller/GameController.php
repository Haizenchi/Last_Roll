<?php
namespace App\Controller;

use App\Repository\TagRepository;

class GameController
{
    public function showCreateForm(): void
    {
        try {
            $tagRepository = new TagRepository();
            $universes = $tagRepository->findByCategory('Univers');
            $formats = $tagRepository->findByCategory('Format');
            $difficulties = $tagRepository->findByCategory('Difficulté');
            require dirname(__DIR__, 2) . '/template/template_create_game.php';
        } catch (\Exception $exception) {
            error_log($exception->getMessage());
            header('Location: index.php?page=home');
            exit;
        }
    }
}