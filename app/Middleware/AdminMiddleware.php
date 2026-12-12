<?php
declare(strict_types=1);

namespace App\Middleware;

use App\Service\JournalService;
use App\Utils\Messages;
use flight\Engine;
use flight\Session;

/**
 * Restricts /admin/* routes to the 'administrateur' role.
 */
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

    /**
     * @param array<string, mixed> $params
     */
    public function before(array $params): void
    {
        $utilisateur = $this->session->get('utilisateur');

        if (is_array($utilisateur) && ($utilisateur['role'] ?? '') === 'administrateur') {
            return;
        }

        if ($this->journal !== null) {
            $uid = is_array($utilisateur) && isset($utilisateur['id']) ? (int) $utilisateur['id'] : null;
            $this->journal->enregistrer('refus_acces', null, null, $uid, []);
        }

        $this->app->halt(403, Messages::ACCES_REFUSE);
    }
}
