<?php
require_once __DIR__ . '/../vendor/autoload.php';

use App\Infrastructure\Router;
use App\Infrastructure\Authentification\Authentificator;
use App\Infrastructure\Logger;

date_default_timezone_set('Europe/Paris');


header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");


// Si c'est une requête de pré-vérification (OPTIONS), on s'arrête là
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit;
}


try {
    // 1. Authentification
    Authentificator::checkAuthentification();

    // 2. Initialisation du Router
    $logger = new Logger();
    $router = new Router($logger);
    
    // 3. Chargement des routes depuis le fichier externe
    $registerRoutes = require __DIR__ . '/../src/Infrastructure/routes.php';
    $registerRoutes($router);

    // 4. Exécution
    $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $uri = rtrim($uri, '/') ?: '/';
    
    $router->handle($_SERVER['REQUEST_METHOD'], $uri);

} catch (\Exception $e) {
    http_response_code($e->getCode() ?: 500);
    echo json_encode(['error' => $e->getMessage()]);
}