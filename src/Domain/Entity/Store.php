<?php

namespace App\Domain\Entity;

class Store implements \JsonSerializable
{
    public const STATUS_OPEN = 'open';
    public const STATUS_CLOSED = 'closed';
    public const STATUS_ALLOWED = [self::STATUS_OPEN, self::STATUS_CLOSED];

    private array $schedules = [];

    public function __construct(
        private ?int $id,
        private string $name,
        private string $slug,
        private string $zipCode,
        private string $address,
        private ?string $email = null,
        private ?string $phone = null,
        private bool $isActive = true // le rajoytrer dans le sql
    ) {}

    // Getters indispensables
    public function getId(): ?int { return $this->id; }
    public function getName(): string { return $this->name; }
    public function getSlug(): string { return $this->slug; }
    public function getZipCode(): string { return $this->zipCode; }
    public function getAddress(): string { return $this->address; }
    public function getEmail(): ?string { return $this->email; }
    public function getPhone(): ?string { return $this->phone; }
    public function isActive(): bool { return $this->isActive; }

    // --- SETTERS ---

    public function setId(int $id): self 
    { 
        $this->id = $id; 
        return $this; 
    }

    public function setName(string $name): self 
    { 
        $this->name = $name; 
        return $this; 
    }

    public function setSlug(string $slug): self 
    { 
        $this->slug = $slug; 
        return $this; 
    }

    public function setZipCode(string $zipCode): self 
    { 
        $this->zipCode = $zipCode; 
        return $this; 
    }

    public function setAddress(string $address): self 
    { 
        $this->address = $address; 
        return $this; 
    }

    public function setEmail(?string $email): self 
    { 
        $this->email = $email; 
        return $this; 
    }

    public function setPhone(?string $phone): self 
    { 
        $this->phone = $phone; 
        return $this; 
    }

    public function setIsActive(bool $isActive): self 
    { 
        $this->isActive = $isActive; 
        return $this; 
    }

    /**
     * Permet d'ajouter les horaires récupérés depuis la table store_schedules
     */
    public function setSchedules(array $schedules): void
    {
        $this->schedules = $schedules;
    }

    public function getSchedules(): array
    {
        return $this->schedules;
    }

    public function addSchedule(array $schedulesForOneDay): void
    {
        $this->schedules[] = $schedulesForOneDay;
    }

    public function jsonSerialize(): mixed
    {
        return [
            'id'        => $this->id,
            'name'      => $this->name,
            'zipCode'   => $this->zipCode,
            'address'   => $this->address,
            'email'     => $this->email,
            'phone'     => $this->phone,
            'schedules' => $this->schedules,
            'isActive'  => $this->isActive
        ];
    }
}