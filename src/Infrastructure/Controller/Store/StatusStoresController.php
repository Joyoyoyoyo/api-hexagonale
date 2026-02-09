<?php

namespace App\Infrastructure\Controller\Store;

use App\Infrastructure\Controller\AbstractController;
use App\Application\Services\GetStoresByStatusService;
use App\Infrastructure\Logger;

class StatusStoresController extends AbstractController
{
    public function __construct(
        private GetStoresByStatusService $service, 
        private Logger $logger
    ) {}

    public function __invoke(bool $isOpen): void
    {
        try {
            $stores = $this->service->execute($isOpen);
            $this->jsonResponse($stores);
        } catch (\Exception $e) {
            $this->logger->error("Impossible de récupérer la liste des magasins ouverts ou fermés", [
                'error' => $e->getMessage(), 
                'file' => $e->getFile(),    
                'line' => $e->getLine()
            ]);
            $this->jsonResponse(['error' => 'Erreur lors du filtrage par statut'], 500);
        }
    }
}