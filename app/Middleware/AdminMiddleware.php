<?php
declare(strict_types=1);

namespace App\Middleware;

use flight\Engine;
use flight\Session;

final class AdminMiddleware
{
    /** @var Engine */
    private $app;
    /** @var Session */
    private $session;

    public function __construct(Engine $app, Session $session)
    {
        $this->app = $app;
        $this->session = $session;
    }

    public function before(array $params): void
    {
        $u = $this->session->get('utilisateur');
        if (!is_array($u) || ($u['role'] ?? '') !== 'administrateur') {
            $this->app->halt(403);
        }
    }
}
