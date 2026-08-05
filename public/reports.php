<?php $activePage = 'reports'; ?>
<!DOCTYPE html>
<html lang="en" id="htmlRoot">
<head>
<meta charset="UTF-8">
<title>Masavu Restaurant - Reports</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="../assets/css/sidebar.css">
<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.2/dist/chart.umd.min.js"></script>
<style>
.report-tab-btn { border-radius:8px; font-size:13px; font-weight:600; padding:8px 18px; border:0; }
.report-tab-btn.active { background:#4527c9; color:#fff; }
.report-tab-btn:not(.active){ background:#f0f2f5; color:#555; }
.report-tab-btn:hover:not(.active){ background:#e0e4ff; color:#4527c9; }
.kpi-card { border:0; border-radius:14px; box-shadow:0 2px 8px rgba(0,0,0,.07); padding:20px 22px; }
.kpi-val  { font-size:26px; font-weight:800; }
.kpi-lbl  { font-size:13px; color:#888; margin-top:2px; }
.chart-wrap { background:#fff; border-radius:14px; box-shadow:0 2px 8px rgba(0,0,0,.07); padding:20px; }
</style>
</head>
<body>

<?php include '../inc/sidebar.php'; ?>

<div class="main-content">
  <?php include '../inc/topbar.php'; ?>

  <div class="page-body">
    <div class="page-header">
      <h2><i class="bi bi-receipt me-2" style="color:#4527c9;"></i>Reports</h2>
      <div class="d-flex gap-2">
        <button class="btn btn-outline-success btn-sm" onclick="exportExcel()">
          <i class="bi bi-file-earmark-excel"></i> Export Excel
        </button>
        <button class="btn btn-outline-danger btn-sm" onclick="window.print()">
          <i class="bi bi-printer"></i> Print
        </button>
      </div>
    </div>

    <!-- Period tabs -->
    <div class="d-flex gap-2 mb-4 flex-wrap">
      <button class="report-tab-btn active" onclick="setPeriod('today',this)">Today</button>
      <button class="report-tab-btn" onclick="setPeriod('week',this)">This Week</button>
      <button class="report-tab-btn" onclick="setPeriod('month',this)">This Month</button>
      <button class="report-tab-btn" onclick="setPeriod('all',this)">All Time</button>
    </div>

    <!-- KPI cards -->
    <div class="row g-3 mb-4">
      <div class="col-6 col-xl-3">
        <div class="kpi-card" style="background:#ede9ff;">
          <div class="kpi-val" style="color:#4527c9;" id="kpiOrders">0</div>
          <div class="kpi-lbl">Total Orders</div>
        </div>
      </div>
      <div class="col-6 col-xl-3">
        <div class="kpi-card" style="background:#e8f5e9;">
          <div class="kpi-val" style="color:#28a745;" id="kpiRevenue">KES 0</div>
          <div class="kpi-lbl">Total Revenue</div>
        </div>
      </div>
      <div class="col-6 col-xl-3">
        <div class="kpi-card" style="background:#fff3e0;">
          <div class="kpi-val" style="color:#f5a623;" id="kpiAvg">KES 0</div>
          <div class="kpi-lbl">Avg Order Value</div>
        </div>
      </div>
      <div class="col-6 col-xl-3">
        <div class="kpi-card" style="background:#fde8e8;">
          <div class="kpi-val" style="color:#e74c3c;" id="kpiItems">0</div>
          <div class="kpi-lbl">Items Sold</div>
        </div>
      </div>
    </div>

    <!-- Charts row -->
    <div class="row g-3 mb-4">
      <div class="col-lg-7">
        <div class="chart-wrap">
          <div class="fw-semibold mb-3">Revenue by Day</div>
          <canvas id="revenueChart" height="90"></canvas>
        </div>
      </div>
      <div class="col-lg-5">
        <div class="chart-wrap">
          <div class="fw-semibold mb-3">Sales by Category</div>
          <canvas id="catChart" height="130"></canvas>
        </div>
      </div>
    </div>

    <!-- Top products table -->
    <div class="card card-module">
      <div class="card-header bg-white fw-semibold border-0 pt-3 pb-0 ps-4" style="font-size:15px;">
        <i class="bi bi-bar-chart me-2 text-primary"></i> Top Selling Products
      </div>
      <div class="card-body p-0">
        <table id="reportsTable" class="table table-hover align-middle mb-0" style="width:100%">
          <thead class="table-light">
            <tr><th>#</th><th>Product</th><th>Category</th><th>Qty Sold</th><th>Revenue (KES)</th></tr>
          </thead>
          <tbody id="reportsTbody"></tbody>
        </table>
      </div>
    </div>
  </div>

  <?php include '../inc/footer.php'; ?>
</div>

<script>
/* ── Generate synthetic report data from products ── */
function getProducts(){ try{ return JSON.parse(localStorage.getItem('masavu_products')||'[]'); }catch(e){ return []; } }

const DAYS = ['Mon','Tue','Wed','Thu','Fri','Sat','Sun'];
let revenueChart, catChart, dtR;

function randomBetween(a,b){ return Math.floor(Math.random()*(b-a+1))+a; }

function buildReportData(period){
  const prods = getProducts();
  if(!prods.length) return { orders:0, revenue:0, items:0, byDay:[], byCat:{}, topProds:[] };

  const multiplier = { today:1, week:7, month:30, all:90 }[period]||1;

  let totalOrders=0, totalRevenue=0, totalItems=0;
  const byCat={};
  const topProds=[];
  const byDay=DAYS.map(()=>0);

  prods.forEach(p=>{
    if(p.status!=='active') return;
    const qty = randomBetween(1,10)*multiplier;
    const rev = qty * Number(p.price);
    totalItems  += qty;
    totalRevenue+= rev;
    totalOrders += Math.ceil(qty/2);
    byCat[p.category] = (byCat[p.category]||0) + rev;
    topProds.push({name:p.name, category:p.category, qty, revenue:rev});
  });

  byDay.forEach((_,i)=>{ byDay[i]=randomBetween(5000,40000)*multiplier/7; });
  topProds.sort((a,b)=>b.revenue-a.revenue);

  return { orders:totalOrders, revenue:totalRevenue, items:totalItems, byDay, byCat, topProds:topProds.slice(0,10) };
}

function fmt(n){ return 'KES '+Math.round(n).toLocaleString(); }

function renderReport(period){
  const d = buildReportData(period);
  document.getElementById('kpiOrders').textContent  = d.orders;
  document.getElementById('kpiRevenue').textContent = fmt(d.revenue);
  document.getElementById('kpiAvg').textContent     = d.orders ? fmt(d.revenue/d.orders) : 'KES 0';
  document.getElementById('kpiItems').textContent   = d.items;

  /* Revenue chart */
  if(revenueChart) revenueChart.destroy();
  revenueChart = new Chart(document.getElementById('revenueChart'),{
    type:'bar',
    data:{
      labels:DAYS,
      datasets:[{
        label:'Revenue (KES)',
        data:d.byDay.map(v=>Math.round(v)),
        backgroundColor:'rgba(69,39,201,.18)',
        borderColor:'#4527c9',
        borderWidth:2,
        borderRadius:6,
      }]
    },
    options:{ plugins:{legend:{display:false}}, scales:{ y:{ beginAtZero:true } } }
  });

  /* Category pie */
  if(catChart) catChart.destroy();
  const catLabels = Object.keys(d.byCat);
  const catVals   = catLabels.map(k=>Math.round(d.byCat[k]));
  catChart = new Chart(document.getElementById('catChart'),{
    type:'doughnut',
    data:{
      labels:catLabels,
      datasets:[{
        data:catVals,
        backgroundColor:['#4527c9','#17a2b8','#f5a623','#28a745','#e74c3c'],
        borderWidth:2
      }]
    },
    options:{ plugins:{ legend:{ position:'bottom' } }, cutout:'60%' }
  });

  /* DataTable */
  if(dtR){ dtR.destroy(); $('#reportsTable tbody').empty(); }
  dtR=$('#reportsTable').DataTable({
    data:d.topProds,
    columns:[
      {data:null,render:(r,t,row,meta)=>meta.row+1},
      {data:'name'},
      {data:'category',render:c=>`<span class="text-capitalize">${c}</span>`},
      {data:'qty'},
      {data:'revenue',render:v=>`KES ${Math.round(v).toLocaleString()}`}
    ],
    pageLength:10, responsive:true,
    language:{emptyTable:'No sales data yet. Add products and orders first.'}
  });
}

function setPeriod(p, el){
  document.querySelectorAll('.report-tab-btn').forEach(b=>b.classList.remove('active'));
  el.classList.add('active');
  renderReport(p);
}

function exportExcel(){
  const prods=getProducts();
  if(!prods.length){ alert('No products to export.'); return; }
  const rows=prods.map(p=>[p.id,p.name,p.category,p.price,p.stock,p.status]);
  const ws=XLSX.utils.aoa_to_sheet([['ID','Name','Category','Price','Stock','Status'],...rows]);
  const wb=XLSX.utils.book_new(); XLSX.utils.book_append_sheet(wb,ws,'Report');
  XLSX.writeFile(wb,'masavu_report.xlsx');
}

initLang();
renderReport('today');
</script>
</body>
</html>
