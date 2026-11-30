/* ==========================================================================
   GoDrive - Admin JavaScript
   ========================================================================== */

document.addEventListener('DOMContentLoaded', function () {
  
  // 1. Confirm Delete SweetAlert2
  const deleteButtons = document.querySelectorAll('.btn-delete-confirm');
  deleteButtons.forEach(button => {
    button.addEventListener('click', function (e) {
      e.preventDefault();
      const deleteUrl = this.getAttribute('href');

      Swal.fire({
        title: 'Are you sure?',
        text: 'This action cannot be undone!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#EF4444',
        cancelButtonColor: '#6B7280',
        confirmButtonText: 'Yes, delete it!'
      }).then((result) => {
        if (result.isConfirmed) {
          window.location.href = deleteUrl;
        }
      });
    });
  });

  // 2. Sidebar Toggle for Mobile
  const sidebarToggle = document.getElementById('admin-sidebar-toggle');
  const sidebar = document.querySelector('.admin-sidebar');
  if (sidebarToggle && sidebar) {
    sidebarToggle.addEventListener('click', function () {
      sidebar.classList.toggle('show');
    });
  }

});
