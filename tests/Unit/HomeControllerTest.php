<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Controller\HomeController;
use App\Repository\TableauDeBordRepository;
use flight\database\SimplePdo;
use flight\Engine;
use flight\Session;
use PHPUnit\Framework\TestCase;

final class HomeControllerTest extends TestCase
{
    /**
     * @param array<string, mixed> $donnees
     */
    private function creerSession(array $donnees = []): Session
    {
        $session = new Session(['test_mode' => true, 'save_path' => sys_get_temp_dir()]);

        foreach ($donnees as $cle => $valeur) {
            $session->set($cle, $valeur);
        }

        return $session;
    }

    private function creerDepot(): TableauDeBordRepository
    {
        $db = new SimplePdo('sqlite::memory:');
        $db->exec('CREATE TABLE clients (id INTEGER PRIMARY KEY, supprime_le TEXT)');
        $db->exec(
            'CREATE TABLE produits (
                id INTEGER PRIMARY KEY, stock INTEGER NOT NULL,
                seuil_alerte INTEGER NOT NULL, supprime_le TEXT
            )'
        );
        $db->exec('CREATE TABLE commandes (id INTEGER PRIMARY KEY, supprime_le TEXT)');
        $db->exec(
            'CREATE TABLE vue_totaux_commandes (
                commande_id INTEGER, statut TEXT, total REAL, supprime_le TEXT
            )'
        );

        return new TableauDeBordRepository($db);
    }

    public function testVisiteurEstRedirigeVersLaConnexion(): void
    {
        // redirect() is a mapped Engine method (via __call), not a real method
        $app = $this->getMockBuilder(Engine::class)
            ->disableOriginalConstructor()
            ->addMethods(['redirect'])
            ->getMock();

        $app->expects($this->once())
            ->method('redirect')
            ->with('/connexion');

        $controller = new HomeController($app, $this->creerSession(), $this->creerDepot());
        $controller->index();
    }

    public function testUtilisateurConnecteVoitLeTableauDeBord(): void
    {
        $app = $this->getMockBuilder(Engine::class)
            ->disableOriginalConstructor()
            ->addMethods(['render'])
            ->getMock();

        $app->expects($this->once())
            ->method('render')
            ->with(
                'accueil/index',
                $this->callback(static function (array $data): bool {
                    $indicateurs = $data['indicateurs'] ?? null;

                    return isset($data['page'], $data['utilisateur'], $data['peut_voir_ca'])
                        && $data['page'] === 'accueil'
                        && $data['peut_voir_ca'] === false
                        && is_array($indicateurs)
                        && ($indicateurs['clients'] ?? null) === 0
                        && ($indicateurs['commandes'] ?? null) === 0;
                })
            );

        $session = $this->creerSession([
            'utilisateur' => [
                'id' => 1,
                'nom' => 'Lala',
                'email' => 'lala@papeterie.test',
                'role_id' => 1,
                'role' => 'utilisateur',
            ],
        ]);

        $controller = new HomeController($app, $session, $this->creerDepot());
        $controller->index();
    }
}
