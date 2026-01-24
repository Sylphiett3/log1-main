<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/auth.php';

header('Content-Type: application/json');

if (!$auth->isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$action = $_POST['action'] ?? '';

try {
    switch($action) {
        case 'add':
            if (!$auth->canEdit()) {
                throw new Exception('Permission denied');
            }
            
            // Generate unique item ID
            $item_id = 'INV-' . str_pad(rand(1000, 9999), 4, '0', STR_PAD_LEFT);
            
            // Validate required fields
            $required_fields = ['product_name', 'category', 'quantity', 'unit_price', 'location'];
            foreach($required_fields as $field) {
                if (empty($_POST[$field])) {
                    throw new Exception("Field '$field' is required");
                }
            }
            
            $quantity = (int)$_POST['quantity'];
            $min_stock = isset($_POST['min_stock_level']) ? (int)$_POST['min_stock_level'] : 10;
            $max_stock = isset($_POST['max_stock_level']) ? (int)$_POST['max_stock_level'] : 100;
            
            // Determine status
            $status = $quantity == 0 ? 'out_of_stock' : ($quantity <= $min_stock ? 'low_stock' : 'in_stock');
            
            $stmt = $pdo->prepare("INSERT INTO wh_inventory (item_id, product_name, category, quantity, min_stock_level, max_stock_level, unit_price, location, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $success = $stmt->execute([
                $item_id,
                $_POST['product_name'],
                $_POST['category'],
                $quantity,
                $min_stock,
                $max_stock,
                $_POST['unit_price'],
                $_POST['location'],
                $status
            ]);
            
            if ($success) {
                echo json_encode([
                    'success' => true, 
                    'message' => 'Inventory item added successfully',
                    'data' => ['item_id' => $item_id]
                ]);
            } else {
                throw new Exception('Failed to add inventory item');
            }
            break;
            
        case 'update':
            if (!$auth->canEdit()) {
                throw new Exception('Permission denied');
            }
            
            if (empty($_POST['item_id'])) {
                throw new Exception('Item ID is required');
            }
            
            $quantity = (int)$_POST['quantity'];
            $min_stock = isset($_POST['min_stock_level']) ? (int)$_POST['min_stock_level'] : 10;
            $max_stock = isset($_POST['max_stock_level']) ? (int)$_POST['max_stock_level'] : 100;
            
            // Determine status
            $status = $quantity == 0 ? 'out_of_stock' : ($quantity <= $min_stock ? 'low_stock' : 'in_stock');
            
            $stmt = $pdo->prepare("UPDATE wh_inventory SET product_name=?, category=?, quantity=?, min_stock_level=?, max_stock_level=?, unit_price=?, location=?, status=?, updated_at=CURRENT_TIMESTAMP WHERE item_id=?");
            $success = $stmt->execute([
                $_POST['product_name'],
                $_POST['category'],
                $quantity,
                $min_stock,
                $max_stock,
                $_POST['unit_price'],
                $_POST['location'],
                $status,
                $_POST['item_id']
            ]);
            
            if ($success && $stmt->rowCount() > 0) {
                echo json_encode(['success' => true, 'message' => 'Inventory item updated successfully']);
            } else {
                throw new Exception('Failed to update inventory item or item not found');
            }
            break;
            
        case 'delete':
            if (!$auth->canDelete()) {
                throw new Exception('Permission denied');
            }
            
            if (empty($_POST['item_id'])) {
                throw new Exception('Item ID is required');
            }
            
            $stmt = $pdo->prepare("DELETE FROM wh_inventory WHERE item_id=?");
            $success = $stmt->execute([$_POST['item_id']]);
            
            if ($success && $stmt->rowCount() > 0) {
                echo json_encode(['success' => true, 'message' => 'Inventory item deleted successfully']);
            } else {
                throw new Exception('Failed to delete inventory item or item not found');
            }
            break;
            
        case 'get':
            if (empty($_POST['item_id'])) {
                throw new Exception('Item ID is required');
            }
            
            $stmt = $pdo->prepare("SELECT * FROM wh_inventory WHERE item_id=?");
            $stmt->execute([$_POST['item_id']]);
            $item = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($item) {
                echo json_encode(['success' => true, 'data' => $item]);
            } else {
                throw new Exception('Inventory item not found');
            }
            break;
            
        case 'adjust_quantity':
            if (!$auth->canEdit()) {
                throw new Exception('Permission denied');
            }
            
            if (empty($_POST['item_id']) || !isset($_POST['new_quantity'])) {
                throw new Exception('Item ID and new quantity are required');
            }
            
            $new_quantity = (int)$_POST['new_quantity'];
            $reason = $_POST['reason'] ?? 'Manual adjustment';
            
            // Get current item details
            $stmt = $pdo->prepare("SELECT * FROM wh_inventory WHERE item_id=?");
            $stmt->execute([$_POST['item_id']]);
            $item = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if (!$item) {
                throw new Exception('Inventory item not found');
            }
            
            $old_quantity = (int)$item['quantity'];
            $min_stock = (int)$item['min_stock_level'];
            
            // Determine new status
            $status = $new_quantity == 0 ? 'out_of_stock' : ($new_quantity <= $min_stock ? 'low_stock' : 'in_stock');
            
            // Update inventory
            $stmt = $pdo->prepare("UPDATE wh_inventory SET quantity=?, status=?, updated_at=CURRENT_TIMESTAMP WHERE item_id=?");
            $success = $stmt->execute([$new_quantity, $status, $_POST['item_id']]);
            
            if ($success) {
                // Record movement
                $movement_type = $new_quantity > $old_quantity ? 'in' : ($new_quantity < $old_quantity ? 'out' : 'adjustment');
                $quantity_change = abs($new_quantity - $old_quantity);
                
                if ($quantity_change > 0) {
                    $stmt = $pdo->prepare("INSERT INTO wh_inventory_movements (item_id, movement_type, quantity, notes, created_by) VALUES (?, ?, ?, ?, ?)");
                    $stmt->execute([
                        $_POST['item_id'],
                        $movement_type,
                        $quantity_change,
                        $reason,
                        $_SESSION['username'] ?? 'System'
                    ]);
                }
                
                echo json_encode(['success' => true, 'message' => 'Inventory quantity adjusted successfully']);
            } else {
                throw new Exception('Failed to adjust inventory quantity');
            }
            break;
            
        default:
            throw new Exception('Invalid action');
    }
    
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
} catch (PDOException $e) {
    error_log('Database error in inventory_crud.php: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Database error occurred']);
}
?>