<?php
declare(strict_types=1);

namespace App\Service;

use App\Repository\JournalRepository;

final class JournalService
{
    /** @var JournalRepository */
    private $repo;

    public function __construct(JournalRepository $repo)
    {
        $this->repo = $repo;
    }

    public function enregistrer(string $type, ?string $entite, ?int $entiteId, ?int $utilisateurId, array $details = []): void
    {
        $typeId = null;
        foreach ($this->repo->listerTypesAction() as $t) {
            if ($t['libelle'] === $type) {
                $typeId = $t['id'];
                break;
            }
        }
        if ($typeId === null) {
            return;
        }
        $json = $details === [] ? null : json_encode($details, JSON_UNESCAPED_UNICODE);
        $this->repo->enregistrer($utilisateurId, $typeId, $entite, $entiteId, $json);
    }

    public function lister(array $filtres = [], int $limite = 20, int $decalage = 0): array
    {
        return $this->repo->lister($filtres, $limite, $decalage);
    }

    public function compter(array $filtres = []): int
    {
        return $this->repo->compter($filtres);
    }

    public function listerTypesAction(): array
    {
        return $this->repo->listerTypesAction();
    }
}
