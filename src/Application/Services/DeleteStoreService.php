<?php

namespace App\Application\Services;

use App\Domain\Repository\StoreRepositoryInterface;
use App\Application\Logger\LoggerInterface;


class DeleteStoreService
{
    public function __construct(
        private StoreRepositoryInterface $repository,
        private \PDO $pdo,
        private LoggerInterface $logger
    ) {}

    public function execute(int $id): void
    {
        try {
            $this->pdo->beginTransaction();
            $this->logger->info("Tentative de supression du magasin", ['id' => $id]);
            
            // On vérifie si le magasin existe avant de supprimer
            $store = $this->repository->findById($id);
            
            if (!$store) {
                throw new \Exception("Magasin introuvable, suppression impossible.");
            }


            $this->repository->delete($id);
            $this->pdo->commit();
            $this->logger->info("Magasin supprimé", ['id' => $id]);

        } catch (\Exception $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            $this->logger->error("Suppression magasin échouée", [
                'id' => $id,
                'error' => $e->getMessage(), 
                'file' => $e->getFile(),    
                'line' => $e->getLine()     
            ]);
            throw $e;
        }
    }
}