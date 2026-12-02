<?php
namespace App\Controller;

use App\Service\LoginService;

class LoginController
{

    // Coordonne le processus de connexion et redirige
    // l'utilisateur selon le résultat de l'authentification.
    public function authenticate(): void
    {
        // Vérification de la méthode HTTP utilisée pour la requête.
        // Si la requête n'est pas de type POST, redirection vers
        // la page de connexion et arrêt de l'exécution du script.
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=login');
            exit;
        }

        // Transmission des données du formulaire au service de connexion
        // et récupération du statut de l'authentification.
        // En cas d'exception, journalisation de l'erreur côté serveur
        // et attribution d'un statut d'erreur générique.
        try {
            $service = new LoginService();
            $status = $service->authenticate($_POST);
        } catch (\Exception $exception) {
            error_log($exception->getMessage());
            $status = 'error';
        }

        // Redirection vers la page d'accueil si l'authentification réussit.
        if ($status === 'success') {
            header('Location: index.php?page=home');
            exit;
        }
        
        // En cas d'échec, redirection vers la page de connexion
        // avec transmission du statut dans l'URL.
        header('Location: index.php?page=login&status=' . $status);
        exit;
    }
}