<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
require_once '../includes/document_tracking_seed.php';

if (!$auth->isLoggedIn()) {
    header("Location: ../login.php");
    exit;
}

$page = $_GET['page'] ?? 'documents';
$full_name = $_SESSION['full_name'];
$canEdit = $auth->canEdit();
$canDelete = $auth->canDelete();

// Ensure database exists and sample data is seeded for demos
if (function_exists('ensure_database_exists')) {
    ensure_database_exists('logistic_document_tracking_logistic_record');
}

ensure_document_tracking_seeded();
?>
<?php include '../includes/header.php'; ?>

<div class="flex min-h-screen">
    <?php include '../includes/sidebar.php'; ?>

    <main id="main-content" class="flex-1 ml-60 transition-custom min-h-screen bg-gray-50 flex flex-col">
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
                    case 'documents':
                        include 'documents/documents_modern.php';
                        break;
                    case 'version':
                        include 'documents/version_modern.php';
                        break;
                    case 'approval':
                        include 'documents/approval_modern.php';
                        break;
                    default:
                        include 'documents/documents_modern.php';
                }
                ?>
            </div>
        </main> 
    </div>
</div>


<?php include '../includes/footer.php'; ?>