<?php

namespace Tests\Functional\Controller;

use Tests\TestCase;
use App\Infrastructure\Controller\Store\DeleteStoreController;
use App\Application\Services\DeleteStoreService;
use App\Infrastructure\Persistence\PdoStoreRepository;
use App\Infrastructure\Logger;
use PHPUnit\Framework\MockObject\MockObject;

class DeleteStoreControllerTest extends TestCase
{
    protected \PDO $pdo;
    private DeleteStoreController $controller;
    private PdoStoreRepository $repository;
    private Logger|MockObject $loggerMock; // On déclare le mock

    protected function setUp(): void
    {
        // 1. Initialisation de la DB
        $this->pdo = new \PDO('sqlite::memory:');
        $this->pdo->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);
        
        $this->pdo->exec("CREATE TABLE stores (
            id INTEGER PRIMARY KEY AUTOINCREMENT, 
            name TEXT NOT NULL, 
            slug TEXT NOT NULL, 
            zip_code TEXT NOT NULL, 
            address TEXT NOT NULL, 
            email TEXT NOT NULL, 
            phone TEXT, 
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

        // 2. Création du Mock du Logger
        $this->loggerMock = $this->createMock(Logger::class);

        // 3. Construction du Service avec TOUTES ses dépendances
        $this->repository = new PdoStoreRepository($this->pdo);
        
        // On passe bien Repo, PDO et Logger au service
        $service = new DeleteStoreService($this->repository, $this->pdo, $this->loggerMock);
        
        $this->controller = new DeleteStoreController($service);
    }

    public function test_it_deletes_store_successfully(): void
    {

        $this->pdo->exec("INSERT INTO stores (
        id, name, slug, zip_code, address, email, phone, is_active, created_at
        ) VALUES (
            1, 
            'Magasin A', 
            'slug-a', 
            '75000', 
            '10 rue de la Paix', 
            'contact@test.com', 
            '0102030405', 
            1, 
            '2023-01-01 10:00:00'
        )");
            
        // Act
        ob_start();
        try {
            $this->controller->__invoke(1);
        } finally {
            $output = ob_get_clean();
        }

        // Assert
        $this->assertEmpty($output);
        $stmt = $this->pdo->query("SELECT COUNT(*) FROM stores WHERE id = 1");
        $this->assertEquals(0, $stmt->fetchColumn());
    }

    public function test_it_returns_500_and_logs_error_on_failure(): void
    {
        // On s'attend à ce que le logger soit appelé en cas d'erreur
        $this->loggerMock->expects($this->once())
            ->method('error');

        // On provoque le crash
        $this->pdo->exec("DROP TABLE stores");

        ob_start();
        try {
            $this->controller->__invoke(999);
        } finally {
            $output = ob_get_clean();
        }

        $data = json_decode($output, true);
        $this->assertArrayHasKey('error', $data);
        $this->assertEquals(500, http_response_code());
    }
}