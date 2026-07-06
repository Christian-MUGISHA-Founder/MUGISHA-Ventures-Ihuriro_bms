<?php declare(strict_types=1);

require_once __DIR__ . '/../models/Supplier.php';
require_once __DIR__ . '/../models/Product.php';

class SupplierController {
    private $supplierModel;
    private $productModel;

    public function __construct() {
        $this->supplierModel = new Supplier();
        $this->productModel = new Product();
    }

    public function index(): array {
        $page = (int) ($_GET['page'] ?? 1);
        $limit = 20;
        $offset = ($page - 1) * $limit;

        return [
            'suppliers' => $this->supplierModel->getAll($limit, $offset),
            'total' => $this->supplierModel->getTotalSuppliers(),
            'page' => $page,
            'limit' => $limit
        ];
    }

    public function create(): array {
        return [
            'products' => $this->productModel->getAll(100)
        ];
    }

    public function store(array $data): array {
        $errors = $this->validate($data);

        if (!empty($errors)) {
            return ['success' => false, 'errors' => $errors];
        }

        $id = $this->supplierModel->create($data);

        if ($id) {
            return [
                'success' => true,
                'message' => 'Supplier created successfully',
                'supplier_id' => $id
            ];
        }

        return ['success' => false, 'message' => 'Failed to create supplier'];
    }

    public function show(int $id): ?array {
        $supplier = $this->supplierModel->getById($id);

        if (!$supplier) {
            return null;
        }

        return [
            'supplier' => $supplier,
            'products' => $this->supplierModel->getSuppliedProducts($id)
        ];
    }

    public function edit(int $id): ?array {
        $supplier = $this->supplierModel->getById($id);

        if (!$supplier) {
            return null;
        }

        return [
            'supplier' => $supplier,
            'products' => $this->supplierModel->getSuppliedProducts($id),
            'all_products' => $this->productModel->getAll(100)
        ];
    }

    public function update(int $id, array $data): array {
        $supplier = $this->supplierModel->getById($id);

        if (!$supplier) {
            return ['success' => false, 'message' => 'Supplier not found'];
        }

        $errors = $this->validate($data, false);

        if (!empty($errors)) {
            return ['success' => false, 'errors' => $errors];
        }

        if ($this->supplierModel->update($id, $data)) {
            return ['success' => true, 'message' => 'Supplier updated successfully'];
        }

        return ['success' => false, 'message' => 'Failed to update supplier'];
    }

    public function delete(int $id): array {
        $supplier = $this->supplierModel->getById($id);

        if (!$supplier) {
            return ['success' => false, 'message' => 'Supplier not found'];
        }

        if ($this->supplierModel->delete($id)) {
            return ['success' => true, 'message' => 'Supplier deleted successfully'];
        }

        return ['success' => false, 'message' => 'Failed to delete supplier'];
    }

    public function search(string $keyword): array {
        return [
            'suppliers' => $this->supplierModel->search($keyword),
            'keyword' => $keyword
        ];
    }

    public function byCity(string $city): array {
        return [
            'suppliers' => $this->supplierModel->getByCity($city),
            'city' => $city
        ];
    }

    public function addProduct(int $supplierId, int $productId, array $data): array {
        $supplier = $this->supplierModel->getById($supplierId);

        if (!$supplier) {
            return ['success' => false, 'message' => 'Supplier not found'];
        }

        $product = $this->productModel->getById($productId);

        if (!$product) {
            return ['success' => false, 'message' => 'Product not found'];
        }

        $id = $this->supplierModel->addProduct($supplierId, $productId, $data);

        if ($id) {
            return [
                'success' => true,
                'message' => 'Product added to supplier successfully',
                'id' => $id
            ];
        }

        return ['success' => false, 'message' => 'Failed to add product to supplier'];
    }

    public function getProductSuppliers(int $productId): array {
        $product = $this->productModel->getById($productId);

        if (!$product) {
            return ['success' => false, 'message' => 'Product not found'];
        }

        return [
            'product' => $product,
            'suppliers' => $this->supplierModel->getSuppliersByProduct($productId)
        ];
    }

    public function stats(): array {
        return [
            'total' => $this->supplierModel->getTotalSuppliers()
        ];
    }

    private function validate(array $data, bool $isNew = true): array {
        $errors = [];

        if (empty($data['name'])) {
            $errors['name'] = 'Supplier name is required';
        }

        if (empty($data['phone'])) {
            $errors['phone'] = 'Phone number is required';
        }

        if (!empty($data['email']) && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Invalid email address';
        }

        return $errors;
    }
}
