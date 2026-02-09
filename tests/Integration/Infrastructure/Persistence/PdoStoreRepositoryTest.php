<?php

namespace Tests\Infrastructure\Persistence;

use Tests\TestCase; // On utilise TA classe de base
use App\Infrastructure\Persistence\PdoStoreRepository;
use App\Domain\Exception\DuplicateSlugException;

class PdoStoreRepositoryTest extends TestCase
{
    private \PDO $pdo;
    private PdoStoreRepository $repository;

    protected function setUp(): void
    {
        // 1. Connexion SQLite en mémoire
        $this->pdo = new \PDO('sqlite::memory:');
        $this->pdo->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);

        // 2. Création du schéma minimal
        $this->pdo->exec("CREATE TABLE stores (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT,
            slug TEXT UNIQUE,
            email TEXT,
            phone TEXT,
            zip_code TEXT,
            address TEXT,
            is_active INTEGER DEFAULT 1,
            created_at TEXT
        )");

        $this->pdo->exec("CREATE TABLE store_schedules (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            store_id INTEGER,
            day_of_week INTEGER,
            open_time TEXT,
            close_time TEXT
        )");

        $this->repository = new PdoStoreRepository($this->pdo);
    }

    public function test_it_saves_a_new_store_correctly(): void
    {
        $store = $this->createStoreEntity();
        
        $id = $this->repository->save($store);
        
        $this->assertNotNull($id);
        $this->assertEquals(1, $id);

        $savedStore = $this->repository->findById((int)$id);
        $this->assertEquals("Monoprix Test", $savedStore->getName());
        $this->assertEquals("monoprix-test", $savedStore->getSlug());
    }

    public function test_it_throws_exception_on_duplicate_slug(): void
    {
        $store1 = $this->createStoreEntity();
        $this->repository->save($store1);

        // On essaie d'en sauver un deuxième avec le même slug
        $store2 = $this->createStoreEntity();
        
        $this->expectException(DuplicateSlugException::class);
        $this->repository->save($store2);
    }

    public function test_it_loads_schedules_when_finding_stores(): void
    {
        // 1. On crée un magasin
        $id = $this->repository->save($this->createStoreEntity());

        // 2. On lui ajoute des horaires (1 = Lundi)
        $this->repository->addSchedule((int)$id, 1, '09:00', '18:00');
        $this->repository->addSchedule((int)$id, 2, '10:00', '19:00');

        // 3. On récupère le magasin
        $store = $this->repository->findById((int)$id);
        $schedules = $store->getSchedules();

        $this->assertCount(2, $schedules);
        // Vérifie la transformation du jour via ton helper computeEntitiesArray
        $this->assertEquals('Lundi', $schedules[0]['day_of_week']);
        $this->assertEquals('09:00', $schedules[0]['open_time']);
    }

    public function test_find_open_stores_returns_correct_results(): void
    {
        $id = $this->repository->save($this->createStoreEntity());
        $this->repository->addSchedule((int)$id, 1, '08:00', '12:00');

        // Lundi à 10:00 -> Ouvert
        $open = $this->repository->findOpenStores(1, '10:00');
        $this->assertCount(1, $open);

        // Lundi à 14:00 -> Fermé
        $closed = $this->repository->findOpenStores(1, '14:00');
        $this->assertCount(0, $closed);
    }
}