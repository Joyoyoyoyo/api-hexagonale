<?php

namespace Tests;

use PHPUnit\Framework\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    // Une méthode utilitaire pour charger des données de test (fixtures)
    protected function createStoreEntity(array $overrides = []): \App\Domain\Entity\Store
    {
        // On définit des valeurs par défaut
        $data = array_merge([
            'id'       => null,
            'name'     => "Monoprix Test",
            'slug'     => "monoprix-test",
            'zipCode'  => "75001",
            'address'  => "1 rue de Rivoli",
            'email'    => "contact@test.fr",
            'phone'    => "0102030405",
            'isActive' => true
        ], $overrides);

        return new \App\Domain\Entity\Store(...$data);
    }

    protected function tearDown(): void
    {
        if (isset($this->pdo)) {
            unset($this->pdo);
        }
        
        parent::tearDown();
    }
}