<?php

namespace App\Infrastructure\Controller\Store;

use App\Infrastructure\Controller\AbstractController;
use App\Application\Services\GetStoresService;
use App\Infrastructure\Logger;

class SearchStoresController extends AbstractController
{
    public function __construct(
        private GetStoresService $service, 
        private Logger $logger
    ) {}

    public function __invoke(array $queryParams): void
    {
        try {
            $stores = $this->service->execute($queryParams);
            $this->jsonResponse($stores);
        } catch (\Exception $e) {
            $this->logger->error("Impossible de récupérer la liste des magasins par filtre", [
                'error' => $e->getMessage(), 
                'file' => $e->getFile(),    
                'line' => $e->getLine()
            ]);
            $this->jsonResponse(['error' => 'Erreur lors de la recherche'], 500);
        }
    }
}