<?php

namespace App\Infrastructure\Controller\Store;

use App\Infrastructure\Controller\AbstractController;
use App\Application\Services\UpdateStoreService;
use App\Application\DTO\UpdateStoreDTO;
use App\Application\DTO\StoreScheduleInputDTO;
use App\Domain\Exception\DuplicateSlugException;

class UpdateStoreController extends AbstractController
{
    public function __construct(private UpdateStoreService $service) {}

    public function __invoke(int $id): void
    {
        try {
            $data = $this->getInput();
            
            $schedules = isset($data['schedules']) 
                ? array_map(fn($s) => new StoreScheduleInputDTO($s['dayOfWeek'], $s['openTime'], $s['closeTime']), $data['schedules'])
                : null;

            $dto = new UpdateStoreDTO(
                $id, 
                $data['name'] ?? null, 
                $data['zipCode'] ?? null, 
                $data['address'] ?? null, 
                $data['email'] ?? null, 
                $data['phone'] ?? null, 
                $schedules,
                $data['isActive'] ?? null
            );

            $this->jsonResponse($this->service->execute($dto));

        } catch (DuplicateSlugException $e) {
            $this->jsonResponse(['error' => $e->getMessage()], 400);
        } catch (\Exception $e) {
            $this->jsonResponse(['error' => 'Erreur lors de la mise à jour : ' . $e->getMessage()], 500);
        }
    }
}