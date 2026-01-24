-- O!Save Trading Database Setup
-- Create all necessary databases and tables for the logistics system

-- Create databases if they don't exist
CREATE DATABASE IF NOT EXISTS logistic_procurement_sourcing;
CREATE DATABASE IF NOT EXISTS logistic_project_logistic_tracker;
CREATE DATABASE IF NOT EXISTS logistic_document_tracking;
CREATE DATABASE IF NOT EXISTS logistic_asset_management;
CREATE DATABASE IF NOT EXISTS logistic_smart_warehousing;

-- Use procurement database
USE logistic_procurement_sourcing;

-- Create vendors table
CREATE TABLE IF NOT EXISTS vendors (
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
);

-- Create purchase_requests table
CREATE TABLE IF NOT EXISTS purchase_requests (
    id INT PRIMARY KEY AUTO_INCREMENT,
    request_id VARCHAR(50) UNIQUE NOT NULL,
    department VARCHAR(255) NOT NULL,
    requested_by VARCHAR(255) NOT NULL,
    total_amount DECIMAL(12,2) NOT NULL,
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Create purchase_orders table
CREATE TABLE IF NOT EXISTS purchase_orders (
    id INT PRIMARY KEY AUTO_INCREMENT,
    po_number VARCHAR(50) UNIQUE NOT NULL,
    vendor_id INT,
    total_amount DECIMAL(12,2) NOT NULL,
    status ENUM('draft', 'confirmed', 'delivered', 'cancelled') DEFAULT 'draft',
    order_date DATE NOT NULL,
    expected_delivery DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (vendor_id) REFERENCES vendors(id) ON DELETE SET NULL
);

-- Use project tracker database
USE logistic_project_logistic_tracker;

-- Create gps_tracking table for real-time location updates
CREATE TABLE IF NOT EXISTS gps_tracking (
    id INT PRIMARY KEY AUTO_INCREMENT,
    entity_type ENUM('shipment', 'asset', 'vehicle') NOT NULL,
    entity_id INT NOT NULL,
    latitude DECIMAL(10,8) NOT NULL,
    longitude DECIMAL(11,8) NOT NULL,
    altitude DECIMAL(8,2) DEFAULT NULL,
    speed DECIMAL(6,2) DEFAULT NULL,
    heading DECIMAL(5,2) DEFAULT NULL,
    accuracy DECIMAL(6,2) DEFAULT NULL,
    battery_level DECIMAL(5,2) DEFAULT NULL,
    signal_strength ENUM('weak', 'moderate', 'strong', 'excellent') DEFAULT 'moderate',
    location_name VARCHAR(255),
    notes TEXT,
    recorded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_entity (entity_type, entity_id),
    INDEX idx_location (latitude, longitude),
    INDEX idx_timestamp (recorded_at)
);

-- Use project tracker database
USE logistic_project_logistic_tracker;

-- Create projects table
CREATE TABLE IF NOT EXISTS projects (
    id INT PRIMARY KEY AUTO_INCREMENT,
    project_code VARCHAR(50) UNIQUE NOT NULL,
    project_name VARCHAR(255) NOT NULL,
    description TEXT,
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    origin VARCHAR(255) DEFAULT NULL,
    destination VARCHAR(255) DEFAULT NULL,
    origin_latitude DECIMAL(10,8) DEFAULT NULL,
    origin_longitude DECIMAL(11,8) DEFAULT NULL,
    destination_latitude DECIMAL(10,8) DEFAULT NULL,
    destination_longitude DECIMAL(11,8) DEFAULT NULL,
    status ENUM('planning', 'in_progress', 'completed', 'delayed', 'cancelled') DEFAULT 'planning',
    budget DECIMAL(12,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Create shipments table
CREATE TABLE IF NOT EXISTS shipments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    shipment_number VARCHAR(50) UNIQUE NOT NULL,
    project_id INT,
    origin VARCHAR(255),
    destination VARCHAR(255),
    origin_latitude DECIMAL(10,8) DEFAULT NULL,
    origin_longitude DECIMAL(11,8) DEFAULT NULL,
    destination_latitude DECIMAL(10,8) DEFAULT NULL,
    destination_longitude DECIMAL(11,8) DEFAULT NULL,
    current_latitude DECIMAL(10,8) DEFAULT NULL,
    current_longitude DECIMAL(11,8) DEFAULT NULL,
    status ENUM('planned', 'in_transit', 'delivered', 'delayed') DEFAULT 'planned',
    departure_date DATE,
    arrival_date DATE,
    estimated_arrival DATETIME,
    actual_arrival DATETIME,
    distance_km DECIMAL(8,2),
    current_speed DECIMAL(6,2) DEFAULT 0,
    driver_name VARCHAR(255),
    vehicle_plate VARCHAR(50),
    cargo_weight DECIMAL(8,2),
    temperature_controlled BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    last_gps_update TIMESTAMP NULL,
    FOREIGN KEY (project_id) REFERENCES projects(id) ON DELETE CASCADE
);

-- Create routes table
CREATE TABLE IF NOT EXISTS routes (
    id INT PRIMARY KEY AUTO_INCREMENT,
    route_code VARCHAR(50) UNIQUE NOT NULL,
    route_name VARCHAR(255) NOT NULL,
    origin VARCHAR(255),
    destination VARCHAR(255),
    origin_latitude DECIMAL(10,8) DEFAULT NULL,
    origin_longitude DECIMAL(11,8) DEFAULT NULL,
    destination_latitude DECIMAL(10,8) DEFAULT NULL,
    destination_longitude DECIMAL(11,8) DEFAULT NULL,
    distance_km DECIMAL(8,2),
    estimated_time_hours DECIMAL(6,2),
    status ENUM('active', 'inactive') DEFAULT 'active',
    route_coordinates JSON, -- Store GPS coordinates for the entire route
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Use document tracking database
USE logistic_document_tracking;

-- Create documents table
CREATE TABLE IF NOT EXISTS documents (
    id INT PRIMARY KEY AUTO_INCREMENT,
    document_code VARCHAR(50) UNIQUE NOT NULL,
    title VARCHAR(255) NOT NULL,
    type ENUM('contract', 'report', 'invoice', 'policy', 'manual', 'other') DEFAULT 'other',
    category ENUM('legal', 'operations', 'finance', 'hr', 'quality', 'other') DEFAULT 'other',
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    description TEXT,
    file_path VARCHAR(500),
    file_size INT,
    uploaded_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Create document_versions table
CREATE TABLE IF NOT EXISTS document_versions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    document_id INT,
    version_number VARCHAR(20) NOT NULL,
    file_path VARCHAR(500),
    changes_summary TEXT,
    uploaded_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (document_id) REFERENCES documents(id) ON DELETE CASCADE
);

-- Create approval_workflow table
CREATE TABLE IF NOT EXISTS approval_workflow (
    id INT PRIMARY KEY AUTO_INCREMENT,
    document_id INT,
    approver_id INT,
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    comments TEXT,
    approval_date TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (document_id) REFERENCES documents(id) ON DELETE CASCADE
);

-- Use asset management database
USE logistic_asset_management;
CREATE TABLE IF NOT EXISTS assets (
    id INT PRIMARY KEY AUTO_INCREMENT,
    asset_code VARCHAR(50) UNIQUE NOT NULL,
    asset_name VARCHAR(255) NOT NULL,
    category ENUM('vehicle', 'equipment', 'furniture', 'building', 'land', 'other') DEFAULT 'other',
    location VARCHAR(255),
    current_latitude DECIMAL(10,8) DEFAULT NULL,
    current_longitude DECIMAL(11,8) DEFAULT NULL,
    home_latitude DECIMAL(10,8) DEFAULT NULL,
    home_longitude DECIMAL(11,8) DEFAULT NULL,
    purchase_date DATE NOT NULL,
    purchase_cost DECIMAL(12,2) NOT NULL,
    current_value DECIMAL(12,2) NOT NULL,
    status ENUM('active', 'inactive', 'maintenance', 'disposed') DEFAULT 'active',
    description TEXT,
    gps_enabled BOOLEAN DEFAULT FALSE,
    last_gps_update TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Create maintenance_records table
CREATE TABLE IF NOT EXISTS maintenance_records (
    id INT PRIMARY KEY AUTO_INCREMENT,
    asset_id INT,
    maintenance_type ENUM('preventive', 'corrective', 'emergency') DEFAULT 'preventive',
    description TEXT,
    cost DECIMAL(10,2),
    performed_by VARCHAR(255),
    scheduled_date DATE,
    completed_date DATE,
    status ENUM('scheduled', 'in_progress', 'completed', 'cancelled') DEFAULT 'scheduled',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (asset_id) REFERENCES assets(id) ON DELETE CASCADE
);

-- Create depreciation_schedule table
CREATE TABLE IF NOT EXISTS depreciation_schedule (
    id INT PRIMARY KEY AUTO_INCREMENT,
    asset_id INT,
    depreciation_method ENUM('straight_line', 'declining_balance', 'units_of_production') DEFAULT 'straight_line',
    useful_life_years INT,
    salvage_value DECIMAL(12,2),
    annual_depreciation DECIMAL(12,2),
    accumulated_depreciation DECIMAL(12,2) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (asset_id) REFERENCES assets(id) ON DELETE CASCADE
);

-- Insert sample data for testing

-- Vendors
INSERT IGNORE INTO logistic_procurement_sourcing.vendors (vendor_code, company_name, contact_person, email, phone, address, status, rating) VALUES
('VEND-001', 'ABC Logistics Solutions', 'Juan Santos', 'juan@abclogistics.com', '+63 917 123 4567', '123 Manila Ave, Manila', 'active', 4.5),
('VEND-002', 'XYZ Transport Services', 'Maria Cruz', 'maria@xyztransport.com', '+63 918 234 5678', '456 Cebu St, Cebu City', 'active', 4.2);

-- Projects
INSERT IGNORE INTO logistic_project_logistic_tracker.projects (project_code, project_name, description, start_date, end_date, origin, destination, origin_latitude, origin_longitude, destination_latitude, destination_longitude, status, budget) VALUES
('PROJ-001', 'Manila Warehouse Expansion', 'Expansion of main warehouse facility', '2024-01-01', '2024-01-15', 'Manila', 'Manila', 14.5995, 120.9842, 14.5995, 120.9842, 'completed', 500000.00),
('PROJ-002', 'Cebu Logistics Hub', 'New logistics hub in Cebu', '2024-01-10', '2024-02-15', 'Manila', 'Cebu City', 14.5995, 120.9842, 10.3157, 123.8854, 'in_progress', 750000.00),
('PROJ-003', 'Bacolod Distribution Center', 'Distribution center setup in Bacolod', '2024-01-20', '2024-03-01', 'Manila', 'Bacolod City', 14.5995, 120.9842, 10.6760, 122.9506, 'planning', 600000.00),
('PROJ-004', 'Davao Regional Hub', 'Regional logistics hub in Davao', '2024-02-01', '2024-03-15', 'Cebu City', 'Davao City', 10.3157, 123.8854, 7.1907, 125.4553, 'planning', 900000.00);

-- Documents
INSERT IGNORE INTO logistic_document_tracking.documents (document_code, title, type, category, status, description, uploaded_by) VALUES
('DOC-001', 'Shipping Contract ABC-001', 'contract', 'legal', 'approved', 'Contract for shipping services with ABC Logistics', 1),
('DOC-002', 'Q4 Inventory Report', 'report', 'operations', 'pending', 'Quarterly inventory report for Q4 2023', 1);

-- Assets
INSERT IGNORE INTO logistic_asset_management.assets (asset_code, asset_name, category, location, current_latitude, current_longitude, home_latitude, home_longitude, purchase_date, purchase_cost, current_value, status, description, gps_enabled) VALUES
('AST-001', 'Toyota Hiace Van', 'vehicle', 'Manila Warehouse', 14.5995, 120.9842, 14.5995, 120.9842, '2023-06-15', 1200000.00, 1100000.00, 'active', 'Delivery van for warehouse operations', TRUE),
('AST-002', 'Forklift Model X500', 'equipment', 'Cebu Hub', 10.3157, 123.8854, 10.3157, 123.8854, '2023-08-20', 800000.00, 750000.00, 'active', 'Heavy duty forklift for material handling', FALSE),
('AST-003', 'Delivery Truck 001', 'vehicle', 'In Transit', 12.8797, 121.7740, 14.5995, 120.9842, '2023-09-01', 2500000.00, 2300000.00, 'active', 'Heavy duty delivery truck for long-haul shipments', TRUE),
('AST-004', 'Container Handler', 'equipment', 'Manila Port', 14.5832, 120.9739, 14.5832, 120.9739, '2023-07-15', 1500000.00, 1350000.00, 'active', 'Container handling equipment', FALSE);

-- Shipments
INSERT IGNORE INTO logistic_project_logistic_tracker.shipments (shipment_number, project_id, origin, destination, origin_latitude, origin_longitude, destination_latitude, destination_longitude, current_latitude, current_longitude, status, departure_date, arrival_date, estimated_arrival, distance_km, current_speed, driver_name, vehicle_plate, cargo_weight, temperature_controlled, last_gps_update) VALUES
('SHP-001', 2, 'Manila', 'Cebu City', 14.5995, 120.9842, 10.3157, 123.8854, 12.8797, 121.7740, 'in_transit', '2024-01-10', '2024-01-12', '2024-01-12 14:30:00', 650.5, 85.2, 'Juan Santos', 'ABC-1234', 2500.50, FALSE, NOW()),
('SHP-002', 3, 'Manila', 'Bacolod City', 14.5995, 120.9842, 10.6760, 122.9506, 11.2345, 122.1234, 'in_transit', '2024-01-20', '2024-01-22', '2024-01-22 16:00:00', 580.3, 78.5, 'Maria Cruz', 'XYZ-5678', 1800.25, TRUE, NOW()),
('SHP-003', 4, 'Cebu City', 'Davao City', 10.3157, 123.8854, 7.1907, 125.4553, 8.9456, 124.5678, 'planned', '2024-02-01', '2024-02-03', '2024-02-03 10:00:00', 890.7, 0, 'Pedro Reyes', 'DEF-9012', 3200.75, FALSE, NULL);

-- Routes
INSERT IGNORE INTO logistic_project_logistic_tracker.routes (route_code, route_name, origin, destination, origin_latitude, origin_longitude, destination_latitude, destination_longitude, distance_km, estimated_time_hours, status, route_coordinates) VALUES
('RTE-001', 'Manila to Cebu Route', 'Manila', 'Cebu City', 14.5995, 120.9842, 10.3157, 123.8854, 650.5, 8.5, 'active', '[{"lat": 14.5995, "lng": 120.9842}, {"lat": 13.8765, "lng": 121.2345}, {"lat": 12.8797, "lng": 121.7740}, {"lat": 11.9456, "lng": 122.3456}, {"lat": 10.8765, "lng": 123.0123}, {"lat": 10.3157, "lng": 123.8854}]'),
('RTE-002', 'Cebu to Bacolod Route', 'Cebu City', 'Bacolod City', 10.3157, 123.8854, 10.6760, 122.9506, 180.2, 2.5, 'active', '[{"lat": 10.3157, "lng": 123.8854}, {"lat": 10.4567, "lng": 123.4567}, {"lat": 10.5678, "lng": 123.1234}, {"lat": 10.6760, "lng": 122.9506}]'),
('RTE-003', 'Cebu to Davao Route', 'Cebu City', 'Davao City', 10.3157, 123.8854, 7.1907, 125.4553, 890.7, 12.0, 'active', '[{"lat": 10.3157, "lng": 123.8854}, {"lat": 9.8765, "lng": 124.1234}, {"lat": 9.1234, "lng": 124.5678}, {"lat": 8.4567, "lng": 124.9012}, {"lat": 7.8901, "lng": 125.2345}, {"lat": 7.1907, "lng": 125.4553}]');

-- GPS Tracking Sample Data
INSERT IGNORE INTO logistic_project_logistic_tracker.gps_tracking (entity_type, entity_id, latitude, longitude, altitude, speed, heading, accuracy, battery_level, signal_strength, location_name, recorded_at) VALUES
('shipment', 1, 12.8797, 121.7740, 150.5, 85.2, 135.5, 5.2, 78.5, 'strong', 'Mindoro Strait', NOW()),
('shipment', 1, 11.9456, 122.3456, 145.2, 82.1, 140.2, 4.8, 75.2, 'strong', 'Visayan Sea', DATE_SUB(NOW(), INTERVAL 30 MINUTE)),
('shipment', 1, 11.2345, 122.1234, 148.7, 79.5, 138.8, 5.1, 72.1, 'moderate', 'Between Cebu and Masbate', DATE_SUB(NOW(), INTERVAL 1 HOUR)),
('asset', 3, 12.8797, 121.7740, 152.3, 0, 0, 3.5, 85.7, 'excellent', 'In Transit - Mindoro', NOW()),
('asset', 3, 13.4567, 121.2345, 149.8, 45.2, 90.5, 4.2, 82.3, 'strong', 'South China Sea', DATE_SUB(NOW(), INTERVAL 45 MINUTE));
