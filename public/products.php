<?php $activePage = 'products'; ?>
<!DOCTYPE html>
<html lang="en" id="htmlRoot">
<head>
<meta charset="UTF-8">
<title>Masavu Restaurant - Products</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="../assets/css/sidebar.css">
<style>
.prod-thumb { width:44px;height:44px;border-radius:8px;object-fit:cover;border:1px solid #e2e6ea; }
.prod-thumb-placeholder {
  width:44px;height:44px;border-radius:8px;background:#f4f0ff;
  display:flex;align-items:center;justify-content:center;
  color:#c9bdfa;font-size:20px;border:1px solid #e2e6ea;
}
#imgPreview { width:90px;height:90px;border-radius:10px;object-fit:cover;border:2px solid #e2e6ea;display:none;margin-top:8px; }
.import-zone {
  border:2px dashed #c9bdfa; border-radius:10px; padding:28px 20px;
  text-align:center; cursor:pointer; transition:background .2s;
  background:#faf9ff;
}
.import-zone:hover { background:#f0ecff; }
.import-zone i { font-size:36px; color:#9c88f5; }
</style>
</head>
<body>

<?php include '../inc/sidebar.php'; ?>

<div class="main-content">
  <?php include '../inc/topbar.php'; ?>

  <div class="page-body">
    <div class="page-header">
      <h2><i class="bi bi-basket me-2" style="color:#4527c9;"></i>
          <span data-i18n="productsTitle">Products</span></h2>
      <div class="d-flex gap-2 flex-wrap">
        <button class="btn btn-outline-success d-flex align-items-center gap-2" onclick="document.getElementById('excelInput').click()">
          <i class="bi bi-file-earmark-excel"></i> Import Excel
        </button>
        <button class="btn btn-outline-danger d-flex align-items-center gap-2" onclick="document.getElementById('pdfInput').click()">
          <i class="bi bi-file-earmark-pdf"></i> Import PDF
        </button>
        <button class="btn btn-primary d-flex align-items-center gap-2" onclick="openAddModal()">
          <i class="bi bi-plus-circle"></i> <span data-i18n="addProduct">Add Product</span>
        </button>
      </div>
    </div>

    <!-- Hidden file inputs -->
    <input type="file" id="excelInput" accept=".xlsx,.xls,.csv" style="display:none" onchange="importExcel(this)">
    <input type="file" id="pdfInput"   accept=".pdf"            style="display:none" onchange="importPDF(this)">

    <!-- Import template hint -->
    <div class="alert alert-info d-flex align-items-center gap-2 mb-3" style="font-size:13px;">
      <i class="bi bi-info-circle-fill"></i>
      <span>Excel/CSV columns expected: <strong>name, category, price, stock, status</strong>
            &nbsp;(category: food / drinks / desserts &nbsp;|&nbsp; status: active / inactive)</span>
      <button class="btn btn-sm btn-outline-primary ms-auto" onclick="downloadTemplate()">
        <i class="bi bi-download"></i> Download Template
      </button>
    </div>

    <!-- DataTable -->
    <div class="card card-module">
      <div class="card-body p-0">
        <table id="productsTable" class="table table-hover align-middle mb-0" style="width:100%">
          <thead class="table-light">
            <tr>
              <th>#</th>
              <th data-i18n="image">Image</th>
              <th data-i18n="productName">Product Name</th>
              <th data-i18n="category">Category</th>
              <th data-i18n="price">Price (KES)</th>
              <th data-i18n="stock">Stock</th>
              <th data-i18n="status">Status</th>
              <th data-i18n="actions">Actions</th>
            </tr>
          </thead>
          <tbody></tbody>
        </table>
      </div>
    </div>
  </div>

  <?php include '../inc/footer.php'; ?>
</div>

<!-- ADD / EDIT MODAL -->
<div class="modal fade" id="productModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content border-0 shadow">
      <div class="modal-header" style="background:linear-gradient(135deg,#4527c9,#6c3ef7);color:#fff;">
        <h5 class="modal-title fw-bold">
          <i class="bi bi-basket me-2"></i>
          <span id="modalTitleText">Add Product</span>
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body p-4">
        <input type="hidden" id="editProductId">
        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label fw-semibold">Product Name</label>
            <input type="text" class="form-control" id="prodName" placeholder="e.g. Beef Burger">
          </div>
          <div class="col-md-6">
            <label class="form-label fw-semibold">Category</label>
            <select class="form-select" id="prodCategory">
              <option value="" disabled selected>-- Select category --</option>
              <option value="food">Food</option>
              <option value="drinks">Drinks</option>
              <option value="desserts">Desserts</option>
            </select>
          </div>
          <div class="col-md-4">
            <label class="form-label fw-semibold">Price (KES)</label>
            <input type="number" class="form-control" id="prodPrice" min="0" placeholder="0.00">
          </div>
          <div class="col-md-4">
            <label class="form-label fw-semibold">Stock</label>
            <input type="number" class="form-control" id="prodStock" min="0" placeholder="0">
          </div>
          <div class="col-md-4">
            <label class="form-label fw-semibold">Status</label>
            <select class="form-select" id="prodStatus">
              <option value="active">Active</option>
              <option value="inactive">Inactive</option>
            </select>
          </div>
          <div class="col-12">
            <label class="form-label fw-semibold">Image <span class="text-muted fw-normal">(optional — can upload later)</span></label>
            <input type="file" class="form-control" id="prodImageFile" accept="image/*" onchange="previewImage(this)">
            <img id="imgPreview" src="" alt="Preview">
            <input type="hidden" id="prodImageData">
          </div>
        </div>
      </div>
      <div class="modal-footer border-0 pt-0">
        <button class="btn btn-secondary px-4" data-bs-dismiss="modal">Cancel</button>
        <button class="btn btn-primary px-5 fw-semibold" onclick="saveProduct()">
          <i class="bi bi-check-circle me-1"></i> Save
        </button>
      </div>
    </div>
  </div>
</div>

<!-- DELETE CONFIRM MODAL -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow">
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title fw-bold"><i class="bi bi-trash me-2"></i>Delete Product</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <p class="mb-1">Are you sure you want to delete:</p>
        <p class="fw-semibold fs-6" id="deleteProductName" style="color:#dc3545;"></p>
      </div>
      <div class="modal-footer border-0">
        <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button class="btn btn-danger px-4" onclick="confirmDelete()">
          <i class="bi bi-trash me-1"></i> Delete
        </button>
      </div>
    </div>
  </div>
</div>

<!-- IMPORT PREVIEW MODAL -->
<div class="modal fade" id="importModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-xl">
    <div class="modal-content border-0 shadow">
      <div class="modal-header" style="background:linear-gradient(135deg,#28a745,#1e7e34);color:#fff;">
        <h5 class="modal-title fw-bold"><i class="bi bi-file-earmark-arrow-up me-2"></i>Import Preview</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body p-4">
        <p class="text-muted mb-3" style="font-size:13px;">
          Review the imported rows below. Items with a missing name will be skipped.
          Images can be uploaded later via the Edit button.
        </p>
        <div class="table-responsive">
          <table class="table table-sm table-bordered align-middle" id="importPreviewTable">
            <thead class="table-light">
              <tr>
                <th>#</th><th>Name</th><th>Category</th>
                <th>Price</th><th>Stock</th><th>Status</th><th>Valid?</th>
              </tr>
            </thead>
            <tbody id="importPreviewBody"></tbody>
          </table>
        </div>
        <div id="importSummary" class="mt-2" style="font-size:13px;"></div>
      </div>
      <div class="modal-footer border-0">
        <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button class="btn btn-success px-4 fw-semibold" onclick="confirmImport()">
          <i class="bi bi-check2-all me-1"></i> Import Valid Rows
        </button>
      </div>
    </div>
  </div>
</div>

<script>
/* ── STORAGE ── */
const STORE_KEY = 'masavu_products';
function loadProducts(){ try{ return JSON.parse(localStorage.getItem(STORE_KEY)||'[]'); }catch(e){ return []; } }
function saveProducts(l){ localStorage.setItem(STORE_KEY, JSON.stringify(l)); }
function nextId(){ const l=loadProducts(); return l.length ? Math.max(...l.map(p=>p.id))+1 : 1; }

/* ── DATATABLE ── */
let dt, pendingImportRows=[];

function initTable(){
  if(dt){ dt.destroy(); $('#productsTable tbody').empty(); }
  dt = $('#productsTable').DataTable({
    data: loadProducts(),
    columns:[
      {data:'id'},
      {data:'image', orderable:false,
        render:(img,t,row)=>img
          ? `<img src="${img}" class="prod-thumb" alt="${row.name}">`
          : `<div class="prod-thumb-placeholder"><i class="bi bi-image"></i></div>`},
      {data:'name'},
      {data:'category', render:c=>`<span class="text-capitalize">${c}</span>`},
      {data:'price', render:p=>`KES ${Number(p).toLocaleString(undefined,{minimumFractionDigits:2,maximumFractionDigits:2})}`},
      {data:'stock'},
      {data:'status', render:s=>s==='active'
        ? `<span class="badge-active">Active</span>`
        : `<span class="badge-inactive">Inactive</span>`},
      {data:'id', orderable:false,
        render:id=>`<button class="btn-tbl-edit" onclick="openEditModal(${id})"><i class="bi bi-pencil"></i> Edit</button>`
                  +`<button class="btn-tbl-delete" onclick="openDeleteModal(${id})"><i class="bi bi-trash"></i> Delete</button>`}
    ],
    pageLength:10, responsive:true,
    language:{ emptyTable:'No products yet. Click "Add Product" or import from Excel/PDF.' }
  });
}

/* ── IMAGE PREVIEW ── */
function previewImage(input){
  const prev=document.getElementById('imgPreview');
  if(input.files && input.files[0]){
    const r=new FileReader();
    r.onload=e=>{ prev.src=e.target.result; prev.style.display='block';
                  document.getElementById('prodImageData').value=e.target.result; };
    r.readAsDataURL(input.files[0]);
  }
}

/*  ADD MODAL  */
function openAddModal(){
  document.getElementById('editProductId').value='';
  ['prodName','prodPrice','prodStock','prodImageData'].forEach(id=>document.getElementById(id).value='');
  document.getElementById('prodCategory').value='';
  document.getElementById('prodStatus').value='active';
  document.getElementById('prodImageFile').value='';
  document.getElementById('imgPreview').style.display='none';
  document.getElementById('modalTitleText').textContent='Add Product';
  new bootstrap.Modal(document.getElementById('productModal')).show();
}

/*  EDIT MODAL  */
function openEditModal(id){
  const p=loadProducts().find(x=>x.id===id); if(!p) return;
  document.getElementById('editProductId').value=p.id;
  document.getElementById('prodName').value=p.name;
  document.getElementById('prodCategory').value=p.category;
  document.getElementById('prodPrice').value=p.price;
  document.getElementById('prodStock').value=p.stock;
  document.getElementById('prodStatus').value=p.status;
  document.getElementById('prodImageData').value=p.image||'';
  document.getElementById('prodImageFile').value='';
  const prev=document.getElementById('imgPreview');
  if(p.image){ prev.src=p.image; prev.style.display='block'; }
  else { prev.style.display='none'; prev.src=''; }
  document.getElementById('modalTitleText').textContent='Edit Product';
  new bootstrap.Modal(document.getElementById('productModal')).show();
}

/* SAVE  */
function saveProduct(){
  const name=document.getElementById('prodName').value.trim();
  const cat=document.getElementById('prodCategory').value;
  const price=parseFloat(document.getElementById('prodPrice').value);
  const stock=parseInt(document.getElementById('prodStock').value);
  const status=document.getElementById('prodStatus').value;
  const image=document.getElementById('prodImageData').value;
  const editId=document.getElementById('editProductId').value;
  if(!name||!cat||isNaN(price)||isNaN(stock)){ alert('Please fill in all required fields.'); return; }
  let list=loadProducts();
  if(editId){ list=list.map(p=>p.id===parseInt(editId)?{...p,name,category:cat,price,stock,status,image}:p); }
  else { list.push({id:nextId(),name,category:cat,price,stock,status,image}); }
  saveProducts(list);
  bootstrap.Modal.getInstance(document.getElementById('productModal')).hide();
  initTable();
}

/*  DELETE  */
let pendingDeleteId=null;
function openDeleteModal(id){
  pendingDeleteId=id;
  const p=loadProducts().find(x=>x.id===id);
  document.getElementById('deleteProductName').textContent=p?p.name:'';
  new bootstrap.Modal(document.getElementById('deleteModal')).show();
}
function confirmDelete(){
  if(pendingDeleteId===null) return;
  saveProducts(loadProducts().filter(p=>p.id!==pendingDeleteId));
  pendingDeleteId=null;
  bootstrap.Modal.getInstance(document.getElementById('deleteModal')).hide();
  initTable();
}

/*  EXCEL / CSV IMPORT  */
const VALID_CATS=['food','drinks','desserts'];
const VALID_STATUSES=['active','inactive'];

function normaliseRow(row){
  /* Accept any column order; match by header name (case-insensitive) */
  const get=(keys)=>{
    for(const k of Object.keys(row)){
      if(keys.some(q=>k.toLowerCase().trim()===q)) return String(row[k]||'').trim();
    }
    return '';
  };
  const name     = get(['name','product name','item','product']);
  const category = get(['category','cat','type']);
  const price    = parseFloat(get(['price','cost','amount'])||'0');
  const stock    = parseInt(get(['stock','qty','quantity'])||'0');
  const status   = get(['status','state']);
  const catNorm  = VALID_CATS.includes(category.toLowerCase()) ? category.toLowerCase() : 'food';
  const statusNorm = VALID_STATUSES.includes(status.toLowerCase()) ? status.toLowerCase() : 'active';
  const valid = !!name;
  return { name, category:catNorm, price:isNaN(price)?0:price, stock:isNaN(stock)?0:stock, status:statusNorm, valid };
}

function showImportPreview(rows){
  pendingImportRows=rows;
  const tbody=document.getElementById('importPreviewBody');
  const valid=rows.filter(r=>r.valid);
  tbody.innerHTML=rows.map((r,i)=>`
    <tr class="${r.valid?'':'table-danger'}">
      <td>${i+1}</td>
      <td>${r.name||'<em class="text-danger">missing</em>'}</td>
      <td class="text-capitalize">${r.category}</td>
      <td>KES ${Number(r.price).toLocaleString()}</td>
      <td>${r.stock}</td>
      <td><span class="${r.status==='active'?'badge-active':'badge-inactive'}">${r.status}</span></td>
      <td>${r.valid?'<span class="text-success fw-bold">✓</span>':'<span class="text-danger fw-bold">✗</span>'}</td>
    </tr>`).join('');
  document.getElementById('importSummary').innerHTML=
    `<strong>${valid.length}</strong> valid row(s) of ${rows.length} will be imported. `+
    (rows.length-valid.length>0?`<span class="text-danger">${rows.length-valid.length} row(s) skipped.</span>`:'');
  new bootstrap.Modal(document.getElementById('importModal')).show();
}

function confirmImport(){
  const list=loadProducts();
  let id=list.length?Math.max(...list.map(p=>p.id))+1:1;
  pendingImportRows.filter(r=>r.valid).forEach(r=>{
    list.push({id:id++, name:r.name, category:r.category,
               price:r.price, stock:r.stock, status:r.status, image:''});
  });
  saveProducts(list);
  bootstrap.Modal.getInstance(document.getElementById('importModal')).hide();
  initTable();
  pendingImportRows=[];
}

function importExcel(input){
  const file=input.files[0]; if(!file) return;
  const reader=new FileReader();
  reader.onload=e=>{
    const wb=XLSX.read(e.target.result,{type:'array'});
    const ws=wb.Sheets[wb.SheetNames[0]];
    const data=XLSX.utils.sheet_to_json(ws,{defval:''});
    showImportPreview(data.map(normaliseRow));
  };
  reader.readAsArrayBuffer(file);
  input.value='';
}

function importPDF(input){
  /* PDF parsing in-browser requires a heavy library; we show a clear message */
  alert('PDF import tip:\nFor best results, convert your PDF to Excel/CSV first, then use the Import Excel button.\n\nAlternatively, paste your data into a spreadsheet and export as .xlsx or .csv.');
  input.value='';
}

/*  DOWNLOAD TEMPLATE  */
function downloadTemplate(){
  const ws=XLSX.utils.aoa_to_sheet([
    ['name','category','price','stock','status'],
    ['Beef Burger','food',750,10,'active'],
    ['Coca-Cola','drinks',150,50,'active'],
    ['Cheesecake','desserts',450,8,'active'],
  ]);
  const wb=XLSX.utils.book_new();
  XLSX.utils.book_append_sheet(wb,ws,'Products');
  XLSX.writeFile(wb,'masavu_products_template.xlsx');
}

/*  INIT  */
initLang();
initTable();
</script>
</body>
</html>
