<?php
declare(strict_types=1);

namespace App\Controller;

use App\Service\AdminUtilisateurService;
use App\Utils\CsrfToken;
use App\Utils\Messages;
use flight\Engine;
use flight\Session;

/**
 * GET  /admin/utilisateurs          list accounts and their roles
 * POST /admin/utilisateurs/@id/role change one account's role
 *
 * Both routes live in the /admin group, so AdminMiddleware already refuses
 * non-administrateurs with a 403 before reaching this controller.
 */
final class AdminUtilisateurController
{
    /** @var Engine */
    private $app;

    /** @var Session */
    private $session;

    /** @var CsrfToken */
    private $csrf;

    /** @var AdminUtilisateurService */
    private $service;

    public function __construct(
        Engine $app,
        Session $session,
        CsrfToken $csrf,
        AdminUtilisateurService $service
    ) {
        $this->app = $app;
        $this->session = $session;
        $this->csrf = $csrf;
        $this->service = $service;
    }

    public function index(): void
    {
        $donnees = $this->service->listerUtilisateursAvecRoles();

        $this->app->render('admin/utilisateurs/index', [
            'page' => 'utilisateurs',
            'utilisateurs' => $donnees['utilisateurs'],
            'roles' => $donnees['roles'],
            'utilisateur_id_actuel' => $this->acteurId(),
            'message' => $this->consommerFlash('flash_success'),
            'erreur' => $this->consommerFlash('flash_error'),
            'csrf_token' => $this->csrf->token($this->session),
        ]);
    }

    /**
     * Only role_id is read from the request: every other field is ignored,
     * so a forged field can never change the target account or the actor.
     *
     * @param string|int $id route segment @id
     */
    public function changerRole($id): void
    {
        $donnees = $this->app->request()->data->getData();
        if (!$this->csrf->verifier($this->session, $this->champTexte($donnees, 'csrf_token'))) {
            $this->app->halt(403, Messages::CSRF_INVALIDE);
            return;
        }

        $roleBrut = $this->champTexte($donnees, 'role_id');
        $nouveauRoleId = ctype_digit($roleBrut) ? (int) $roleBrut : 0;

        $resultat = $this->service->changerRole((int) $id, $nouveauRoleId, $this->acteurId() ?? 0);
        if (!$resultat['ok']) {
            $message = $resultat['erreurs']['role']
                ?? $resultat['erreurs']['general']
                ?? Messages::ROLE_INVALIDE;
            $this->session->set('flash_error', $message);
            $this->app->redirect('/admin/utilisateurs');
            return;
        }

        $this->session->set('flash_success', Messages::ROLE_MODIFIE);
        $this->app->redirect('/admin/utilisateurs');
    }

    private function acteurId(): ?int
    {
        $utilisateur = $this->session->get('utilisateur');

        return is_array($utilisateur) && isset($utilisateur['id']) ? (int) $utilisateur['id'] : null;
    }

    private function consommerFlash(string $cle): ?string
    {
        $valeur = $this->session->get($cle);
        $this->session->delete($cle);

        return is_string($valeur) ? $valeur : null;
    }

    /**
     * @param array<string, mixed> $donnees
     */
    private function champTexte(array $donnees, string $champ): string
    {
        $valeur = $donnees[$champ] ?? '';

        return is_string($valeur) ? $valeur : '';
    }
}
