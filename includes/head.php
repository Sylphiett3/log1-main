<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <!-- Custom CSS -->
    <style>
        .tab-content { display: none; }
        .tab-content.active { display: block; }
        
        .sidebar {
            transition: all 0.3s ease;
        }
        
        .main-content {
            transition: all 0.3s ease;
        }

        /* Sidebar dropdown animations */
        /* In your head.php - make sure this CSS is included */
.module-submenu {
    transition: all 0.3s ease-in-out;
    opacity: 1;
    transform: translateY(0);
}

.module-submenu.hidden {
    opacity: 0;
    pointer-events: none;
    transform: translateY(-10px);
    max-height: 0;
    overflow: hidden;
}

.dropdown-arrow, .fa-chevron-down {
    transition: transform 0.3s ease;
}

.rotate-180 {
    transform: rotate(180deg);
}

.module-dropdown {
    position: relative;
}

        /* Dropdown styles */
        .module-dropdown {
            position: relative;
            z-index: 10;
        }

        .module-toggle {
            cursor: pointer;
            position: relative;
            display: flex;
            align-items: center;
            width: 100%;
            text-align: left;
            background: none;
            border: none;
            padding: 0;
            margin: 0;
        }

        .module-submenu {
            position: relative;
            display: none;
            width: 100%;
            padding: 0.5rem 0;
            margin: 0;
            list-style: none;
            background: rgba(0, 0, 0, 0.2);
            border-radius: 0.5rem;
            overflow: hidden;
        }

        .module-submenu a {
            display: flex;
            align-items: center;
            padding: 0.5rem 1.25rem;
            color: #e5e7eb;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .module-submenu a:hover {
            background: rgba(255, 255, 255, 0.1);
            color: #ffffff;
        }

        .module-submenu a i {
            margin-right: 0.75rem;
            width: 1rem;
            text-align: center;
        }

        .module-submenu:not(.hidden) {
            display: block;
            animation: fadeIn 0.2s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .fa-chevron-down {
            transition: transform 0.3s ease;
            margin-left: auto;
        }

        .fa-chevron-down.rotate-180 {
            transform: rotate(180deg);
        }
    </style>
</head>
