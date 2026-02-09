<?php

namespace App\Application\Services;

use App\Domain\Repository\StoreRepositoryInterface;
use App\Application\Logger\LoggerInterface;

class GetStoresByStatusService
{
    public function __construct(
        private StoreRepositoryInterface $repository
    ) {}

    public function execute(bool $shouldBeOpen): array
    {
        $day = (int) date('w'); 
        $time = date('H:i:s');

        if ($shouldBeOpen) {
            return $this->repository->findOpenStores($day, $time);
        }

        return $this->repository->findClosedStores($day, $time);
    }
}