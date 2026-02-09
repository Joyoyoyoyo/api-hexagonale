<?php

use App\Domain\Entity\Store;
use App\Infrastructure\Router;
use App\Infrastructure\Container;

return function (Router $router) {

    // --- MAGASINS (Lecture & Recherche) ---
    
    // Liste complète
    $router->addRoute('GET', '/stores', function() {
        Container::getListStoresController()();
    });

    // Recherche par filtres (ex: ?name=...)
    $router->addRoute('GET', '/stores/search', function() {
        Container::getSearchStoresController()($_GET);
    });
    
    // Filtre par statut (Ouvert/Fermé) en utilisant la constante de l'Entité
    $router->addRoute('GET', '/stores/status/:status', function($status) {
        $isOpen = ($status === Store::STATUS_OPEN);
        Container::getStatusStoresController()($isOpen);
    });

    // --- ACTIONS PAR ID ---

    // Détails d'un magasin
    $router->addRoute('GET', '/stores/:id', function($id) {
        Container::getShowStoreController()((int)$id);
    });

    // Mise à jour (PATCH)
    $router->addRoute('PATCH', '/stores/:id', function($id) {
        Container::getUpdateStoreController()((int)$id);
    });

    // Suppression (DELETE)
    $router->addRoute('DELETE', '/stores/:id', function($id) {
        Container::getDeleteStoreController()((int)$id);
    });

    // --- CRÉATION ---

    $router->addRoute('POST', '/create-store', function() {
        Container::getCreateStoreController()();
    });
};