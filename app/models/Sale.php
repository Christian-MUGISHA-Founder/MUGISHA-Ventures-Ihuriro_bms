<?php declare(strict_types=1);

class Sale {
    private $conn;
    private $table = "sales";

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function getAll(int $limit = 50, int $offset = 0): array {
        $query = "SELECT s.*, c.name as customer_name, u.first_name, u.last_name
                  FROM " . $this->table . " s
                  LEFT JOIN customers c ON s.customer_id = c.id
                  JOIN users u ON s.user_id = u.id
                  ORDER BY s.created_at DESC
                  LIMIT :limit OFFSET :offset";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById(int $id): ?array {
        $query = "SELECT s.*, c.name as customer_name, u.first_name, u.last_name
                  FROM " . $this->table . " s
                  LEFT JOIN customers c ON s.customer_id = c.id
                  JOIN users u ON s.user_id = u.id
                  WHERE s.id = :id LIMIT 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function getBySaleNumber(string $saleNumber): ?array {
        $query = "SELECT s.*, c.name as customer_name, u.first_name, u.last_name
                  FROM " . $this->table . " s
                  LEFT JOIN customers c ON s.customer_id = c.id
                  JOIN users u ON s.user_id = u.id
                  WHERE s.sale_number = :sale_number LIMIT 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':sale_number', $saleNumber);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function getByDateRange(string $startDate, string $endDate): array {
        $query = "SELECT s.*, c.name as customer_name, u.first_name, u.last_name
                  FROM " . $this->table . " s
                  LEFT JOIN customers c ON s.customer_id = c.id
                  JOIN users u ON s.user_id = u.id
                  WHERE s.sale_date BETWEEN :start_date AND :end_date
                  ORDER BY s.sale_date DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':start_date', $startDate);
        $stmt->bindParam(':end_date', $endDate);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getByCustomer(int $customerId, int $limit = 50): array {
        $query = "SELECT s.*, c.name as customer_name, u.first_name, u.last_name
                  FROM " . $this->table . " s
                  JOIN customers c ON s.customer_id = c.id
                  JOIN users u ON s.user_id = u.id
                  WHERE s.customer_id = :customer_id
                  ORDER BY s.sale_date DESC
                  LIMIT :limit";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':customer_id', $customerId, PDO::PARAM_INT);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create(array $data): ?int {
        $query = "INSERT INTO " . $this->table . "
                  (sale_number, customer_id, user_id, sale_date, total_amount, tax_amount, 
                   discount_amount, final_amount, payment_method, payment_status, notes)
                  VALUES (:sale_number, :customer_id, :user_id, :sale_date, :total_amount, 
                          :tax_amount, :discount_amount, :final_amount, :payment_method, 
                          :payment_status, :notes)";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':sale_number', $data['sale_number']);
        $stmt->bindParam(':customer_id', $data['customer_id'] ?? null);
        $stmt->bindParam(':user_id', $data['user_id'], PDO::PARAM_INT);
        $stmt->bindParam(':sale_date', $data['sale_date']);
        $stmt->bindParam(':total_amount', $data['total_amount']);
        $stmt->bindParam(':tax_amount', $data['tax_amount'] ?? 0);
        $stmt->bindParam(':discount_amount', $data['discount_amount'] ?? 0);
        $stmt->bindParam(':final_amount', $data['final_amount']);
        $stmt->bindParam(':payment_method', $data['payment_method'] ?? 'cash');
        $stmt->bindParam(':payment_status', $data['payment_status'] ?? 'paid');
        $stmt->bindParam(':notes', $data['notes'] ?? null);
        
        if ($stmt->execute()) {
            return (int) $this->conn->lastInsertId();
        }
        return null;
    }

    public function update(int $id, array $data): bool {
        $fields = [];
        $params = [':id' => $id];
        
        $allowedFields = ['payment_status', 'payment_method', 'notes'];
        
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

    public function generateSaleNumber(): string {
        $date = date('Ymd');
        $query = "SELECT COUNT(*) as count FROM " . $this->table . " WHERE sale_number LIKE :prefix";
        
        $stmt = $this->conn->prepare($query);
        $prefix = "SALE-$date-%";
        $stmt->bindParam(':prefix', $prefix);
        $stmt->execute();
        
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        $sequence = ((int) $result['count']) + 1;
        
        return "SALE-$date-" . str_pad((string) $sequence, 4, '0', STR_PAD_LEFT);
    }

    public function getDailySales(string $date): float {
        $query = "SELECT SUM(final_amount) as total FROM " . $this->table . " WHERE sale_date = :date";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':date', $date);
        $stmt->execute();
        
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return (float) ($result['total'] ?? 0);
    }

    public function getMonthlySales(int $month, int $year): float {
        $query = "SELECT SUM(final_amount) as total FROM " . $this->table . " 
                  WHERE MONTH(sale_date) = :month AND YEAR(sale_date) = :year";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':month', $month, PDO::PARAM_INT);
        $stmt->bindParam(':year', $year, PDO::PARAM_INT);
        $stmt->execute();
        
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return (float) ($result['total'] ?? 0);
    }

    public function getTotalSales(): float {
        $query = "SELECT SUM(final_amount) as total FROM " . $this->table;
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return (float) ($result['total'] ?? 0);
    }

    public function getAverageSaleValue(): float {
        $query = "SELECT AVG(final_amount) as average FROM " . $this->table;
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return (float) ($result['average'] ?? 0);
    }

    public function getSalesCount(): int {
        $query = "SELECT COUNT(*) as total FROM " . $this->table;
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return (int) $result['total'];
    }

    public function getPendingPayments(): array {
        $query = "SELECT s.*, c.name as customer_name, u.first_name, u.last_name
                  FROM " . $this->table . " s
                  LEFT JOIN customers c ON s.customer_id = c.id
                  JOIN users u ON s.user_id = u.id
                  WHERE s.payment_status IN ('pending', 'partial')
                  ORDER BY s.sale_date DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
