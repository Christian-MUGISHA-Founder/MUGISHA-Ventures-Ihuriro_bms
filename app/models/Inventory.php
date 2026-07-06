<?php declare(strict_types=1);

class Inventory {
    private $conn;
    private $table = "inventory";

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function getByProductId(int $productId): ?array {
        $query = "SELECT * FROM " . $this->table . " WHERE product_id = :product_id LIMIT 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':product_id', $productId, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function getAll(): array {
        $query = "SELECT i.*, p.name as product_name, p.sku, c.name as category_name
                  FROM " . $this->table . " i
                  JOIN products p ON i.product_id = p.id
                  JOIN categories c ON p.category_id = c.id
                  WHERE p.is_active = TRUE
                  ORDER BY p.name";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getLowStock(): array {
        $query = "SELECT i.*, p.name as product_name, p.sku, c.name as category_name
                  FROM " . $this->table . " i
                  JOIN products p ON i.product_id = p.id
                  JOIN categories c ON p.category_id = c.id
                  WHERE p.is_active = TRUE AND i.quantity_on_hand <= i.reorder_level
                  ORDER BY i.quantity_on_hand ASC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create(int $productId, int $quantity = 0, int $reorderLevel = 5, int $reorderQty = 10): ?int {
        $query = "INSERT INTO " . $this->table . "
                  (product_id, quantity_on_hand, reorder_level, reorder_quantity)
                  VALUES (:product_id, :quantity, :reorder_level, :reorder_qty)";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':product_id', $productId, PDO::PARAM_INT);
        $stmt->bindParam(':quantity', $quantity, PDO::PARAM_INT);
        $stmt->bindParam(':reorder_level', $reorderLevel, PDO::PARAM_INT);
        $stmt->bindParam(':reorder_qty', $reorderQty, PDO::PARAM_INT);
        
        if ($stmt->execute()) {
            return (int) $this->conn->lastInsertId();
        }
        return null;
    }

    public function updateQuantity(int $productId, int $newQuantity): bool {
        $query = "UPDATE " . $this->table . " 
                  SET quantity_on_hand = :quantity, last_stock_check = NOW()
                  WHERE product_id = :product_id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':quantity', $newQuantity, PDO::PARAM_INT);
        $stmt->bindParam(':product_id', $productId, PDO::PARAM_INT);
        
        return $stmt->execute();
    }

    public function adjustQuantity(int $productId, int $adjustment): bool {
        $query = "UPDATE " . $this->table . " 
                  SET quantity_on_hand = quantity_on_hand + :adjustment,
                      last_stock_check = NOW()
                  WHERE product_id = :product_id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':adjustment', $adjustment, PDO::PARAM_INT);
        $stmt->bindParam(':product_id', $productId, PDO::PARAM_INT);
        
        return $stmt->execute();
    }

    public function updateReorderLevels(int $productId, int $reorderLevel, int $reorderQty): bool {
        $query = "UPDATE " . $this->table . " 
                  SET reorder_level = :reorder_level, reorder_quantity = :reorder_qty
                  WHERE product_id = :product_id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':reorder_level', $reorderLevel, PDO::PARAM_INT);
        $stmt->bindParam(':reorder_qty', $reorderQty, PDO::PARAM_INT);
        $stmt->bindParam(':product_id', $productId, PDO::PARAM_INT);
        
        return $stmt->execute();
    }

    public function getTotalInventoryValue(): float {
        $query = "SELECT SUM(i.quantity_on_hand * p.cost_price) as total_value
                  FROM " . $this->table . " i
                  JOIN products p ON i.product_id = p.id
                  WHERE p.is_active = TRUE";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return (float) ($result['total_value'] ?? 0);
    }

    public function getTotalItems(): int {
        $query = "SELECT SUM(quantity_on_hand) as total FROM " . $this->table;
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return (int) ($result['total'] ?? 0);
    }

    public function getStockStatus(): array {
        $query = "SELECT 
                    COUNT(CASE WHEN quantity_on_hand = 0 THEN 1 END) as out_of_stock,
                    COUNT(CASE WHEN quantity_on_hand <= reorder_level THEN 1 END) as low_stock,
                    COUNT(*) as total_products
                  FROM " . $this->table;
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: [];
    }
}
