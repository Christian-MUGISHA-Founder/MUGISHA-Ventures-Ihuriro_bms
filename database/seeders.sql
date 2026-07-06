-- Sample Data for ihuriro_ms

-- Insert Users (Passwords: password123 hashed with password_hash)
INSERT INTO users (first_name, last_name, email, phone, username, password, role) VALUES
('Jean', 'Bugingo', 'jean@ihuriro.rw', '+250788123456', 'jean_admin', '$2y$10$YourHashedPassword123456789012345678901234567890123456', 'admin'),
('Alice', 'Mukeshimana', 'alice@ihuriro.rw', '+250788234567', 'alice_manager', '$2y$10$YourHashedPassword123456789012345678901234567890123456', 'manager'),
('Bob', 'Niyonkuru', 'bob@ihuriro.rw', '+250788345678', 'bob_staff', '$2y$10$YourHashedPassword123456789012345678901234567890123456', 'staff'),
('Grace', 'Uwimana', 'grace@ihuriro.rw', '+250788456789', 'grace_staff', '$2y$10$YourHashedPassword123456789012345678901234567890123456', 'staff');

-- Insert Categories
INSERT INTO categories (name, description, component_type) VALUES
('Engine Parts', 'Engine components and parts', 'motorcycle'),
('Tires & Wheels', 'Tires, rims, and wheel components', 'both'),
('Brakes', 'Brake pads, discs, and brake systems', 'both'),
('Lights & Electrical', 'Headlights, taillights, batteries, spark plugs', 'both'),
('Suspension', 'Shock absorbers, springs, suspension parts', 'motorcycle'),
('Exhaust', 'Mufflers, pipes, exhaust systems', 'motorcycle'),
('Chains & Sprockets', 'Chains, sprockets, and transmission parts', 'both'),
('Accessories', 'Mirrors, handles, grips, covers', 'both'),
('Bicycle Parts', 'Bicycle specific components', 'bicycle');

-- Insert Products (Motorcycle Components)
INSERT INTO products (category_id, name, description, unit_price, cost_price, unit_type, sku) VALUES
(1, 'Engine Oil 10W-40', 'High quality motorcycle engine oil', 8000, 5000, 'Liter', 'OIL-1040-001'),
(2, 'Motorcycle Tire 80/100-14', 'Durable motorcycle tire', 25000, 15000, 'Piece', 'TIRE-80100-001'),
(3, 'Brake Pads Set', 'Front and rear brake pads', 12000, 7000, 'Piece', 'BRAKE-PAD-001'),
(4, 'Battery 12V 5AH', 'Rechargeable motorcycle battery', 35000, 20000, 'Piece', 'BATT-12V-001'),
(4, 'Spark Plug NGK', 'Standard motorcycle spark plug', 3000, 1500, 'Piece', 'SPARK-NGK-001'),
(5, 'Shock Absorber Pair', 'Motorcycle shock absorber set', 45000, 25000, 'Piece', 'SHOCK-ABS-001'),
(6, 'Exhaust Muffler', 'Chrome exhaust muffler', 28000, 15000, 'Piece', 'MUFF-CHR-001'),
(7, 'Motorcycle Chain', '428 Chain 100 links', 15000, 8000, 'Piece', 'CHAIN-428-001'),
(7, 'Sprocket 14T', 'Front sprocket 14 teeth', 8000, 4000, 'Piece', 'SPR-14T-001'),
(8, 'Mirror Set', 'Rear view mirror pair', 7000, 3500, 'Piece', 'MIRROR-SET-001'),
(9, 'Bicycle Tire 24x1.95', 'Mountain bike tire', 5000, 2500, 'Piece', 'BTIRE-24-001'),
(9, 'Bicycle Chain', 'Standard bicycle chain', 4000, 2000, 'Piece', 'BCHAIN-STD-001'),
(3, 'Bicycle Brake Pads', 'V-brake pads for bicycles', 2000, 1000, 'Piece', 'BBRAKE-V-001'),
(2, 'Bicycle Rim 24\"', 'Aluminum bicycle rim', 8000, 4000, 'Piece', 'BRIM-24-001');

-- Insert Suppliers
INSERT INTO suppliers (name, contact_person, email, phone, address, city, payment_terms) VALUES
('Kigali Auto Parts Ltd', 'James Ushindi', 'james@kigaliparts.rw', '+250785555555', 'KN 3 St, Nyarutarama', 'Kigali', 'Net 30'),
('East Africa Components', 'Maria Ochoa', 'maria@eacmp.ke', '+254722888888', 'Nairobi, Kenya', 'Nairobi', 'Prepaid'),
('Rwanda Bike Imports', 'Pierre Muvunyi', 'pierre@rwandabike.rw', '+250787777777', 'Muhima, Kigali', 'Kigali', 'Net 15'),
('Motorcycle Hub', 'Samuel Habimana', 'samuel@moto-hub.rw', '+250786666666', 'Gitega, Gitega Province', 'Gitega', 'COD');

