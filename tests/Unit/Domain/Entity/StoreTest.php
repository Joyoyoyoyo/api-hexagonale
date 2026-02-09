<?php

namespace Tests\Domain\Entity;

use App\Domain\Entity\Store;
use Tests\TestCase;

class StoreTest extends TestCase
{
    /**
     * Teste que l'objet est correctement initialisé via le constructeur
     */
    public function test_it_can_be_instantiated_with_correct_data(): void
    {
        // On utilise notre Helper du TestCase
        $store = $this->createStoreEntity([
            'name' => 'Magasin Central',
            'email' => 'central@test.com'
        ]);

        $this->assertInstanceOf(Store::class, $store);
        $this->assertEquals('Magasin Central', $store->getName());
        $this->assertEquals('central@test.com', $store->getEmail());
        $this->assertTrue($store->isActive(), 'Par défaut, un magasin doit être actif');
    }

    /**
     * Teste les setters et le "Fluent Interface" (return $this)
     */
    public function test_setters_update_state_and_return_self(): void
    {
        $store = $this->createStoreEntity();

        // On vérifie que setName renvoie bien l'instance de Store (Fluent API)
        $result = $store->setName('Nouveau Nom');
        
        $this->assertSame($store, $result);
        $this->assertEquals('Nouveau Nom', $store->getName());
        
        $store->setIsActive(false);
        $this->assertFalse($store->isActive());
    }

    /**
     * Teste la gestion des horaires
     */
    public function test_it_manages_schedules_correctly(): void
    {
        $store = $this->createStoreEntity();
        
        $schedule = [
            'day_of_week' => 1,
            'open_time' => '08:00',
            'close_time' => '19:00'
        ];

        $store->addSchedule($schedule);

        $this->assertCount(1, $store->getSchedules());
        $this->assertEquals(1, $store->getSchedules()[0]['day_of_week']);
    }

    /**
     * Teste la sérialisation JSON
     */
    public function test_json_serialization_contains_expected_fields(): void
    {
        $store = $this->createStoreEntity([
                'id'        => 42,
                'name'      => 'Boutique Test',
                'zipCode'   => '75000',
                'isActive'  => true
            ]);
        $json = json_encode($store);
        $data = json_decode($json, true);

        // On vérifie que les clés attendues sont présentes
        $this->assertArrayHasKey('id', $data);
        $this->assertArrayHasKey('name', $data);
        $this->assertArrayHasKey('zipCode', $data);

        $this->assertEquals(42, $data['id']);
        $this->assertEquals('Boutique Test', $data['name']);
    }
}