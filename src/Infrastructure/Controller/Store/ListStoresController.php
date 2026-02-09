<?php

namespace App\Infrastructure\Controller\Store;

use App\Infrastructure\Controller\AbstractController;
use App\Application\Services\GetStoresService;
use App\Infrastructure\Logger;

class ListStoresController extends AbstractController
{
    public function __construct(
        private GetStoresService $service,
        private Logger $logger
    ) {}

    public function __invoke(): void
    {
        try {
            // On récupère tous les magasins sans filtres
            $stores = $this->service->execute();
            
            $this->jsonResponse($stores);
        } catch (\Exception $e) {
            $this->logger->error("Impossible de récupérer la liste des magasins", [
                'error' => $e->getMessage(), 
                'file' => $e->getFile(),    
                'line' => $e->getLine()
            ]);
            $this->jsonResponse(['error' => 'Impossible de récupérer la liste des magasins'], 500);
        }
    }
}