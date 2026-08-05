<?php $activePage = 'categories'; ?>
<!DOCTYPE html>
<html lang="en" id="htmlRoot">
<head>
<meta charset="UTF-8">
<title>Masavu Restaurant - Categories</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="../assets/css/sidebar.css">
<style>
.cat-card {
  border:0; border-radius:14px; box-shadow:0 2px 8px rgba(0,0,0,.07);
  transition:transform .15s;
}
.cat-card:hover { transform:translateY(-3px); }
.cat-icon-wrap {
  width:60px; height:60px; border-radius:14px;
  display:flex; align-items:center; justify-content:center; font-size:26px;
}
</style>
</head>
<body>

<?php include '../inc/sidebar.php'; ?>

<div class="main-content">
  <?php include '../inc/topbar.php'; ?>

  <div class="page-body">
    <div class="page-header">
      <h2><i class="bi bi-tags me-2" style="color:#4527c9;"></i>
          <span data-i18n="categories">Categories</span></h2>
      <button class="btn btn-primary d-flex align-items-center gap-2" onclick="openAddModal()">
        <i class="bi bi-plus-circle"></i> Add Category
      </button>
    </div>

    <!-- Summary cards -->
    <div class="row g-3 mb-4" id="catCards"></div>

    <!-- DataTable -->
    <div class="card card-module">
      <div class="card-body p-0">
        <table id="categoriesTable" class="table table-hover align-middle mb-0" style="width:100%">
          <thead class="table-light">
            <tr>
              <th>#</th>
              <th>Icon</th>
              <th>Name</th>
              <th>Description</th>
              <th>Products</th>
              <th>Status</th>
              <th>Actions</th>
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
<div class="modal fade" id="catModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow">
      <div class="modal-header" style="background:linear-gradient(135deg,#4527c9,#6c3ef7);color:#fff;">
        <h5 class="modal-title fw-bold"><i class="bi bi-tags me-2"></i><span id="catModalTitle">Add Category</span></h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body p-4">
        <input type="hidden" id="editCatId">
        <div class="row g-3">
          <div class="col-12">
            <label class="form-label fw-semibold">Category Name</label>
            <input type="text" class="form-control" id="catName" placeholder="e.g. Drinks">
          </div>
          <div class="col-12">
            <label class="form-label fw-semibold">Description</label>
            <textarea class="form-control" id="catDesc" rows="2" placeholder="Short description…"></textarea>
          </div>
          <div class="col-6">
            <label class="form-label fw-semibold">Icon (Bootstrap Icons class)</label>
            <input type="text" class="form-control" id="catIcon" placeholder="bi-cup-straw">
          </div>
          <div class="col-6">
            <label class="form-label fw-semibold">Color</label>
            <input type="color" class="form-control form-control-color w-100" id="catColor" value="#4527c9">
          </div>
          <div class="col-12">
            <label class="form-label fw-semibold">Status</label>
            <select class="form-select" id="catStatus">
              <option value="active">Active</option>
              <option value="inactive">Inactive</option>
            </select>
          </div>
        </div>
      </div>
      <div class="modal-footer border-0 pt-0">
        <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button class="btn btn-primary px-4 fw-semibold" onclick="saveCat()">
          <i class="bi bi-check-circle me-1"></i> Save
        </button>
      </div>
    </div>
  </div>
</div>

<!-- DELETE MODAL -->
<div class="modal fade" id="deleteCatModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow">
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title fw-bold"><i class="bi bi-trash me-2"></i>Delete Category</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <p class="mb-1">Are you sure you want to delete:</p>
        <p class="fw-bold text-danger" id="deleteCatName"></p>
      </div>
      <div class="modal-footer border-0">
        <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button class="btn btn-danger px-4" onclick="confirmDeleteCat()">
          <i class="bi bi-trash me-1"></i> Delete
        </button>
      </div>
    </div>
  </div>
</div>

<script>
const CAT_KEY = 'masavu_categories';
const PROD_KEY = 'masavu_products';

/* Seed default categories if none exist */
function seedCategories() {
  const defaults = [
    { id:1, name:'Food',     desc:'Main meals and snacks',     icon:'bi-egg-fried', color:'#f5a623', status:'active' },
    { id:2, name:'Drinks',   desc:'Hot and cold beverages',    icon:'bi-cup-straw', color:'#17a2b8', status:'active' },
    { id:3, name:'Desserts', desc:'Sweets and dessert items',  icon:'bi-cake2',     color:'#e74c3c', status:'active' },
  ];
  if (!localStorage.getItem(CAT_KEY)) localStorage.setItem(CAT_KEY, JSON.stringify(defaults));
}

