<?php
declare(strict_types=1);

namespace App\Controller;

use App\Service\CorbeilleService;
use App\Utils\CsrfToken;
use App\Utils\Messages;
use flight\Engine;
use flight\Session;

/**
 * Corbeille: soft-deleted clients, products and orders.
 *
 *  - GET  /corbeille : list (gestionnaire / administrateur)
 *  - POST /corbeille/@entite/@id/restaurer : restore (gestionnaire / administrateur)
 *  - POST /corbeille/@entite/@id/supprimer-definitivement : permanent
 *    deletion (administrateur only, dependency checks in CorbeilleService)
 *
 * @entite is the table name: clients, produits or commandes.
 */
final class CorbeilleController
{
    /** @var Engine */
    private $app;

    /** @var Session */
    private $session;

    /** @var CsrfToken */
    private $csrf;

    /** @var CorbeilleService */
    private $service;

    public function __construct(
        Engine $app,
        Session $session,
        CsrfToken $csrf,
        CorbeilleService $service
    ) {
        $this->app = $app;
        $this->session = $session;
        $this->csrf = $csrf;
        $this->service = $service;
    }

    public function index(): void
    {
        if (!$this->exigerGestionnaireOuAdmin()) {
            return;
        }

        $corbeille = $this->service->listerCorbeille();

        $this->app->render('corbeille/index', [
            'page' => 'corbeille',
            'clients' => $corbeille['clients'],
            'produits' => $corbeille['produits'],
            'commandes' => $corbeille['commandes'],
            'peut_supprimer_definitivement' => $this->estAdministrateur(),
            'message' => $this->consommerFlash('flash_success'),
            'erreur' => $this->consommerFlash('flash_error'),
            'csrf_token' => $this->csrf->token($this->session),
        ]);
    }

    /**
     * @param string|int $entite route segment @entite
     * @param string|int $id     route segment @id
     */
    public function restaurer($entite, $id): void
    {
        if (!$this->exigerGestionnaireOuAdmin()) {
            return;
        }

        $entite = (string) $entite;
        if (!in_array($entite, CorbeilleService::ENTITES_AUTORISEES, true)) {
            $this->app->halt(404, Messages::CORBEILLE_ENTITE_INVALIDE);
            return;
        }

        if (!$this->csrfValide()) {
            return;
        }

        $resultat = $this->service->restaurer($entite, (int) $id, $this->acteurId());
        if (!$resultat['ok']) {
            $this->session->set('flash_error', $resultat['erreurs']['general'] ?? Messages::CORBEILLE_INTROUVABLE);
            $this->app->redirect('/corbeille');
            return;
        }

        $messages = [
            'clients' => Messages::CLIENT_RESTORE,
            'produits' => Messages::PRODUIT_RESTAURE,
            'commandes' => Messages::COMMANDE_RESTAUREE,
        ];
        $this->session->set('flash_success', $messages[$entite]);
        $this->app->redirect('/corbeille');
    }

    /**
     * @param string|int $entite route segment @entite
     * @param string|int $id     route segment @id
     */
    public function supprimerDefinitivement($entite, $id): void
    {
        if (!$this->exigerAdministrateur()) {
            return;
        }

        $entite = (string) $entite;
        if (!in_array($entite, CorbeilleService::ENTITES_AUTORISEES, true)) {
            $this->app->halt(404, Messages::CORBEILLE_ENTITE_INVALIDE);
            return;
        }

        if (!$this->csrfValide()) {
            return;
        }

        $resultat = $this->service->supprimerDefinitivement($entite, (int) $id, $this->acteurId());
        if (!$resultat['ok']) {
            $this->session->set('flash_error', $resultat['erreurs']['general'] ?? Messages::CORBEILLE_INTROUVABLE);
            $this->app->redirect('/corbeille');
            return;
        }

        $messages = [
            'clients' => Messages::CLIENT_SUPPRIME_DEFINITIVEMENT,
            'produits' => Messages::PRODUIT_SUPPRIME_DEFINITIVEMENT,
            'commandes' => Messages::COMMANDE_SUPPRIMEE_DEFINITIVEMENT,
        ];
        $this->session->set('flash_success', $messages[$entite]);
        $this->app->redirect('/corbeille');
    }

    private function csrfValide(): bool
    {
        $donnees = $this->app->request()->data->getData();
        if (!$this->csrf->verifier($this->session, $this->champTexte($donnees, 'csrf_token'))) {
            $this->app->halt(403, Messages::CSRF_INVALIDE);
            return false;
        }

        return true;
    }

    private function exigerGestionnaireOuAdmin(): bool
    {
        if (!$this->exigerConnecte()) {
            return false;
        }

        if (!$this->estGestionnaireOuAdmin()) {
            $this->app->halt(403, Messages::ACCES_REFUSE);
            return false;
        }

        return true;
    }

    private function exigerAdministrateur(): bool
    {
        if (!$this->exigerConnecte()) {
            return false;
        }

        if (!$this->estAdministrateur()) {
            $this->app->halt(403, Messages::ACCES_REFUSE);
            return false;
        }

        return true;
    }

    private function exigerConnecte(): bool
    {
        if (!is_array($this->session->get('utilisateur'))) {
            $this->app->redirect('/connexion');
            return false;
        }

        return true;
    }

    private function estGestionnaireOuAdmin(): bool
    {
        return in_array($this->roleActuel(), ['gestionnaire', 'administrateur'], true);
    }

    private function estAdministrateur(): bool
    {
        return $this->roleActuel() === 'administrateur';
    }

    private function roleActuel(): string
    {
        $utilisateur = $this->session->get('utilisateur');
        if (!is_array($utilisateur)) {
            return '';
        }

        return isset($utilisateur['role']) && is_string($utilisateur['role']) ? $utilisateur['role'] : '';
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
