<?php $activePage = 'settings'; ?>
<!DOCTYPE html>
<html lang="en" id="htmlRoot">
<head>
<meta charset="UTF-8">
<title>Masavu Restaurant - Settings</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<link rel="stylesheet" href="../assets/css/sidebar.css">
<style>
.settings-section { background:#fff; border-radius:14px; box-shadow:0 2px 8px rgba(0,0,0,.07); padding:28px 30px; margin-bottom:24px; }
.settings-section h5 { font-weight:700; color:#4527c9; margin-bottom:20px; font-size:16px; border-bottom:2px solid #ede9ff; padding-bottom:10px; }
.setting-row { display:flex; justify-content:space-between; align-items:center; padding:10px 0; border-bottom:1px solid #f4f5f9; }
.setting-row:last-child { border-bottom:0; }
.setting-lbl  { font-size:14px; font-weight:600; color:#333; }
.setting-desc { font-size:12px; color:#888; margin-top:2px; }
.form-switch .form-check-input { width:2.5em; height:1.3em; cursor:pointer; }
.color-swatch { width:36px; height:36px; border-radius:8px; border:2px solid #e2e6ea; cursor:pointer; }
.lang-flag { font-size:22px; cursor:pointer; padding:4px 8px; border-radius:8px; border:2px solid transparent; }
.lang-flag.selected { border-color:#4527c9; background:#ede9ff; }
.danger-zone { background:#fff5f5; border:1px solid #f5c6cb; border-radius:14px; padding:20px 24px; }
.danger-zone h5 { color:#dc3545; font-weight:700; margin-bottom:14px; }
</style>
</head>
<body>

<?php include '../inc/sidebar.php'; ?>

<div class="main-content">
  <?php include '../inc/topbar.php'; ?>

  <div class="page-body">
    <div class="page-header">
      <h2><i class="bi bi-gear me-2" style="color:#4527c9;"></i>Settings</h2>
      <button class="btn btn-primary px-4" onclick="saveAllSettings()">
        <i class="bi bi-check-circle me-1"></i> Save Changes
      </button>
    </div>

    <!-- Restaurant Info -->
    <div class="settings-section">
      <h5><i class="bi bi-shop me-2"></i>Restaurant Information</h5>
      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label fw-semibold">Restaurant Name</label>
          <input type="text" class="form-control" id="sRestName" placeholder="Masavu Restaurant">
        </div>
        <div class="col-md-6">
          <label class="form-label fw-semibold">Tagline</label>
          <input type="text" class="form-control" id="sTagline" placeholder="Think of it, we develop it.">
        </div>
        <div class="col-md-6">
          <label class="form-label fw-semibold">Phone</label>
          <input type="text" class="form-control" id="sPhone" placeholder="+254 700 000 000">
        </div>
        <div class="col-md-6">
          <label class="form-label fw-semibold">Email</label>
          <input type="email" class="form-control" id="sEmail" placeholder="info@masavu.com">
        </div>
        <div class="col-12">
          <label class="form-label fw-semibold">Address</label>
          <input type="text" class="form-control" id="sAddress" placeholder="123 Main Street, Nairobi">
        </div>
      </div>
    </div>

    <!-- POS & Billing -->
    <div class="settings-section">
      <h5><i class="bi bi-display me-2"></i>POS &amp; Billing</h5>
      <div class="row g-3">
        <div class="col-md-4">
          <label class="form-label fw-semibold">Tax Rate (%)</label>
          <input type="number" class="form-control" id="sTaxRate" min="0" max="100" value="16">
        </div>
        <div class="col-md-4">
          <label class="form-label fw-semibold">Currency</label>
          <select class="form-select" id="sCurrency">
            <option value="KES">KES — Kenyan Shilling</option>
            <option value="USD">USD — US Dollar</option>
            <option value="EUR">EUR — Euro</option>
            <option value="TZS">TZS — Tanzanian Shilling</option>
            <option value="UGX">UGX — Ugandan Shilling</option>
          </select>
        </div>
        <div class="col-md-4">
          <label class="form-label fw-semibold">Receipt Footer Text</label>
          <input type="text" class="form-control" id="sReceiptFooter" placeholder="Thank you for dining with us!">
        </div>
      </div>
      <div class="mt-3">
        <div class="setting-row">
          <div>
            <div class="setting-lbl">Print receipt automatically</div>
            <div class="setting-desc">Auto-print receipt when an order is checked out</div>
          </div>
          <div class="form-check form-switch"><input class="form-check-input" type="checkbox" id="sAutoPrint"></div>
        </div>
        <div class="setting-row">
          <div>
            <div class="setting-lbl">Require table number on POS</div>
            <div class="setting-desc">Waiter must assign a table before sending order</div>
          </div>
          <div class="form-check form-switch"><input class="form-check-input" type="checkbox" id="sRequireTable" checked></div>
        </div>
      </div>
    </div>

    <!-- Language & Display -->
    <div class="settings-section">
      <h5><i class="bi bi-globe2 me-2"></i>Language &amp; Display</h5>
      <div class="mb-3">
        <label class="form-label fw-semibold d-block mb-2">Interface Language</label>
        <div class="d-flex gap-2 flex-wrap" id="langFlags">
          <span class="lang-flag" data-lang="en"  onclick="pickLang('en')"  title="English">🇬🇧</span>
          <span class="lang-flag" data-lang="sw"  onclick="pickLang('sw')"  title="Kiswahili">🇰🇪</span>
          <span class="lang-flag" data-lang="fr"  onclick="pickLang('fr')"  title="Français">🇫🇷</span>
          <span class="lang-flag" data-lang="ar"  onclick="pickLang('ar')"  title="العربية">🇸🇦</span>
        </div>
        <small class="text-muted">Language change applies across all pages immediately.</small>
      </div>
      <div class="row g-3 mt-1">
        <div class="col-md-4">
          <label class="form-label fw-semibold">Date Format</label>
          <select class="form-select" id="sDateFormat">
            <option value="DD/MM/YYYY">DD/MM/YYYY</option>
            <option value="MM/DD/YYYY">MM/DD/YYYY</option>
            <option value="YYYY-MM-DD">YYYY-MM-DD</option>
          </select>
        </div>
        <div class="col-md-4">
          <label class="form-label fw-semibold">Time Format</label>
          <select class="form-select" id="sTimeFormat">
            <option value="12h">12-hour (AM/PM)</option>
            <option value="24h">24-hour</option>
          </select>
        </div>
        <div class="col-md-4">
          <label class="form-label fw-semibold">Theme Accent Color</label>
          <input type="color" class="form-control form-control-color w-100" id="sAccentColor" value="#4527c9"
                 title="Accent color (visual reference only)">
        </div>
      </div>
    </div>

    <!-- Notifications -->
    <div class="settings-section">
      <h5><i class="bi bi-bell me-2"></i>Notifications</h5>
      <div class="setting-row">
        <div>
          <div class="setting-lbl">New order alert</div>
          <div class="setting-desc">Play a sound when a new order arrives in the kitchen</div>
        </div>
        <div class="form-check form-switch"><input class="form-check-input" type="checkbox" id="sOrderAlert" checked></div>
      </div>
      <div class="setting-row">
        <div>
          <div class="setting-lbl">Low stock alert</div>
          <div class="setting-desc">Notify when product stock falls below threshold</div>
        </div>
        <div class="form-check form-switch"><input class="form-check-input" type="checkbox" id="sLowStock" checked></div>
      </div>
      <div class="setting-row">
        <div>
          <div class="setting-lbl">Low stock threshold</div>
          <div class="setting-desc">Alert when stock quantity is at or below this number</div>
        </div>
        <input type="number" class="form-control" style="width:100px;" id="sLowStockQty" value="5" min="1">
      </div>
    </div>

    <!-- Danger zone -->
    <div class="danger-zone">
      <h5><i class="bi bi-exclamation-triangle me-2"></i>Danger Zone</h5>
      <div class="d-flex flex-wrap gap-3">
        <button class="btn btn-outline-danger" onclick="clearData('masavu_products','products')">
          <i class="bi bi-trash me-1"></i> Clear All Products
        </button>
        <button class="btn btn-outline-danger" onclick="clearData('masavu_categories','categories')">
          <i class="bi bi-trash me-1"></i> Clear All Categories
        </button>
        <button class="btn btn-outline-danger" onclick="clearData('masavu_staff','staff')">
          <i class="bi bi-trash me-1"></i> Clear All Staff
        </button>
        <button class="btn btn-outline-danger" onclick="clearData('masavu_tables','tables')">
          <i class="bi bi-trash me-1"></i> Clear All Tables
        </button>
        <button class="btn btn-danger" onclick="clearAllData()">
          <i class="bi bi-exclamation-circle me-1"></i> Reset Everything
        </button>
      </div>
    </div>

  </div>
  <?php include '../inc/footer.php'; ?>
</div>

<script>
const SET_KEY = 'masavu_settings';

function loadSettings(){ try{ return JSON.parse(localStorage.getItem(SET_KEY)||'{}'); }catch(e){ return {}; } }
function applySettings(){
  const s=loadSettings();
  if(s.restName)      document.getElementById('sRestName').value=s.restName;
  if(s.tagline)       document.getElementById('sTagline').value=s.tagline;
  if(s.phone)         document.getElementById('sPhone').value=s.phone;
  if(s.email)         document.getElementById('sEmail').value=s.email;
  if(s.address)       document.getElementById('sAddress').value=s.address;
  if(s.taxRate!=null) document.getElementById('sTaxRate').value=s.taxRate;
  if(s.currency)      document.getElementById('sCurrency').value=s.currency;
  if(s.receiptFooter) document.getElementById('sReceiptFooter').value=s.receiptFooter;
  if(s.autoPrint!=null)    document.getElementById('sAutoPrint').checked=s.autoPrint;
  if(s.requireTable!=null) document.getElementById('sRequireTable').checked=s.requireTable;
  if(s.dateFormat)    document.getElementById('sDateFormat').value=s.dateFormat;
  if(s.timeFormat)    document.getElementById('sTimeFormat').value=s.timeFormat;
  if(s.accentColor)   document.getElementById('sAccentColor').value=s.accentColor;
  if(s.orderAlert!=null)   document.getElementById('sOrderAlert').checked=s.orderAlert;
  if(s.lowStock!=null)     document.getElementById('sLowStock').checked=s.lowStock;
  if(s.lowStockQty!=null)  document.getElementById('sLowStockQty').value=s.lowStockQty;
  highlightLang(localStorage.getItem('lang')||'en');
}

function saveAllSettings(){
  const s={
    restName:     document.getElementById('sRestName').value.trim(),
    tagline:      document.getElementById('sTagline').value.trim(),
    phone:        document.getElementById('sPhone').value.trim(),
    email:        document.getElementById('sEmail').value.trim(),
    address:      document.getElementById('sAddress').value.trim(),
    taxRate:      parseFloat(document.getElementById('sTaxRate').value)||16,
    currency:     document.getElementById('sCurrency').value,
    receiptFooter:document.getElementById('sReceiptFooter').value.trim(),
    autoPrint:    document.getElementById('sAutoPrint').checked,
    requireTable: document.getElementById('sRequireTable').checked,
    dateFormat:   document.getElementById('sDateFormat').value,
    timeFormat:   document.getElementById('sTimeFormat').value,
    accentColor:  document.getElementById('sAccentColor').value,
    orderAlert:   document.getElementById('sOrderAlert').checked,
    lowStock:     document.getElementById('sLowStock').checked,
    lowStockQty:  parseInt(document.getElementById('sLowStockQty').value)||5,
  };
  localStorage.setItem(SET_KEY, JSON.stringify(s));
  showToast('Settings saved successfully!');
}

function pickLang(code){ setLang(code); highlightLang(code); }
function highlightLang(code){
  document.querySelectorAll('.lang-flag').forEach(el=>{
    el.classList.toggle('selected', el.dataset.lang===code);
  });
}

function clearData(key, label){
  if(confirm(`Clear all ${label}? This cannot be undone.`)){
    localStorage.removeItem(key);
    showToast(`All ${label} cleared.`);
  }
}
function clearAllData(){
  if(confirm('⚠️ This will delete ALL data (products, staff, tables, categories, orders). Are you absolutely sure?')){
    ['masavu_products','masavu_categories','masavu_staff','masavu_tables','masavu_kitchen_orders']
      .forEach(k=>localStorage.removeItem(k));
    showToast('All data has been reset.');
  }
}

/* Toast notification */
function showToast(msg){
  let t=document.getElementById('settingsToast');
  if(!t){
    t=document.createElement('div');
    t.id='settingsToast';
    t.style.cssText='position:fixed;bottom:80px;right:24px;background:#4527c9;color:#fff;padding:12px 20px;border-radius:10px;font-size:14px;font-weight:600;z-index:9999;box-shadow:0 4px 12px rgba(0,0,0,.2);transition:opacity .3s;';
    document.body.appendChild(t);
  }
  t.textContent=msg; t.style.opacity='1';
  setTimeout(()=>t.style.opacity='0', 3000);
}

initLang();
applySettings();
</script>
</body>
</html>
