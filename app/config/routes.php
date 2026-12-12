<?php

/**
 * Application routes.
 *
 * @var \flight\net\Router $router
 * @var \flight\Engine $app
 * @var \App\Utils\Config $config
 */

use App\Controller\AdminJournalController;
use App\Controller\AdminUtilisateurController;
use App\Controller\ClientController;
use App\Controller\CorbeilleController;
use App\Controller\CategorieController;
use App\Controller\ConnexionController;
use App\Controller\HomeController;
use App\Controller\InscriptionController;
use App\Controller\PostController;
use App\Controller\ProduitController;
use App\Middleware\AdminMiddleware;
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

        $router->get('/categories', [CategorieController::class, 'lister']);
        $router->get('/categories/nouveau', [CategorieController::class, 'afficherFormulaireCreation']);
        $router->post('/categories', [CategorieController::class, 'creer']);
        $router->get('/categories/@id:[0-9]+/modifier', [CategorieController::class, 'afficherFormulaireModification']);
        $router->post('/categories/@id:[0-9]+/modifier', [CategorieController::class, 'modifier']);
        $router->post('/categories/@id:[0-9]+/supprimer', [CategorieController::class, 'supprimer']);

        $router->get('/clients', [ClientController::class, 'lister']);
        $router->get('/clients/@id:[0-9]+', [ClientController::class, 'afficherDetail']);
        $router->get('/clients/creer', [ClientController::class, 'afficherFormulaireCreation']);
        $router->post('/clients/creer', [ClientController::class, 'creer']);
        $router->get('/clients/@id:[0-9]+/modifier', [ClientController::class, 'afficherFormulaireModification']);
        $router->post('/clients/@id:[0-9]+/modifier', [ClientController::class, 'modifier']);
        $router->post('/clients/@id:[0-9]+/supprimer', [ClientController::class, 'supprimer']);

        $router->get('/produits', [ProduitController::class, 'lister']);
        $router->get('/produits/nouveau', [ProduitController::class, 'afficherFormulaireCreation']);
        $router->post('/produits', [ProduitController::class, 'creer']);
        $router->get('/produits/@id:[0-9]+/modifier', [ProduitController::class, 'afficherFormulaireModification']);
        $router->post('/produits/@id:[0-9]+/modifier', [ProduitController::class, 'modifier']);
        $router->post('/produits/@id:[0-9]+/supprimer', [ProduitController::class, 'supprimer']);

        // Corbeille : rôle vérifié dans CorbeilleController
        // (gestionnaire/administrateur ; suppression définitive : administrateur).
        $router->get('/corbeille', [CorbeilleController::class, 'index']);
        $router->post('/corbeille/@entite:[a-z]+/@id:[0-9]+/restaurer', [CorbeilleController::class, 'restaurer']);
        $router->post('/corbeille/@entite:[a-z]+/@id:[0-9]+/supprimer-definitivement', [CorbeilleController::class, 'supprimerDefinitivement']);

        $router->group('/api', function (Router $router) {
            $router->get('/posts', [PostController::class, 'apiIndex']);
            $router->get('/posts/@id:[0-9]+', [PostController::class, 'apiShow']);
        });
        $router->group('/admin', function (Router $router) {
            $router->get('/journal', [AdminJournalController::class, 'index']);
            $router->get('/utilisateurs', [AdminUtilisateurController::class, 'index']);
            $router->post('/utilisateurs/@id:[0-9]+/role', [AdminUtilisateurController::class, 'changerRole']);
        }, [AdminMiddleware::class]);
    }
}, [SecurityHeadersMiddleware::class]);
