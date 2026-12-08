<?php

declare(strict_types=1);

namespace App\Controller;

use App\Repository\TableauDeBordRepository;
use flight\Engine;
use flight\Session;

/**
 * GET / — visitor entry point and dashboard.
 *
 * A visitor (no session user) is sent to the login page; a connected user
 * gets the dashboard.
 */
final class HomeController
{
    /** @var Engine */
    private $app;

    /** @var Session */
    private $session;

    /** @var TableauDeBordRepository */
    private $tableauDeBord;

    public function __construct(Engine $app, Session $session, TableauDeBordRepository $tableauDeBord)
    {
        $this->app = $app;
        $this->session = $session;
        $this->tableauDeBord = $tableauDeBord;
    }

    public function index(): void
    {
        $utilisateur = $this->session->get('utilisateur');

        if (!is_array($utilisateur)) {
            $this->app->render('landing/index', [
                'title' => 'Papeterie — Gestion simple de votre papeterie',
            ]);
            return;
        }

        $role = isset($utilisateur['role']) && is_string($utilisateur['role']) ? $utilisateur['role'] : '';

        $this->app->render('accueil/index', [
            'page' => 'accueil',
            'utilisateur' => $utilisateur,
            'indicateurs' => $this->tableauDeBord->indicateurs(),
            'peut_voir_ca' => in_array($role, ['gestionnaire', 'administrateur'], true),
        ]);
    }
}
