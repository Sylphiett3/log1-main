<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LOGISTIC 1 </title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
    <!-- Google Maps API for GPS Tracking -->
    <?php
        // Load config to access GOOGLE_MAPS_API_KEY if not already loaded
        if (!defined('GOOGLE_MAPS_API_KEY')) {
            $cfg = @require __DIR__ . '/config.php';
        }
    ?>
    <?php if (defined('GOOGLE_MAPS_API_KEY') && GOOGLE_MAPS_API_KEY !== ''): ?>
    <script src="https://maps.googleapis.com/maps/api/js?key=<?php echo urlencode(GOOGLE_MAPS_API_KEY); ?>&libraries=geometry&callback=initMap" async defer></script>
    <?php else: ?>
    <script>
        console.warn('Google Maps API key missing. Define GOOGLE_MAPS_API_KEY or set the environment variable. Maps will be disabled.');
    </script>
    <?php endif; ?>
    <script>
        // Global function for Google Maps API callback
        function initMap() {
            // This will be called when Google Maps loads
            // The actual map initialization happens in the dashboard JS
            console.log('Google Maps API loaded');
        }
    </script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'primary-red': '#E63946',
                        'dark-red': '#C1121F',
                        'accent-blue': '#457B9D',
                        'sidebar-black': '#181818',
                    },
                    fontFamily: {
                        'poppins': ['Poppins', 'sans-serif'],
                    },
                    animation: {
                        'fadeIn': 'fadeIn 0.22s cubic-bezier(.44,1.52,.67,.94)',
                        'fadeUp': 'fadeUp 0.7s cubic-bezier(.44,1.52,.67,.94)',
                    }
                }
            }
        }
    </script>
    <style>
        :root {
            --ui-bg: #f8fafc;
            --ui-card: #ffffff;
            --ui-muted: #6b7280;
            --ui-text: #0f172a;
            --ui-ring: #3b82f6;
            --ui-danger: #ef4444;
            --ui-success: #10b981;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-8px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(16px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .transition-custom {
            transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        }
        .dropdown-enter {
            animation: fadeIn 0.2s ease-out;
        }
        .rotate-180 {
            transform: rotate(180deg);
        }

        /* Modernize form controls globally (non-destructive) */
        input[type="text"],
        input[type="number"],
        input[type="email"],
        input[type="datetime-local"],
        input[type="date"],
        input[type="time"],
        input[type="password"],
        textarea,
        select {
            background-color: var(--ui-card);
            border: 1px solid #e5e7eb;
            border-radius: 0.75rem;
            padding: 0.625rem 0.875rem;
            color: var(--ui-text);
            outline: none;
            transition: box-shadow .2s ease, border-color .2s ease;
        }
        input:focus,
        textarea:focus,
        select:focus {
            border-color: var(--ui-ring);
            box-shadow: 0 0 0 4px rgba(59,130,246,0.15);
        }

        /* Subtle table polish */
        table {
            border-collapse: separate;
            border-spacing: 0;
            background: var(--ui-card);
        }
        thead th {
            position: sticky;
            top: 0;
            background: #f3f4f6;
            color: #111827;
            font-weight: 600;
            text-align: left;
        }
        th, td {
            padding: 0.75rem 1rem;
            border-bottom: 1px solid #e5e7eb;
        }
        tbody tr:hover {
            background: #f9fafb;
        }

        /* Card helper (safe to apply on container divs) */
        .card {
            background: var(--ui-card);
            border-radius: 1rem;
            border: 1px solid #e5e7eb;
            box-shadow: 0 10px 24px rgba(2,6,23,0.04);
        }

        /* Button helpers (opt-in classes) */
        .btn { display: inline-flex; align-items: center; justify-content: center; gap: .5rem; border-radius: .75rem; font-weight: 600; padding: .6rem .9rem; }
        .btn-primary { background: linear-gradient(90deg,#ef4444,#3b82f6); color: #fff; box-shadow: 0 8px 20px rgba(59,130,246,0.25); }
        .btn-primary:hover { filter: brightness(1.05); }
        .btn-outline { border: 1px solid #e5e7eb; color: #111827; background: #fff; }
        .btn-outline:hover { background: #f9fafb; }

        /* Leaflet polish */
        .leaflet-container {
            border-radius: 1rem;
            box-shadow: 0 16px 40px rgba(2,6,23,0.08);
            border: 1px solid #e5e7eb;
        }

        /* Basic modal polish without altering logic */
        .modal-backdrop { background: rgba(2,6,23,0.5); }
        .modal-card { background: #fff; border-radius: 1rem; border: 1px solid #e5e7eb; box-shadow: 0 24px 64px rgba(2,6,23,0.18); }
    </style>
</head>
<body class="font-poppins bg-gray-50 text-gray-900 min-h-screen">