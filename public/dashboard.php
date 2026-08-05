<?php $activePage = 'dashboard'; ?>
<!DOCTYPE html>
<html lang="en" id="htmlRoot">
<head>
<meta charset="UTF-8">
<title>Masavu Restaurant - Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="../assets/css/sidebar.css">
<style>
.empty-state { text-align:center; padding:80px 20px; }
.empty-state > i { font-size:64px; color:#e74c3c; }
.empty-state h3  { margin-top:16px; color:#333; font-weight:600; }
.empty-state p   { color:#888; }

.stat-card-wrap { padding: 24px 24px 0; }
.stat-card { background:#fff; }
.stat-icon.purple { background:#ede9ff; color:#4527c9; }
.stat-icon.orange { background:#fff3e0; color:#f5a623; }
.stat-icon.green  { background:#e8f5e9; color:#28a745; }
.stat-icon.red    { background:#fde8e8; color:#e74c3c; }
</style>
</head>
<body>

<?php include '../inc/sidebar.php'; ?>

<div class="main-content">
  <?php include '../inc/topbar.php'; ?>

  <div class="page-body">
    <div class="page-header">
      <h2><i class="bi bi-speedometer2 me-2" style="color:#4527c9;"></i>
          <span data-i18n="dashboard">Dashboard</span></h2>
      <span class="text-muted" style="font-size:14px;" data-i18n="home">Home</span>
    </div>

    <!-- Stat cards -->
    <div class="row g-3 mb-4">
      <div class="col-sm-6 col-xl-3">
        <div class="stat-card d-flex align-items-center gap-3 p-4 rounded-3 shadow-sm">
          <div class="stat-icon purple rounded-3 d-flex align-items-center justify-content-center" style="width:54px;height:54px;font-size:24px;">
            <i class="bi bi-receipt"></i></div>
          <div>
            <div class="stat-val fw-bold fs-4" id="statOrders">0</div>
            <div class="stat-lbl text-muted" style="font-size:13px;">Today's Orders</div>
          </div>
        </div>
      </div>
      <div class="col-sm-6 col-xl-3">
        <div class="stat-card d-flex align-items-center gap-3 p-4 rounded-3 shadow-sm">
          <div class="stat-icon orange rounded-3 d-flex align-items-center justify-content-center" style="width:54px;height:54px;font-size:24px;">
            <i class="bi bi-basket"></i></div>
          <div>
            <div class="stat-val fw-bold fs-4" id="statProducts">0</div>
            <div class="stat-lbl text-muted" style="font-size:13px;" data-i18n="products">Products</div>
          </div>
        </div>
      </div>
      <div class="col-sm-6 col-xl-3">
        <div class="stat-card d-flex align-items-center gap-3 p-4 rounded-3 shadow-sm">
          <div class="stat-icon green rounded-3 d-flex align-items-center justify-content-center" style="width:54px;height:54px;font-size:24px;">
            <i class="bi bi-people"></i></div>
          <div>
            <div class="stat-val fw-bold fs-4" id="statStaff">0</div>
            <div class="stat-lbl text-muted" style="font-size:13px;" data-i18n="staff">Staff</div>
          </div>
        </div>
      </div>
      <div class="col-sm-6 col-xl-3">
        <div class="stat-card d-flex align-items-center gap-3 p-4 rounded-3 shadow-sm">
          <div class="stat-icon red rounded-3 d-flex align-items-center justify-content-center" style="width:54px;height:54px;font-size:24px;">
            <i class="bi bi-cash-stack"></i></div>
          <div>
            <div class="stat-val fw-bold fs-4" id="statRevenue">KES 0</div>
            <div class="stat-lbl text-muted" style="font-size:13px;">Revenue Today</div>
          </div>
        </div>
      </div>
    </div>

    <!-- Quick links -->
    <div class="row g-3">
      <?php
      $links = [
        ['categories.php','bi-tags','Categories','#ede9ff','#4527c9'],
        ['products.php','bi-basket','Products','#fff3e0','#f5a623'],
        ['tables.php','bi-grid-1x2','Tables','#e8f5e9','#28a745'],
        ['kitchen.php','bi-fire','Kitchen','#fde8e8','#e74c3c'],
        ['reports.php','bi-receipt','Reports','#e3f2fd','#1565c0'],
        ['settings.php','bi-gear','Settings','#f3e5f5','#7b1fa2'],
      ];
      foreach($links as [$href,$icon,$label,$bg,$color]):
      ?>
      <div class="col-6 col-md-4 col-xl-2">
        <a href="<?= $href ?>" class="text-decoration-none">
          <div class="p-3 rounded-3 shadow-sm text-center" style="background:#fff;">
            <div class="mx-auto mb-2 rounded-3 d-flex align-items-center justify-content-center"
                 style="width:48px;height:48px;background:<?= $bg ?>;color:<?= $color ?>;font-size:22px;">
              <i class="bi <?= $icon ?>"></i>
            </div>
            <div style="font-size:13px;font-weight:600;color:#333;"><?= $label ?></div>
          </div>
        </a>
      </div>
      <?php endforeach; ?>
    </div>
  </div>

  <?php include '../inc/footer.php'; ?>
</div>

<script>
initLang();
// Load live counts from localStorage
document.getElementById('statProducts').textContent =
  JSON.parse(localStorage.getItem('masavu_products')||'[]').length;
document.getElementById('statStaff').textContent =
  JSON.parse(localStorage.getItem('masavu_staff')||'[]').length;
</script>
</body>
</html>
