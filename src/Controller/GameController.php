<?php
namespace App\Controller;

use App\Repository\TagRepository;
use App\Service\GameService;
use App\Repository\GameRepository;
use Lemmon\Validator\Validator;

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

    public function showGames(): void
    {
        try {
            $gameRepository = new GameRepository();
            $games = $gameRepository->findAll();
            require dirname(__DIR__, 2) . '/template/template_games.php';
        } catch (\Throwable $exception) {
            error_log($exception->getMessage());
            header('Location: index.php?page=home');
            exit;
        }
    }

    public function showGame(): void
    {
        $id = $_GET['id'] ?? null;

        $schema = Validator::isAssociative([

            'id' => Validator::isInt()
                ->coerce()
                ->between(1, 2147483647)
                ->required(),
        ]);

        [$valid, $validatedData] = $schema->tryValidate(['id' => $id]);

        if (!$valid) {
            http_response_code(400);
            echo 'Identifiant de partie invalide';
            exit;
        }

        $id = $validatedData['id'];

        try {
            $gameRepository = new GameRepository();
            $game = $gameRepository->findById($id);
            if ($game === false) {
                http_response_code(404);
                echo 'Partie introuvable';
                exit;
            }
            require dirname(__DIR__, 2) . '/template/template_game.php';
        } catch (\Throwable $exception) {
            error_log($exception->getMessage());
            http_response_code(500);
            echo 'Une erreur interne est survenue.';
            exit;
        }

    }

    public function showEditForm(): void
    {
        $id = $_GET['id'] ?? null;

        $schema = Validator::isAssociative([

            'id' => Validator::isInt()
                ->coerce()
                ->between(1, 2147483647)
                ->required(),
        ]);

        [$valid, $validatedData] = $schema->tryValidate(['id' => $id]);

        if (!$valid) {
            http_response_code(400);
            echo 'Identifiant de partie invalide';
            exit;
        }

        $id = $validatedData['id'];

        try {
            $gameRepository = new GameRepository();
            $game = $gameRepository->findByIdForEdit($id, $_SESSION['id_user']);

            if ($game === false) {
                http_response_code(404);
                echo 'Partie introuvable';
                exit;
            }

            $tagRepository = new TagRepository();
            $universes = $tagRepository->findByCategory('Univers');
            $formats = $tagRepository->findByCategory('Format');
            $difficulties = $tagRepository->findByCategory('Difficulté');
            require dirname(__DIR__, 2) . '/template/template_edit_game.php';
        } catch (\Throwable $exception) {
            error_log($exception->getMessage());
            http_response_code(500);
            echo 'Une erreur interne est survenue.';
            exit;
        }
    }

    public function update(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            header('Allow: POST');
            echo 'Méthode HTTP non autorisée';
            exit;
        }

        $id = $_POST['id_game'] ?? null;

        $schema = Validator::isAssociative([

            'id' => Validator::isInt()
                ->coerce()
                ->between(1, 2147483647)
                ->required(),
        ]);

        [$valid, $validatedData] = $schema->tryValidate(['id' => $id]);

        if (!$valid) {
            http_response_code(400);
            echo 'Identifiant de partie invalide';
            exit;
        }

        $id = $validatedData['id'];

        try {
            $service = new GameService();
            $status = $service->update($_POST, $id, $_SESSION['id_user']);
        } catch (\Throwable $exception) {
            error_log($exception->getMessage());
            $status = 'error';
        }

        if ($status === 'not_found') {
            http_response_code(404);
            echo 'Partie introuvable';
            exit;
        }

        header('Location: index.php?page=edit-game&id=' . $id . '&status=' . $status);
        exit;
    }
}