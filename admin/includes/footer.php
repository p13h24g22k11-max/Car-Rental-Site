  </div> <!-- end admin-content -->
  </div> <!-- end admin-wrapper -->

  <!-- Bootstrap 5 Bundle JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

  <!-- SweetAlert2 JS -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <!-- Admin JS -->
  <script src="<?php echo BASE_URL; ?>assets/js/admin.js"></script>

  <script>
    <?php $flash = get_flash();
    if ($flash): ?>
      Swal.fire({
        icon: '<?php echo $flash['type']; ?>',
        title: '<?php echo ucfirst($flash['type']); ?>',
        text: '<?php echo addslashes($flash['message']); ?>',
        confirmButtonColor: '#C8A124'
      });
    <?php endif; ?>
  </script>

  </body>

  </html>
<?php if (ob_get_level()) { ob_end_flush(); } ?>