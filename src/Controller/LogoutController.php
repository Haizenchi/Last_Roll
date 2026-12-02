<?php

namespace App\Controller;

use App\Service\LogoutService;

class LogoutController
{
    // Contrôle et orchestre la déconnexion de l'utilisateur.
    public function logout(): void
    {
        // Autorise uniquement les requêtes HTTP POST pour la déconnexion.
        // Redirige vers l'accueil si la méthode utilisée est incorrecte.
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=home');
            exit;
        }

        /* Protection CSRF temporairement désactivée.

        // Vérifie la présence des tokens CSRF dans la session
        // et dans les données transmises par le formulaire.
        if (!isset($_SESSION['csrf_token']) || !isset($_POST['csrf_token'])) {
            $status = 'error';
            header('Location: index.php?page=home&status=' . $status);
            exit;
        }

        // Vérifie que les deux tokens sont des chaînes de caractères.
        if (!is_string($_SESSION['csrf_token']) || !is_string($_POST['csrf_token'])) {
            $status = 'error';
            header('Location: index.php?page=home&status=' . $status);
            exit;
        }

        // Compare les deux tokens pour vérifier la validité de la requête.
        if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
            $status = 'error';
            header('Location: index.php?page=home&status=' . $status);
            exit;
        }
        */

        try {
            // Instancie le service chargé de la déconnexion.
            $service = new LogoutService();

            // Délègue le traitement de la déconnexion au service.
            $service->logout();

            // Définit le statut de réussite en l'absence d'exception.
            $status = 'success';

        } catch (\Exception $exception) {

            // Enregistre le message de l'exception dans le journal PHP.
            error_log($exception->getMessage());

            // Définit le statut d'échec de la déconnexion.
            $status = 'error';

            // Redirige l'utilisateur vers l'accueil avec le statut d'erreur
            // et interrompt l'exécution du script.
            header('Location: index.php?page=home&status=' . $status);
            exit;
        }

        // Redirige l'utilisateur vers l'accueil avec le statut de réussite
        // et termine l'exécution du script.
        header('Location: index.php?page=home&status=' . $status);
        exit;
    }
}