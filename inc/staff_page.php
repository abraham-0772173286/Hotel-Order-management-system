<?php
/**
 * inc/staff_page.php — Renders a full staff module page.
 * Caller must set: $activePage, $staffRole, $staffRoleLabel, $staffIcon, $staffColor
 */
?>
<!DOCTYPE html>
<html lang="en" id="htmlRoot">
<head>
<meta charset="UTF-8">
<title>Masavu Restaurant - <?= htmlspecialchars($staffRoleLabel) ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="../assets/css/sidebar.css">
<style>
.avatar {
  width:40px; height:40px; border-radius:50%; object-fit:cover;
  background:#f4f0ff; display:flex; align-items:center; justify-content:center;
  font-size:18px; color:#9c88f5; border:2px solid #e2e6ea;
}
</style>
</head>
<body>

<?php include '../inc/sidebar.php'; ?>

<div class="main-content">
  <?php include '../inc/topbar.php'; ?>

  <div class="page-body">
    <div class="page-header">
      <h2>
        <i class="bi <?= htmlspecialchars($staffIcon) ?> me-2" style="color:<?= htmlspecialchars($staffColor) ?>;"></i>
        <?= htmlspecialchars($staffRoleLabel) ?>
      </h2>
      <button class="btn btn-primary d-flex align-items-center gap-2" onclick="openAddStaff()">
        <i class="bi bi-person-plus"></i> Add <?= htmlspecialchars($staffRoleLabel) ?>
      </button>
    </div>

    <div class="card card-module">
      <div class="card-body p-0">
        <table id="staffTable" class="table table-hover align-middle mb-0" style="width:100%">
          <thead class="table-light">
            <tr>
              <th>#</th><th>Name</th><th>Email</th><th>Phone</th>
              <th>Shift</th><th>Status</th><th>Actions</th>
            </tr>
          </thead>
          <tbody></tbody>
        </table>
      </div>
    </div>
  </div>
  <?php include '../inc/footer.php'; ?>
</div>

<!-- ADD/EDIT MODAL -->
<div class="modal fade" id="staffModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content border-0 shadow">
      <div class="modal-header text-white" style="background:linear-gradient(135deg,<?= htmlspecialchars($staffColor) ?>,#3b1fb3);">
        <h5 class="modal-title fw-bold">
          <i class="bi <?= htmlspecialchars($staffIcon) ?> me-2"></i>
          <span id="staffModalTitle">Add <?= htmlspecialchars($staffRoleLabel) ?></span>
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body p-4">
        <input type="hidden" id="editStaffId">
        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label fw-semibold">Full Name</label>
            <input type="text" class="form-control" id="staffName" placeholder="John Doe">
          </div>
          <div class="col-md-6">
            <label class="form-label fw-semibold">Email</label>
            <input type="email" class="form-control" id="staffEmail" placeholder="john@masavu.com">
          </div>
          <div class="col-md-6">
            <label class="form-label fw-semibold">Phone</label>
            <input type="text" class="form-control" id="staffPhone" placeholder="+254 700 000 000">
          </div>
          <div class="col-md-6">
            <label class="form-label fw-semibold">Shift</label>
            <select class="form-select" id="staffShift">
              <option value="Morning">Morning (6am – 2pm)</option>
              <option value="Afternoon">Afternoon (2pm – 10pm)</option>
              <option value="Night">Night (10pm – 6am)</option>
            </select>
          </div>
          <div class="col-md-6">
            <label class="form-label fw-semibold">Status</label>
            <select class="form-select" id="staffStatus">
              <option value="active">Active</option>
              <option value="inactive">Inactive</option>
            </select>
          </div>
          <div class="col-md-6">
            <label class="form-label fw-semibold">Join Date</label>
            <input type="date" class="form-control" id="staffDate">
          </div>
        </div>
      </div>
      <div class="modal-footer border-0 pt-0">
        <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button class="btn btn-primary px-4 fw-semibold" onclick="saveStaff()">
          <i class="bi bi-check-circle me-1"></i> Save
        </button>
      </div>
    </div>
  </div>
</div>

<!-- DELETE MODAL -->
<div class="modal fade" id="delStaffModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow">
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title fw-bold"><i class="bi bi-trash me-2"></i>Remove Staff</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <p>Remove <strong id="delStaffName"></strong> from the system?</p>
      </div>
      <div class="modal-footer border-0">
        <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button class="btn btn-danger px-4" onclick="confirmDelStaff()">Remove</button>
      </div>
    </div>
  </div>
