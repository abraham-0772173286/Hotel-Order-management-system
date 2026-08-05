<?php $activePage = 'kitchen'; ?>
<!DOCTYPE html>
<html lang="en" id="htmlRoot">
<head>
<meta charset="UTF-8">
<title>Masavu Restaurant - Kitchen</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="../assets/css/sidebar.css">
<style>
.order-card {
  border:0; border-radius:14px; box-shadow:0 2px 10px rgba(0,0,0,.08);
  transition:transform .15s;
}
.order-card:hover { transform:translateY(-2px); }
.order-badge { border-radius:8px; padding:3px 10px; font-size:11px; font-weight:700; }
.badge-new      { background:#fff3cd; color:#856404; }
.badge-cooking  { background:#cce5ff; color:#004085; }
.badge-ready    { background:#d4edda; color:#155724; }
.badge-served   { background:#e2e3e5; color:#383d41; }
.timer { font-size:13px; font-weight:700; color:#dc3545; }
.order-item-row { font-size:13px; border-bottom:1px solid #f4f5f9; padding:5px 0; }
.order-item-row:last-child { border-bottom:0; }
.stat-pill {
  border-radius:12px; padding:16px 20px; font-weight:700;
  display:flex; flex-direction:column; align-items:center; justify-content:center;
  min-width:90px;
}
</style>
</head>
<body>

<?php include '../inc/sidebar.php'; ?>

<div class="main-content">
  <?php include '../inc/topbar.php'; ?>

  <div class="page-body">
    <div class="page-header">
      <h2><i class="bi bi-fire me-2" style="color:#e74c3c;"></i>Kitchen Display</h2>
      <div class="d-flex gap-2 align-items-center">
        <span class="text-muted" style="font-size:13px;" id="kitchenClock"></span>
        <button class="btn btn-outline-secondary btn-sm" onclick="addSampleOrders()">
          <i class="bi bi-plus"></i> Add Sample Orders
        </button>
        <button class="btn btn-outline-danger btn-sm" onclick="clearOrders()">
          <i class="bi bi-trash"></i> Clear All
        </button>
      </div>
    </div>

    <!-- Status summary pills -->
    <div class="d-flex gap-3 mb-4 flex-wrap">
      <div class="stat-pill" style="background:#fff3cd;color:#856404;">
        <span class="fs-4" id="countNew">0</span><small>New</small>
      </div>
      <div class="stat-pill" style="background:#cce5ff;color:#004085;">
        <span class="fs-4" id="countCooking">0</span><small>Cooking</small>
      </div>
      <div class="stat-pill" style="background:#d4edda;color:#155724;">
        <span class="fs-4" id="countReady">0</span><small>Ready</small>
      </div>
      <div class="stat-pill" style="background:#e2e3e5;color:#383d41;">
        <span class="fs-4" id="countServed">0</span><small>Served</small>
      </div>
    </div>

    <!-- Filter tabs -->
    <ul class="nav nav-pills mb-3" id="kitchenTabs">
      <li class="nav-item"><a class="nav-link active" href="#" onclick="filterKitchen('all',this)">All</a></li>
      <li class="nav-item"><a class="nav-link" href="#" onclick="filterKitchen('new',this)">New</a></li>
      <li class="nav-item"><a class="nav-link" href="#" onclick="filterKitchen('cooking',this)">Cooking</a></li>
      <li class="nav-item"><a class="nav-link" href="#" onclick="filterKitchen('ready',this)">Ready</a></li>
      <li class="nav-item"><a class="nav-link" href="#" onclick="filterKitchen('served',this)">Served</a></li>
    </ul>

    <!-- Order cards grid -->
    <div class="row g-3" id="ordersGrid"></div>
  </div>

  <?php include '../inc/footer.php'; ?>
</div>

<script>
const KIT_KEY = 'masavu_kitchen_orders';
function loadOrders() { try{ return JSON.parse(localStorage.getItem(KIT_KEY)||'[]'); }catch(e){ return []; } }
function saveOrders(l){ localStorage.setItem(KIT_KEY, JSON.stringify(l)); }
function nextOrderId(){ const l=loadOrders(); return l.length?Math.max(...l.map(o=>o.id))+1:1; }

let kitchenFilter = 'all';

const statusCycle = { new:'cooking', cooking:'ready', ready:'served', served:'new' };
const statusLabel = { new:'New', cooking:'Cooking', ready:'Ready ✓', served:'Served' };
const statusBadge = { new:'badge-new', cooking:'badge-cooking', ready:'badge-ready', served:'badge-served' };
const statusBtnLabel = { new:'Start Cooking', cooking:'Mark Ready', ready:'Mark Served', served:'Reopen' };
const statusBtnColor = { new:'btn-warning', cooking:'btn-primary', ready:'btn-success', served:'btn-secondary' };

function renderOrders(){
  const orders = loadOrders();
  // Update counts
  ['new','cooking','ready','served'].forEach(s=>{
    document.getElementById('count'+s.charAt(0).toUpperCase()+s.slice(1)).textContent =
      orders.filter(o=>o.status===s).length;
  });

  const filtered = kitchenFilter==='all' ? orders : orders.filter(o=>o.status===kitchenFilter);

  const grid = document.getElementById('ordersGrid');
  if(!filtered.length){
    grid.innerHTML=`<div class="col-12 text-center text-muted py-5">
      <i class="bi bi-fire" style="font-size:48px;opacity:.3;"></i>
      <p class="mt-3">No orders in this category.</p></div>`;
    return;
  }

  grid.innerHTML = filtered.map(order=>{
    const elapsed = Math.floor((Date.now()-order.createdAt)/60000);
    const urgent  = elapsed>15 && order.status!=='served';
    return `
    <div class="col-md-6 col-xl-4">
      <div class="order-card card p-3 ${urgent?'border border-danger':''}">
        <div class="d-flex justify-content-between align-items-start mb-2">
          <div>
            <span class="fw-bold fs-6">Order #${order.id}</span>
            <span class="ms-2 order-badge ${statusBadge[order.status]}">${statusLabel[order.status]}</span>
          </div>
          <span class="badge bg-secondary">${order.type}</span>
        </div>
        <div class="text-muted mb-1" style="font-size:12px;">
          <i class="bi bi-grid-1x2"></i> Table ${order.table}
          &nbsp;·&nbsp; <i class="bi bi-person"></i> ${order.waiter}
        </div>
        <div class="mb-2">
          ${order.items.map(i=>`
            <div class="order-item-row d-flex justify-content-between">
              <span>${i.qty}× ${i.name}</span>
              ${i.note?`<span class="text-muted fst-italic">${i.note}</span>`:''}
            </div>`).join('')}
        </div>
        <div class="d-flex justify-content-between align-items-center mt-2">
          <span class="timer ${urgent?'text-danger':'text-muted'}">
            <i class="bi bi-clock"></i> ${elapsed} min ago
          </span>
          <div class="d-flex gap-1">
            <button class="btn btn-sm ${statusBtnColor[order.status]}" onclick="advanceOrder(${order.id})">
              ${statusBtnLabel[order.status]}
            </button>
            <button class="btn btn-sm btn-outline-danger" onclick="deleteOrder(${order.id})">
              <i class="bi bi-trash"></i>
            </button>
          </div>
        </div>
      </div>
    </div>`;
  }).join('');
}

function advanceOrder(id){
  let list=loadOrders();
  list=list.map(o=>o.id===id?{...o,status:statusCycle[o.status]||'new'}:o);
  saveOrders(list); renderOrders();
}
function deleteOrder(id){
  saveOrders(loadOrders().filter(o=>o.id!==id)); renderOrders();
}
function filterKitchen(f, el){
  kitchenFilter=f;
  document.querySelectorAll('#kitchenTabs .nav-link').forEach(a=>a.classList.remove('active'));
  if(el) el.classList.add('active');
  renderOrders();
}
function clearOrders(){ if(confirm('Clear all kitchen orders?')){ saveOrders([]); renderOrders(); } }

function addSampleOrders(){
  const samples=[
    {items:[{qty:2,name:'Beef Burger',note:''},{qty:1,name:'Chips',note:'extra salt'}],table:3,waiter:'Alice',type:'Dine In'},
    {items:[{qty:1,name:'Grilled Fish',note:''},{qty:2,name:'Fresh Juice',note:''}],table:7,waiter:'Bob',type:'Dine In'},
    {items:[{qty:3,name:'Chicken Wings',note:'spicy'}],table:1,waiter:'Carol',type:'Take Away'},
  ];
  let list=loadOrders();
  let id=nextOrderId();
  const statuses=['new','cooking','ready'];
  samples.forEach((s,i)=>list.push({id:id++,status:statuses[i%3],createdAt:Date.now()-i*8*60000,...s}));
  saveOrders(list); renderOrders();
}

/* Clock */
setInterval(()=>{
  document.getElementById('kitchenClock').textContent =
    new Date().toLocaleTimeString([],{hour:'2-digit',minute:'2-digit',second:'2-digit'});
  renderOrders(); /* refresh timers every second */
}, 1000);

initLang();
renderOrders();
</script>
</body>
</html>
