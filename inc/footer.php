<?php
/**
 * inc/footer.php — Shared footer + common scripts included on every page.
 */
?>
<footer>
  <div>&copy; 2026 Masavu Restaurant. <span data-i18n="rights">All rights reserved.</span></div>
  <div class="tagline">THINK OF IT, WE DEVELOP IT.</div>
  <div class="brandline"><i class="bi bi-gem"></i> AB SOLUTIONS</div>
</footer>

<div class="social-icons">
  <i class="bi bi-whatsapp"    title="WhatsApp"  style="cursor:pointer;"></i>
  <i class="bi bi-telephone"   title="Call"      style="cursor:pointer;"></i>
  <i class="bi bi-envelope-at" title="Email"     style="cursor:pointer;"></i>
</div>

<!-- Common scripts (every page) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
<!-- SheetJS for Excel import -->
<script src="https://cdn.sheetjs.com/xlsx-latest/package/dist/xlsx.full.min.js"></script>
<script src="../assets/js/lang.js"></script>
<script src="../assets/js/sidebar.js"></script>
<script>
function toggleFullscreen() {
  if (!document.fullscreenElement) {
    document.documentElement.requestFullscreen();
    document.getElementById('fsIcon').className = 'bi bi-fullscreen-exit';
  } else {
    document.exitFullscreen();
    document.getElementById('fsIcon').className = 'bi bi-arrows-fullscreen';
  }
}
document.addEventListener('fullscreenchange', () => {
  const icon = document.getElementById('fsIcon');
  if (icon) icon.className = document.fullscreenElement
    ? 'bi bi-fullscreen-exit' : 'bi bi-arrows-fullscreen';
});
</script>
