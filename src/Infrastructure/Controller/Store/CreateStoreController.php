<?php

namespace App\Infrastructure\Controller\Store;

use App\Infrastructure\Controller\AbstractController;
use App\Application\Services\CreateStoreService;
use App\Application\DTO\CreateStoreDTO;
use App\Application\DTO\StoreScheduleInputDTO;
use App\Domain\Exception\DuplicateSlugException;

class CreateStoreController extends AbstractController
{
    public function __construct(private CreateStoreService $service) {}

    public function __invoke(): void
    {
        try {
            $data = $this->getInput();
            
            $schedules = array_map(fn($s) => new StoreScheduleInputDTO(
                $s['dayOfWeek'], $s['openTime'], $s['closeTime']
            ), $data['schedules'] ?? []);

            $dto = new CreateStoreDTO(
                $data['name'], $data['zipCode'], $data['address'],
                $data['email'], $schedules, $data['phone'] ?? null, $data['isActive'] ?? true
            );

            $this->jsonResponse($this->service->execute($dto), 201);

        } catch (DuplicateSlugException $e) {
            // Erreur 400 : C'est la faute du client (nom déjà pris)
            $this->jsonResponse(['error' => $e->getMessage()], 400);
        } catch (\Exception $e) {
            // Erreur 500 : Problème technique imprévu
            $this->jsonResponse(['error' => 'Erreur lors de la création : ' . $e->getMessage()], 500);
        }
    }
}