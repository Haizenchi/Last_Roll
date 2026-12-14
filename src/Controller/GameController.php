<?php
namespace App\Controller;

use App\Repository\TagRepository;
use App\Service\GameService;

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
        } catch (\Throwable $exception) {
            error_log($exception->getMessage());
            header('Location: index.php?page=home');
            exit;
        }
    }

    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=create-game');
            exit;
        }

        
        try {
            $service = new GameService();
            $status = $service->store($_POST, $_SESSION['id_user']);
        } catch (\Throwable $exception) {
            error_log($exception->getMessage());
            $status = 'error';
        }

        header('Location: index.php?page=create-game&status=' . $status);
        exit;
    }
}