<?php

namespace App\Domain\Repository;

use App\Domain\Entity\Store;

interface StoreRepositoryInterface
{
    /**
     * Persiste ou met à jour un magasin
     */
    public function save(Store $store): int;

    /**
     * Récupère un magasin par son identifiant unique
     */
    public function findById(int $id): ?Store;

    /**
     * Récupère tous les magasins (triés par date de création)
     */
    public function findAll(): array;

    /**
     * Supprime définitivement un magasin
     */
    public function delete(int $id): void;

    /**
     * Recherche par champ spécifique (whitelisté dans l'implémentation)
     */
    public function search(array $filters): array;
    /**
     * Récupère les magasins ouverts selon le jour (0-6) et l'heure (H:i:s)
     */
    public function findOpenStores(int $day, string $time): array;

    /**
     * Ajoute un créneau horaire à un magasin
     */
    public function addSchedule(int $storeId, int $day, string $open, string $close): array;

    /**
     * Supprime tous les horaires associés à un magasin
     */
    public function deleteSchedulesByStoreId(int $storeId): void;
}