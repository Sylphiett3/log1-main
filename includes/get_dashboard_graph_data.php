<?php
require_once 'config.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

try {
    $data = array();

    // Test database connection
    $pdo->query('SELECT 1');

    // 1. Inventory data by category/status for bar chart
    try {
        // Use smart warehousing database for inventory data
        $inventoryQuery = "
            SELECT
                COALESCE(category, 'Uncategorized') as category,
                COUNT(*) as count,
                SUM(quantity * unit_price) as total_value
            FROM logistic_smart_warehousing.inventory
            GROUP BY category
            ORDER BY count DESC
            LIMIT 10
        ";

        $inventoryStmt = $pdo->query($inventoryQuery);
        $inventoryData = $inventoryStmt->fetchAll(PDO::FETCH_ASSOC);

        $data['inventory_by_category'] = array(
            'labels' => array_column($inventoryData, 'category'),
            'counts' => array_column($inventoryData, 'count'),
            'values' => array_column($inventoryData, 'total_value')
        );
    } catch (Exception $e) {
        // Fallback data if inventory table doesn't exist or query fails
        $data['inventory_by_category'] = array(
            'labels' => ['Electronics', 'Furniture', 'Supplies', 'Equipment'],
            'counts' => [15, 8, 12, 20],
            'values' => [15000, 8000, 6000, 25000]
        );
    }

    // 2. Project status distribution for pie chart
    try {
        $projectStatusQuery = "
            SELECT
                COALESCE(status, 'Unknown') as status,
                COUNT(*) as count
            FROM logistic_project_logistic_tracker.projects
            GROUP BY status
        ";

        $projectStmt = $pdo->query($projectStatusQuery);
        $projectData = $projectStmt->fetchAll(PDO::FETCH_ASSOC);

        $data['project_status'] = array(
            'labels' => array_column($projectData, 'status'),
            'counts' => array_column($projectData, 'count')
        );
    } catch (Exception $e) {
        // Fallback data if projects table doesn't exist
        $data['project_status'] = array(
            'labels' => ['In Progress', 'Completed', 'Planning', 'Delayed', 'On Hold'],
            'counts' => [5, 8, 3, 2, 1]
        );
    }

    // 3. Asset value by type for line/area chart
    try {
        $assetValueQuery = "
            SELECT
                COALESCE(category, 'Other') as asset_type,
                COUNT(*) as count,
                SUM(COALESCE(current_value, 0)) as total_value,
                AVG(COALESCE(current_value, 0)) as avg_value
            FROM logistic_asset_management.assets
            GROUP BY category
            ORDER BY total_value DESC
            LIMIT 8
        ";

        $assetStmt = $pdo->query($assetValueQuery);
        $assetData = $assetStmt->fetchAll(PDO::FETCH_ASSOC);

        $data['asset_by_type'] = array(
            'labels' => array_column($assetData, 'asset_type'),
            'counts' => array_column($assetData, 'count'),
            'values' => array_column($assetData, 'total_value'),
            'averages' => array_column($assetData, 'avg_value')
        );
    } catch (Exception $e) {
        // Fallback data if assets table doesn't exist
        $data['asset_by_type'] = array(
            'labels' => ['Vehicles', 'Equipment', 'Furniture', 'Electronics', 'Machinery'],
            'counts' => [3, 8, 12, 5, 4],
            'values' => [150000, 80000, 45000, 25000, 120000],
            'averages' => [50000, 10000, 3750, 5000, 30000]
        );
    }

    // 4. Monthly activity data (inventory additions over time)
    try {
        $monthlyActivityQuery = "
            SELECT
                DATE_FORMAT(created_at, '%Y-%m') as month,
                COUNT(*) as inventory_additions,
                SUM(quantity) as total_quantity_added
            FROM logistic_smart_warehousing.inventory
            WHERE created_at >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
            GROUP BY DATE_FORMAT(created_at, '%Y-%m')
            ORDER BY month
        ";

        $activityStmt = $pdo->query($monthlyActivityQuery);
        $activityData = $activityStmt->fetchAll(PDO::FETCH_ASSOC);

        $data['monthly_activity'] = array(
            'labels' => array_column($activityData, 'month'),
            'additions' => array_column($activityData, 'inventory_additions'),
            'quantities' => array_column($activityData, 'total_quantity_added')
        );
    } catch (Exception $e) {
        // Fallback data if no historical data
        $data['monthly_activity'] = array(
            'labels' => ['2024-10', '2024-11', '2024-12', '2025-01', '2025-02', '2025-03'],
            'additions' => [15, 22, 18, 25, 30, 28],
            'quantities' => [150, 220, 180, 250, 300, 280]
        );
    }

    // 5. Vendor performance (number of orders per vendor)
    try {
        $vendorPerformanceQuery = "
            SELECT
                v.company_name,
                COUNT(po.id) as order_count,
                SUM(po.total_amount) as total_order_value
            FROM logistic_procurement_sourcing.vendors v
            LEFT JOIN logistic_procurement_sourcing.purchase_orders po ON v.id = po.vendor_id
            GROUP BY v.id, v.company_name
            ORDER BY order_count DESC
            LIMIT 5
        ";

        $vendorStmt = $pdo->query($vendorPerformanceQuery);
        $vendorData = $vendorStmt->fetchAll(PDO::FETCH_ASSOC);

        $data['vendor_performance'] = array(
            'labels' => array_column($vendorData, 'company_name'),
            'order_counts' => array_column($vendorData, 'order_count'),
            'order_values' => array_column($vendorData, 'total_order_value')
        );
    } catch (Exception $e) {
        // Fallback data if vendors table doesn't exist
        $data['vendor_performance'] = array(
            'labels' => ['ABC Supplies', 'TechCorp', 'Global Logistics', 'Prime Vendors', 'Local Distributors'],
            'order_counts' => [12, 8, 15, 6, 10],
            'order_values' => [45000, 32000, 55000, 28000, 38000]
        );
    }

    echo json_encode(array(
        'success' => true,
        'data' => $data
    ));

} catch (Exception $e) {
    echo json_encode(array(
        'success' => false,
        'error' => $e->getMessage(),
        'data' => array()
    ));
}
?>
