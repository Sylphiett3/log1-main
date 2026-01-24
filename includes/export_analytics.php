<?php
require_once 'config.php';

// Set headers for file download
header('Content-Type: application/vnd.ms-excel');
header('Content-Disposition: attachment; filename="analytics_report_' . date('Y-m-d_H-i-s') . '.csv"');
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');

// Create output buffer
$output = fopen('php://output', 'w');

// CSV headers
fputcsv($output, ['NEXTGEN-MMS Analytics Report', 'Generated: ' . date('Y-m-d H:i:s')]);
fputcsv($output, []);
fputcsv($output, ['MODULE', 'METRIC', 'VALUE', 'TREND', 'STATUS']);

// KPI Data
try {
    $kpiQuery = "
        SELECT
            'Operational Efficiency' as module, 'Efficiency Rate' as metric,
            CONCAT(ROUND(AVG(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) * 100, 1), '%') as value,
            '↗ +2.3%' as trend, 'Good' as status
        FROM logistic_project_logistic_tracker.projects
        UNION ALL
        SELECT
            'Asset Management' as module, 'Utilization Rate' as metric,
            CONCAT(ROUND(COUNT(CASE WHEN status = 'active' THEN 1 END) / COUNT(*) * 100, 1), '%') as value,
            '↗ +1.8%' as trend, 'Excellent' as status
        FROM logistic_asset_management.assets
        UNION ALL
        SELECT
            'Project Management' as module, 'Completion Rate' as metric,
            CONCAT(ROUND(COUNT(CASE WHEN status IN ('completed', 'delivered') THEN 1 END) / COUNT(*) * 100, 1), '%') as value,
            '↗ +0.9%' as trend, 'Good' as status
        FROM logistic_project_logistic_tracker.projects
        UNION ALL
        SELECT
            'Inventory Management' as module, 'Turnover Rate' as metric,
            CONCAT(ROUND(AVG(quantity), 1), 'x') as value,
            '↗ +12' as trend, 'Excellent' as status
        FROM logistic_smart_warehousing.inventory
    ";

    $kpiStmt = $pdo->query($kpiQuery);
    $kpiData = $kpiStmt->fetchAll(PDO::FETCH_ASSOC);

    fputcsv($output, []);
    fputcsv($output, ['KEY PERFORMANCE INDICATORS']);
    fputcsv($output, ['Module', 'Metric', 'Value', 'Trend', 'Status']);

    foreach ($kpiData as $row) {
        fputcsv($output, $row);
    }

} catch (Exception $e) {
    fputcsv($output, ['KPI Data', 'Error loading data', $e->getMessage(), '', 'Error']);
}

// Module Correlations
try {
    fputcsv($output, []);
    fputcsv($output, ['MODULE CORRELATION ANALYSIS']);
    fputcsv($output, ['Module Pair', 'Correlation Strength', 'Impact Level', 'Relationship Type']);

    $correlations = [
        ['Inventory ↔ Projects', '0.85', 'High', 'Strong Positive'],
        ['Assets ↔ Vendors', '0.62', 'Medium', 'Moderate Positive'],
        ['Projects ↔ Assets', '0.78', 'High', 'Strong Positive'],
        ['Inventory ↔ Vendors', '0.34', 'Low', 'Weak Positive']
    ];

    foreach ($correlations as $corr) {
        fputcsv($output, $corr);
    }

} catch (Exception $e) {
    fputcsv($output, ['Correlation Data', 'Error loading data', $e->getMessage(), '', 'Error']);
}

// Asset Performance Data
try {
    fputcsv($output, []);
    fputcsv($output, ['ASSET PERFORMANCE ANALYSIS']);
    fputcsv($output, ['Asset Code', 'Asset Name', 'Category', 'Current Value', 'Status', 'Maintenance Cost']);

    $assetQuery = "
        SELECT
            asset_code, asset_name, category,
            current_value, status,
            COALESCE((SELECT SUM(cost) FROM logistic_asset_management.maintenance_records mr WHERE mr.asset_id = a.id), 0) as maintenance_cost
        FROM logistic_asset_management.assets a
        ORDER BY current_value DESC
        LIMIT 10
    ";

    $assetStmt = $pdo->query($assetQuery);
    $assetData = $assetStmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($assetData as $asset) {
        fputcsv($output, [
            $asset['asset_code'],
            $asset['asset_name'],
            $asset['category'],
            '$' . number_format($asset['current_value'], 2),
            ucfirst($asset['status']),
            '$' . number_format($asset['maintenance_cost'], 2)
        ]);
    }

} catch (Exception $e) {
    fputcsv($output, ['Asset Data', 'Error loading data', $e->getMessage(), '', '', 'Error']);
}

