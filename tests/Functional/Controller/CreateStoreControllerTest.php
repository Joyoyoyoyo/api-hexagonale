<?php

namespace Tests\Functional\Controller;

use Tests\TestCase;
use App\Infrastructure\Controller\Store\CreateStoreController;
use App\Application\Services\CreateStoreService;
use App\Infrastructure\Persistence\PdoStoreRepository;
use App\Infrastructure\Logger;

class CreateStoreControllerTest extends TestCase
{
    private \PDO $pdo;
    private CreateStoreController $controller;
    private Logger $loggerMock; 

    protected function setUp(): void
    {
        // 1. Initialisation de la DB en mémoire (ne pas oublier les types/contraintes)
        $this->pdo = new \PDO('sqlite::memory:');
        $this->pdo->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);
        
        $this->pdo->exec("CREATE TABLE stores (id INTEGER PRIMARY KEY AUTOINCREMENT, name TEXT, slug TEXT UNIQUE, zip_code TEXT, address TEXT, email TEXT, phone TEXT, is_active INTEGER, created_at TEXT)");
        $this->pdo->exec("CREATE TABLE store_schedules (id INTEGER PRIMARY KEY AUTOINCREMENT, store_id INTEGER, day_of_week INTEGER, open_time TEXT, close_time TEXT)");

        // 2. Création du MOCK du Logger
        // On utilise le mock pour éviter d'écrire dans de vrais fichiers pendant les tests
        $this->loggerMock = $this->createMock(Logger::class);

        // 3. Construction de la chaîne de dépendances avec le Mock
        $repository = new PdoStoreRepository($this->pdo);
        $service = new CreateStoreService($repository, $this->pdo, $this->loggerMock);
        
        // 4. On mocke uniquement 'getInput' du Controller pour injecter nos données de test
        $this->controller = $this->getMockBuilder(CreateStoreController::class)
            ->setConstructorArgs([$service])
            ->onlyMethods(['getInput'])
            ->getMock();
    }

    /**
     * Teste la création réussie (Cas nominal)
     */
    public function test_it_creates_store_successfully(): void
    {
        $payload = [
            'name' => 'Monoprix Paris',
            'zipCode' => '75001',
            'address' => '10 rue de Rivoli',
            'email' => 'paris@monoprix.fr',
            'schedules' => [
                ['dayOfWeek' => 1, 'openTime' => '08:00', 'closeTime' => '19:00']
            ]
        ];

        $this->controller->method('getInput')->willReturn($payload);

        ob_start();
        $this->controller->__invoke();
        $output = ob_get_clean();

        $this->assertJson($output);
        $data = json_decode($output, true);

        $this->assertEquals('Monoprix Paris', $data['name']);
        $this->assertArrayHasKey('id', $data);
    }

    /**
     * Teste le comportement en cas de doublon et l'APPEL AU LOGGER
     */
    public function test_it_returns_400_and_logs_error_on_duplicate_slug(): void
    {
        $payload = [
            'name' => 'Boutique Unique',
            'zipCode' => '75000',
            'address' => 'Rue test',
            'email' => 'test@test.fr',
            'schedules' => []
        ];

        // ÉTAPE A : On simule la première création (tout va bien)
        $this->controller->method('getInput')->willReturn($payload);
        ob_start();
        $this->controller->__invoke(); 
        ob_get_clean();

        // ÉTAPE B : On configure l'attente sur le Mock du Logger
        // On veut vérifier que la méthode 'error' est appelée EXACTEMENT 1 fois
        $this->loggerMock->expects($this->once())
            ->method('error');

        // ÉTAPE C : On tente de créer le même magasin
        ob_start();
        $this->controller->__invoke();
        $output = ob_get_clean();

        // ÉTAPE D : Assertions sur la réponse HTTP
        $data = json_decode($output, true);
        $this->assertArrayHasKey('error', $data);
        $this->assertStringContainsString('déjà utilisé', $data['error']);
    }

    /**
     * Teste la sécurité technique (Erreur 500)
     */
    public function test_it_returns_500_on_unexpected_exception(): void
    {
        // On simule l'erreur SQL
        $this->pdo->exec("DROP TABLE stores");

        // On envoie un payload VALIDE techniquement (pour passer le DTO)
        // mais qui va crash car la table n'existe plus
        $payload = [
            'name' => 'Crash Test',
            'zipCode' => '00000',
            'address' => 'Adresse Test',
            'email' => 'test@test.fr',
            'schedules' => []
        ];

        $this->controller->method('getInput')->willReturn($payload);

        ob_start();
        try {
            $this->controller->__invoke();
        } finally {
            $output = ob_get_clean();
        }

        $data = json_decode($output, true);
        $this->assertArrayHasKey('error', $data);
        $this->assertStringContainsString('Erreur lors de la création', $data['error']);
    }
}