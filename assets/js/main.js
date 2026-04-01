document.addEventListener('DOMContentLoaded', function() {
    // Add any global initialization logic here
    console.log('SocialManager loaded');
    
    // Auto-dismiss alerts after 5 seconds
    const alerts = document.querySelectorAll('.alert-dismissible');
    alerts.forEach(alert => {
        setTimeout(() => {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }, 5000);
    });

    // Mobile sidebar toggle (if needed)
    const toggleSidebar = document.querySelector('#sidebarToggle');
    if (toggleSidebar) {
        toggleSidebar.addEventListener('click', () => {
            document.querySelector('.sidebar').classList.toggle('show');
        });
    }
});
