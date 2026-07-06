<?php declare(strict_types=1);

require_once __DIR__ . '/../models/Customer.php';

class CustomerController {
    private $customerModel;

    public function __construct() {
        $this->customerModel = new Customer();
    }

    public function index(): array {
        $page = (int) ($_GET['page'] ?? 1);
        $limit = 20;
        $offset = ($page - 1) * $limit;

        return [
            'customers' => $this->customerModel->getAll($limit, $offset),
            'total' => $this->customerModel->getTotalCustomers(),
            'page' => $page,
            'limit' => $limit
        ];
    }

    public function create(): array {
        return [
            'customer_types' => ['retail' => 'Retail', 'wholesale' => 'Wholesale', 'individual' => 'Individual']
        ];
    }

    public function store(array $data): array {
        $errors = $this->validate($data);

        if (!empty($errors)) {
            return ['success' => false, 'errors' => $errors];
        }

        $id = $this->customerModel->create($data);

        if ($id) {
            return [
                'success' => true,
                'message' => 'Customer created successfully',
                'customer_id' => $id
            ];
        }

        return ['success' => false, 'message' => 'Failed to create customer'];
    }

    public function show(int $id): ?array {
        $customer = $this->customerModel->getById($id);

        if (!$customer) {
            return null;
        }

        return [
            'customer' => $customer,
            'total_spent' => $this->customerModel->getCustomerSalesTotal($id)
        ];
    }

    public function edit(int $id): ?array {
        $customer = $this->customerModel->getById($id);

        if (!$customer) {
            return null;
        }

        return [
            'customer' => $customer,
            'customer_types' => ['retail' => 'Retail', 'wholesale' => 'Wholesale', 'individual' => 'Individual']
        ];
    }

    public function update(int $id, array $data): array {
        $customer = $this->customerModel->getById($id);

        if (!$customer) {
            return ['success' => false, 'message' => 'Customer not found'];
        }

        $errors = $this->validate($data, false);

        if (!empty($errors)) {
            return ['success' => false, 'errors' => $errors];
        }

        if ($this->customerModel->update($id, $data)) {
            return ['success' => true, 'message' => 'Customer updated successfully'];
        }

        return ['success' => false, 'message' => 'Failed to update customer'];
    }

    public function delete(int $id): array {
        $customer = $this->customerModel->getById($id);

        if (!$customer) {
            return ['success' => false, 'message' => 'Customer not found'];
        }

        if ($this->customerModel->delete($id)) {
            return ['success' => true, 'message' => 'Customer deleted successfully'];
        }

        return ['success' => false, 'message' => 'Failed to delete customer'];
    }

    public function search(string $keyword): array {
        return [
            'customers' => $this->customerModel->search($keyword),
            'keyword' => $keyword
        ];
    }

    public function byType(string $type): array {
        return [
            'customers' => $this->customerModel->getByType($type),
            'type' => $type
        ];
    }

    public function topCustomers(int $limit = 10): array {
        return [
            'customers' => $this->customerModel->getTopCustomers($limit)
        ];
    }

    public function stats(): array {
        return [
            'total' => $this->customerModel->getTotalCustomers(),
            'top_customers' => $this->customerModel->getTopCustomers(5)
        ];
    }

    private function validate(array $data, bool $isNew = true): array {
        $errors = [];

        if (empty($data['name'])) {
            $errors['name'] = 'Customer name is required';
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
