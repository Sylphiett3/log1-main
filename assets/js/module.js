// Standard CRUD operations for all modules
document.addEventListener('DOMContentLoaded', function() {
    // Tab functionality
    document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            // Hide all tab contents
            document.querySelectorAll('.tab-content').forEach(content => {
                content.classList.remove('active');
            });
            
            // Deactivate all buttons
            document.querySelectorAll('.tab-btn').forEach(btn => {
                btn.classList.remove('active');
            });
            
            // Activate current
            this.classList.add('active');
            const tabId = this.dataset.tab;
            document.getElementById(tabId).classList.add('active');
        });
    });
    
    // CRUD Event Delegation
    document.body.addEventListener('click', function(e) {
        // Add New
        if (e.target.classList.contains('add-btn')) {
            e.preventDefault();
            document.getElementById('record-id').value = '';
            document.getElementById('crud-form').reset();
            document.getElementById('crud-modal').style.display = 'block';
        }
        
        // Edit
        if (e.target.classList.contains('edit-btn')) {
            e.preventDefault();
            const id = e.target.dataset.id;
            fetch(`../includes/get_data.php?module=${currentModule}&id=${id}`)
                .then(res => res.json())
                .then(data => {
                    document.getElementById('record-id').value = data.id;
                    // Populate other fields...
                    document.getElementById('crud-modal').style.display = 'block';
                });
        }
        
        // Delete
        if (e.target.classList.contains('delete-btn')) {
            e.preventDefault();
            if (confirm('Are you sure?')) {
                const id = e.target.dataset.id;
                fetch(`../includes/delete_data.php?module=${currentModule}&id=${id}`)
                    .then(res => location.reload());
            }
        }
    });
    
    // Form submission
    document.getElementById('crud-form')?.addEventListener('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        
        fetch('../includes/save_data.php', {
            method: 'POST',
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) location.reload();
            else alert('Error: ' + data.message);
        });
    });
});
