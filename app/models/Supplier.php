<?php declare(strict_types=1);

class Supplier {
    private $conn;
    private $table = "suppliers";

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function getAll(int $limit = 50, int $offset = 0): array {
        $query = "SELECT * FROM " . $this->table . " WHERE is_active = TRUE ORDER BY name LIMIT :limit OFFSET :offset";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById(int $id): ?array {
        $query = "SELECT * FROM " . $this->table . " WHERE id = :id AND is_active = TRUE LIMIT 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function search(string $keyword, int $limit = 50): array {
        $keyword = "%{$keyword}%";
        $query = "SELECT * FROM " . $this->table . " 
                  WHERE (name LIKE :keyword OR phone LIKE :keyword OR email LIKE :keyword) 
                  AND is_active = TRUE 
                  ORDER BY name LIMIT :limit";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':keyword', $keyword);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getByCity(string $city): array {
        $query = "SELECT * FROM " . $this->table . " WHERE city = :city AND is_active = TRUE ORDER BY name";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':city', $city);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create(array $data): ?int {
        $query = "INSERT INTO " . $this->table . "
                  (name, contact_person, email, phone, address, city, payment_terms)
                  VALUES (:name, :contact_person, :email, :phone, :address, :city, :payment_terms)";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':name', $data['name']);
        $stmt->bindParam(':contact_person', $data['contact_person'] ?? null);
        $stmt->bindParam(':email', $data['email'] ?? null);
        $stmt->bindParam(':phone', $data['phone']);
        $stmt->bindParam(':address', $data['address'] ?? null);
        $stmt->bindParam(':city', $data['city'] ?? null);
        $stmt->bindParam(':payment_terms', $data['payment_terms'] ?? null);
        
        if ($stmt->execute()) {
            return (int) $this->conn->lastInsertId();
        }
        return null;
    }

    public function update(int $id, array $data): bool {
        $fields = [];
        $params = [':id' => $id];
        
        $allowedFields = ['name', 'contact_person', 'email', 'phone', 'address', 'city', 'payment_terms', 'is_active'];
        
        foreach ($allowedFields as $field) {
            if (array_key_exists($field, $data)) {
                $fields[] = "$field = :$field";
                $params[":$field"] = $data[$field];
            }
        }
        
        if (empty($fields)) return false;
        
        $query = "UPDATE " . $this->table . " SET " . implode(", ", $fields) . " WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        return $stmt->execute($params);
    }

    public function delete(int $id): bool {
        $query = "UPDATE " . $this->table . " SET is_active = FALSE WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        
        return $stmt->execute();
    }

    public function getSuppliedProducts(int $supplierId): array {
        $query = "SELECT sp.*, p.name as product_name, p.sku
                  FROM supplier_products sp
                  JOIN products p ON sp.product_id = p.id
                  WHERE sp.supplier_id = :supplier_id AND sp.is_active = TRUE
                  ORDER BY p.name";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':supplier_id', $supplierId, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getSuppliersByProduct(int $productId): array {
        $query = "SELECT s.*, sp.supplier_price, sp.lead_time_days
                  FROM " . $this->table . " s
                  JOIN supplier_products sp ON s.id = sp.supplier_id
                  WHERE sp.product_id = :product_id AND s.is_active = TRUE AND sp.is_active = TRUE
                  ORDER BY sp.supplier_price ASC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':product_id', $productId, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function addProduct(int $supplierId, int $productId, array $data): ?int {
        $query = "INSERT INTO supplier_products
                  (supplier_id, product_id, supplier_sku, supplier_price, lead_time_days)
                  VALUES (:supplier_id, :product_id, :supplier_sku, :supplier_price, :lead_time_days)";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':supplier_id', $supplierId, PDO::PARAM_INT);
        $stmt->bindParam(':product_id', $productId, PDO::PARAM_INT);
        $stmt->bindParam(':supplier_sku', $data['supplier_sku'] ?? null);
        $stmt->bindParam(':supplier_price', $data['supplier_price'] ?? null);
        $stmt->bindParam(':lead_time_days', $data['lead_time_days'] ?? 1, PDO::PARAM_INT);
        
        if ($stmt->execute()) {
            return (int) $this->conn->lastInsertId();
        }
        return null;
    }

    public function getTotalSuppliers(): int {
        $query = "SELECT COUNT(*) as total FROM " . $this->table . " WHERE is_active = TRUE";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return (int) $result['total'];
    }
}
