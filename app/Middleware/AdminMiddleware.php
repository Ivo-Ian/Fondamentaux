<?php
declare(strict_types=1);

namespace App\Middleware;

use App\Service\JournalService;
use flight\Engine;
use flight\Session;

final class AdminMiddleware
{
    /** @var Engine */
    private $app;
    /** @var Session */
    private $session;
    /** @var JournalService|null */
    private $journal;

    public function __construct(Engine $app, Session $session, ?JournalService $journal = null)
    {
        $this->app = $app;
        $this->session = $session;
        $this->journal = $journal;
    }

    public function before(array $params): void
    {
        $u = $this->session->get('utilisateur');
        if (!is_array($u) || ($u['role'] ?? '') !== 'administrateur') {
            if ($this->journal !== null) {
                $uid = is_array($u) && isset($u['id']) ? (int) $u['id'] : null;
                $this->journal->enregistrer('refus_acces', null, null, $uid, []);
            }
            $this->app->halt(403);
        }
    }
}
