<?php

namespace App\Application\DTO;

readonly class StoreScheduleInputDTO
{
    public function __construct(
        public int $dayOfWeek,
        public string $openTime,
        public string $closeTime
    ) {}
}