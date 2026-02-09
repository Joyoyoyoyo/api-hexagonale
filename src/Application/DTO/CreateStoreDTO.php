<?php

namespace App\Application\DTO;

readonly class CreateStoreDTO
{
    public function __construct(
        public string $name,
        public string $zipCode,
        public string $address,
        public string $email,
        /** @var StoreScheduleInputDTO[] */
        public array $schedules = [], 
        public ?string $phone = null,
        public ?bool $isActive = true
    ) {}
}