</div>

<script>
const STAFF_KEY = 'masavu_staff';
const ROLE = '<?= addslashes($staffRole) ?>';

function loadAllStaff(){ try{ return JSON.parse(localStorage.getItem(STAFF_KEY)||'[]'); }catch(e){ return []; } }
function loadStaff()   { return loadAllStaff().filter(s=>s.role===ROLE); }
function saveAllStaff(l){ localStorage.setItem(STAFF_KEY, JSON.stringify(l)); }
function nextStaffId() { const l=loadAllStaff(); return l.length?Math.max(...l.map(s=>s.id))+1:1; }

let dtS, pendingDelS=null;

function initStaffTable(){
  if(dtS){ dtS.destroy(); $('#staffTable tbody').empty(); }
  dtS=$('#staffTable').DataTable({
    data:loadStaff(),
    columns:[
      {data:'id'},
      {data:'name'},
      {data:'email'},
      {data:'phone'},
      {data:'shift'},
      {data:'status', render:s=>s==='active'
        ?`<span class="badge-active">Active</span>`
        :`<span class="badge-inactive">Inactive</span>`},
      {data:'id', orderable:false,
        render:id=>`<button class="btn-tbl-edit" onclick="openEditStaff(${id})"><i class="bi bi-pencil"></i> Edit</button>`
                  +`<button class="btn-tbl-delete" onclick="openDelStaff(${id})"><i class="bi bi-trash"></i> Remove</button>`}
    ],
    pageLength:10, responsive:true,
    language:{ emptyTable:'No <?= addslashes($staffRoleLabel) ?> staff found. Click "Add" to get started.' }
  });
}

function openAddStaff(){
  document.getElementById('editStaffId').value='';
  ['staffName','staffEmail','staffPhone'].forEach(i=>document.getElementById(i).value='');
  document.getElementById('staffShift').value='Morning';
  document.getElementById('staffStatus').value='active';
  document.getElementById('staffDate').value=new Date().toISOString().split('T')[0];
  document.getElementById('staffModalTitle').textContent='Add <?= addslashes($staffRoleLabel) ?>';
  new bootstrap.Modal(document.getElementById('staffModal')).show();
}

function openEditStaff(id){
  const all=loadAllStaff(); const s=all.find(x=>x.id===id); if(!s) return;
  document.getElementById('editStaffId').value=s.id;
  document.getElementById('staffName').value=s.name;
  document.getElementById('staffEmail').value=s.email;
  document.getElementById('staffPhone').value=s.phone;
  document.getElementById('staffShift').value=s.shift;
  document.getElementById('staffStatus').value=s.status;
  document.getElementById('staffDate').value=s.date||'';
  document.getElementById('staffModalTitle').textContent='Edit <?= addslashes($staffRoleLabel) ?>';
  new bootstrap.Modal(document.getElementById('staffModal')).show();
}

function saveStaff(){
  const name=document.getElementById('staffName').value.trim();
  const email=document.getElementById('staffEmail').value.trim();
  const phone=document.getElementById('staffPhone').value.trim();
  const shift=document.getElementById('staffShift').value;
  const status=document.getElementById('staffStatus').value;
  const date=document.getElementById('staffDate').value;
  const editId=document.getElementById('editStaffId').value;
  if(!name){ alert('Name is required.'); return; }
  let all=loadAllStaff();
  if(editId){
    all=all.map(s=>s.id===parseInt(editId)?{...s,name,email,phone,shift,status,date}:s);
  } else {
    all.push({id:nextStaffId(),role:ROLE,name,email,phone,shift,status,date});
  }
  saveAllStaff(all);
  bootstrap.Modal.getInstance(document.getElementById('staffModal')).hide();
  initStaffTable();
}

function openDelStaff(id){
  pendingDelS=id;
  const s=loadAllStaff().find(x=>x.id===id);
  document.getElementById('delStaffName').textContent=s?s.name:'';
  new bootstrap.Modal(document.getElementById('delStaffModal')).show();
}

function confirmDelStaff(){
  if(pendingDelS===null) return;
  saveAllStaff(loadAllStaff().filter(s=>s.id!==pendingDelS));
  pendingDelS=null;
  bootstrap.Modal.getInstance(document.getElementById('delStaffModal')).hide();
  initStaffTable();
}

initLang();
initStaffTable();
</script>
</body>
</html>
