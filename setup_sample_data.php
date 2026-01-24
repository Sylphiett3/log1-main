<?php
require_once __DIR__ . '/config.php';

// Create sample POs for testing PO validation
try {
    if (function_exists('ensure_database_exists')) {
        ensure_database_exists('logistic_procurement_sourcing');
    }

    // Create vendors table if not exists
    $pdo->exec("CREATE TABLE IF NOT EXISTS logistic_procurement_sourcing.vendors (
        id INT PRIMARY KEY AUTO_INCREMENT,
        vendor_code VARCHAR(50) UNIQUE NOT NULL,
        company_name VARCHAR(255) NOT NULL,
        contact_person VARCHAR(255),
        email VARCHAR(255),
        phone VARCHAR(50),
        address TEXT,
        status ENUM('active', 'inactive', 'pending') DEFAULT 'pending',
        rating DECIMAL(3,2) DEFAULT 0.00,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    // Create purchase_orders table if not exists
    $pdo->exec("CREATE TABLE IF NOT EXISTS logistic_procurement_sourcing.purchase_orders (
        id INT PRIMARY KEY AUTO_INCREMENT,
        po_number VARCHAR(50) UNIQUE NOT NULL,
        vendor_id INT NOT NULL,
        total_amount DECIMAL(12,2) NOT NULL,
        order_date DATE NOT NULL,
        expected_delivery DATE,
        status ENUM('pending', 'confirmed', 'delivered', 'completed', 'cancelled') DEFAULT 'pending',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (vendor_id) REFERENCES vendors(id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    // Insert sample vendors
    $vendors = [
        ['vendor_code' => 'VEND-001', 'company_name' => 'ABC Office Supplies', 'contact_person' => 'John Doe', 'email' => 'john@abcsupplies.com', 'phone' => '09123456789', 'address' => '123 Main St, Manila', 'status' => 'active'],
        ['vendor_code' => 'VEND-002', 'company_name' => 'TechCorp Electronics', 'contact_person' => 'Jane Smith', 'email' => 'jane@techcorp.com', 'phone' => '09876543210', 'address' => '456 Tech Ave, Makati', 'status' => 'active'],
        ['vendor_code' => 'VEND-003', 'company_name' => 'Global Logistics Inc', 'contact_person' => 'Mike Johnson', 'email' => 'mike@globallogistics.com', 'phone' => '09112233445', 'address' => '789 Logistics Blvd, Quezon City', 'status' => 'active']
    ];

    foreach ($vendors as $vendor) {
        try {
            $stmt = $pdo->prepare("INSERT INTO logistic_procurement_sourcing.vendors (vendor_code, company_name, contact_person, email, phone, address, status) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$vendor['vendor_code'], $vendor['company_name'], $vendor['contact_person'], $vendor['email'], $vendor['phone'], $vendor['address'], $vendor['status']]);
        } catch (PDOException $e) {
            // Ignore if already exists
        }
    }

    // Get vendor IDs for PO creation
    $vendorIds = [];
    foreach ($vendors as $vendor) {
        $stmt = $pdo->prepare("SELECT id FROM logistic_procurement_sourcing.vendors WHERE vendor_code = ?");
        $stmt->execute([$vendor['vendor_code']]);
        $vendorIds[$vendor['vendor_code']] = $stmt->fetchColumn();
    }

    // Insert sample purchase orders
    $purchaseOrders = [
        ['po_number' => 'PO-2024-001', 'vendor_id' => $vendorIds['VEND-001'], 'total_amount' => 15000.00, 'order_date' => '2024-01-15', 'expected_delivery' => '2024-01-30', 'status' => 'confirmed'],
        ['po_number' => 'PO-2024-002', 'vendor_id' => $vendorIds['VEND-002'], 'total_amount' => 25000.00, 'order_date' => '2024-01-20', 'expected_delivery' => '2024-02-05', 'status' => 'confirmed'],
        ['po_number' => 'PO-2024-003', 'vendor_id' => $vendorIds['VEND-003'], 'total_amount' => 35000.00, 'order_date' => '2024-01-25', 'expected_delivery' => '2024-02-10', 'status' => 'pending'],
        ['po_number' => 'PO-2024-004', 'vendor_id' => $vendorIds['VEND-001'], 'total_amount' => 8500.00, 'order_date' => '2024-02-01', 'expected_delivery' => '2024-02-15', 'status' => 'confirmed'],
        ['po_number' => 'PO-2024-005', 'vendor_id' => $vendorIds['VEND-002'], 'total_amount' => 12000.00, 'order_date' => '2024-02-05', 'expected_delivery' => '2024-02-20', 'status' => 'delivered']
    ];

    foreach ($purchaseOrders as $po) {
        try {
            $stmt = $pdo->prepare("INSERT INTO logistic_procurement_sourcing.purchase_orders (po_number, vendor_id, total_amount, order_date, expected_delivery, status) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$po['po_number'], $po['vendor_id'], $po['total_amount'], $po['order_date'], $po['expected_delivery'], $po['status']]);
        } catch (PDOException $e) {
            // Ignore if already exists
        }
    }

    // Also insert sample data into inventory table
    if (function_exists('ensure_database_exists')) {
        ensure_database_exists('logistic_smart_warehousing');
    }

    $pdo->exec("CREATE TABLE IF NOT EXISTS logistic_smart_warehousing.inventory (
        id INT PRIMARY KEY AUTO_INCREMENT,
        item_id VARCHAR(50) UNIQUE NOT NULL,
        product_name VARCHAR(255) NOT NULL,
        category VARCHAR(100),
        quantity INT DEFAULT 0,
        min_stock_level INT DEFAULT 10,
        max_stock_level INT DEFAULT 100,
        unit_price DECIMAL(10,2),
        location VARCHAR(100),
        po_reference VARCHAR(100),
        status ENUM('in_stock','low_stock','out_of_stock') DEFAULT 'in_stock',
        archived BOOLEAN DEFAULT FALSE,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    // Insert sample inventory with PO references
    $inventoryItems = [
        ['item_id' => 'INV-001', 'product_name' => 'Office Chair Ergonomic', 'category' => 'Furniture', 'quantity' => 25, 'unit_price' => 2500.00, 'location' => 'Zone A', 'po_reference' => 'PO-2024-001', 'status' => 'in_stock'],
        ['item_id' => 'INV-002', 'product_name' => 'Desktop Computer i5', 'category' => 'Electronics', 'quantity' => 15, 'unit_price' => 45000.00, 'location' => 'Zone B', 'po_reference' => 'PO-2024-002', 'status' => 'in_stock'],
        ['item_id' => 'INV-003', 'product_name' => 'Wireless Mouse', 'category' => 'Electronics', 'quantity' => 50, 'unit_price' => 800.00, 'location' => 'Zone C', 'po_reference' => 'PO-2024-001', 'status' => 'in_stock'],
        ['item_id' => 'INV-004', 'product_name' => 'Filing Cabinet 4-Drawer', 'category' => 'Furniture', 'quantity' => 8, 'unit_price' => 8500.00, 'location' => 'Zone A', 'po_reference' => 'PO-2024-004', 'status' => 'low_stock'],
        ['item_id' => 'INV-005', 'product_name' => 'LED Monitor 24 inch', 'category' => 'Electronics', 'quantity' => 20, 'unit_price' => 12000.00, 'location' => 'Zone B', 'po_reference' => 'PO-2024-002', 'status' => 'in_stock']
    ];

    foreach ($inventoryItems as $item) {
        try {
            $stmt = $pdo->prepare("INSERT INTO logistic_smart_warehousing.inventory (item_id, product_name, category, quantity, unit_price, location, po_reference, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$item['item_id'], $item['product_name'], $item['category'], $item['quantity'], $item['unit_price'], $item['location'], $item['po_reference'], $item['status']]);
        } catch (PDOException $e) {
            // Ignore if already exists
        }
    }

    echo "Sample data created successfully!\n";
    echo "Available POs for testing: PO-2024-001, PO-2024-002, PO-2024-004, PO-2024-005\n";
    echo "PO-2024-003 is pending (should fail validation)\n";
    echo "PO-2024-005 is delivered (should pass validation)\n";

} catch (Exception $e) {
    echo "Error creating sample data: " . $e->getMessage();
}
?>
