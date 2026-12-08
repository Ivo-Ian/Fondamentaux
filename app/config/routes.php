<?php

/**
 * Application routes.
 *
 * @var \flight\net\Router $router
 * @var \flight\Engine $app
 * @var \App\Utils\Config $config
 */

use App\Controller\ConnexionController;
use App\Controller\HomeController;
use App\Controller\InscriptionController;
use App\Controller\PostController;
use App\Middleware\SecurityHeadersMiddleware;
use App\Utils\DatabaseFactory;
use flight\net\Router;

$router->group('', function (Router $router) use ($config) {
    $router->get('/', [HomeController::class, 'index']);

    // Posts and auth require SimplePdo. Skip when DB is disabled.
    if (DatabaseFactory::isEnabled($config)) {
        $router->get('/inscription', [InscriptionController::class, 'afficherFormulaire']);
        $router->post('/inscription', [InscriptionController::class, 'traiterInscription']);

        $router->get('/connexion', [ConnexionController::class, 'afficherFormulaire']);
        $router->post('/connexion', [ConnexionController::class, 'traiterConnexion']);
        $router->post('/deconnexion', [ConnexionController::class, 'deconnecter']);

        $router->get('/posts', [PostController::class, 'index']);
        $router->get('/posts/@id:[0-9]+', [PostController::class, 'show']);

        $router->group('/api', function (Router $router) {
            $router->get('/posts', [PostController::class, 'apiIndex']);
            $router->get('/posts/@id:[0-9]+', [PostController::class, 'apiShow']);
        });
    }
}, [SecurityHeadersMiddleware::class]);
