# MerchFlow - Full CRUD Implementation Guide

## Summary of Changes Made

### ✅ COMPLETED:
1. **Procurement & Sourcing - Purchase Requests**
   - ✅ Approve/Reject functionality working
   - ✅ Database updates properly
   - ✅ Stats update in real-time

2. **Smart Warehousing - Inventory**
   - ✅ Add/Edit/Delete functionality already implemented
   - ✅ Modal CRUD operations working

### 🔧 NEEDS IMPLEMENTATION:

## 1. Procurement & Sourcing Module

### A. Purchase Orders (`procurement/orders.php`)
**Backend Handler Needed in `procurement_sourcing.php`:**
```php
// Add after purchase request handler
if ($page == 'orders' && isset($_POST['update_order_status'])) {
    if (!$auth->canEdit()) {
        echo "<script>Swal.fire({icon: 'error', title: 'Permission Denied'});</script>";
    } else {
        $order_id = $_POST['order_id'];
        $status = $_POST['status'];
        
        $stmt = $pdo->prepare("UPDATE logistic_procurement_sourcing.purchase_orders SET status = ? WHERE po_number = ?");
        $success = $stmt->execute([$status, $order_id]);
        
        if ($success) {
            echo "<script>Swal.fire({icon: 'success', title: 'Success', text: 'Order status updated'}).then(() => { location.reload(); });</script>";
        }
    }
}
```

**Frontend JavaScript in `orders.php`:**
- Add status update function similar to requests.php
- Create form submission for status changes

## 2. Project Logistic Tracker Module

### A. Projects (`projects/projects.php`)
**Backend Handler Needed in `project_logistic_tracker.php`:**
```php
// Add CRUD handler for projects
if ($page == 'projects' && isset($_POST['action'])) {
    // Already partially implemented, verify it's working
}
```

### B. Shipments (`projects/shipments.php`)
**Needs full CRUD implementation:**
- Add shipment tracking
- Update shipment status
- Delete shipments

### C. Routes (`projects/routes.php`)
**Needs full CRUD implementation:**
- Add/Edit/Delete routes
- Optimize route calculations

## 3. Asset Management Module

### A. Asset Register (`assets/register.php`)
**Backend Handler Needed:**
```php
if ($page == 'register' && isset($_POST['action'])) {
    handleAssetCRUD($_POST, $pdo);
}

function handleAssetCRUD($data, $pdo) {
    switch($data['action']) {
        case 'add':
            $stmt = $pdo->prepare("INSERT INTO logistic_asset_lifecycle_maintenance.assets 
                (asset_id, asset_name, category, purchase_date, purchase_cost, current_value, status) 
                VALUES (?, ?, ?, ?, ?, ?, ?)");
            // Execute and handle
            break;
        case 'edit':
            // Update logic
            break;
        case 'delete':
            // Delete logic
            break;
    }
}
```

### B. Maintenance Schedule (`assets/maintenance.php`)
- Schedule maintenance
- Update maintenance status
- Track maintenance history

### C. Lifecycle Tracking (`assets/lifecycle.php`)
- Track asset lifecycle stages
- Update asset status
- Record disposal

### D. Depreciation Calculator (`assets/depreciation.php`)
- Calculate depreciation
- Update asset values
- Generate reports

### E. Asset Reports (`assets/reports.php`)
- Generate various reports
- Export functionality

## 4. Document Tracking Module

### A. Documents (`documents/documents.php`)
**Needs full CRUD:**
- Upload documents
- Edit document metadata
- Delete documents
- Version control

### B. Version Control (`documents/version.php`)
- Track document versions
- Compare versions
- Restore previous versions

### C. Approval Workflow (`documents/approval.php`)
- Approve/Reject documents
- Track approval history
- Notification system

## Implementation Priority

### HIGH PRIORITY (Core Functionality):
1. ✅ Purchase Requests Approve/Reject - **DONE**
2. Procurement Orders Status Updates
3. Asset Register CRUD
4. Project Management CRUD

### MEDIUM PRIORITY:
5. Shipment Tracking
6. Document Management
7. Maintenance Scheduling

### LOW PRIORITY (Enhancement):
8. Reports Generation
9. Analytics
10. Advanced Features

## Quick Implementation Template

For any module that needs CRUD, follow this pattern:

### 1. Backend (main module file):
```php
if ($page == 'SUBMODULE' && isset($_POST['action'])) {
    if (!$auth->canEdit()) {
        echo "<script>Swal.fire({icon: 'error', title: 'Permission Denied'});</script>";
    } else {
        handleCRUD($_POST, $pdo);
    }
}

function handleCRUD($data, $pdo) {
    switch($data['action']) {
        case 'add':
            // INSERT query
            break;
        case 'edit':
            // UPDATE query
            break;
        case 'delete':
            // DELETE query
            break;
    }
}
```

### 2. Frontend (submodule file):
```javascript
function performAction(id, action) {
    Swal.fire({
        title: 'Confirm',
        text: `Are you sure?`,
        icon: 'warning',
        showCancelButton: true
    }).then((result) => {
        if (result.isConfirmed) {
            const form = document.createElement('form');
            form.method = 'POST';
            
            // Add hidden inputs
            const actionInput = document.createElement('input');
            actionInput.type = 'hidden';
            actionInput.name = 'action';
            actionInput.value = action;
            form.appendChild(actionInput);
            
            // Add ID input
            const idInput = document.createElement('input');
            idInput.type = 'hidden';
            idInput.name = 'id';
            idInput.value = id;
            form.appendChild(idInput);
            
            document.body.appendChild(form);
            form.submit();
        }
    });
}
```

## Testing Checklist

- [ ] Purchase Requests: Approve/Reject
- [ ] Purchase Orders: Status Updates
- [ ] Inventory: Add/Edit/Delete
- [ ] Projects: Add/Edit/Delete
- [ ] Shipments: Track/Update
- [ ] Assets: Register/Update/Dispose
- [ ] Documents: Upload/Approve/Version
- [ ] All stats update correctly
- [ ] Permissions work (admin vs user)
- [ ] Error handling works
- [ ] Success messages display

## Notes

- All CRUD operations require admin permissions (`$canEdit`, `$canDelete`)
- Use prepared statements for all database queries
- Always validate input data
- Show appropriate success/error messages
- Reload page after successful operations to refresh data
