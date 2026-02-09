<?php

namespace App\Application\Services;

use App\Domain\Entity\Store;
use App\Domain\Repository\StoreRepositoryInterface;
use App\Application\DTO\CreateStoreDTO;
use App\Application\Logger\LoggerInterface;

class CreateStoreService
{
    /**
     * On injecte l'interface du Repository. 
     * Le Service ne sait pas que c'est du SQL (PdoStoreRepository).
     */
    public function __construct(
        private StoreRepositoryInterface $repository,
         private \PDO $pdo,
         private LoggerInterface $logger
    ) {}

    /**
     * La méthode qui orchestre la création
     */
    public function execute(CreateStoreDTO $dto): Store
    {
        try {
            $this->logger->info("Tentative de création d'un nouveau magasin");
            // 1. Début de transaction
            $this->pdo->beginTransaction();

            // 2. Création de l'entité Magasin
            $store = new Store(
                null,
                $dto->name,
                str_replace(' ', '-', strtolower($dto->name)),
                $dto->zipCode,
                $dto->address,
                $dto->email,
                $dto->phone,
                $dto->isActive
            );

            // 3. Sauvegarde du magasin (pour récupérer l'ID)
            $storeId = $this->repository->save($store);
            $store->setId($storeId);


            // 4. Sauvegarde des horaires
            foreach ($dto->schedules as $scheduleDTO) {
                // Ici, on appelle une méthode dédiée dans le repository
                $schedule = $this->repository->addSchedule(
                    $storeId, 
                    $scheduleDTO->dayOfWeek, 
                    $scheduleDTO->openTime, 
                    $scheduleDTO->closeTime
                );

                $store->addSchedule($schedule);
            }

            $this->pdo->commit();
            $this->logger->info("Magasin crée", ['id' => $storeId]);

            
            return $store;

        } catch (\Exception $e) {
            $this->pdo->rollBack();
            $this->logger->error("Création magasin échouée", [
                'error' => $e->getMessage(), 
                'file' => $e->getFile(),    
                'line' => $e->getLine()
            ]);
            throw $e;
        }
    }
}