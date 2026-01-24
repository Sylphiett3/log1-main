<?php require_once 'includes/header.php'; ?>

<div class="p-6">
    <h1 class="text-2xl font-bold mb-6">Chart Test Page</h1>
    
    <!-- Test Chart Container -->
    <div class="bg-white rounded-lg shadow p-6 mb-6">
        <h2 class="text-xl font-semibold mb-4">Sample Chart</h2>
        <div class="chart-container" style="height: 300px;">
            <canvas id="testChart"></canvas>
        </div>
    </div>
    
    <!-- Debug Info -->
    <div class="bg-gray-100 p-4 rounded-lg">
        <h3 class="font-semibold mb-2">Debug Information:</h3>
        <div id="debugInfo" class="text-sm font-mono bg-black text-green-400 p-4 rounded">
            Loading debug information...
        </div>
    </div>
</div>

<script>
// Debug function to log to both console and page
function debugLog(message) {
    console.log(message);
    const debugDiv = document.getElementById('debugInfo');
    if (debugDiv) {
        debugDiv.innerHTML += message + '\n';
    }
}

// Test chart with sample data
function renderTestChart() {
    const ctx = document.getElementById('testChart');
    if (!ctx) {
        debugLog('❌ Chart canvas not found');
        return;
    }
    
    debugLog('✅ Found chart canvas, creating test chart...');
    
    try {
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['January', 'February', 'March', 'April', 'May', 'June'],
                datasets: [{
                    label: 'Sample Data',
                    data: [12, 19, 3, 5, 2, 3],
                    backgroundColor: [
                        'rgba(255, 99, 132, 0.8)',
                        'rgba(54, 162, 235, 0.8)',
                        'rgba(255, 206, 86, 0.8)',
                        'rgba(75, 192, 192, 0.8)',
                        'rgba(153, 102, 255, 0.8)',
                        'rgba(255, 159, 64, 0.8)'
                    ],
                    borderColor: [
                        'rgba(255, 99, 132, 1)',
                        'rgba(54, 162, 235, 1)',
                        'rgba(255, 206, 86, 1)',
                        'rgba(75, 192, 192, 1)',
                        'rgba(153, 102, 255, 1)',
                        'rgba(255, 159, 64, 1)'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
        
        debugLog('✅ Test chart rendered successfully');
    } catch (error) {
        debugLog('❌ Error creating test chart: ' + error.message);
    }
}

// Test fetching real graph data
async function testGraphData() {
    try {
        debugLog('\n🔍 Testing graph data endpoint...');
        const response = await fetch('includes/get_dashboard_graph_data.php');
        const data = await response.json();
        
        if (data.success) {
            debugLog('✅ Successfully fetched graph data');
            debugLog('Inventory Data: ' + JSON.stringify(data.inventory_by_category || {}));
            debugLog('Project Data: ' + JSON.stringify(data.project_status || {}));
            debugLog('Asset Data: ' + JSON.stringify(data.asset_by_type || {}));
        } else {
            debugLog('❌ Error in graph data: ' + (data.error || 'Unknown error'));
        }
    } catch (error) {
        debugLog('❌ Failed to fetch graph data: ' + error.message);
    }
}

// Initialize everything when the page loads
document.addEventListener('DOMContentLoaded', function() {
    debugLog('=== Starting Debug ===');
    debugLog('Chart.js version: ' + Chart.version);
    
    // Render the test chart
    renderTestChart();
    
    // Test the graph data endpoint
    testGraphData();
});
</script>

<?php require_once 'includes/footer.php'; ?>
