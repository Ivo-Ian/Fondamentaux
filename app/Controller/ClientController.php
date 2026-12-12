<?php
declare(strict_types=1);

namespace App\Controller;

use App\Repository\ClientRepository;
use App\Service\ClientService;
use App\Service\JournalService;
use App\Utils\CsrfToken;
use App\Utils\Messages;
use flight\Engine;
use flight\Session;

final class ClientController
{
    /** @var Engine */
    private $app;
    /** @var ClientRepository */
    private $depot;
    /** @var ClientService */
    private $service;
    /** @var Session */
    private $session;
    /** @var CsrfToken */
    private $csrf;
    /** @var JournalService */
    private $journal;

    public function __construct(Engine $app, ClientRepository $depot, ClientService $service, Session $session, CsrfToken $csrf, JournalService $journal)
    {
        $this->app = $app;
        $this->depot = $depot;
        $this->service = $service;
        $this->session = $session;
        $this->csrf = $csrf;
        $this->journal = $journal;
    }

    public function lister(): void
    {
        if (!$this->exigerConnecte()) {
            return;
        }
        $succes = $this->consommerFlash('flash_success');
        $erreur = $this->consommerFlash('flash_error');
        $this->app->render('clients/index', [
            'page' => 'clients',
            'clients' => $this->depot->listerClients(),
            'message' => $succes,
            'erreur' => $erreur,
            'csrf_token' => $this->csrf->token($this->session),
        ]);
    }

    public function afficherDetail($id): void
    {
        if (!$this->exigerConnecte()) {
            return;
        }
        $client = $this->depot->trouverClient((int) $id);
        if ($client === null) {
            $this->app->halt(404, Messages::CLIENT_INTROUVABLE);
            return;
        }
        $this->app->render('clients/detail', [
            'page' => 'clients',
            'client' => $client,
            'nb_commandes' => $this->depot->compterCommandes((int) $id),
            'csrf_token' => $this->csrf->token($this->session),
        ]);
    }

    public function afficherFormulaireCreation(): void
    {
        if (!$this->exigerConnecte()) {
            return;
        }
        $this->app->render('clients/formulaire', [
            'page' => 'clients',
            'mode' => 'creation',
            'client_id' => null,
            'erreurs' => [],
            'valeurs' => ['nom' => '', 'prenom' => '', 'email' => '', 'telephone' => '', 'adresse' => ''],
            'csrf_token' => $this->csrf->token($this->session),
        ]);
    }

    public function creer(): void
    {
        if (!$this->exigerConnecte()) {
            return;
        }
        $donnees = $this->app->request()->data->getData();
        if (!$this->csrf->verifier($this->session, $this->champTexte($donnees, 'csrf_token'))) {
            $this->app->halt(403, Messages::CSRF_INVALIDE);
            return;
        }
        $utilisateur = $this->session->get('utilisateur');
        $utilisateurId = is_array($utilisateur) && isset($utilisateur['id']) ? (int) $utilisateur['id'] : null;

        $resultat = $this->service->creerClient($donnees, $utilisateurId);
        if ($resultat['ok']) {
            $this->session->set('flash_success', Messages::CLIENT_CREE);
            $this->app->redirect('/clients');
            return;
        }
        $this->app->render('clients/formulaire', [
            'page' => 'clients',
            'mode' => 'creation',
            'client_id' => null,
            'erreurs' => $resultat['erreurs'],
            'valeurs' => [
                'nom' => $this->champTexte($donnees, 'nom'),
                'prenom' => $this->champTexte($donnees, 'prenom'),
                'email' => $this->champTexte($donnees, 'email'),
                'telephone' => $this->champTexte($donnees, 'telephone'),
                'adresse' => $this->champTexte($donnees, 'adresse'),
            ],
            'csrf_token' => $this->csrf->token($this->session),
        ]);
    }

    /**
     * @param string|int $id
     */
    public function afficherFormulaireModification($id): void
    {
        if (!$this->exigerConnecte()) {
            return;
        }
        $client = $this->depot->trouverClient((int) $id);
        if ($client === null) {
            $this->app->halt(404, Messages::CLIENT_INTROUVABLE);
            return;
        }
        $this->app->render('clients/formulaire', [
            'page' => 'clients',
            'mode' => 'modification',
            'client_id' => $client['id'],
            'erreurs' => [],
            'valeurs' => [
                'nom' => $client['nom'],
                'prenom' => $client['prenom'] ?? '',
                'email' => $client['email'] ?? '',
                'telephone' => $client['telephone'] ?? '',
                'adresse' => $client['adresse'] ?? '',
            ],
            'csrf_token' => $this->csrf->token($this->session),
        ]);
    }

    /**
     * @param string|int $id
     */
    public function modifier($id): void
    {
        if (!$this->exigerConnecte()) {
            return;
        }
        $clientId = (int) $id;
        if ($this->depot->trouverClient($clientId) === null) {
            $this->app->halt(404, Messages::CLIENT_INTROUVABLE);
            return;
        }
        $donnees = $this->app->request()->data->getData();
        if (!$this->csrf->verifier($this->session, $this->champTexte($donnees, 'csrf_token'))) {
            $this->app->halt(403, Messages::CSRF_INVALIDE);
            return;
        }
        $resultat = $this->service->modifierClient($clientId, $donnees);
        if ($resultat['ok']) {
            $this->session->set('flash_success', Messages::CLIENT_MODIFIE);
            $this->app->redirect('/clients');
            return;
        }
        $this->app->render('clients/formulaire', [
            'page' => 'clients',
            'mode' => 'modification',
            'client_id' => $clientId,
            'erreurs' => $resultat['erreurs'],
            'valeurs' => [
                'nom' => $this->champTexte($donnees, 'nom'),
                'prenom' => $this->champTexte($donnees, 'prenom'),
                'email' => $this->champTexte($donnees, 'email'),
                'telephone' => $this->champTexte($donnees, 'telephone'),
                'adresse' => $this->champTexte($donnees, 'adresse'),
            ],
            'csrf_token' => $this->csrf->token($this->session),
        ]);
    }

    /**
     * @param string|int $id
     */
    public function supprimer($id): void
    {
        if (!$this->exigerConnecte()) {
            return;
        }
        $donnees = $this->app->request()->data->getData();
        if (!$this->csrf->verifier($this->session, $this->champTexte($donnees, 'csrf_token'))) {
            $this->app->halt(403, Messages::CSRF_INVALIDE);
            return;
        }
        $clientId = (int) $id;
        if ($this->depot->trouverClient($clientId) === null) {
            $this->app->halt(404, Messages::CLIENT_INTROUVABLE);
            return;
        }
        $resultatSuppression = $this->service->supprimerClient($clientId);
        if ($resultatSuppression['ok']) {
            $utilisateur = $this->session->get('utilisateur');
            $utilisateurId = is_array($utilisateur) && isset($utilisateur['id']) ? (int) $utilisateur['id'] : null;
            $this->journal->enregistrer('suppression', 'clients', $clientId, $utilisateurId, []);
        }
        $this->session->set('flash_success', Messages::CLIENT_SUPPRIME);
        $this->app->redirect('/clients');
    }

    private function exigerConnecte(): bool
    {
        $utilisateur = $this->session->get('utilisateur');
        if (!is_array($utilisateur)) {
            $this->app->redirect('/connexion');
            return false;
        }
        return true;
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
