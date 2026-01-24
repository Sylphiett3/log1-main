<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';

if (!$auth->isLoggedIn()) {
    header("Location: ../login.php");
    exit;
}

$page = $_GET['page'] ?? 'inventory';
$full_name = $_SESSION['full_name'];
$canEdit = $auth->canEdit();
$canDelete = $auth->canDelete();

// Handle CRUD operations for inventory
if ($page == 'inventory' && isset($_POST['action'])) {
    if (!$auth->canEdit()) {
        echo "<script>showError('Permission Denied', 'You do not have permission to perform this action');</script>";
    } else {
        handleInventoryCRUD($_POST, $pdo);
    }
}

function handleInventoryCRUD($data, $pdo) {
    $action = $data['action'];
    
    switch($action) {
        case 'add':
            $stmt = $pdo->prepare("INSERT INTO logistic_smart_warehousing.inventory (item_id, product_name, category, quantity, unit_price, location) VALUES (?, ?, ?, ?, ?, ?)");
            $success = $stmt->execute([
                $data['item_id'],
                $data['product_name'],
                $data['category'],
                $data['quantity'],
                $data['unit_price'],
                $data['location']
            ]);
            if ($success) {
                echo "<script>showSuccess('Success', 'Inventory item added successfully');</script>";
            }
            break;
            
        case 'edit':
            $stmt = $pdo->prepare("UPDATE logistic_smart_warehousing.inventory SET product_name=?, category=?, quantity=?, unit_price=?, location=? WHERE item_id=?");
            $success = $stmt->execute([
                $data['product_name'],
                $data['category'],
                $data['quantity'],
                $data['unit_price'],
                $data['location'],
                $data['item_id']
            ]);
            if ($success) {
                echo "<script>showSuccess('Success', 'Inventory item updated successfully');</script>";
            }
            break;
            
        case 'delete':
            $stmt = $pdo->prepare("DELETE FROM logistic_smart_warehousing.inventory WHERE item_id=?");
            $success = $stmt->execute([$data['item_id']]);
            if ($success) {
                echo "<script>showSuccess('Success', 'Inventory item deleted successfully');</script>";
            }
            break;
    }
}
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
        <main class="flex-1 p-6">

            <!-- Dynamic Content Based on Page -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <?php
                switch($page) {
                    case 'inventory':
                        include 'warehousing/inventory_modern.php';
                        break;
                    case 'storage':
                        include 'warehousing/storage_modern.php';
                        break;
                    case 'tracking':
                        include 'warehousing/tracking_modern.php';
                        break;
                    default:
                        include 'warehousing/inventory_modern.php';
                }
                ?>
            </div>
        </main>
    </div>
</div>

<?php include '../includes/footer.php'; ?>