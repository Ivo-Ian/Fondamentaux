<?php

declare(strict_types=1);

namespace App\Controller;

use App\Service\MotDePasseOublieService;
use App\Utils\CsrfToken;
use App\Utils\Messages;
use flight\Engine;
use flight\Session;

/**
 * GET  /mot-de-passe-oublie → e-mail form
 * POST /mot-de-passe-oublie → request a reset link (same answer for every account)
 */
final class MotDePasseOublieController
{
    /** @var Engine */
    private $app;

    /** @var MotDePasseOublieService */
    private $service;

    /** @var Session */
    private $session;

    /** @var CsrfToken */
    private $csrf;

    public function __construct(
        Engine $app,
        MotDePasseOublieService $service,
        Session $session,
        CsrfToken $csrf
    ) {
        $this->app = $app;
        $this->service = $service;
        $this->session = $session;
        $this->csrf = $csrf;
    }

    public function afficherFormulaire(): void
    {
        $this->rendre('', null, $this->consommerFlash('flash_success'), $this->consommerFlash('flash_error'));
    }

    public function envoyerLien(): void
    {
        $donnees = $this->app->request()->data->getData();

        if (!$this->csrf->verifier($this->session, $this->champTexte($donnees, 'csrf_token'))) {
            $this->app->halt(403, Messages::CSRF_INVALIDE);
            return;
        }

        $email = $this->champTexte($donnees, 'email');
        $ip = $this->adresseIp();

        $resultat = $this->service->demander($email, $ip);

        if ($resultat['ok']) {
            // Neutral message: never reveal whether the account exists.
            $this->session->set('flash_success', Messages::MOT_DE_PASSE_OUBLIE_DEMANDE);
            $this->app->redirect('/mot-de-passe-oublie');
            return;
        }

        $this->rendre($email, $resultat['erreur'], null, null);
    }

    private function rendre(string $email, ?string $erreur, ?string $message, ?string $flashErreur): void
    {
        $this->app->render('mot_de_passe_oublie/index', [
            'email' => $email,
            'erreur' => $erreur ?? $flashErreur,
            'message' => $message,
            'csrf_token' => $this->csrf->token($this->session),
        ]);
    }

    private function adresseIp(): string
    {
        $request = $this->app->request();
        $ip = isset($request->ip) ? $request->ip : '';

        return is_string($ip) ? $ip : '';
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
