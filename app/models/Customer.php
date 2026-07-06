<?php declare(strict_types=1);

class Customer {
    private $conn;
    private $table = "customers";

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

    public function getByType(string $type, int $limit = 50): array {
        $query = "SELECT * FROM " . $this->table . " 
                  WHERE customer_type = :type AND is_active = TRUE 
                  ORDER BY name LIMIT :limit";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':type', $type);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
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

    public function create(array $data): ?int {
        $query = "INSERT INTO " . $this->table . "
                  (name, phone, email, address, city, customer_type, credit_limit)
                  VALUES (:name, :phone, :email, :address, :city, :customer_type, :credit_limit)";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':name', $data['name']);
        $stmt->bindParam(':phone', $data['phone']);
        $stmt->bindParam(':email', $data['email'] ?? null);
        $stmt->bindParam(':address', $data['address'] ?? null);
        $stmt->bindParam(':city', $data['city'] ?? null);
        $stmt->bindParam(':customer_type', $data['customer_type'] ?? 'retail');
        $stmt->bindParam(':credit_limit', $data['credit_limit'] ?? 0);
        
        if ($stmt->execute()) {
            return (int) $this->conn->lastInsertId();
        }
        return null;
    }

    public function update(int $id, array $data): bool {
        $fields = [];
        $params = [':id' => $id];
        
        $allowedFields = ['name', 'phone', 'email', 'address', 'city', 'customer_type', 'credit_limit', 'is_active'];
        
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

    public function getTotalCustomers(): int {
        $query = "SELECT COUNT(*) as total FROM " . $this->table . " WHERE is_active = TRUE";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return (int) $result['total'];
    }

    public function getCustomerSalesTotal(int $customerId): float {
        $query = "SELECT SUM(final_amount) as total FROM sales WHERE customer_id = :customer_id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':customer_id', $customerId, PDO::PARAM_INT);
        $stmt->execute();
        
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return (float) ($result['total'] ?? 0);
    }

    public function getTopCustomers(int $limit = 10): array {
        $query = "SELECT c.*, COUNT(s.id) as sale_count, SUM(s.final_amount) as total_spent
                  FROM " . $this->table . " c
                  LEFT JOIN sales s ON c.id = s.customer_id
                  WHERE c.is_active = TRUE
                  GROUP BY c.id
                  ORDER BY total_spent DESC
                  LIMIT :limit";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