function loadCats()  { try{ return JSON.parse(localStorage.getItem(CAT_KEY)||'[]'); }catch(e){ return []; } }
function saveCats(l) { localStorage.setItem(CAT_KEY, JSON.stringify(l)); }
function nextCatId() { const l=loadCats(); return l.length?Math.max(...l.map(c=>c.id))+1:1; }

function productCountFor(catName) {
  const prods = JSON.parse(localStorage.getItem(PROD_KEY)||'[]');
  return prods.filter(p=>p.category.toLowerCase()===catName.toLowerCase()).length;
}

let dt, pendingDelCat=null;

function initTable() {
  if(dt){ dt.destroy(); $('#categoriesTable tbody').empty(); }
  dt = $('#categoriesTable').DataTable({
    data: loadCats(),
    columns: [
      { data:'id' },
      { data:'icon', orderable:false,
        render:(ic,t,row)=>`<div style="width:38px;height:38px;border-radius:8px;background:${row.color}22;display:flex;align-items:center;justify-content:center;font-size:18px;color:${row.color}"><i class="bi ${ic}"></i></div>` },
      { data:'name' },
      { data:'desc' },
      { data:'name', render:n=>`<span class="badge bg-secondary">${productCountFor(n)}</span>` },
      { data:'status', render:s=>s==='active'
          ?`<span class="badge-active">Active</span>`
          :`<span class="badge-inactive">Inactive</span>` },
      { data:'id', orderable:false,
        render:id=>`<button class="btn-tbl-edit" onclick="openEditCat(${id})"><i class="bi bi-pencil"></i> Edit</button>`
                  +`<button class="btn-tbl-delete" onclick="openDelCat(${id})"><i class="bi bi-trash"></i> Delete</button>` }
    ],
    pageLength:10, responsive:true
  });
  renderCards();
}

function renderCards() {
  const cats = loadCats();
  document.getElementById('catCards').innerHTML = cats.map(c=>`
    <div class="col-6 col-md-4 col-xl-3">
      <div class="cat-card card p-3">
        <div class="d-flex align-items-center gap-3">
          <div class="cat-icon-wrap" style="background:${c.color}22;color:${c.color}">
            <i class="bi ${c.icon}"></i>
          </div>
          <div>
            <div class="fw-bold">${c.name}</div>
            <div class="text-muted" style="font-size:12px;">${productCountFor(c.name)} products</div>
          </div>
        </div>
      </div>
    </div>`).join('');
}

function openAddModal() {
  document.getElementById('editCatId').value='';
  ['catName','catDesc','catIcon'].forEach(id=>document.getElementById(id).value='');
  document.getElementById('catColor').value='#4527c9';
  document.getElementById('catStatus').value='active';
  document.getElementById('catModalTitle').textContent='Add Category';
  new bootstrap.Modal(document.getElementById('catModal')).show();
}

function openEditCat(id) {
  const c=loadCats().find(x=>x.id===id); if(!c) return;
  document.getElementById('editCatId').value=c.id;
  document.getElementById('catName').value=c.name;
  document.getElementById('catDesc').value=c.desc;
  document.getElementById('catIcon').value=c.icon;
  document.getElementById('catColor').value=c.color;
  document.getElementById('catStatus').value=c.status;
  document.getElementById('catModalTitle').textContent='Edit Category';
  new bootstrap.Modal(document.getElementById('catModal')).show();
}

function saveCat() {
  const name=document.getElementById('catName').value.trim();
  const desc=document.getElementById('catDesc').value.trim();
  const icon=document.getElementById('catIcon').value.trim()||'bi-tag';
  const color=document.getElementById('catColor').value;
  const status=document.getElementById('catStatus').value;
  const editId=document.getElementById('editCatId').value;
  if(!name){ alert('Category name is required.'); return; }
  let list=loadCats();
  if(editId){ list=list.map(c=>c.id===parseInt(editId)?{...c,name,desc,icon,color,status}:c); }
  else { list.push({id:nextCatId(),name,desc,icon,color,status}); }
  saveCats(list);
  bootstrap.Modal.getInstance(document.getElementById('catModal')).hide();
  initTable();
}

function openDelCat(id) {
  pendingDelCat=id;
  const c=loadCats().find(x=>x.id===id);
  document.getElementById('deleteCatName').textContent=c?c.name:'';
  new bootstrap.Modal(document.getElementById('deleteCatModal')).show();
}

function confirmDeleteCat() {
  if(pendingDelCat===null) return;
  saveCats(loadCats().filter(c=>c.id!==pendingDelCat));
  pendingDelCat=null;
  bootstrap.Modal.getInstance(document.getElementById('deleteCatModal')).hide();
  initTable();
}

seedCategories();
initLang();
initTable();
</script>
</body>
</html>
