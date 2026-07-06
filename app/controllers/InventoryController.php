<?php declare(strict_types=1);

require_once __DIR__ . '/../models/Inventory.php';
require_once __DIR__ . '/../models/Product.php';

class InventoryController {
    private $inventoryModel;
    private $productModel;

    public function __construct() {
        $this->inventoryModel = new Inventory();
        $this->productModel = new Product();
    }

    public function index(): array {
        return [
            'inventory' => $this->inventoryModel->getAll(),
            'status' => $this->inventoryModel->getStockStatus(),
            'total_value' => $this->inventoryModel->getTotalInventoryValue(),
            'total_items' => $this->inventoryModel->getTotalItems()
        ];
    }

    public function lowStock(): array {
        return [
            'items' => $this->inventoryModel->getLowStock(),
            'status' => $this->inventoryModel->getStockStatus()
        ];
    }

    public function view(int $productId): ?array {
        $product = $this->productModel->getById($productId);

        if (!$product) {
            return null;
        }

        $inventory = $this->inventoryModel->getByProductId($productId);

        return [
            'product' => $product,
            'inventory' => $inventory
        ];
    }

    public function updateQuantity(int $productId, int $quantity): array {
        $product = $this->productModel->getById($productId);

        if (!$product) {
            return ['success' => false, 'message' => 'Product not found'];
        }

        if ($this->inventoryModel->updateQuantity($productId, $quantity)) {
            return ['success' => true, 'message' => 'Quantity updated successfully'];
        }

        return ['success' => false, 'message' => 'Failed to update quantity'];
    }

    public function adjustQuantity(int $productId, int $adjustment): array {
        $product = $this->productModel->getById($productId);

        if (!$product) {
            return ['success' => false, 'message' => 'Product not found'];
        }

        $inventory = $this->inventoryModel->getByProductId($productId);

        if (!$inventory) {
            return ['success' => false, 'message' => 'Product inventory record not found'];
        }

        $newQuantity = $inventory['quantity_on_hand'] + $adjustment;

        if ($newQuantity < 0) {
            return ['success' => false, 'message' => 'Insufficient stock'];
        }

        if ($this->inventoryModel->adjustQuantity($productId, $adjustment)) {
            return [
                'success' => true,
                'message' => 'Quantity adjusted successfully',
                'new_quantity' => $newQuantity
            ];
        }

        return ['success' => false, 'message' => 'Failed to adjust quantity'];
    }

    public function updateReorderLevels(int $productId, int $reorderLevel, int $reorderQty): array {
        $inventory = $this->inventoryModel->getByProductId($productId);

        if (!$inventory) {
            return ['success' => false, 'message' => 'Inventory record not found'];
        }

        if ($this->inventoryModel->updateReorderLevels($productId, $reorderLevel, $reorderQty)) {
            return ['success' => true, 'message' => 'Reorder levels updated successfully'];
        }

        return ['success' => false, 'message' => 'Failed to update reorder levels'];
    }

    public function stats(): array {
        $status = $this->inventoryModel->getStockStatus();

        return [
            'total_products' => (int) $status['total_products'] ?? 0,
            'low_stock' => (int) $status['low_stock'] ?? 0,
            'out_of_stock' => (int) $status['out_of_stock'] ?? 0,
            'total_items' => $this->inventoryModel->getTotalItems(),
            'total_value' => $this->inventoryModel->getTotalInventoryValue()
        ];
    }
}
