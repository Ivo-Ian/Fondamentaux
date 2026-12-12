<?php
declare(strict_types=1);

namespace App\Service;

use App\Repository\ClientRepository;
use App\Repository\CommandeRepository;
use App\Repository\ProduitRepository;
use App\Utils\Messages;

/**
 * Corbeille (trash) business logic for soft-deleted clients, products and orders.
 *
 * Restoring is open to gestionnaire / administrateur; permanent deletion is
 * reserved to administrateur (enforced by the controller) and refused when
 * the row is still referenced:
 *  - a client with orders cannot be deleted (commandes.client_id, no cascade);
 *  - a product on order lines cannot be deleted (lignes_commande.produit_id,
 *    no cascade);
 *  - an order is deleted with its lines (ON DELETE CASCADE in the schema).
 * Every successful restore / permanent deletion is journalled.
 */
final class CorbeilleService
{
    /** @var list<string> */
    public const ENTITES_AUTORISEES = ['clients', 'produits', 'commandes'];

    /** @var ClientRepository */
    private $clients;

    /** @var ProduitRepository */
    private $produits;

    /** @var CommandeRepository */
    private $commandes;

    /** @var JournalService */
    private $journal;

    public function __construct(
        ClientRepository $clients,
        ProduitRepository $produits,
        CommandeRepository $commandes,
        JournalService $journal
    ) {
        $this->clients = $clients;
        $this->produits = $produits;
        $this->commandes = $commandes;
        $this->journal = $journal;
    }

    /**
     * @return array{
     *     clients: list<array{id: int, nom: string, prenom: string|null, email: string|null, telephone: string|null, cree_le: string, supprime_le: string, nb_commandes: int}>,
     *     produits: list<array{id: int, reference: string, nom: string, categorie_nom: string, supprime_le: string, nb_lignes: int}>,
     *     commandes: list<array{id: int, client_id: int, client_nom: string, statut: string, date_commande: string, supprime_le: string, nb_lignes: int}>
     * }
     */
    public function listerCorbeille(): array
    {
        return [
            'clients' => $this->clients->listerClientsSupprimes(),
            'produits' => $this->produits->listerProduitsSupprimes(),
            'commandes' => $this->commandes->listerCommandesSupprimees(),
        ];
    }

    /**
     * @return array{ok: bool, erreurs: array<string, string>}
     */
    public function restaurer(string $entite, int $id, ?int $utilisateurId): array
    {
        if (!in_array($entite, self::ENTITES_AUTORISEES, true)) {
            return ['ok' => false, 'erreurs' => ['general' => Messages::CORBEILLE_ENTITE_INVALIDE]];
        }

        if ($this->trouverSupprime($entite, $id) === null) {
            return ['ok' => false, 'erreurs' => ['general' => Messages::CORBEILLE_INTROUVABLE]];
        }

        $fait = false;
        if ($entite === 'clients') {
            $fait = $this->clients->restaurerClient($id);
        } elseif ($entite === 'produits') {
            $fait = $this->produits->restaurerProduit($id);
        } else {
            $fait = $this->commandes->restaurerCommande($id);
        }

        if (!$fait) {
            return ['ok' => false, 'erreurs' => ['general' => Messages::CORBEILLE_INTROUVABLE]];
        }

        $this->journal->enregistrer('restauration', $entite, $id, $utilisateurId, []);

        return ['ok' => true, 'erreurs' => []];
    }

    /**
     * Permanent deletion. The entite must currently be in the corbeille
     * (supprime_le IS NOT NULL): active rows can never be hard-deleted here.
     *
     * @return array{ok: bool, erreurs: array<string, string>}
     */
    public function supprimerDefinitivement(string $entite, int $id, ?int $utilisateurId): array
    {
        if (!in_array($entite, self::ENTITES_AUTORISEES, true)) {
            return ['ok' => false, 'erreurs' => ['general' => Messages::CORBEILLE_ENTITE_INVALIDE]];
        }

        if ($this->trouverSupprime($entite, $id) === null) {
            return ['ok' => false, 'erreurs' => ['general' => Messages::CORBEILLE_INTROUVABLE]];
        }

        if ($entite === 'clients' && $this->clients->compterCommandes($id) > 0) {
            return ['ok' => false, 'erreurs' => ['general' => Messages::CORBEILLE_CLIENT_AVEC_COMMANDES]];
        }

        if ($entite === 'produits' && $this->produits->compterLignesCommande($id) > 0) {
            return ['ok' => false, 'erreurs' => ['general' => Messages::CORBEILLE_PRODUIT_AVEC_LIGNES]];
        }

        $fait = false;
        if ($entite === 'clients') {
            $fait = $this->clients->supprimerDefinitivementClient($id);
        } elseif ($entite === 'produits') {
            $fait = $this->produits->supprimerDefinitivementProduit($id);
        } else {
            $fait = $this->commandes->supprimerDefinitivementCommande($id);
        }

        if (!$fait) {
            return ['ok' => false, 'erreurs' => ['general' => Messages::CORBEILLE_INTROUVABLE]];
        }

        $this->journal->enregistrer('suppression', $entite, $id, $utilisateurId, ['mode' => 'definitive']);

        return ['ok' => true, 'erreurs' => []];
    }

    /**
     * @return array<string, mixed>|null
     */
    private function trouverSupprime(string $entite, int $id): ?array
    {
        if ($entite === 'clients') {
            return $this->clients->trouverClientSupprime($id);
        }
        if ($entite === 'produits') {
            return $this->produits->trouverProduitSupprime($id);
        }

        return $this->commandes->trouverCommandeSupprimee($id);
    }
}
