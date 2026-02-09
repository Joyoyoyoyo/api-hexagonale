# 🏪 Store Management API

Ce projet est une API technique de gestion de magasins développée en PHP. Elle a été conçue avec une approche orientée **qualité logicielle**, en mettant l'accent sur l'isolation des composants, la Clean Architecture et une couverture de tests automatisés rigoureuse.

---

## 🏗️ Architecture & Choix Techniques

* **Pattern Repository** : Découplage total entre la logique métier et la persistance des données via PDO.
* **Inversion de Dépendance** : Utilisation d'interfaces pour le Logger et les Repositories, facilitant le mocking et l'évolutivité.


---
## 🔐 Authentification & Sécurité

L'accès à l'API est protégé par un jeton d'authentification statique.

* **Méthode** : `Bearer Authentication`
* **Format** : **JWT (JSON Web Token)**
* **Header requis** : 
  `Authorization: Bearer eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpYXQiOjE3NzAyMTczNTMsImV4cCI6MTc3MjgwOTM1MywiZGF0YSI6eyJuYW1lIjoiQWRtaW5UZXN0Iiwicm9sZSI6InN1cGVyX3VzZXIifX0.av2r1Ddz4bcjt_3pEsWMPHlFOh5TqLaORlRy0JonxHc`
* **Configuration** : Le token est paramétrable via le fichier `.env`.

---

## 📡 Endpoints API

| Méthode | Endpoint | Description |
| :--- | :--- | :--- |
| `GET` | `/stores` | Liste complète de tous les magasins |
| `GET` | `/stores/search` | Recherche par filtres (via Query Params: `?name=...`) |
| `GET` | `/stores/status/:status` | Filtre par statut (`open` ou `closed`) |
| `GET` | `/stores/:id` | Détails d'un magasin spécifique |
| `POST` | `/create-store` | Création d'un magasin (Payload JSON requis) |
| `PATCH` | `/stores/:id` | Mise à jour partielle d'un magasin (Payload JSON requis) |
| `DELETE` | `/stores/:id` | Suppression d'un magasin |

---

## 🧪 Stratégie de Tests

Le projet intègre **13 tests automatisés** validant chaque couche de l'application via une pyramide de tests équilibrée :



1.  **Tests Unitaires** : Validation de la logique isolée des Entités (`Store`).
2.  **Tests d'Intégration** : Validation des requêtes SQL dans le `PdoStoreRepository` avec une base **SQLite `:memory:`**.
3.  **Tests Fonctionnels** : Validation des contrôleurs (2 sur 7), vérification des codes HTTP (201, 400, 404, 500) et des contrats de réponse JSON.


## 🧪 Stratégie de Tests & Persistance

Le projet intègre **13 tests automatisés** :
1. **Tests Unitaires & Fonctionnels** : Utilisent une base **SQLite `:memory:`** pour une exécution ultra-rapide et isolée sans polluer la base de données réelle.
2. **Persistance Application** : L'application utilise **MySQL 8.0**.

> **Automatisation SQL** : La base de données MySQL est automatiquement initialisée au lancement du conteneur via le script `init_db.sql`.

---

## 🛠️ Installation et Lancement

Grâce à Docker, le lancement est entièrement automatisé :

1.  **Démarrer l'infrastructure** :
    ```bash
    docker-compose up -d --build
    ```

2.  **Installer les dépendances (la première fois)** :
    ```bash
    docker exec -it php_api_app composer install
    ```

3.  **Accès** :
    * **API** : `http://localhost:8000`
    * **PHPMyAdmin** : `http://localhost:8080` (Identifiants : root / root)

4.  **Lancer les tests** :
    ```bash
    docker exec -it php_api_app vendor/bin/phpunit
    ```

---

## ✅ État du projet
* **Tests** : 13 tests, 39 assertions.
* **Statut** : 🟢 **100% PASS**
* **Version PHP recommandée** : 8.2+