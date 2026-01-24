<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';

if (!$auth->isLoggedIn()) {
    header("Location: ../login.php");
    exit;
}

$page = $_GET['page'] ?? 'register';
$full_name = $_SESSION['full_name'];
$canEdit = $auth->canEdit();
$canDelete = $auth->canDelete();

// Handle CRUD: Assets (register) - DISABLED: Now handled by AJAX endpoints
/*
if ($page === 'register' && isset($_POST['action'])) {
    if (!$auth->canEdit()) {
        echo "<script>Swal.fire({icon:'error',title:'Permission Denied',text:'You do not have permission to perform this action',confirmButtonColor:'#E63946'});</script>";
    } else {
        handleAssetCRUD($_POST, $pdo);
    }
}

// Handle CRUD: Maintenance schedule - DISABLED: Now handled by AJAX endpoints
if ($page === 'maintenance' && isset($_POST['action'])) {
    if (!$auth->canEdit()) {
        echo "<script>Swal.fire({icon:'error',title:'Permission Denied',text:'You do not have permission to perform this action',confirmButtonColor:'#E63946'});</script>";
    } else {
        handleMaintenanceCRUD($_POST, $pdo);
    }
}

// Handle CRUD: Depreciation entries - DISABLED: Now handled by AJAX endpoints
if ($page === 'depreciation' && isset($_POST['action'])) {
    if (!$auth->canEdit()) {
        echo "<script>Swal.fire({icon:'error',title:'Permission Denied',text:'You do not have permission to perform this action',confirmButtonColor:'#E63946'});</script>";
    } else {
        handleDepreciationCRUD($_POST, $pdo);
    }
}
*/

