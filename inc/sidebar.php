<?php
/**
 * inc/sidebar.php — Shared sidebar included on every page.
 * Usage:  $activePage = 'dashboard';  include '../inc/sidebar.php';
 */
$activePage = $activePage ?? '';
?>
<aside>
  <div class="sidebar">
    <div class="brand-box">
      <div class="brand-icon"><i class="bi bi-egg-fried"></i></div>
      <div class="brand-text">
        <b>MASAVU RESTAURANT</b>
        <small data-i18n="rms">Restaurant Management System</small>
      </div>
    </div>

    <div class="sidebar-nav">
      <div class="workspace-label" data-i18n="workspace">WORKSPACE</div>

      <a href="dashboard.php"  class="nav-item-custom <?= $activePage==='dashboard'  ? 'active':'' ?>">
        <span><i class="bi bi-speedometer2 left-icon"></i><span data-i18n="dashboard">Dashboard</span></span>
      </a>
      <a href="categories.php" class="nav-item-custom <?= $activePage==='categories' ? 'active':'' ?>">
        <span><i class="bi bi-tags left-icon"></i><span data-i18n="categories">Categories</span></span>
        <i class="bi bi-chevron-right chevron"></i>
      </a>
      <a href="products.php"   class="nav-item-custom <?= $activePage==='products'   ? 'active':'' ?>">
        <span><i class="bi bi-basket left-icon"></i><span data-i18n="products">Products</span></span>
        <i class="bi bi-chevron-right chevron"></i>
      </a>
      <a href="tables.php"     class="nav-item-custom <?= $activePage==='tables'     ? 'active':'' ?>">
        <span><i class="bi bi-grid-1x2 left-icon"></i><span data-i18n="tables">Tables</span></span>
        <i class="bi bi-chevron-right chevron"></i>
      </a>

      <!-- Staff submenu -->
      <a href="#staffSubmenu" data-bs-toggle="collapse" class="nav-item-custom <?= str_starts_with($activePage,'staff') ? 'active':'' ?>"
         aria-expanded="<?= str_starts_with($activePage,'staff') ? 'true':'false' ?>">
        <span><i class="bi bi-people left-icon"></i><span data-i18n="staff">Staff</span></span>
        <i class="bi bi-chevron-down chevron"></i>
      </a>
      <div class="collapse <?= str_starts_with($activePage,'staff') ? 'show':'' ?>" id="staffSubmenu">
        <a href="staff_waiter.php"  class="sub-link <?= $activePage==='staff_waiter'  ? 'active':'' ?>"><i class="bi bi-person-badge"></i>     <span data-i18n="waiter">Waiter</span></a>
        <a href="staff_admin.php"   class="sub-link <?= $activePage==='staff_admin'   ? 'active':'' ?>"><i class="bi bi-shield-person"></i>    <span data-i18n="admin">Admin</span></a>
        <a href="staff_cashier.php" class="sub-link <?= $activePage==='staff_cashier' ? 'active':'' ?>"><i class="bi bi-cash-register"></i>    <span data-i18n="cashier">Cashier</span></a>
        <a href="staff_chef.php"    class="sub-link <?= $activePage==='staff_chef'    ? 'active':'' ?>"><i class="bi bi-fire"></i>              <span data-i18n="chef">Chef</span></a>
        <a href="staff_manager.php" class="sub-link <?= $activePage==='staff_manager' ? 'active':'' ?>"><i class="bi bi-person-workspace"></i>  <span data-i18n="manager">Manager</span></a>
      </div>

      <a href="pos.php"     class="nav-item-custom <?= $activePage==='pos'     ? 'active':'' ?>">
        <span><i class="bi bi-display left-icon"></i><span data-i18n="pos">POS</span></span>
        <i class="bi bi-chevron-right chevron"></i>
      </a>
      <a href="kitchen.php" class="nav-item-custom <?= $activePage==='kitchen' ? 'active':'' ?>">
        <span><i class="bi bi-fire left-icon"></i><span data-i18n="kitchen">Kitchen</span></span>
        <i class="bi bi-chevron-right chevron"></i>
      </a>
      <a href="reports.php" class="nav-item-custom <?= $activePage==='reports' ? 'active':'' ?>">
        <span><i class="bi bi-receipt left-icon"></i><span data-i18n="reports">Reports</span></span>
        <i class="bi bi-chevron-right chevron"></i>
      </a>
      <a href="settings.php" class="nav-item-custom <?= $activePage==='settings' ? 'active':'' ?>">
        <span><i class="bi bi-gear left-icon"></i><span data-i18n="settings">Settings</span></span>
        <i class="bi bi-chevron-right chevron"></i>
      </a>
      <a href="#" class="nav-item-custom">
        <span><i class="bi bi-box-arrow-right left-icon"></i><span data-i18n="logout">Log out</span></span>
      </a>
    </div>

    <div class="sidebar-footer-note">
      <i class="bi bi-shield-check"></i>
      <span data-i18n="ops">Restaurant operations system</span>
    </div>
  </div>
</aside>
