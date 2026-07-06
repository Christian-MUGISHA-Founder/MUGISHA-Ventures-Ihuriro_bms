<?php declare(strict_types=1);

class Product {
    private $conn;
    private $table = "products";

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function getAll(int $limit = 50, int $offset = 0): array {
        $query = "SELECT p.*, c.name as category_name 
                  FROM " . $this->table . " p
                  JOIN categories c ON p.category_id = c.id
                  WHERE p.is_active = TRUE
                  ORDER BY p.name
                  LIMIT :limit OFFSET :offset";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById(int $id): ?array {
        $query = "SELECT p.*, c.name as category_name 
                  FROM " . $this->table . " p
                  JOIN categories c ON p.category_id = c.id
                  WHERE p.id = :id AND p.is_active = TRUE LIMIT 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function getBySku(string $sku): ?array {
        $query = "SELECT p.*, c.name as category_name 
                  FROM " . $this->table . " p
                  JOIN categories c ON p.category_id = c.id
                  WHERE p.sku = :sku AND p.is_active = TRUE LIMIT 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':sku', $sku);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function getByCategory(int $categoryId, int $limit = 50, int $offset = 0): array {
        $query = "SELECT p.*, c.name as category_name 
                  FROM " . $this->table . " p
                  JOIN categories c ON p.category_id = c.id
                  WHERE p.category_id = :category_id AND p.is_active = TRUE
                  ORDER BY p.name
                  LIMIT :limit OFFSET :offset";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':category_id', $categoryId, PDO::PARAM_INT);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function search(string $keyword, int $limit = 50): array {
        $keyword = "%{$keyword}%";
        $query = "SELECT p.*, c.name as category_name 
                  FROM " . $this->table . " p
                  JOIN categories c ON p.category_id = c.id
                  WHERE (p.name LIKE :keyword OR p.sku LIKE :keyword) 
                  AND p.is_active = TRUE
                  ORDER BY p.name
                  LIMIT :limit";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':keyword', $keyword);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create(array $data): ?int {
        $query = "INSERT INTO " . $this->table . "
                  (category_id, name, description, unit_price, cost_price, unit_type, sku)
                  VALUES (:category_id, :name, :description, :unit_price, :cost_price, :unit_type, :sku)";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':category_id', $data['category_id'], PDO::PARAM_INT);
        $stmt->bindParam(':name', $data['name']);
        $stmt->bindParam(':description', $data['description'] ?? null);
        $stmt->bindParam(':unit_price', $data['unit_price']);
        $stmt->bindParam(':cost_price', $data['cost_price']);
        $stmt->bindParam(':unit_type', $data['unit_type'] ?? 'Piece');
        $stmt->bindParam(':sku', $data['sku'] ?? null);
        
        if ($stmt->execute()) {
            return (int) $this->conn->lastInsertId();
        }
        return null;
    }

    public function update(int $id, array $data): bool {
        $fields = [];
        $params = [':id' => $id];
        
        $allowedFields = ['category_id', 'name', 'description', 'unit_price', 'cost_price', 'unit_type', 'sku', 'is_active'];
        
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

    public function getWithInventory(int $limit = 50, int $offset = 0): array {
        $query = "SELECT p.*, c.name as category_name, i.quantity_on_hand, i.reorder_level
                  FROM " . $this->table . " p
                  LEFT JOIN categories c ON p.category_id = c.id
                  LEFT JOIN inventory i ON p.id = i.product_id
                  WHERE p.is_active = TRUE
                  ORDER BY p.name
                  LIMIT :limit OFFSET :offset";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getLowStockProducts(int $threshold = 0): array {
        $query = "SELECT p.*, c.name as category_name, i.quantity_on_hand, i.reorder_level
                  FROM " . $this->table . " p
                  JOIN categories c ON p.category_id = c.id
                  JOIN inventory i ON p.id = i.product_id
                  WHERE p.is_active = TRUE 
                  AND (i.quantity_on_hand <= i.reorder_level OR i.quantity_on_hand <= :threshold)
                  ORDER BY i.quantity_on_hand ASC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':threshold', $threshold, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function count(): int {
        $query = "SELECT COUNT(*) as total FROM " . $this->table . " WHERE is_active = TRUE";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return (int) $result['total'];
    }

    public function getAverageCostPrice(): float {
        $query = "SELECT AVG(cost_price) as average FROM " . $this->table . " WHERE is_active = TRUE";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return (float) ($result['average'] ?? 0);
    }

    public function getAverageProfit(): float {
        $query = "SELECT AVG(unit_price - cost_price) as avg_profit FROM " . $this->table . " WHERE is_active = TRUE";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return (float) ($result['avg_profit'] ?? 0);
    }
}