// Legacy CRUD functions - DISABLED: Now handled by AJAX endpoints
/*
function resolveAssetPk(PDO $pdo, $assetCode) {
    $stmt = $pdo->prepare("SELECT id FROM logistic_asset_lifecycle_maintenance.assets WHERE asset_id=?");
    $stmt->execute([$assetCode]);
    return $stmt->fetchColumn();
}

function handleAssetCRUD($data, PDO $pdo) {
    $action = $data['action'];
    try {
        switch ($action) {
            case 'add':
                $stmt = $pdo->prepare("INSERT INTO logistic_asset_lifecycle_maintenance.assets (asset_id, asset_name, category, description, purchase_date, purchase_cost, current_value, location, status, useful_life_years) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                $ok = $stmt->execute([
                    $data['asset_id'],
                    $data['asset_name'],
                    $data['category'] ?? null,
                    $data['description'] ?? null,
                    $data['purchase_date'] ?? null,
                    $data['purchase_cost'] ?? null,
                    $data['current_value'] ?? null,
                    $data['location'] ?? null,
                    $data['status'] ?? 'active',
                    $data['useful_life_years'] ?? null,
                ]);
                if ($ok) echo "<script>Swal.fire({icon:'success',title:'Success',text:'Asset added successfully',confirmButtonColor:'#E63946'});</script>";
                break;
            case 'edit':
                $stmt = $pdo->prepare("UPDATE logistic_asset_lifecycle_maintenance.assets SET asset_name=?, category=?, description=?, purchase_date=?, purchase_cost=?, current_value=?, location=?, status=?, useful_life_years=? WHERE asset_id=?");
                $ok = $stmt->execute([
                    $data['asset_name'],
                    $data['category'] ?? null,
                    $data['description'] ?? null,
                    $data['purchase_date'] ?? null,
                    $data['purchase_cost'] ?? null,
                    $data['current_value'] ?? null,
                    $data['location'] ?? null,
                    $data['status'] ?? 'active',
                    $data['useful_life_years'] ?? null,
                    $data['asset_id'],
                ]);
                if ($ok) echo "<script>Swal.fire({icon:'success',title:'Success',text:'Asset updated successfully',confirmButtonColor:'#E63946'});</script>";
                break;
            case 'delete':
                $stmt = $pdo->prepare("DELETE FROM logistic_asset_lifecycle_maintenance.assets WHERE asset_id=?");
                $ok = $stmt->execute([$data['asset_id']]);
                if ($ok) echo "<script>Swal.fire({icon:'success',title:'Success',text:'Asset deleted successfully',confirmButtonColor:'#E63946'});</script>";
                break;
        }
    } catch (Exception $e) {
        echo "<script>Swal.fire({icon:'error',title:'Error',text:'" . addslashes($e->getMessage()) . "',confirmButtonColor:'#E63946'});</script>";
    }
}

function handleMaintenanceCRUD($data, PDO $pdo) {
    $action = $data['action'];
    try {
        switch ($action) {
            case 'add':
                $assetPk = resolveAssetPk($pdo, $data['asset_id_ref']);
                if (!$assetPk) throw new Exception('Asset not found');
                $stmt = $pdo->prepare("INSERT INTO logistic_asset_lifecycle_maintenance.maintenance_schedule (asset_id, maintenance_type, scheduled_date, actual_date, status, technician, cost, notes) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
                $ok = $stmt->execute([
                    $assetPk,
                    $data['maintenance_type'],
                    $data['scheduled_date'] ?? null,
                    $data['actual_date'] ?? null,
                    $data['status'] ?? 'scheduled',
                    $data['technician'] ?? null,
                    $data['cost'] ?? null,
                    $data['notes'] ?? null,
                ]);
                if ($ok) echo "<script>Swal.fire({icon:'success',title:'Success',text:'Maintenance added successfully',confirmButtonColor:'#E63946'});</script>";
                break;
            case 'edit':
                $stmt = $pdo->prepare("UPDATE logistic_asset_lifecycle_maintenance.maintenance_schedule SET maintenance_type=?, scheduled_date=?, actual_date=?, status=?, technician=?, cost=?, notes=? WHERE id=?");
                $ok = $stmt->execute([
                    $data['maintenance_type'],
                    $data['scheduled_date'] ?? null,
                    $data['actual_date'] ?? null,
                    $data['status'] ?? 'scheduled',
                    $data['technician'] ?? null,
                    $data['cost'] ?? null,
                    $data['notes'] ?? null,
                    $data['id'],
                ]);
                if ($ok) echo "<script>Swal.fire({icon:'success',title:'Success',text:'Maintenance updated successfully',confirmButtonColor:'#E63946'});</script>";
                break;
            case 'delete':
                $stmt = $pdo->prepare("DELETE FROM logistic_asset_lifecycle_maintenance.maintenance_schedule WHERE id=?");
                $ok = $stmt->execute([$data['id']]);
                if ($ok) echo "<script>Swal.fire({icon:'success',title:'Success',text:'Maintenance deleted successfully',confirmButtonColor:'#E63946'});</script>";
                break;
        }
    } catch (Exception $e) {
        echo "<script>Swal.fire({icon:'error',title:'Error',text:'" . addslashes($e->getMessage()) . "',confirmButtonColor:'#E63946'});</script>";
    }
}

function handleDepreciationCRUD($data, PDO $pdo) {
    $action = $data['action'];
    try {
        switch ($action) {
            case 'add':
                $assetPk = resolveAssetPk($pdo, $data['asset_id_ref']);
                if (!$assetPk) throw new Exception('Asset not found');
                $stmt = $pdo->prepare("INSERT INTO logistic_asset_lifecycle_maintenance.asset_depreciation (asset_id, depreciation_method, annual_depreciation, accumulated_depreciation, net_book_value, calculation_date) VALUES (?, ?, ?, ?, ?, ?)");
                $ok = $stmt->execute([
                    $assetPk,
                    $data['depreciation_method'] ?? 'straight_line',
                    $data['annual_depreciation'] ?? null,
                    $data['accumulated_depreciation'] ?? null,
                    $data['net_book_value'] ?? null,
                    $data['calculation_date'] ?? null,
                ]);
                if ($ok) echo "<script>Swal.fire({icon:'success',title:'Success',text:'Depreciation entry added',confirmButtonColor:'#E63946'});</script>";
                break;
            case 'edit':
                $stmt = $pdo->prepare("UPDATE logistic_asset_lifecycle_maintenance.asset_depreciation SET depreciation_method=?, annual_depreciation=?, accumulated_depreciation=?, net_book_value=?, calculation_date=? WHERE id=?");
                $ok = $stmt->execute([
                    $data['depreciation_method'] ?? 'straight_line',
                    $data['annual_depreciation'] ?? null,
                    $data['accumulated_depreciation'] ?? null,
                    $data['net_book_value'] ?? null,
                    $data['calculation_date'] ?? null,
                    $data['id'],
                ]);
                if ($ok) echo "<script>Swal.fire({icon:'success',title:'Success',text:'Depreciation entry updated',confirmButtonColor:'#E63946'});</script>";
                break;
            case 'delete':
                $stmt = $pdo->prepare("DELETE FROM logistic_asset_lifecycle_maintenance.asset_depreciation WHERE id=?");
                $ok = $stmt->execute([$data['id']]);
                if ($ok) echo "<script>Swal.fire({icon:'success',title:'Success',text:'Depreciation entry deleted',confirmButtonColor:'#E63946'});</script>";
                break;
        }
    } catch (Exception $e) {
        echo "<script>Swal.fire({icon:'error',title:'Error',text:'" . addslashes($e->getMessage()) . "',confirmButtonColor:'#E63946'});</script>";
    }
}
*/
?>
<?php include '../includes/header.php'; ?>

<div class="flex min-h-screen">
    <?php include '../includes/sidebar.php'; ?>
    
    <div id="main-content" class="flex-1 ml-60 transition-custom min-h-screen bg-gray-50 flex flex-col">
        <nav class="h-16 bg-white shadow-lg shadow-red-500/10 px-6 flex items-center justify-between sticky top-0 z-40 border-b border-gray-200 backdrop-blur-sm">
            <div class="flex items-center gap-4">
                <button id="toggle-sidebar" class="w-9 h-9 bg-red-500 border-none cursor-pointer text-white rounded-lg flex items-center justify-center transition-custom hover:bg-red-600 mr-2">
                    <i class="fas fa-bars"></i>
                </button>
                
            </div>
            <?php include '../includes/navbar_user.php'; ?>
        </nav>

       
            <!-- Dynamic Content -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <?php
                switch($page) {
                    case 'register':
                        include 'assets/register_modern.php';
                        break;
                    case 'maintenance':
                        include 'assets/maintenance_modern.php';
                        break;
                    case 'lifecycle':
                        include 'assets/lifecycle.php';
                        break;
                    case 'depreciation':
                        include 'assets/depreciation_modern.php';
                        break;
                    case 'reports':
                        include 'assets/reports.php';
                        break;
                    default:
                        include 'assets/register_modern.php';
                }
                ?>
            </div>
        </main>
    </div>
</div>

<?php include '../includes/footer.php'; ?>