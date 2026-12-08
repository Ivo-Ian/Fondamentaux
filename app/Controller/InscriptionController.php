<?php

declare(strict_types=1);

namespace App\Controller;

use App\Service\InscriptionService;
use App\Utils\CsrfToken;
use App\Utils\Messages;
use flight\Engine;
use flight\Session;

/**
 * GET /inscription  → show the form
 * POST /inscription → validate, create the account, redirect or re-render
 */
final class InscriptionController
{
    /** @var Engine */
    private $app;

    /** @var InscriptionService */
    private $service;

    /** @var Session */
    private $session;

    /** @var CsrfToken */
    private $csrf;

    public function __construct(
        Engine $app,
        InscriptionService $service,
        Session $session,
        CsrfToken $csrf
    ) {
        $this->app = $app;
        $this->service = $service;
        $this->session = $session;
        $this->csrf = $csrf;
    }

    /**
     * GET /inscription
     */
    public function afficherFormulaire(): void
    {
        $this->rendreFormulaire();
    }

    /**
     * POST /inscription
     */
    public function traiterInscription(): void
    {
        $donnees = $this->app->request()->data->getData();

        if (!$this->csrf->verifier($this->session, $this->champTexte($donnees, 'csrf_token'))) {
            $this->app->halt(403, Messages::CSRF_INVALIDE);
            return;
        }

        $resultat = $this->service->inscrire($donnees);

        if ($resultat['ok']) {
            $this->session->set('flash_success', Messages::INSCRIPTION_SUCCES);
            $this->app->redirect('/connexion');
            return;
        }

        // Re-render with errors. Passwords are never sent back to the view.
        $this->rendreFormulaire($resultat['erreurs'], [
            'nom' => $this->champTexte($donnees, 'nom'),
            'email' => $this->champTexte($donnees, 'email'),
        ]);
    }

    /**
     * @param array<string, string> $erreurs field => message
     * @param array<string, string> $valeurs safe values to pre-fill
     */
    private function rendreFormulaire(array $erreurs = [], array $valeurs = []): void
    {
        $this->app->render('inscription/index', [
            'erreurs' => $erreurs,
            'valeurs' => $valeurs,
            'csrf_token' => $this->csrf->token($this->session),
        ]);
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
