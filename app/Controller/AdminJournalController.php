<?php
declare(strict_types=1);

namespace App\Controller;

use App\Service\JournalService;
use flight\Engine;
use flight\Session;

final class AdminJournalController
{
    /** @var Engine */
    private $app;
    /** @var Session */
    private $session;
    /** @var JournalService */
    private $journal;

    public function __construct(Engine $app, Session $session, JournalService $journal)
    {
        $this->app = $app;
        $this->session = $session;
        $this->journal = $journal;
    }

    public function index(): void
    {
        $page = (int) ($this->app->request()->query['page'] ?? 1);
        if ($page < 1) {
            $page = 1;
        }
        $parPage = 20;
        $filtres = [];
        $typeId = $this->app->request()->query['type_action_id'] ?? null;
        if (is_numeric($typeId)) {
            $filtres['type_action_id'] = (int) $typeId;
        }
        $entite = $this->app->request()->query['entite'] ?? null;
        if (is_string($entite) && $entite !== '') {
            $filtres['entite'] = $entite;
        }
        $utilisateurId = $this->app->request()->query['utilisateur_id'] ?? null;
        if (is_numeric($utilisateurId)) {
            $filtres['utilisateur_id'] = (int) $utilisateurId;
        }
        $dateDebut = $this->app->request()->query['date_debut'] ?? null;
        if (is_string($dateDebut) && $dateDebut !== '') {
            $filtres['date_debut'] = $dateDebut;
        }
        $dateFin = $this->app->request()->query['date_fin'] ?? null;
        if (is_string($dateFin) && $dateFin !== '') {
            $filtres['date_fin'] = $dateFin;
        }
        $total = $this->journal->compter($filtres);
        $items = $this->journal->lister($filtres, $parPage, ($page - 1) * $parPage);
        $this->app->render('admin/journal/index', [
            'items' => $items,
            'types' => $this->journal->listerTypesAction(),
            'page' => $page,
            'total' => $total,
            'parPage' => $parPage,
            'filtres' => $filtres,
        ]);
    }
}