-- Insert Supplier Products
INSERT INTO supplier_products (supplier_id, product_id, supplier_sku, supplier_price, lead_time_days) VALUES
(1, 1, 'KAP-OIL-001', 4500, 2),
(1, 2, 'KAP-TIRE-001', 14000, 3),
(1, 3, 'KAP-BRAKE-001', 6500, 2),
(2, 4, 'EAC-BATT-001', 18000, 5),
(2, 5, 'EAC-SPARK-001', 1200, 3),
(3, 11, 'RWB-BTIRE-001', 2300, 2),
(3, 12, 'RWB-BCHAIN-001', 1800, 2),
(4, 6, 'MH-SHOCK-001', 23000, 4),
(4, 7, 'MH-MUFF-001', 14000, 3);

-- Insert Inventory
INSERT INTO inventory (product_id, quantity_on_hand, reorder_level, reorder_quantity) VALUES
(1, 45, 10, 20),
(2, 32, 5, 15),
(3, 28, 5, 10),
(4, 15, 5, 10),
(5, 60, 10, 20),
(6, 12, 3, 8),
(7, 20, 5, 10),
(8, 50, 10, 25),
(9, 35, 10, 15),
(10, 22, 5, 10),
(11, 18, 5, 15),
(12, 25, 5, 10),
(13, 40, 10, 20),
(14, 10, 3, 8);

-- Insert Customers
INSERT INTO customers (name, phone, email, address, city, customer_type, credit_limit) VALUES
('Kigali Moto Rental', '+250788111111', 'contact@kigarent.rw', 'Kacyiru, Kigali', 'Kigali', 'wholesale', 500000),
('Jean Pierre Repairs', '+250789222222', 'jp@jprepairs.rw', 'Remera, Kigali', 'Kigali', 'retail', 100000),
('Muhima Bike Shop', '+250787333333', NULL, 'Muhima, Kigali', 'Kigali', 'retail', 50000),
('Northern Transport Ltd', '+250786444444', 'fleet@northtrans.rw', 'Musanze, North', 'Musanze', 'wholesale', 300000),
('Individual Customers', '+250788555555', NULL, 'Various', 'Various', 'individual', 0);

-- Insert Sample Sales
INSERT INTO sales (sale_number, customer_id, user_id, sale_date, total_amount, tax_amount, discount_amount, final_amount, payment_method, payment_status) VALUES
('SALE-2024-001', 1, 1, '2024-07-01', 150000, 15000, 5000, 160000, 'cash', 'paid'),
('SALE-2024-002', 2, 2, '2024-07-02', 85000, 8500, 0, 93500, 'cash', 'paid'),
('SALE-2024-003', 3, 3, '2024-07-03', 220000, 22000, 10000, 232000, 'cash', 'paid'),
('SALE-2024-004', 4, 1, '2024-07-03', 450000, 45000, 20000, 475000, 'credit', 'pending'),
('SALE-2024-005', 2, 2, '2024-07-04', 65000, 6500, 0, 71500, 'cash', 'paid');

-- Insert Sale Items
INSERT INTO sale_items (sale_id, product_id, quantity, unit_price, discount_percent, line_total) VALUES
(1, 1, 10, 8000, 0, 80000),
(1, 3, 5, 12000, 5, 60000),
(2, 5, 20, 3000, 0, 60000),
(2, 9, 5, 8000, 0, 25000),
(3, 2, 3, 25000, 0, 75000),
(3, 4, 2, 35000, 0, 70000),
(3, 6, 2, 45000, 0, 75000),
(4, 1, 25, 8000, 0, 200000),
(4, 7, 5, 28000, 0, 140000),
(4, 11, 10, 5000, 0, 50000),
(5, 5, 15, 3000, 0, 45000),
(5, 13, 10, 2000, 0, 20000);

-- Insert Purchase Orders
INSERT INTO purchase_orders (po_number, supplier_id, user_id, order_date, expected_delivery, total_amount, status) VALUES
('PO-2024-001', 1, 1, '2024-06-28', '2024-07-02', 180000, 'received'),
('PO-2024-002', 2, 2, '2024-07-02', '2024-07-10', 250000, 'ordered'),
('PO-2024-003', 3, 1, '2024-07-03', '2024-07-06', 120000, 'ordered'),
('PO-2024-004', 4, 2, '2024-07-04', '2024-07-12', 350000, 'draft');

-- Insert Purchase Order Items
INSERT INTO purchase_order_items (purchase_order_id, product_id, quantity, unit_price, line_total, quantity_received) VALUES
(1, 1, 30, 4500, 135000, 30),
(1, 5, 15, 1200, 18000, 15),
(1, 10, 10, 3500, 35000, 10),
(2, 4, 10, 18000, 180000, 0),
(2, 2, 5, 14000, 70000, 0),
(3, 11, 20, 2300, 46000, 0),
(3, 12, 30, 1800, 54000, 0),
(3, 13, 10, 1000, 10000, 0),
(4, 6, 8, 23000, 184000, 0),
(4, 7, 6, 14000, 84000, 0),
(4, 8, 12, 8000, 96000, 0);

-- Insert Stock Adjustments
INSERT INTO stock_adjustments (product_id, adjustment_type, quantity, reason, adjusted_by, notes) VALUES
(1, 'damage', 2, 'Damaged during storage', 2, 'Oil container cracked'),
(5, 'in', 10, 'Correction of inventory count', 1, 'Found additional stock'),
(9, 'out', 3, 'Lost/Missing', 3, 'Not located during count'),
(2, 'damage', 1, 'Tire punctured', 2, 'Defective upon receipt');
