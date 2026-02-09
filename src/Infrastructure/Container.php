<?php

namespace App\Infrastructure;

// Controllers
use App\Infrastructure\Controller\Store\ListStoresController;
use App\Infrastructure\Controller\Store\ShowStoreController;
use App\Infrastructure\Controller\Store\SearchStoresController;
use App\Infrastructure\Controller\Store\StatusStoresController;
use App\Infrastructure\Controller\Store\CreateStoreController;
use App\Infrastructure\Controller\Store\UpdateStoreController;
use App\Infrastructure\Controller\Store\DeleteStoreController;

// Services & Persistence
use App\Application\Services\GetStoresService;
use App\Application\Services\GetStoresByStatusService;
use App\Application\Services\CreateStoreService;
use App\Application\Services\UpdateStoreService;
use App\Application\Services\DeleteStoreService;
use App\Infrastructure\Persistence\PdoStoreRepository;
use App\Infrastructure\Database\SqlDatabase;
use \App\Infrastructure\Logger;

class Container
{
    private static array $instances = [];

    // --- SECTION : CONTROLLERS ---

    public static function getListStoresController(): ListStoresController
    {
        return new ListStoresController(self::getGetStoresService(), self::getLogger());
    }

    public static function getShowStoreController(): ShowStoreController
    {
        return new ShowStoreController(self::getGetStoresService(), self::getLogger());
    }

    public static function getSearchStoresController(): SearchStoresController
    {
        return new SearchStoresController(self::getGetStoresService(), self::getLogger());
    }

    public static function getStatusStoresController(): StatusStoresController
    {
        return new StatusStoresController(self::getGetStoresByStatusService(), self::getLogger());
    }

    public static function getCreateStoreController(): CreateStoreController
    {
        return new CreateStoreController(self::getCreateStoreService());
    }

    public static function getUpdateStoreController(): UpdateStoreController
    {
        return new UpdateStoreController(self::getUpdateStoreService());
    }

    public static function getDeleteStoreController(): DeleteStoreController
    {
        return new DeleteStoreController(self::getDeleteStoreService());
    }

    // --- SECTION : SERVICES (Application) ---

    private static function getGetStoresService(): GetStoresService
    {
        return self::$instances['get_service'] ??= new GetStoresService(self::getStoreRepository());
    }

    private static function getGetStoresByStatusService(): GetStoresByStatusService
    {
        return self::$instances['status_service'] ??= new GetStoresByStatusService(self::getStoreRepository());
    }

    private static function getCreateStoreService(): CreateStoreService
    {
        return self::$instances['create_service'] ??= new CreateStoreService(self::getStoreRepository(), SqlDatabase::getPDO(), self::getLogger());
    }

    private static function getUpdateStoreService(): UpdateStoreService
    {
        return self::$instances['update_service'] ??= new UpdateStoreService(self::getStoreRepository(), SqlDatabase::getPDO(), self::getLogger());
    }

    private static function getDeleteStoreService(): DeleteStoreService
    {
        return self::$instances['delete_service'] ??= new DeleteStoreService(self::getStoreRepository(), SqlDatabase::getPDO(), self::getLogger());
    }

    // --- SECTION : INFRASTRUCTURE ---

    private static function getStoreRepository(): PdoStoreRepository
    {
        return self::$instances['repo'] ??= new PdoStoreRepository(SqlDatabase::getPDO());
    }

    public static function getLogger(): \App\Application\Logger\LoggerInterface
    {
        return self::$instances['logger'] ??= new Logger();
    }
}