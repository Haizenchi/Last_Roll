<?php

namespace App\Service;

use App\Repository\UserRepository;
use Lemmon\Validator\Validator;

class LoginService
{
    // Valide et traite les données du formulaire de connexion.
    public function authenticate(array $data): string
    {
        // Définition des règles du schéma de validation et de nettoyage
        // des données du formulaire de connexion avec Lemmon.
        $schema = Validator::isAssociative([
            'nickname' => Validator::isString()->pipe('trim')->between(4, 20)->required(),
            'password' => Validator::isString()->between(6, 24)->required(),
        ]);

        // Vérifie les données du formulaire selon les règles du schéma.
        // $valid indique si la validation a réussi.
        // $validatedData contient les données validées et nettoyées.
        [$valid, $validatedData] = $schema->tryValidate($data);

        // Arrête la connexion si une règle de validation n'est pas respectée.
        if (!$valid) {
            return 'invalid';
        }

        // Récupération des données validées par Lemmon dans des variables
        // individuelles pour leur utilisation dans la suite de la connexion.
        $nickname = $validatedData['nickname'];
        $password = $validatedData['password'];

        // Recherche du compte utilisateur en BDD à partir du pseudo.
        // Arrête la connexion si aucun compte correspondant n'est trouvé.
        $repository = new UserRepository();

        $user = $repository->findByNickname($nickname);

        if ($user === false) {
            return 'invalid_credentials';
        }

        // Vérification du mot de passe saisi à partir du hash stocké en BDD
        // avec la fonction native PHP password_verify().
        // Interruption de la connexion si le mot de passe ne correspond pas.
        $passwordValid = password_verify($password, $user['password']);

        if ($passwordValid === false) {
            return 'invalid_credentials';
        }

        // Régénération de l'identifiant de session pour prévenir
        // les attaques par fixation de session.
        session_regenerate_id(true);

        /* Implementation des tokens CSRF
        $token = random_bytes(32);
        $token = bin2hex($token);
        $_SESSION['csrf_token'] = $token;
        */

        // Enregistrement de l'identifiant de l'utilisateur en session
        // afin de l'identifier lors de ses prochaines requêtes.
        $_SESSION['id_user'] = $user['id_user'];

        return 'success';
    }
}