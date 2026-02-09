<?php

namespace App\Infrastructure\Controller\Store;

use App\Infrastructure\Controller\AbstractController;
use App\Application\Services\GetStoresService;
use App\Infrastructure\Logger;

class ShowStoreController extends AbstractController
{
    public function __construct(
        private GetStoresService $service,
        private Logger $logger
    ) {}

    public function __invoke(int $id): void
    {
        try {
            $store = $this->service->execute(['id' => $id]);
            
            if (empty($store)) {
                $this->logger->error("Magasin introuvable", ['id' => $id]);
                $this->jsonResponse(['error' => 'Magasin introuvable'], 404);
            }

            $this->jsonResponse($store[0]);
        } catch (\Exception $e) {
            $this->logger->error("Impossible de récupérer le magasin", [
                'id' => $id,
                'error' => $e->getMessage(), 
                'file' => $e->getFile(),    
                'line' => $e->getLine()
            ]);
            $this->jsonResponse(['error' => 'Erreur lors de la récupération du magasin'], 500);
        }
    }
}