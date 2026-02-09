<?php

namespace App\Application\Services;

use App\Domain\Repository\StoreRepositoryInterface;
use App\Application\Logger\LoggerInterface;

class GetStoresService
{
    public function __construct(
        private StoreRepositoryInterface $repository
    ) {}

    /**
     * @param array|null $filters Tableau associatif ['nom_du_champ' => 'valeur']
     */
    public function execute(?array $filters = null): array
    {
        // Si on a des filtres, on appelle la nouvelle méthode du repo
        if (!empty($filters)) {
            return $this->repository->search($filters);
        }

        // Sinon, on liste tout par défaut
        return $this->repository->findAll();
    }
}