<!DOCTYPE html>
<html lang="en" id="htmlRoot">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Masavu Restaurant - POS</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<style>
*{ box-sizing:border-box; margin:0; padding:0; }
body{ background:#f0f2f5; font-family:'Segoe UI',sans-serif; height:100vh; display:flex; flex-direction:column; overflow:hidden; }

/* TOP BAR */
.pos-topbar{
  background:#fff; border-bottom:1px solid #e2e6ea;
  padding:8px 16px; display:flex; align-items:center;
  gap:8px; flex-wrap:nowrap; overflow-x:auto;
  box-shadow:0 2px 6px rgba(0,0,0,0.06); z-index:10; flex-shrink:0;
}
.brand{ font-weight:700; font-size:15px; color:#4527c9; display:flex; align-items:center; gap:6px; white-space:nowrap; }
.brand i{ font-size:20px; color:#f5a623; }
.back-btn{
  background:transparent; border:1px solid #ccc; color:#555;
  border-radius:6px; padding:5px 12px; font-size:13px;
  cursor:pointer; display:flex; align-items:center; gap:5px;
  text-decoration:none; white-space:nowrap; flex-shrink:0;
}
.back-btn:hover{ background:#f4f5f9; }
.topbar-sep{ width:1px; height:28px; background:#e2e6ea; flex-shrink:0; }

/* ACTION BUTTONS */
.action-btn{
  border:none; border-radius:8px; padding:7px 13px;
  font-size:12px; font-weight:600; cursor:pointer;
  display:flex; align-items:center; gap:5px;
  transition:filter .15s, opacity .15s; white-space:nowrap; flex-shrink:0;
}
.action-btn:hover{ filter:brightness(1.08); }
.btn-new     { background:#4527c9; color:#fff; }
.btn-hold    { background:#f5a623; color:#fff; }
.btn-send    { background:#28a745; color:#fff; }
.btn-delivery{ background:#17a2b8; color:#fff; }
.btn-dinein  { background:#6c757d; color:#fff; }
.btn-takeaway{ background:#e74c3c; color:#fff; }

/* Topbar right cluster */
.topbar-right{ display:flex; align-items:center; gap:12px; margin-left:auto; flex-shrink:0; }
.topbar-right .t-icon{ font-size:17px; color:#555; cursor:pointer; }
.topbar-right .user-lbl{ font-size:13px; color:#555; display:flex; align-items:center; gap:5px; white-space:nowrap; }
#clock{ font-weight:600; color:#333; font-size:13px; }

/* BODY */
.pos-body{ display:flex; flex:1; overflow:hidden; }

/* LEFT SIDEBAR */
.pos-sidebar{
  width:180px; min-width:150px;
  background:linear-gradient(180deg,#4527c9,#3b1fb3);
  display:flex; flex-direction:column;
  padding:12px 0; overflow-y:auto;
}
.cat-label{ color:#c9bdfa; font-size:10px; letter-spacing:1px; padding:4px 16px 10px; font-weight:600; }
.cat-btn{
  display:flex; align-items:center; gap:10px;
  padding:11px 16px; color:#e6e1ff; cursor:pointer;
  font-size:13px; font-weight:500; border:none;
  background:transparent; width:100%; text-align:left;
  border-left:4px solid transparent; transition:background .15s;
}
.cat-btn:hover, .cat-btn.active{
  background:rgba(255,255,255,0.13); border-left:4px solid #f5a623; color:#fff;
}
.cat-btn i{ font-size:17px; }

/* MIDDLE: MENU */
.pos-menu{ flex:1; overflow-y:auto; padding:14px; background:#f0f2f5; }
.search-bar{ margin-bottom:12px; position:relative; }
.search-bar input{
  width:100%; padding:8px 14px 8px 36px;
  border:1px solid #ddd; border-radius:8px;
  font-size:14px; background:#fff; outline:none;
}
.search-bar i{ position:absolute; left:11px; top:50%; transform:translateY(-50%); color:#999; font-size:14px; }
.section-title{ font-size:12px; font-weight:700; color:#888; letter-spacing:.8px; margin-bottom:10px; }

.menu-grid{ display:grid; grid-template-columns:repeat(auto-fill,minmax(130px,1fr)); gap:10px; }
.menu-card{
  background:#fff; border-radius:12px; padding:12px 8px;
  text-align:center; cursor:pointer;
  border:2px solid transparent; transition:border .15s,transform .1s;
  box-shadow:0 1px 4px rgba(0,0,0,0.06);
}
.menu-card:hover{ border-color:#4527c9; transform:translateY(-2px); }
.menu-card .item-img{
  width:60px; height:60px; border-radius:50%; object-fit:cover;
  margin:0 auto 8px; display:block;
  background:#f4f0ff;
}
.menu-card .item-img-placeholder{
  width:60px; height:60px; border-radius:50%;
  background:#f4f0ff; display:flex; align-items:center;
  justify-content:center; margin:0 auto 8px;
  color:#c9bdfa; font-size:22px;
}
.menu-card .item-name { font-size:12px; font-weight:600; color:#222; }
.menu-card .item-price{ font-size:12px; color:#4527c9; font-weight:700; margin-top:3px; }
.menu-card .item-tag  { font-size:10px; color:#888; background:#f4f5f9; border-radius:20px; padding:2px 7px; display:inline-block; margin-top:4px; }

/* RIGHT: CART */
.pos-cart{ width:300px; min-width:260px; background:#fff; display:flex; flex-direction:column; border-left:1px solid #e2e6ea; }
.cart-header{ padding:12px 14px; border-bottom:1px solid #eee; display:flex; justify-content:space-between; align-items:center; }
.cart-header h6{ font-weight:700; font-size:14px; color:#222; margin:0; }
.table-badge{ background:#4527c9; color:#fff; border-radius:20px; font-size:11px; font-weight:700; padding:2px 10px; }
.cart-items{ flex:1; overflow-y:auto; padding:8px 12px; }
.cart-empty{ display:flex; flex-direction:column; align-items:center; justify-content:center; height:100%; color:#bbb; font-size:13px; gap:8px; }
.cart-empty i{ font-size:44px; }
.cart-row{ display:flex; align-items:center; gap:7px; padding:7px 0; border-bottom:1px solid #f4f5f9; }
.cr-img{
  width:34px; height:34px; border-radius:8px; object-fit:cover;
  background:#f4f0ff; flex-shrink:0;
}
.cr-img-placeholder{
  width:34px; height:34px; border-radius:8px; background:#f4f0ff;
  display:flex; align-items:center; justify-content:center;
  color:#c9bdfa; font-size:16px; flex-shrink:0;
}
.cr-info{ flex:1; }
.cr-name { font-size:12px; font-weight:600; color:#222; }
.cr-price{ font-size:11px; color:#666; }
.cr-qty{ display:flex; align-items:center; gap:3px; }
.cr-qty button{
  width:22px; height:22px; border:1px solid #ddd; border-radius:5px;
  background:#f4f5f9; cursor:pointer; font-size:13px; font-weight:700;
  display:flex; align-items:center; justify-content:center;
}
.cr-qty span{ font-size:12px; font-weight:700; min-width:16px; text-align:center; }
.cr-total{ font-size:12px; font-weight:700; color:#4527c9; min-width:48px; text-align:right; }
.cr-del{ color:#dc3545; cursor:pointer; font-size:14px; margin-left:3px; }

/* CART FOOTER */
.cart-footer{ border-top:1px solid #eee; padding:12px 14px; }
.tot-row{ display:flex; justify-content:space-between; font-size:12px; color:#555; margin-bottom:4px; }
.tot-grand{ display:flex; justify-content:space-between; font-size:14px; font-weight:700; color:#222; border-top:1px solid #eee; padding-top:7px; margin-top:5px; }
.tot-grand span:last-child{ color:#4527c9; }
.btn-checkout{
  width:100%; margin-top:10px; padding:11px;
  background:linear-gradient(135deg,#4527c9,#6c3ef7);
  color:#fff; border:none; border-radius:10px;
  font-size:14px; font-weight:700; cursor:pointer;
  display:flex; align-items:center; justify-content:center; gap:7px;
  transition:filter .15s;
}
.btn-checkout:hover{ filter:brightness(1.1); }

::-webkit-scrollbar{ width:4px; }
::-webkit-scrollbar-track{ background:transparent; }
::-webkit-scrollbar-thumb{ background:#ccc; border-radius:4px; }
</style>
</head>
<body>

<!-- TOP BAR -->
<div class="pos-topbar">
  <a href="dashboard.php" class="back-btn"><i class="bi bi-arrow-left"></i> <span data-i18n="back">Back</span></a>
  <div class="brand"><i class="bi bi-display"></i> <span data-i18n="posTitle">POS — Waiter Terminal</span></div>
  <div class="topbar-sep"></div>

  <button class="action-btn btn-new"      onclick="newOrder()"><i class="bi bi-plus-circle"></i> <span data-i18n="newOrder">New</span></button>
  <button class="action-btn btn-hold"     onclick="holdOrder()"><i class="bi bi-pause-circle"></i> <span data-i18n="holdOrder">Hold</span></button>
  <button class="action-btn btn-send"     onclick="sendOrder()"><i class="bi bi-send"></i> <span data-i18n="sendOrder">Send Order</span></button>
  <div class="topbar-sep"></div>
  <button class="action-btn btn-delivery" id="type-delivery" onclick="setOrderType('delivery')"><i class="bi bi-truck"></i> <span data-i18n="delivery">Delivery</span></button>
  <button class="action-btn btn-dinein"   id="type-dinein"   onclick="setOrderType('dineIn')"><i class="bi bi-house-door"></i> <span data-i18n="dineIn">Dine In</span></button>
  <button class="action-btn btn-takeaway" id="type-takeaway" onclick="setOrderType('takeAway')"><i class="bi bi-bag"></i> <span data-i18n="takeAway">Take Away</span></button>

  <div class="topbar-right">
    <!-- Language switcher -->
    <div class="dropdown">
      <span class="d-flex align-items-center gap-1 t-icon" data-bs-toggle="dropdown">
        <i class="bi bi-globe2"></i>
        <span id="currentLangLabel" style="font-size:12px;">EN</span>
        <i class="bi bi-caret-down-fill" style="font-size:9px;"></i>
      </span>
      <ul class="dropdown-menu dropdown-menu-end shadow-sm" style="font-size:13px;">
        <li><h6 class="dropdown-header" data-i18n="selectLang">Select Language</h6></li>
        <li><a class="dropdown-item" href="#" onclick="setLang('en');return false;">🇬🇧 English</a></li>
        <li><a class="dropdown-item" href="#" onclick="setLang('sw');return false;">🇰🇪 Kiswahili</a></li>
        <li><a class="dropdown-item" href="#" onclick="setLang('fr');return false;">🇫🇷 Français</a></li>
        <li><a class="dropdown-item" href="#" onclick="setLang('ar');return false;">🇸🇦 العربية</a></li>
      </ul>
    </div>
    <!-- Fullscreen -->
    <i class="bi bi-arrows-fullscreen t-icon" id="fsIcon" onclick="toggleFullscreen()" title="Fullscreen"></i>
    <div class="user-lbl"><i class="bi bi-person-circle" style="font-size:18px;"></i> <span data-i18n="waiter">Waiter</span></div>
    <span id="clock"></span>
  </div>
</div>

<!-- BODY -->
<div class="pos-body">

  <!-- LEFT: CATEGORIES -->
  <nav class="pos-sidebar">
    <div class="cat-label" data-i18n="categories_label">CATEGORIES</div>
    <button class="cat-btn active" onclick="filterCategory('all',this)"><i class="bi bi-grid-1x2"></i> <span data-i18n="allItems">All Items</span></button>
    <button class="cat-btn"        onclick="filterCategory('drinks',this)"><i class="bi bi-cup-straw"></i> <span data-i18n="drinks">Drinks</span></button>
    <button class="cat-btn"        onclick="filterCategory('food',this)"><i class="bi bi-egg-fried"></i> <span data-i18n="food">Food</span></button>
    <button class="cat-btn"        onclick="filterCategory('desserts',this)"><i class="bi bi-cake2"></i> <span data-i18n="desserts">Desserts</span></button>
  </nav>

  <!-- MIDDLE: MENU ITEMS -->
  <main class="pos-menu">
    <div class="search-bar">
      <i class="bi bi-search"></i>
      <input type="text" id="searchInput" data-i18n-placeholder="searchPlaceholder" placeholder="Search menu items…" oninput="renderMenu()">
    </div>
    <div class="section-title" id="categoryTitle">ALL ITEMS</div>
    <div class="menu-grid" id="menuGrid"></div>
  </main>

  <!-- RIGHT: CART -->
  <aside class="pos-cart">
    <div class="cart-header">
      <h6><i class="bi bi-receipt me-1"></i><span data-i18n="currentOrder">Current Order</span></h6>
      <span class="table-badge" id="orderTypeBadge" data-i18n="dineIn">Dine In</span>
    </div>
    <div class="cart-items" id="cartItems">
      <div class="cart-empty">
        <i class="bi bi-cart-x"></i>
        <span data-i18n="cartEmpty">Cart is empty</span>
        <small data-i18n="cartEmptySub">Tap a menu item to add it</small>
      </div>
    </div>
    <div class="cart-footer">
      <div class="tot-row"><span data-i18n="subtotal">Subtotal</span><span id="subtotal">KES 0.00</span></div>
      <div class="tot-row"><span data-i18n="tax">Tax (16%)</span><span id="taxAmt">KES 0.00</span></div>
      <div class="tot-grand"><span data-i18n="total">Total</span><span id="grandTotal">KES 0.00</span></div>
      <button class="btn-checkout" onclick="checkout()">
        <i class="bi bi-credit-card"></i> <span data-i18n="checkout">Checkout</span>
      </button>
    </div>
  </aside>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.sheetjs.com/xlsx-latest/package/dist/xlsx.full.min.js"></script>
<script src="../assets/js/lang.js"></script>
<script>
/* ── PRODUCTS from localStorage (saved by products.php) ── */
function loadProducts() {
  try { return JSON.parse(localStorage.getItem('masavu_products') || '[]'); } catch(e){ return []; }
}

/* ── STATE ── */
let cart = [];
let activeCategory = 'all';
let activeOrderType = 'dineIn';

/* ── CLOCK ── */
function updateClock(){
  document.getElementById('clock').textContent =
    new Date().toLocaleTimeString([],{hour:'2-digit',minute:'2-digit'});
}
setInterval(updateClock,1000); updateClock();

/* ── FULLSCREEN ── */
function toggleFullscreen(){
  if(!document.fullscreenElement){
    document.documentElement.requestFullscreen();
    document.getElementById('fsIcon').className='bi bi-fullscreen-exit t-icon';
  } else {
    document.exitFullscreen();
    document.getElementById('fsIcon').className='bi bi-arrows-fullscreen t-icon';
  }
}
document.addEventListener('fullscreenchange',()=>{
  document.getElementById('fsIcon').className = document.fullscreenElement
    ? 'bi bi-fullscreen-exit t-icon' : 'bi bi-arrows-fullscreen t-icon';
});

/* ── RENDER MENU ── */
function renderMenu(){
  const q = document.getElementById('searchInput').value.toLowerCase();
  const products = loadProducts();
  const items = products.filter(p =>
    p.status === 'active' &&
    (activeCategory === 'all' || p.category === activeCategory) &&
    p.name.toLowerCase().includes(q)
  );
  const grid = document.getElementById('menuGrid');
  if(!items.length){
    const t = (window.TRANSLATIONS && TRANSLATIONS[localStorage.getItem('lang')||'en']) || {};
    grid.innerHTML=`<div style="grid-column:1/-1;text-align:center;color:#aaa;padding:40px 0;">
      <i class="bi bi-search" style="font-size:36px;"></i><br>
      <span>${t.noItemsFound||'No items found'}</span></div>`;
    return;
  }
  grid.innerHTML = items.map(p => {
    const imgHtml = p.image
      ? `<img src="${p.image}" class="item-img" alt="${p.name}">`
      : `<div class="item-img-placeholder"><i class="bi bi-image"></i></div>`;
    return `<div class="menu-card" onclick="addToCart(${p.id})">
      ${imgHtml}
      <div class="item-name">${p.name}</div>
      <div class="item-price">KES ${Number(p.price).toLocaleString()}</div>
      <div class="item-tag">${p.category}</div>
    </div>`;
  }).join('');
}

/* ── CATEGORY FILTER ── */
function filterCategory(cat, btn){
  activeCategory = cat;
  document.querySelectorAll('.cat-btn').forEach(b=>b.classList.remove('active'));
  btn.classList.add('active');
  const lang = localStorage.getItem('lang') || 'en';
  const t = (window.TRANSLATIONS && TRANSLATIONS[lang]) || {};
  const titles = {
    all: t.allItems||'ALL ITEMS',
    drinks: t.drinks||'DRINKS',
    food: t.food||'FOOD',
    desserts: t.desserts||'DESSERTS'
  };
  document.getElementById('categoryTitle').textContent = (titles[cat]||cat).toUpperCase();
  renderMenu();
}

/* ── CART ── */
function addToCart(id){
  const p = loadProducts().find(x=>x.id===id);
  if(!p) return;
  const ex = cart.find(c=>c.id===id);
  ex ? ex.qty++ : cart.push({...p, qty:1});
  renderCart();
}
function changeQty(id, delta){
  const idx = cart.findIndex(c=>c.id===id);
  if(idx===-1) return;
  cart[idx].qty += delta;
  if(cart[idx].qty <= 0) cart.splice(idx,1);
  renderCart();
}
function removeItem(id){ cart = cart.filter(c=>c.id!==id); renderCart(); }

function renderCart(){
  const container = document.getElementById('cartItems');
  if(!cart.length){
    const t = (window.TRANSLATIONS && TRANSLATIONS[localStorage.getItem('lang')||'en']) || {};
    container.innerHTML=`<div class="cart-empty">
      <i class="bi bi-cart-x"></i>
      <span>${t.cartEmpty||'Cart is empty'}</span>
      <small>${t.cartEmptySub||'Tap a menu item to add it'}</small></div>`;
    updateTotals(0); return;
  }
  let sub = 0;
  container.innerHTML = cart.map(item => {
    const lt = Number(item.price) * item.qty; sub += lt;
    const imgHtml = item.image
      ? `<img src="${item.image}" class="cr-img" alt="${item.name}">`
      : `<div class="cr-img-placeholder"><i class="bi bi-image"></i></div>`;
    return `<div class="cart-row">
      ${imgHtml}
      <div class="cr-info">
        <div class="cr-name">${item.name}</div>
        <div class="cr-price">KES ${Number(item.price).toLocaleString()}</div>
      </div>
      <div class="cr-qty">
        <button onclick="changeQty(${item.id},-1)">−</button>
        <span>${item.qty}</span>
        <button onclick="changeQty(${item.id},1)">+</button>
      </div>
      <div class="cr-total">KES ${lt.toLocaleString()}</div>
      <i class="bi bi-x-circle cr-del" onclick="removeItem(${item.id})"></i>
    </div>`;
  }).join('');
  updateTotals(sub);
}

function fmt(n){ return 'KES '+n.toLocaleString(undefined,{minimumFractionDigits:2,maximumFractionDigits:2}); }
function updateTotals(sub){
  const tax = sub * 0.16;
  document.getElementById('subtotal').textContent   = fmt(sub);
  document.getElementById('taxAmt').textContent     = fmt(tax);
  document.getElementById('grandTotal').textContent = fmt(sub+tax);
}

/* ── ORDER TYPE ── */
function setOrderType(type){
  activeOrderType = type;
  const lang = localStorage.getItem('lang') || 'en';
  const t = (window.TRANSLATIONS && TRANSLATIONS[lang]) || {};
  document.getElementById('orderTypeBadge').textContent = t[type] || type;
  ['delivery','dinein','takeaway'].forEach(id => {
    const el = document.getElementById('type-'+id);
    if(el) el.style.opacity = '0.5';
  });
  const map = {delivery:'delivery', dineIn:'dinein', takeAway:'takeaway'};
  if(map[type]){ document.getElementById('type-'+map[type]).style.opacity='1'; }
}

/* ── TOP BAR ACTIONS ── */
function newOrder(){
  if(cart.length && !confirm('Clear current order and start a new one?')) return;
  cart=[]; renderCart();
  document.getElementById('searchInput').value='';
  renderMenu();
}
function holdOrder(){
  if(!cart.length){ alert('No items to hold.'); return; }
  alert(`Order on HOLD (${activeOrderType}) — ${cart.length} item(s).`);
}
function sendOrder(){
  if(!cart.length){ alert('Add items before sending.'); return; }
  const total = fmt(cart.reduce((s,i)=>s+Number(i.price)*i.qty,0)*1.16);
  alert(`Order sent to kitchen!\nType: ${activeOrderType}\nItems: ${cart.length}\n${total}`);
  cart=[]; renderCart();
}
function checkout(){
  if(!cart.length){ alert('Add items before checkout.'); return; }
  const total = fmt(cart.reduce((s,i)=>s+Number(i.price)*i.qty,0)*1.16);
  alert(`Checkout\nType: ${activeOrderType}\nItems: ${cart.length}\nTotal: ${total}`);
}

/* ── onLangChange hook (called by lang.js) ── */
function onLangChange(code, t){
  renderMenu();
  if(!cart.length) renderCart();
  const titles = {all:t.allItems, drinks:t.drinks, food:t.food, desserts:t.desserts};
  const el = document.getElementById('categoryTitle');
  if(el && titles[activeCategory]) el.textContent = titles[activeCategory].toUpperCase();
  document.getElementById('orderTypeBadge').textContent = t[activeOrderType] || activeOrderType;
}

/* ── INIT ── */
initLang();
setOrderType('dineIn');
renderMenu();
</script>
</body>
</html>
