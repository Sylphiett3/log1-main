<?php
require_once __DIR__ . '/../../includes/config.php';
require_once __DIR__ . '/../../includes/auth.php';

if (!$auth->isLoggedIn()) {
    header('Location: ../../login.php');
    exit;
}

$type = $_GET['type'] ?? 'assets';

// Only assets or disposals for now
if (!in_array($type, ['assets', 'disposals'])) {
    http_response_code(400);
    echo 'Invalid report type';
    exit;
}

try {
    if ($type === 'disposals') {
        $stmt = $pdo->prepare('SELECT asset_code, asset_name, reason, disposed_at, created_at FROM logistic_asset_management.asset_disposals ORDER BY created_at DESC');
        $stmt->execute();
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $title = 'Asset Disposal Report';
        ob_start();
        ?>
        <!doctype html>
        <html><head><meta charset="utf-8"><title><?php echo $title; ?></title>
        <style>body{font-family:Arial,Helvetica,sans-serif}table{width:100%;border-collapse:collapse}th,td{border:1px solid #ddd;padding:8px;text-align:left}th{background:#f2f2f2}</style>
        </head><body>
        <h1><?php echo $title; ?></h1>
        <p>Generated: <?php echo date('F j, Y, g:i a'); ?></p>
        <table><thead><tr><th>Disposed At</th><th>Asset Code</th><th>Asset Name</th><th>Reason</th></tr></thead><tbody>
        <?php foreach($rows as $r): ?>
            <tr>
                <td><?php echo htmlspecialchars($r['disposed_at'] ?: $r['created_at']); ?></td>
                <td><?php echo htmlspecialchars($r['asset_code']); ?></td>
                <td><?php echo htmlspecialchars($r['asset_name']); ?></td>
                <td><?php echo htmlspecialchars($r['reason']); ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody></table>
        </body></html>
        <?php
        $html = ob_get_clean();
    } else {
        // asset register server-side HTML
        $stmt = $pdo->prepare('SELECT asset_code, asset_name, asset_type, category, location, status, purchase_cost, current_value, purchase_date FROM logistic_asset_management.assets ORDER BY asset_code');
        $stmt->execute();
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $title = 'Asset Register Report';
        ob_start();
        ?>
        <!doctype html>
        <html><head><meta charset="utf-8"><title><?php echo $title; ?></title>
        <style>body{font-family:Arial,Helvetica,sans-serif}table{width:100%;border-collapse:collapse}th,td{border:1px solid #ddd;padding:8px;text-align:left}th{background:#f2f2f2}</style>
        </head><body>
        <h1><?php echo $title; ?></h1>
        <p>Generated: <?php echo date('F j, Y, g:i a'); ?></p>
        <table><thead><tr><th>Asset Code</th><th>Name</th><th>Type</th><th>Category</th><th>Location</th><th>Status</th><th>Purchase Cost</th><th>Current Value</th><th>Purchase Date</th></tr></thead><tbody>
        <?php foreach($rows as $r): ?>
            <tr>
                <td><?php echo htmlspecialchars($r['asset_code']); ?></td>
                <td><?php echo htmlspecialchars($r['asset_name']); ?></td>
                <td><?php echo htmlspecialchars($r['asset_type']); ?></td>
                <td><?php echo htmlspecialchars($r['category']); ?></td>
                <td><?php echo htmlspecialchars($r['location']); ?></td>
                <td><?php echo htmlspecialchars($r['status']); ?></td>
                <td>₱<?php echo number_format($r['purchase_cost'],2); ?></td>
                <td>₱<?php echo number_format($r['current_value'],2); ?></td>
                <td><?php echo htmlspecialchars($r['purchase_date']); ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody></table>
        </body></html>
        <?php
        $html = ob_get_clean();
    }

    // Try to use wkhtmltopdf if available
    $tmpHtml = sys_get_temp_dir() . '/report_' . uniqid() . '.html';
    file_put_contents($tmpHtml, $html);
    $tmpPdf = sys_get_temp_dir() . '/report_' . uniqid() . '.pdf';

    $wk = trim(shell_exec('which wkhtmltopdf 2>/dev/null')) ?: trim(shell_exec('where wkhtmltopdf 2>&1')); // cross-platform attempt
    if (!empty($wk) && is_executable($wk)) {
        // Generate PDF
        $cmd = escapeshellcmd($wk) . ' ' . escapeshellarg($tmpHtml) . ' ' . escapeshellarg($tmpPdf) . ' 2>&1';
        exec($cmd, $out, $rc);
        if ($rc === 0 && file_exists($tmpPdf)) {
            header('Content-Type: application/pdf');
            header('Content-Disposition: attachment; filename="' . strtolower(str_replace(' ', '-', $title)) . '-' . date('Y-m-d') . '.pdf"');
            readfile($tmpPdf);
            @unlink($tmpHtml);
            @unlink($tmpPdf);
            exit;
        }
    }

    // Fallback: return HTML with instructions to Save as PDF
    header('Content-Type: text/html; charset=utf-8');
    echo $html;
    @unlink($tmpHtml);
    exit;

} catch (Exception $e) {
    error_log('PDF generator error: ' . $e->getMessage());
    http_response_code(500);
    echo 'Error generating report: ' . htmlspecialchars($e->getMessage());
}

?>
