<?php

namespace App\Infrastructure\Controller\Store;

use App\Infrastructure\Controller\AbstractController;
use App\Application\Services\DeleteStoreService;

class DeleteStoreController extends AbstractController
{
    public function __construct(private DeleteStoreService $service) {}

    public function __invoke(int $id): void
    {
        try {
            $this->service->execute($id);
            $this->noContent();
        } catch (\Exception $e) {
            $this->jsonResponse(['error' => $e->getMessage()], 500);
        }
    }
}