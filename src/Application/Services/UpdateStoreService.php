<?php

namespace App\Application\Services;

use App\Application\DTO\UpdateStoreDTO;
use App\Domain\Entity\Store;
use App\Domain\Repository\StoreRepositoryInterface;
use App\Application\Logger\LoggerInterface;

class UpdateStoreService
{
    public function __construct(
        private StoreRepositoryInterface $repository,
        private \PDO $pdo,
        private LoggerInterface $logger
    ) {}

    public function execute(UpdateStoreDTO $dto): Store
    {
        $this->logger->info("Tentative de mise à jour du magasin", ['id' => $dto->id]);
        try {
            $this->pdo->beginTransaction();

            // 1. Récupérer l'existant
            $store = $this->repository->findById($dto->id);
            if (!$store) {
                throw new \Exception("Magasin introuvable.");
            }

            // 2. Mettre à jour les infos de base du magasin
            // (On garde les anciennes valeurs si le DTO est null sur certains champs)
            $store->setName($dto->name ?? $store->getName());
            $store->setAddress($dto->address ?? $store->getAddress());
            $store->setZipCode($dto->zipCode ?? $store->getZipCode());
            $store->setSlug($dto->name !== null ? str_replace(' ', '-', strtolower($dto->name)) : $store->getSlug());
            $store->setPhone($dto->phone ?? $store->getPhone());
            $store->setEmail($dto->email ?? $store->getEmail());
            $store->setIsActive($dto->isActive ?? $store->isActive());

            $this->repository->save($store);

            // 3. Gérer les horaires si fournis dans le DTO
            $store->setSchedules([]);
            if ($dto->schedules !== null) {
                // On vide les anciens
                $this->repository->deleteSchedulesByStoreId($dto->id);
                

                // On insère les nouveaux
                foreach ($dto->schedules as $scheduleDTO) {
                    $schedule = $this->repository->addSchedule(
                        $dto->id,
                        $scheduleDTO->dayOfWeek,
                        $scheduleDTO->openTime,
                        $scheduleDTO->closeTime
                    );

                    $store->addSchedule($schedule);
                }

            }

            $this->pdo->commit();
            $this->logger->info("Mise à jour magasin réussie", ['id' => $dto->id]);
            return $store;

        } catch (\Exception $e) {
            $this->pdo->rollBack();
            $this->logger->error("Mise à jour magasin échouée", [
                'id' => $dto->id,
                'error' => $e->getMessage(), 
                'file' => $e->getFile(),    
                'line' => $e->getLine()
            ]);
            throw $e;
        }
    }
}