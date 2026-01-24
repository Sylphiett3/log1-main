<?php
ob_start();
require_once '../includes/config.php';
require_once '../includes/auth.php';

if (!$auth->isLoggedIn()) {
    header("Location: ../login.php");
    exit;
}

// === CRUD HANDLERS ===

// Handle Projects
function handleProjectCRUD($data, $pdo) {
    $action = $data['action'];
    try {
        switch($action) {
            case 'add':
                $stmt = $pdo->prepare("INSERT INTO projects (project_code, project_name, description, start_date, end_date, status, budget) VALUES (?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([
                    $data['project_code'],
                    $data['project_name'],
                    $data['description'],
                    $data['start_date'],
                    $data['end_date'],
                    $data['status'],
                    $data['budget']
                ]);
                echo "<script>Swal.fire({icon:'success',title:'Success',text:'Project added successfully',confirmButtonColor:'#E63946'});</script>";
                break;

            case 'edit':
                $stmt = $pdo->prepare("UPDATE projects SET project_name=?, description=?, start_date=?, end_date=?, status=?, budget=? WHERE project_code=?");
                $stmt->execute([
                    $data['project_name'],
                    $data['description'],
                    $data['start_date'],
                    $data['end_date'],
                    $data['status'],
                    $data['budget'],
                    $data['project_code']
                ]);
                echo "<script>Swal.fire({icon:'success',title:'Success',text:'Project updated successfully',confirmButtonColor:'#E63946'});</script>";
                break;

            case 'delete':
                $stmt = $pdo->prepare("DELETE FROM projects WHERE project_code=?");
                $stmt->execute([$data['project_code']]);
                echo "<script>Swal.fire({icon:'success',title:'Success',text:'Project deleted successfully',confirmButtonColor:'#E63946'});</script>";
                break;
        }
    } catch (Exception $e) {
        echo "<script>Swal.fire({icon:'error',title:'Error',text:'" . addslashes($e->getMessage()) . "',confirmButtonColor:'#E63946'});</script>";
    }
}

// Handle Routes
function handleRouteCRUD($data, $pdo) {
    $action = $data['action'];
    try {
        switch($action) {
            case 'add':
                $stmt = $pdo->prepare("INSERT INTO routes (route_code, origin, destination, distance_km, avg_time, status) VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->execute([
                    $data['route_code'],
                    $data['origin'],
                    $data['destination'],
                    $data['distance_km'],
                    $data['avg_time'],
                    $data['status']
                ]);
                echo "<script>Swal.fire({icon:'success',title:'Success',text:'Route added successfully',confirmButtonColor:'#E63946'});</script>";
                break;

            case 'edit':
                $stmt = $pdo->prepare("UPDATE routes SET origin=?, destination=?, distance_km=?, avg_time=?, status=? WHERE route_code=?");
                $stmt->execute([
                    $data['origin'],
                    $data['destination'],
                    $data['distance_km'],
                    $data['avg_time'],
                    $data['status'],
                    $data['route_code']
                ]);
                echo "<script>Swal.fire({icon:'success',title:'Success',text:'Route updated successfully',confirmButtonColor:'#E63946'});</script>";
                break;

            case 'delete':
                $stmt = $pdo->prepare("DELETE FROM routes WHERE route_code=?");
                $stmt->execute([$data['route_code']]);
                echo "<script>Swal.fire({icon:'success',title:'Success',text:'Route deleted successfully',confirmButtonColor:'#E63946'});</script>";
                break;
        }
    } catch (Exception $e) {
        echo "<script>Swal.fire({icon:'error',title:'Error',text:'" . addslashes($e->getMessage()) . "',confirmButtonColor:'#E63946'});</script>";
    }
}

// Handle Shipments
function handleShipmentCRUD($data, $pdo) {
    $action = $data['action'];
    try {
        switch($action) {
            case 'add':
                $stmt = $pdo->prepare("INSERT INTO shipments (tracking_id, route, status, eta, last_update) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([
                    $data['tracking_id'],
                    $data['route'],
                    $data['status'],
                    $data['eta'],
                    $data['last_update']
                ]);
                echo "<script>Swal.fire({icon:'success',title:'Success',text:'Shipment added successfully',confirmButtonColor:'#E63946'});</script>";
                break;

            case 'edit':
                $stmt = $pdo->prepare("UPDATE shipments SET route=?, status=?, eta=?, last_update=? WHERE tracking_id=?");
                $stmt->execute([
                    $data['route'],
                    $data['status'],
                    $data['eta'],
                    $data['last_update'],
                    $data['tracking_id']
                ]);
                echo "<script>Swal.fire({icon:'success',title:'Success',text:'Shipment updated successfully',confirmButtonColor:'#E63946'});</script>";
                break;

            case 'delete':
                $stmt = $pdo->prepare("DELETE FROM shipments WHERE tracking_id=?");
                $stmt->execute([$data['tracking_id']]);
                echo "<script>Swal.fire({icon:'success',title:'Success',text:'Shipment deleted successfully',confirmButtonColor:'#E63946'});</script>";
                break;
        }
    } catch (Exception $e) {
        echo "<script>Swal.fire({icon:'error',title:'Error',text:'" . addslashes($e->getMessage()) . "',confirmButtonColor:'#E63946'});</script>";
    }
}

// === ROUTING AND ACCESS ===
$page = $_GET['page'] ?? 'projects';
$full_name = $_SESSION['full_name'] ?? 'User';
$canEdit = $auth->canEdit();
$canDelete = $auth->canDelete();

if (isset($_POST['action'])) {
    if (!$canEdit) {
        echo "<script>Swal.fire({icon:'error',title:'Permission Denied',text:'You do not have permission to perform this action',confirmButtonColor:'#E63946'});</script>";
    } else {
        switch($page) {
            case 'projects':
                handleProjectCRUD($_POST, $pdo);
                break;
            case 'routes':
                handleRouteCRUD($_POST, $pdo);
                break;
            case 'shipments':
                handleShipmentCRUD($_POST, $pdo);
                break;
        }
    }
}
?>

<?php include '../includes/header.php'; ?>

<div class="flex min-h-screen">
    <?php include '../includes/sidebar.php'; ?>
    
    <div id="main-content" class="flex-1 ml-60 transition-custom min-h-screen bg-gray-50 flex flex-col">
        <nav class="h-16 bg-white shadow-lg shadow-red-500/10 px-6 flex items-center justify-between sticky top-0 z-40 border-b border-gray-200 backdrop-blur-sm">
            <div class="flex items-center gap-4">
                <button id="toggle-sidebar" class="w-9 h-9 bg-red-500 text-white rounded-lg flex items-center justify-center hover:bg-red-600 mr-2">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
            <?php include '../includes/navbar_user.php'; ?>
        </nav>

        <main class="flex-1 p-6">
            <div class="bg-white rounded-xl shadow-lg p-6">
                <?php
                switch($page) {
                    case 'projects':
                        include __DIR__ . '/project/projects_modern.php';
                        break;
                    case 'shipments':
                        include __DIR__ . '/project/shipments_modern.php';
                        break;
                    case 'routes':
                        include __DIR__ . '/project/routes_modern.php';
                        break;
                    default:
                        include __DIR__ . '/project/projects_modern.php';
                }
                ?>
            </div>
        </main>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
<?php ob_end_flush(); ?>
