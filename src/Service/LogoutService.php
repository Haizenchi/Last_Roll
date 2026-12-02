<?php

namespace App\Service;

class LogoutService
{
    // Gère la déconnexion de l'utilisateur.
    public function logout(): void
    {
        // Vérifie que l'utilisateur possède une session authentifiée.
        if (isset($_SESSION['id_user'])) {
            // Récupère le nom du cookie de session.
            $cookieName = session_name();
            // Récupère les paramètres de configuration du cookie de session.
            $cookieParams = session_get_cookie_params();

            // Demande la suppression du cookie de session en définissant
            // une date d'expiration passée et en conservant ses paramètres.
            // Stocke le résultat de l'opération pour détecter un éventuel échec.
            $sc_result = setcookie(
                $cookieName,
                '',
                time() - 3600,
                $cookieParams['path'],
                $cookieParams['domain'],
                $cookieParams['secure'],
                $cookieParams['httponly']
            );

            // Vide les données de session accessibles dans le script courant.
            $_SESSION = [];
            // Détruit les données de session stockées côté serveur
            // et conserve le résultat de l'opération pour vérifier sa réussite.
            $sd_result = session_destroy();

            // Vérifie le résultat des opérations de déconnexion
            // et déclenche une exception si l'une d'elles a échoué.
            if ( $sc_result === false || $sd_result === false ) {
                throw new \RuntimeException('Échec de la déconnexion.');
            }
        }
    }
}