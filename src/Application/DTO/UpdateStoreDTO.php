<?php

namespace App\Application\DTO;

readonly class UpdateStoreDTO
{
    public function __construct(
        public int $id, // L'ID est obligatoire pour savoir quel magasin modifier
        public ?string $name = null,
        public ?string $zipCode = null,
        public ?string $address = null,
        public ?string $email = null,
        public ?string $phone = null,
        /** @var StoreScheduleInputDTO[]|null */
        public ?array $schedules = null, // Si null, on ne touche pas aux horaires existants,
        public ?bool $isActive = null
    ) {}
}