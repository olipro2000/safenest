/**
 * Safe Nest Family - Admin JS
 */
document.addEventListener('DOMContentLoaded', function () {

    // Sidebar Toggle for Mobile
    const sidebarToggle = document.querySelector('.sidebar-toggle');
    const sidebar = document.querySelector('.admin-sidebar');

    if (sidebarToggle && sidebar) {
        sidebarToggle.addEventListener('click', function () {
            sidebar.classList.toggle('active');
        });
    }

    // Confirmation for Delete Buttons
    const deleteButtons = document.querySelectorAll('.btn-danger');
    deleteButtons.forEach(btn => {
        // Confirmation is already handled by inline onsubmit for now, 
        // but we can add more robust UI here if needed.
    });

    // Auto-dismiss Alerts
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 500);
        }, 5000);
    });

    // Image Preview helper
    const imageInputs = document.querySelectorAll('input[type="file"][accept*="image"]');
    imageInputs.forEach(input => {
        input.addEventListener('change', function () {
            if (this.files && this.files[0]) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    // Check if there's already a preview
                    let preview = input.parentElement.querySelector('.img-preview');
                    if (!preview) {
                        preview = document.createElement('img');
                        preview.classList.add('img-preview');
                        preview.style.height = '100px';
                        preview.style.marginTop = '10px';
                        preview.style.display = 'block';
                        input.after(preview);
                    }
                    preview.src = e.target.result;
                }
                reader.readAsDataURL(this.files[0]);
            }
        });
    });
});
