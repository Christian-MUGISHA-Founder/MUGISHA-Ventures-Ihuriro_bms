<?php declare(strict_types=1);

require_once __DIR__ . '/../models/Product.php';
require_once __DIR__ . '/../models/Category.php';

class ProductController {
    private $productModel;
    private $categoryModel;

    public function __construct() {
        $this->productModel = new Product();
        $this->categoryModel = new Category();
    }

    public function index(): array {
        $page = (int) ($_GET['page'] ?? 1);
        $limit = 20;
        $offset = ($page - 1) * $limit;

        return [
            'products' => $this->productModel->getAll($limit, $offset),
            'total' => $this->productModel->count(),
            'page' => $page,
            'limit' => $limit,
            'categories' => $this->categoryModel->getAll()
        ];
    }

    public function show(int $id): ?array {
        $product = $this->productModel->getById($id);
        
        if (!$product) {
            return null;
        }

        return [
            'product' => $product,
            'categories' => $this->categoryModel->getAll()
        ];
    }

    public function create(): array {
        return [
            'categories' => $this->categoryModel->getAll()
        ];
    }

    public function store(array $data): array {
        $errors = $this->validate($data);

        if (!empty($errors)) {
            return ['success' => false, 'errors' => $errors];
        }

        $id = $this->productModel->create($data);

        if ($id) {
            return [
                'success' => true,
                'message' => 'Product created successfully',
                'product_id' => $id
            ];
        }

        return ['success' => false, 'message' => 'Failed to create product'];
    }

    public function edit(int $id): ?array {
        $product = $this->productModel->getById($id);

        if (!$product) {
            return null;
        }

        return [
            'product' => $product,
            'categories' => $this->categoryModel->getAll()
        ];
    }

    public function update(int $id, array $data): array {
        $product = $this->productModel->getById($id);

        if (!$product) {
            return ['success' => false, 'message' => 'Product not found'];
        }

        $errors = $this->validate($data, false);

        if (!empty($errors)) {
            return ['success' => false, 'errors' => $errors];
        }

        if ($this->productModel->update($id, $data)) {
            return ['success' => true, 'message' => 'Product updated successfully'];
        }

        return ['success' => false, 'message' => 'Failed to update product'];
    }

    public function delete(int $id): array {
        $product = $this->productModel->getById($id);

        if (!$product) {
            return ['success' => false, 'message' => 'Product not found'];
        }

        if ($this->productModel->delete($id)) {
            return ['success' => true, 'message' => 'Product deleted successfully'];
        }

        return ['success' => false, 'message' => 'Failed to delete product'];
    }

    public function search(string $keyword): array {
        return [
            'products' => $this->productModel->search($keyword),
            'keyword' => $keyword,
            'categories' => $this->categoryModel->getAll()
        ];
    }

    public function byCategory(int $categoryId): array {
        $category = $this->categoryModel->getById($categoryId);

        if (!$category) {
            return ['success' => false, 'message' => 'Category not found'];
        }

        $page = (int) ($_GET['page'] ?? 1);
        $limit = 20;
        $offset = ($page - 1) * $limit;

        return [
            'category' => $category,
            'products' => $this->productModel->getByCategory($categoryId, $limit, $offset),
            'page' => $page,
            'limit' => $limit
        ];
    }

    public function lowStock(): array {
        return [
            'products' => $this->productModel->getLowStockProducts(),
            'categories' => $this->categoryModel->getAll()
        ];
    }

    public function stats(): array {
        return [
            'total' => $this->productModel->count(),
            'average_cost' => $this->productModel->getAverageCostPrice(),
            'average_profit' => $this->productModel->getAverageProfit(),
            'categories' => $this->categoryModel->count()
        ];
    }

    private function validate(array $data, bool $isNew = true): array {
        $errors = [];

        if (empty($data['name'])) {
            $errors['name'] = 'Product name is required';
        }

        if (empty($data['category_id'])) {
            $errors['category_id'] = 'Category is required';
        }

        if (empty($data['unit_price'])) {
            $errors['unit_price'] = 'Unit price is required';
        } elseif (!is_numeric($data['unit_price']) || $data['unit_price'] <= 0) {
            $errors['unit_price'] = 'Unit price must be a positive number';
        }

        if (empty($data['cost_price'])) {
            $errors['cost_price'] = 'Cost price is required';
        } elseif (!is_numeric($data['cost_price']) || $data['cost_price'] <= 0) {
            $errors['cost_price'] = 'Cost price must be a positive number';
        }

        return $errors;
    }
}
