<?php
session_start();

require dirname(__DIR__) . '/vendor/autoload.php';

use App\Controller\RegistrationController;
use App\Controller\LoginController;
use App\Controller\LogoutController;
use App\Controller\GameController;

$page = $_GET['page'] ?? 'signup';

switch ($page) {
    case 'signup':
        if (isset($_SESSION['id_user'])) 
        {
            header('Location: index.php?page=home');
            exit;
        }
        require dirname(__DIR__) . '/template/template_signup.php';
        break;

    case 'login':
        if (isset($_SESSION['id_user'])) 
        {
            header('Location: index.php?page=home');
            exit;
        }
        require dirname(__DIR__) . '/template/template_login.php';
        break;
    
    case 'faq':
        require dirname(__DIR__) . '/template/template_faq.php';
        break;
    
    case 'home':
        require dirname(__DIR__) . '/template/template_home.php';
        break;

    case 'legal':
        require dirname(__DIR__) . '/template/template_legal.php';
        break;
    
    case 'games':
        $controller = new GameController();
        $controller->showGames();
        break;

    case 'game':
        $controller = new GameController();
        $controller->showGame();
        break;

    case 'create-game':
        if (!isset($_SESSION['id_user'])) 
        {
            header('Location: index.php?page=login');
            exit;
        }
        $controller = new GameController();
        $controller->showCreateForm();
        break;

    case 'edit-game':
        if (!isset($_SESSION['id_user'])) 
        {
            header('Location: index.php?page=login');
            exit;
        }
        $controller = new GameController();
        $controller->showEditForm();
        break;

    case 'register':
        if (isset($_SESSION['id_user'])) 
        {
            header('Location: index.php?page=home');
            exit;
        }
        $controller = new RegistrationController();
        $controller->register();
        break;

    case 'authenticate':
        if (isset($_SESSION['id_user'])) 
        {
            header('Location: index.php?page=home');
            exit;
        }
        $controller = new LoginController();
        $controller->authenticate();
        break;

    case 'store-game':
        if (!isset($_SESSION['id_user'])) 
        {
            header('Location: index.php?page=login');
            exit;
        }
        $controller = new GameController();
        $controller->store();
        break;

    case 'update-game':
        if (!isset($_SESSION['id_user']))
        {
            header('Location: index.php?page=login');
            exit;
        }
        $controller = new GameController();
        $controller->update();
        break;

    case 'logout':
        $controller = new LogoutController();
        $controller->logout();
        break;

    default:
        http_response_code(404);
        echo 'Page introuvable.';
        break;
}
