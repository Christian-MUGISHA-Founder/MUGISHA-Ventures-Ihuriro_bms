<?php declare(strict_types=1);

require_once __DIR__ . '/../models/Sale.php';
require_once __DIR__ . '/../models/Customer.php';
require_once __DIR__ . '/../models/Product.php';
require_once __DIR__ . '/../models/Inventory.php';

class SalesController {
    private $saleModel;
    private $customerModel;
    private $productModel;
    private $inventoryModel;

    public function __construct() {
        $this->saleModel = new Sale();
        $this->customerModel = new Customer();
        $this->productModel = new Product();
        $this->inventoryModel = new Inventory();
    }

    public function index(): array {
        $page = (int) ($_GET['page'] ?? 1);
        $limit = 20;
        $offset = ($page - 1) * $limit;

        return [
            'sales' => $this->saleModel->getAll($limit, $offset),
            'total' => $this->saleModel->getSalesCount(),
            'page' => $page,
            'limit' => $limit
        ];
    }

    public function create(): array {
        return [
            'customers' => $this->customerModel->getAll(100),
            'products' => $this->productModel->getAll(100)
        ];
    }

    public function store(array $data): array {
        $errors = $this->validateSale($data);

        if (!empty($errors)) {
            return ['success' => false, 'errors' => $errors];
        }

        // Generate sale number
        $data['sale_number'] = $this->saleModel->generateSaleNumber();
        $data['sale_date'] = $data['sale_date'] ?? date('Y-m-d');

        $saleId = $this->saleModel->create($data);

        if (!$saleId) {
            return ['success' => false, 'message' => 'Failed to create sale'];
        }

        // Add sale items and update inventory
        if (!empty($data['items'])) {
            foreach ($data['items'] as $item) {
                $this->addSaleItem($saleId, $item);
            }
        }

        return [
            'success' => true,
            'message' => 'Sale recorded successfully',
            'sale_id' => $saleId,
            'sale_number' => $data['sale_number']
        ];
    }

    public function show(int $id): ?array {
        $sale = $this->saleModel->getById($id);

        if (!$sale) {
            return null;
        }

        // Get sale items
        $items = $this->getSaleItems($id);

        return [
            'sale' => $sale,
            'items' => $items
        ];
    }

    public function byCustomer(int $customerId): array {
        $customer = $this->customerModel->getById($customerId);

        if (!$customer) {
            return ['success' => false, 'message' => 'Customer not found'];
        }

        return [
            'customer' => $customer,
            'sales' => $this->saleModel->getByCustomer($customerId),
            'total_spent' => $this->customerModel->getCustomerSalesTotal($customerId)
        ];
    }

    public function byDateRange(string $startDate, string $endDate): array {
        return [
            'sales' => $this->saleModel->getByDateRange($startDate, $endDate),
            'start_date' => $startDate,
            'end_date' => $endDate
        ];
    }

    public function daily(string $date = null): array {
        $date = $date ?? date('Y-m-d');

        return [
            'sales' => $this->saleModel->getByDateRange($date, $date),
            'daily_total' => $this->saleModel->getDailySales($date),
            'date' => $date
        ];
    }

    public function monthly(int $month = null, int $year = null): array {
        $month = $month ?? (int) date('m');
        $year = $year ?? (int) date('Y');

        return [
            'monthly_total' => $this->saleModel->getMonthlySales($month, $year),
            'month' => $month,
            'year' => $year
        ];
    }

    public function pendingPayments(): array {
        return [
            'sales' => $this->saleModel->getPendingPayments()
        ];
    }

    public function updatePaymentStatus(int $id, string $status): array {
        $sale = $this->saleModel->getById($id);

        if (!$sale) {
            return ['success' => false, 'message' => 'Sale not found'];
        }

        if (!in_array($status, ['paid', 'pending', 'partial'])) {
            return ['success' => false, 'message' => 'Invalid payment status'];
        }

        if ($this->saleModel->update($id, ['payment_status' => $status])) {
            return ['success' => true, 'message' => 'Payment status updated successfully'];
        }

        return ['success' => false, 'message' => 'Failed to update payment status'];
    }

    public function stats(): array {
        return [
            'total_sales' => $this->saleModel->getSalesCount(),
            'total_revenue' => $this->saleModel->getTotalSales(),
            'average_sale' => $this->saleModel->getAverageSaleValue(),
            'today_sales' => $this->saleModel->getDailySales(date('Y-m-d')),
            'pending_payments' => count($this->saleModel->getPendingPayments())
        ];
    }

    private function validateSale(array $data): array {
        $errors = [];

        if (empty($data['user_id'])) {
            $errors['user_id'] = 'User is required';
        }

        if (empty($data['final_amount']) || !is_numeric($data['final_amount']) || $data['final_amount'] <= 0) {
            $errors['final_amount'] = 'Final amount must be a positive number';
        }

        if (!empty($data['items']) && !is_array($data['items'])) {
            $errors['items'] = 'Invalid sale items';
        }

        return $errors;
    }

    private function addSaleItem(int $saleId, array $item): bool {
        // Validate item
        if (empty($item['product_id']) || empty($item['quantity'])) {
            return false;
        }

        // Get product
        $product = $this->productModel->getById((int) $item['product_id']);

        if (!$product) {
            return false;
        }

        // Check inventory
        $inventory = $this->inventoryModel->getByProductId((int) $item['product_id']);

        if (!$inventory || $inventory['quantity_on_hand'] < (int) $item['quantity']) {
            return false;
        }

        // Insert sale item
        $query = "INSERT INTO sale_items (sale_id, product_id, quantity, unit_price, line_total)
                  VALUES (:sale_id, :product_id, :quantity, :unit_price, :line_total)";

        $conn = new Database();
        $stmt = $conn->getConnection()->prepare($query);

        $lineTotal = (int) $item['quantity'] * (float) $item['unit_price'];

        $stmt->execute([
            ':sale_id' => $saleId,
            ':product_id' => (int) $item['product_id'],
            ':quantity' => (int) $item['quantity'],
            ':unit_price' => (float) $item['unit_price'],
            ':line_total' => $lineTotal
        ]);

        // Adjust inventory
        return $this->inventoryModel->adjustQuantity((int) $item['product_id'], -((int) $item['quantity']));
    }

    private function getSaleItems(int $saleId): array {
        $conn = new Database();
        $query = "SELECT si.*, p.name as product_name, p.sku
                  FROM sale_items si
                  JOIN products p ON si.product_id = p.id
                  WHERE si.sale_id = :sale_id";

        $stmt = $conn->getConnection()->prepare($query);
        $stmt->bindParam(':sale_id', $saleId, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
