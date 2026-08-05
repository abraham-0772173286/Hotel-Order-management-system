<?php $activePage = 'tables'; ?>
<!DOCTYPE html>
<html lang="en" id="htmlRoot">
<head>
<meta charset="UTF-8">
<title>Masavu Restaurant - Tables</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="../assets/css/sidebar.css">
<style>
.table-card {
  border:2px solid #e2e6ea; border-radius:14px; padding:18px;
  text-align:center; cursor:pointer; transition:all .15s; background:#fff;
}
.table-card:hover { border-color:#4527c9; transform:translateY(-2px); box-shadow:0 4px 12px rgba(69,39,201,.15); }
.table-card.occupied { border-color:#dc3545; background:#fff5f5; }
.table-card.reserved { border-color:#f5a623; background:#fffbf0; }
.table-card.available{ border-color:#28a745; background:#f0fff4; }
.tbl-icon { font-size:32px; margin-bottom:6px; }
.tbl-num  { font-size:18px; font-weight:700; color:#222; }
.tbl-cap  { font-size:12px; color:#888; margin-top:2px; }
.tbl-stat { font-size:11px; font-weight:600; border-radius:20px; padding:2px 10px; display:inline-block; margin-top:6px; }
.stat-available{ background:#d4edda; color:#155724; }
.stat-occupied { background:#f8d7da; color:#721c24; }
.stat-reserved { background:#fff3cd; color:#856404; }
</style>
</head>
<body>

<?php include '../inc/sidebar.php'; ?>

<div class="main-content">
  <?php include '../inc/topbar.php'; ?>

  <div class="page-body">
    <div class="page-header">
      <h2><i class="bi bi-grid-1x2 me-2" style="color:#4527c9;"></i>
          <span data-i18n="tables">Tables</span></h2>
      <button class="btn btn-primary d-flex align-items-center gap-2" onclick="openAddTable()">
        <i class="bi bi-plus-circle"></i> Add Table
      </button>
    </div>

    <!-- Legend -->
    <div class="d-flex gap-3 mb-4 flex-wrap">
      <span class="d-flex align-items-center gap-2"><span style="width:14px;height:14px;border-radius:4px;background:#28a745;display:inline-block;"></span><small>Available</small></span>
      <span class="d-flex align-items-center gap-2"><span style="width:14px;height:14px;border-radius:4px;background:#dc3545;display:inline-block;"></span><small>Occupied</small></span>
      <span class="d-flex align-items-center gap-2"><span style="width:14px;height:14px;border-radius:4px;background:#f5a623;display:inline-block;"></span><small>Reserved</small></span>
    </div>

    <!-- Table grid -->
    <div class="row g-3 mb-4" id="tableGrid"></div>

    <!-- DataTable list -->
    <div class="card card-module mt-4">
      <div class="card-header bg-white fw-semibold border-0 pt-3 pb-0 ps-4" style="font-size:15px;">
        <i class="bi bi-list-ul me-2 text-primary"></i> All Tables
      </div>
      <div class="card-body p-0">
        <table id="tablesTable" class="table table-hover align-middle mb-0" style="width:100%">
          <thead class="table-light">
            <tr><th>#</th><th>Table No.</th><th>Capacity</th><th>Location</th><th>Status</th><th>Actions</th></tr>
          </thead>
          <tbody></tbody>
        </table>
      </div>
    </div>
  </div>
  <?php include '../inc/footer.php'; ?>
</div>

<!-- ADD/EDIT MODAL -->
<div class="modal fade" id="tableModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow">
      <div class="modal-header" style="background:linear-gradient(135deg,#4527c9,#6c3ef7);color:#fff;">
        <h5 class="modal-title fw-bold"><i class="bi bi-grid-1x2 me-2"></i><span id="tableModalTitle">Add Table</span></h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body p-4">
        <input type="hidden" id="editTableId">
        <div class="row g-3">
          <div class="col-6">
            <label class="form-label fw-semibold">Table Number</label>
            <input type="number" class="form-control" id="tableNumber" min="1" placeholder="1">
          </div>
          <div class="col-6">
            <label class="form-label fw-semibold">Capacity (seats)</label>
            <input type="number" class="form-control" id="tableCap" min="1" placeholder="4">
          </div>
          <div class="col-12">
            <label class="form-label fw-semibold">Location / Section</label>
            <input type="text" class="form-control" id="tableLocation" placeholder="e.g. Indoor, Terrace, VIP">
          </div>
          <div class="col-12">
            <label class="form-label fw-semibold">Status</label>
            <select class="form-select" id="tableStatus">
              <option value="available">Available</option>
              <option value="occupied">Occupied</option>
              <option value="reserved">Reserved</option>
            </select>
          </div>
        </div>
      </div>
      <div class="modal-footer border-0 pt-0">
        <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button class="btn btn-primary px-4 fw-semibold" onclick="saveTable()">
          <i class="bi bi-check-circle me-1"></i> Save
        </button>
      </div>
    </div>
  </div>
</div>

<!-- DELETE MODAL -->
<div class="modal fade" id="delTableModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow">
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title fw-bold"><i class="bi bi-trash me-2"></i>Delete Table</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <p>Are you sure you want to delete <strong id="delTableName"></strong>?</p>
      </div>
      <div class="modal-footer border-0">
        <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button class="btn btn-danger px-4" onclick="confirmDelTable()">Delete</button>
      </div>
    </div>
  </div>
</div>

<script>
const TBL_KEY = 'masavu_tables';
function loadTables() { try{ return JSON.parse(localStorage.getItem(TBL_KEY)||'[]'); }catch(e){ return []; } }
function saveTables(l){ localStorage.setItem(TBL_KEY, JSON.stringify(l)); }
function nextTblId()  { const l=loadTables(); return l.length?Math.max(...l.map(t=>t.id))+1:1; }

function seedTables(){
  if(!localStorage.getItem(TBL_KEY)){
    const seed=[];
    for(let i=1;i<=8;i++) seed.push({id:i,number:i,capacity:4,location:'Indoor',status:'available'});
    saveTables(seed);
  }
}

const statusClass = { available:'available', occupied:'occupied', reserved:'reserved' };
const statusLabel = { available:'Available', occupied:'Occupied', reserved:'Reserved' };

let dt2, pendingDelTbl=null;

function renderGrid(){
  const tables=loadTables();
  document.getElementById('tableGrid').innerHTML=tables.map(t=>`
    <div class="col-6 col-sm-4 col-md-3 col-xl-2">
      <div class="table-card ${t.status}" onclick="quickStatus(${t.id})">
        <div class="tbl-icon" style="color:${t.status==='available'?'#28a745':t.status==='occupied'?'#dc3545':'#f5a623'}">
          <i class="bi bi-grid-1x2-fill"></i>
        </div>
        <div class="tbl-num">Table ${t.number}</div>
        <div class="tbl-cap"><i class="bi bi-people"></i> ${t.capacity} seats · ${t.location}</div>
        <div class="tbl-stat stat-${t.status}">${statusLabel[t.status]}</div>
      </div>
    </div>`).join('');
}

function initTable2(){
  if(dt2){ dt2.destroy(); $('#tablesTable tbody').empty(); }
  dt2=$('#tablesTable').DataTable({
    data:loadTables(),
    columns:[
      {data:'id'},
      {data:'number', render:n=>`Table ${n}`},
      {data:'capacity', render:c=>`${c} seats`},
      {data:'location'},
      {data:'status', render:s=>{
        const cls={available:'badge-active',occupied:'badge-inactive',reserved:'badge-pending'};
        return `<span class="${cls[s]||''}">${statusLabel[s]||s}</span>`;
      }},
      {data:'id', orderable:false,
        render:id=>`<button class="btn-tbl-edit" onclick="openEditTable(${id})"><i class="bi bi-pencil"></i> Edit</button>`
                  +`<button class="btn-tbl-delete" onclick="openDelTable(${id})"><i class="bi bi-trash"></i> Delete</button>`}
    ],
    pageLength:10, responsive:true
  });
  renderGrid();
}

function quickStatus(id){
  const cycle={available:'occupied',occupied:'reserved',reserved:'available'};
  let list=loadTables();
  list=list.map(t=>t.id===id?{...t,status:cycle[t.status]||'available'}:t);
  saveTables(list); initTable2();
}

function openAddTable(){
  document.getElementById('editTableId').value='';
  ['tableNumber','tableCap','tableLocation'].forEach(i=>document.getElementById(i).value='');
  document.getElementById('tableStatus').value='available';
  document.getElementById('tableModalTitle').textContent='Add Table';
  new bootstrap.Modal(document.getElementById('tableModal')).show();
}

function openEditTable(id){
  const t=loadTables().find(x=>x.id===id); if(!t) return;
  document.getElementById('editTableId').value=t.id;
  document.getElementById('tableNumber').value=t.number;
  document.getElementById('tableCap').value=t.capacity;
  document.getElementById('tableLocation').value=t.location;
  document.getElementById('tableStatus').value=t.status;
  document.getElementById('tableModalTitle').textContent='Edit Table';
  new bootstrap.Modal(document.getElementById('tableModal')).show();
}

function saveTable(){
  const number=parseInt(document.getElementById('tableNumber').value);
  const capacity=parseInt(document.getElementById('tableCap').value);
  const location=document.getElementById('tableLocation').value.trim()||'Indoor';
  const status=document.getElementById('tableStatus').value;
  const editId=document.getElementById('editTableId').value;
  if(!number||!capacity){ alert('Table number and capacity are required.'); return; }
  let list=loadTables();
  if(editId){ list=list.map(t=>t.id===parseInt(editId)?{...t,number,capacity,location,status}:t); }
  else { list.push({id:nextTblId(),number,capacity,location,status}); }
  saveTables(list);
  bootstrap.Modal.getInstance(document.getElementById('tableModal')).hide();
  initTable2();
}

function openDelTable(id){
  pendingDelTbl=id;
  const t=loadTables().find(x=>x.id===id);
  document.getElementById('delTableName').textContent=t?`Table ${t.number}`:'';
  new bootstrap.Modal(document.getElementById('delTableModal')).show();
}

function confirmDelTable(){
  if(pendingDelTbl===null) return;
  saveTables(loadTables().filter(t=>t.id!==pendingDelTbl));
  pendingDelTbl=null;
  bootstrap.Modal.getInstance(document.getElementById('delTableModal')).hide();
  initTable2();
}

seedTables(); initLang(); initTable2();
</script>
</body>
</html>
