<?php

namespace App\Infrastructure\Persistence;

use App\Domain\Entity\Store;
use App\Domain\Exception\DuplicateSlugException;
use App\Domain\Repository\StoreRepositoryInterface;
use PDO;
use DateTimeImmutable;

class PdoStoreRepository implements StoreRepositoryInterface
{
    public function __construct(
        private PDO $pdo
    ) {}

    public const DAYS = ["Dimanche", "Lundi", "Mardi", "Mercredi", "Jeudi", "Vendredi", "Samedi"];

    public function save(Store $store): int
    {
        // On vérifie le slug avant d'aller plus loin
        if ($this->slugExists($store->getSlug(), $store->getId())) {
            // On lance notre exception personnalisée
            throw new DuplicateSlugException($store->getSlug());
        }

        $store->getId() === null ? $this->insert($store) : $this->update($store);

        return $this->pdo->lastInsertId();
    }

    private function insert(Store $store): void
    {
        $sql = "INSERT INTO stores (name, slug, email, phone, zip_code, address, created_at, is_active) 
                VALUES (:name, :slug, :email, :phone, :zip_code, :address, :created_at, :is_active)";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            'name'       => $store->getName(),
            'slug'       => $store->getSlug(),
            'email'      => $store->getEmail(),
            'phone'      => $store->getPhone(),
            'zip_code'   => $store->getZipCode(),
            'address'    => $store->getAddress(),
            'is_active'  => (int) $store->isActive(),
            'created_at' => (new \DateTime())->format('Y-m-d H:i:s')
        ]);
    }

    private function update(Store $store): void
    {
        $sql = "UPDATE stores SET name = :name, slug = :slug, email = :email, 
                phone = :phone, zip_code = :zip_code, address = :address, is_active = :is_active
                WHERE id = :id";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            'id'       => $store->getId(),
            'name'     => $store->getName(),
            'slug'     => $store->getSlug(),
            'email'    => $store->getEmail(),
            'phone'    => $store->getPhone(),
            'zip_code' => $store->getZipCode(),
            'address'  => $store->getAddress(),
            'is_active'  => (int) $store->isActive(),
        ]);
    }

    /**
     * Vérifie si un slug existe déjà en base de données.
     * Si un $excludeId est fourni, on ignore ce magasin (utile pour l'update).
     */
    private function slugExists(string $slug, ?int $excludeId = null): bool
    {
        $sql = "SELECT COUNT(*) FROM stores WHERE slug = :slug";
        $params = ['slug' => $slug];

        if ($excludeId !== null) {
            $sql .= " AND id != :id";
            $params['id'] = $excludeId;
        }

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        return (int)$stmt->fetchColumn() > 0;
    }

    public function delete(int $id): void
    {
        $stmt = $this->pdo->prepare("DELETE FROM stores WHERE id = :id");
        $stmt->execute(['id' => $id]);
    }


    public function findAll(): array
    {
        $stmt = $this->pdo->query("SELECT * FROM stores WHERE is_active = 1");
        return $this->computeEntitiesArray($stmt);
    }

    public function findById(int $id): ?Store
    {
        $stmt = $this->pdo->prepare("SELECT * FROM stores WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$data) return null;

        // Pour un seul magasin, on récupère ses horaires spécifiquement
        $entities = $this->computeEntitiesArray($this->pdo->query("SELECT * FROM stores WHERE id = $id"));
        return $entities[0] ?? null;
    }

    // --- RECHERCHES ---

    public function findOpenStores(int $day, string $time): array
    {
        $sql = "SELECT s.* FROM stores s
                INNER JOIN store_schedules sch ON s.id = sch.store_id
                WHERE sch.day_of_week = :day
                  AND :time BETWEEN sch.open_time AND sch.close_time
                AND s.is_active = 1";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['day' => $day, 'time' => $time]);
        return $this->computeEntitiesArray($stmt);
    }

    public function findClosedStores(int $day, string $time): array
    {
        $sql = "SELECT s.* FROM stores s
                WHERE s.is_active = 1
                AND s.id NOT IN (
                    SELECT sch.store_id FROM store_schedules sch
                    WHERE sch.day_of_week = :day
                      AND :time BETWEEN sch.open_time AND sch.close_time
                )";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['day' => $day, 'time' => $time]);
        return $this->computeEntitiesArray($stmt);
    }

    public function search(array $filters): array
    {
        $sql = "SELECT * FROM stores WHERE 1=1";
        $params = [];
        $allowedFields = ['id', 'name', 'zip_code', 'email', 'address', 'phone', 'is_active'];

        foreach ($filters as $key => $value) {
           if (in_array($key, $allowedFields) && ($value !== '' && $value !== null)) {
                    
                if ($key === 'is_active') {
                    $boolValue = filter_var($value, FILTER_VALIDATE_BOOLEAN) ? 1 : 0;
                    
                    $sql .= " AND is_active = :is_active";
                    $params['is_active'] = $boolValue;
                } else {
                    $sql .= " AND $key LIKE :$key";
                    $params[$key] = '%' . $value . '%';
                }
            }
        }

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $this->computeEntitiesArray($stmt);
    }



    public function addSchedule(int $storeId, int $day, string $open, string $close): array
    {
        $sql = "INSERT INTO store_schedules (store_id, day_of_week, open_time, close_time) 
                VALUES (:store_id, :day, :open, :close)";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            'store_id' => $storeId,
            'day'      => $day,
            'open'     => $open,
            'close'    => $close
        ]);

        return ['day_of_week' => self::DAYS[$day], 'open_time' => $open, 'close_time' => $close];
    }

    public function deleteSchedulesByStoreId(int $storeId): void
    {
        $stmt = $this->pdo->prepare("DELETE FROM store_schedules WHERE store_id = :id");
        $stmt->execute(['id' => $storeId]);
    }

    // --- HELPERS D'HYDRATATION ---

    /**
     * Transforme un Statement de magasins en tableau d'objets Store 
     * en chargeant tous les horaires associés en une seule requête groupée.
     */
    private function computeEntitiesArray(\PDOStatement $stmt): array 
    {
        // 1. On récupère d'abord tous les magasins
        $storesData = $stmt->fetchAll(PDO::FETCH_ASSOC);
        if (empty($storesData)) {
            return [];
        }

        // 2. On prépare la récupération groupée des horaires
        $storeIds = array_column($storesData, 'id');
        $placeholders = implode(',', array_fill(0, count($storeIds), '?'));

        // Note : On met 'store_id' en premier dans le SELECT pour PDO::FETCH_GROUP
        $sql = "SELECT store_id, 
                CASE day_of_week
                    WHEN 0 THEN 'Dimanche'
                    WHEN 1 THEN 'Lundi'
                    WHEN 2 THEN 'Mardi'
                    WHEN 3 THEN 'Mercredi'
                    WHEN 4 THEN 'Jeudi'
                    WHEN 5 THEN 'Vendredi'
                    WHEN 6 THEN 'Samedi'
                END AS day_of_week,
                open_time, close_time 
                FROM store_schedules 
                WHERE store_id IN ($placeholders) 
                ORDER BY day_of_week, open_time";

        $stmtSch = $this->pdo->prepare($sql);
        $stmtSch->execute($storeIds);

        // FETCH_GROUP va créer un tableau où chaque clé est un store_id 
        // et chaque valeur est la liste de ses horaires.
        $schedulesByStore = $stmtSch->fetchAll(PDO::FETCH_GROUP | PDO::FETCH_ASSOC);

        // 3. On boucle sur les magasins pour créer les entités
        $entities = [];
        foreach ($storesData as $row) {
            $store = $this->mapToEntity($row);
            
            // On récupère les horaires groupés pour cet ID, ou un tableau vide
            $schedules = $schedulesByStore[$row['id']] ?? [];
            $store->setSchedules($schedules);
            
            $entities[] = $store;
        }

        return $entities;
    }

    private function mapToEntity(array $data): Store
    {
        return new Store(
            id: (int)$data['id'],
            name: $data['name'],
            slug: $data['slug'],
            zipCode: $data['zip_code'],
            address: $data['address'],
            email: $data['email'] ?? null,
            phone: $data['phone'] ?? null,
            isActive: $data['is_active'] === 1
        );
    }
}