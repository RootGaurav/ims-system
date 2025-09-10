-- Sample Data for IMS System
-- Insert test data for development and demonstration

USE `ims_system`;

-- Insert sample users (password: 'password' for all)
INSERT INTO `users` (`username`, `email`, `password`, `role`, `full_name`, `phone`, `status`) VALUES
('admin', 'admin@ims.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'System Administrator', '+1-555-0001', 'active'),
('manager', 'manager@ims.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'manager', 'Warehouse Manager', '+1-555-0002', 'active'),
('staff1', 'staff1@ims.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'staff', 'John Smith', '+1-555-0003', 'active'),
('viewer', 'viewer@ims.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'viewer', 'Report Viewer', '+1-555-0004', 'active');

-- Insert sample categories
INSERT INTO `categories` (`name`, `description`, `status`) VALUES
('Electronics', 'Electronic devices and components', 'active'),
('Office Supplies', 'General office and stationery items', 'active'),
('Tools & Equipment', 'Industrial and maintenance tools', 'active'),
('Furniture', 'Office and warehouse furniture', 'active'),
('Safety Equipment', 'Personal protective equipment', 'active');

-- Insert sample locations
INSERT INTO `locations` (`code`, `name`, `type`, `status`) VALUES
('WH01', 'Main Warehouse', 'warehouse', 'active'),
('WH02', 'Secondary Warehouse', 'warehouse', 'active'),
('ST01', 'Store Front', 'store', 'active'),
('TR01', 'Transit Location', 'transit', 'active');

-- Insert sample suppliers
INSERT INTO `suppliers` (`name`, `contact_person`, `email`, `phone`, `address`, `city`, `country`, `status`) VALUES
('TechWorld Supplies', 'Michael Johnson', 'orders@techworld.com', '+1-555-1001', '123 Tech Street', 'San Francisco', 'USA', 'active'),
('Office Pro Ltd', 'Sarah Wilson', 'sales@officepro.com', '+1-555-1002', '456 Business Ave', 'New York', 'USA', 'active'),
('Industrial Tools Inc', 'Robert Brown', 'contact@industrialtools.com', '+1-555-1003', '789 Industrial Blvd', 'Chicago', 'USA', 'active');

-- Insert sample customers
INSERT INTO `customers` (`name`, `email`, `phone`, `address`, `city`, `country`, `status`) VALUES
('ABC Manufacturing Corp', 'purchasing@abcmanufacturing.com', '+1-555-2001', '100 Manufacturing Way', 'Detroit', 'USA', 'active'),
('XYZ Retail Chain', 'orders@xyzretail.com', '+1-555-2002', '200 Retail Plaza', 'Miami', 'USA', 'active'),
('BuildRight Construction', 'supplies@buildright.com', '+1-555-2003', '300 Construction Ave', 'Dallas', 'USA', 'active');

-- Insert sample products
INSERT INTO `products` (`sku`, `name`, `description`, `category_id`, `unit_price`, `cost_price`, `unit_of_measure`, `barcode`, `minimum_stock`, `maximum_stock`, `status`, `created_by`) VALUES
('ELC-001', 'Wireless Mouse', 'Ergonomic wireless optical mouse', 1, 25.99, 15.00, 'PCS', '1234567890123', 10, 100, 'active', 1),
('ELC-002', 'USB Keyboard', 'Standard USB keyboard with numeric keypad', 1, 35.99, 20.00, 'PCS', '1234567890124', 5, 50, 'active', 1),
('OFF-001', 'A4 Paper Ream', '500 sheets of A4 copy paper', 2, 8.99, 5.50, 'REAM', '1234567890125', 20, 200, 'active', 1),
('OFF-002', 'Blue Ink Pen', 'Ballpoint pen with blue ink', 2, 1.99, 0.75, 'PCS', '1234567890126', 50, 500, 'active', 1),
('TLS-001', 'Screwdriver Set', 'Professional screwdriver set', 3, 29.99, 18.00, 'SET', '1234567890127', 5, 30, 'active', 1);

-- Insert sample stock data
INSERT INTO `stock` (`product_id`, `location_id`, `quantity`, `reserved_quantity`, `updated_by`) VALUES
(1, 1, 45.00, 5.00, 1),
(1, 2, 25.00, 2.00, 1),
(2, 1, 22.00, 2.00, 1),
(3, 1, 150.00, 10.00, 1),
(4, 1, 320.00, 20.00, 1),
(5, 1, 18.00, 2.00, 1);

-- Insert sample purchase orders
INSERT INTO `purchase_orders` (`po_number`, `supplier_id`, `status`, `order_date`, `expected_date`, `total_amount`, `notes`, `created_by`) VALUES
('PO2024001', 1, 'received', '2024-01-15', '2024-01-25', 2850.00, 'Quarterly electronics order', 2),
('PO2024002', 2, 'sent', '2024-02-01', '2024-02-15', 1250.00, 'Office supplies restock', 2);

-- Insert sample sales orders
INSERT INTO `sales_orders` (`so_number`, `customer_id`, `status`, `order_date`, `ship_date`, `total_amount`, `notes`, `created_by`) VALUES
('SO2024001', 1, 'shipped', '2024-01-18', '2024-01-20', 850.00, 'Manufacturing equipment order', 1),
('SO2024002', 2, 'confirmed', '2024-02-01', NULL, 1250.00, 'Retail store supplies', 1);

-- Insert activity logs
INSERT INTO `activity_logs` (`user_id`, `action`, `details`, `ip_address`, `user_agent`) VALUES
(1, 'login', 'Admin user logged into system', '192.168.1.100', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)'),
(2, 'product_create', 'Created new product: Wireless Mouse', '192.168.1.101', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)'),
(1, 'stock_adjust', 'Adjusted stock for Blue Ink Pen: +50 units', '192.168.1.100', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)');