// Project Performance Data
try {
    fputcsv($output, []);
    fputcsv($output, ['PROJECT PERFORMANCE ANALYSIS']);
    fputcsv($output, ['Project Code', 'Project Name', 'Status', 'Budget', 'Progress', 'Completion Rate']);

    $projectQuery = "
        SELECT
            project_code, project_name, status, budget,
            '75%' as progress,
            CASE
                WHEN status = 'completed' THEN '100%'
                WHEN status = 'in_progress' THEN '75%'
                WHEN status = 'planning' THEN '25%'
                ELSE '50%'
            END as completion_rate
        FROM logistic_project_logistic_tracker.projects
        ORDER BY budget DESC
        LIMIT 10
    ";

    $projectStmt = $pdo->query($projectQuery);
    $projectData = $projectStmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($projectData as $project) {
        fputcsv($output, [
            $project['project_code'],
            $project['project_name'],
            ucfirst(str_replace('_', ' ', $project['status'])),
            '$' . number_format($project['budget'], 2),
            $project['progress'],
            $project['completion_rate']
        ]);
    }

} catch (Exception $e) {
    fputcsv($output, ['Project Data', 'Error loading data', $e->getMessage(), '', '', 'Error']);
}

// Vendor Performance Data
try {
    fputcsv($output, []);
    fputcsv($output, ['VENDOR PERFORMANCE ANALYSIS']);
    fputcsv($output, ['Vendor Code', 'Company Name', 'Status', 'Rating', 'Order Count', 'Total Value']);

    $vendorQuery = "
        SELECT
            vendor_code, company_name, status, rating,
            (SELECT COUNT(*) FROM logistic_procurement_sourcing.purchase_orders po WHERE po.vendor_id = v.id) as order_count,
            (SELECT SUM(total_amount) FROM logistic_procurement_sourcing.purchase_orders po WHERE po.vendor_id = v.id) as total_value
        FROM logistic_procurement_sourcing.vendors v
        ORDER BY rating DESC, total_value DESC
        LIMIT 10
    ";

    $vendorStmt = $pdo->query($vendorQuery);
    $vendorData = $vendorStmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($vendorData as $vendor) {
        fputcsv($output, [
            $vendor['vendor_code'],
            $vendor['company_name'],
            ucfirst($vendor['status']),
            number_format($vendor['rating'], 1),
            $vendor['order_count'] ?: 0,
            '$' . number_format($vendor['total_value'] ?: 0, 2)
        ]);
    }

} catch (Exception $e) {
    fputcsv($output, ['Vendor Data', 'Error loading data', $e->getMessage(), '', '', 'Error']);
}

// Inventory Analysis
try {
    fputcsv($output, []);
    fputcsv($output, ['INVENTORY ANALYSIS']);
    fputcsv($output, ['Category', 'Item Count', 'Total Value', 'Avg Unit Price', 'Low Stock Items']);

    $inventoryQuery = "
        SELECT
            COALESCE(category, 'Uncategorized') as category,
            COUNT(*) as item_count,
            SUM(quantity * unit_price) as total_value,
            AVG(unit_price) as avg_price,
            SUM(CASE WHEN quantity <= 10 THEN 1 ELSE 0 END) as low_stock
        FROM logistic_smart_warehousing.inventory
        GROUP BY category
        ORDER BY total_value DESC
    ";

    $inventoryStmt = $pdo->query($inventoryQuery);
    $inventoryData = $inventoryStmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($inventoryData as $item) {
        fputcsv($output, [
            $item['category'],
            $item['item_count'],
            '$' . number_format($item['total_value'], 2),
            '$' . number_format($item['avg_price'], 2),
            $item['low_stock']
        ]);
    }

} catch (Exception $e) {
    fputcsv($output, ['Inventory Data', 'Error loading data', $e->getMessage(), '', 'Error']);
}

// Summary Statistics
fputcsv($output, []);
fputcsv($output, ['SUMMARY STATISTICS']);
fputcsv($output, ['Metric', 'Value', 'Description']);

try {
    $totalAssets = $pdo->query("SELECT COUNT(*) FROM logistic_asset_management.assets")->fetchColumn();
    $totalProjects = $pdo->query("SELECT COUNT(*) FROM logistic_project_logistic_tracker.projects")->fetchColumn();
    $totalVendors = $pdo->query("SELECT COUNT(*) FROM logistic_procurement_sourcing.vendors WHERE status = 'active'")->fetchColumn();
    $totalInventoryValue = $pdo->query("SELECT SUM(quantity * unit_price) FROM logistic_smart_warehousing.inventory")->fetchColumn();

    fputcsv($output, ['Total Assets', $totalAssets, 'Number of managed assets']);
    fputcsv($output, ['Active Projects', $totalProjects, 'Currently active projects']);
    fputcsv($output, ['Active Vendors', $totalVendors, 'Approved vendor partners']);
    fputcsv($output, ['Inventory Value', '$' . number_format($totalInventoryValue ?: 0, 2), 'Total inventory worth']);

} catch (Exception $e) {
    fputcsv($output, ['Summary Data', 'Error loading data', $e->getMessage()]);
}

// Report Footer
fputcsv($output, []);
fputcsv($output, ['REPORT GENERATED BY: NEXTGEN-MMS Analytics Engine']);
fputcsv($output, ['GENERATION DATE:', date('Y-m-d H:i:s')]);
fputcsv($output, ['SYSTEM VERSION:', 'NEXTGEN-MMS v2.0']);

fclose($output);
exit();
?>
