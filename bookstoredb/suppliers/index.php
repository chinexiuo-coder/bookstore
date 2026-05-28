<?php include '../includes/db.php'; ?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Suppliers Management</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    display:flex;
    background:#f0fbf4;
    font-family:'Poppins', sans-serif;
}

/* SIDEBAR */
.sidebar{
    width:260px;
    height:100vh;
    background:linear-gradient(to bottom,#74c69d,#40916c);
    color:white;
    position:fixed;
    padding-top:20px;
}

.sidebar ul{
    list-style:none;
    padding:0;
}

.sidebar ul li{
    margin:8px 15px;
    border-radius:12px;
}

.sidebar ul li:hover{
    background:rgba(255,255,255,0.15);
}

.sidebar ul li a{
    color:white;
    text-decoration:none;
    display:block;
    padding:14px 20px;
}

/* MAIN */
.main-content{
    margin-left:260px;
    width:100%;
    padding:35px;
}

/* HEADER */
.top-section{
    background:linear-gradient(135deg,#95d5b2,#b7e4c7);
    border-radius:25px;
    padding:35px;
    color:white;
    margin-bottom:30px;
}

/* CARD */
.content-card{
    background:white;
    border-radius:22px;
    padding:25px;
    box-shadow:0 5px 15px rgba(0,0,0,0.05);
}

/* BUTTONS */
.add-btn{
    background:#40916c;
    border:none;
    color:white;
    padding:12px 20px;
    border-radius:12px;
    font-weight:600;
}

.editBtn{
    background:#b7e4c7;
    border:none;
    color:#1b4332;
}

.deleteBtn{
    background:#d62828;
    border:none;
    color:white;
}

/* MODAL */
.modal-header{
    background:#40916c;
    color:white;
}

.save-btn{
    background:#40916c;
    border:none;
    color:white;
    padding:10px 18px;
    border-radius:10px;
}

.table-dark{
    background:#40916c !important;
}

</style>

</head>

<body>

<?php include '../includes/sidebar.php'; ?>

<div class="main-content">

<div class="top-section">
    <h1>🏭 Suppliers Management</h1>
    <p>Manage bookstore suppliers (bookstoredb)</p>
</div>

<div class="content-card">

<div class="d-flex justify-content-between mb-3">
    <h4 style="color:#2d6a4f;">Supplier Records</h4>
    <button class="add-btn" id="addBtn">+ Add Supplier</button>
</div>

<table id="supplierTable" class="table table-bordered table-striped align-middle">

<thead class="table-dark text-center">
<tr>
    <th>ID</th>
    <th>Supplier Name</th>
    <th>Contact Name</th>
    <th>Address</th>
    <th>City</th>
    <th>Country</th>
    <th>Phone</th>
    <th>Action</th>
</tr>
</thead>

</table>

</div>
</div>

<!-- MODAL -->
<div class="modal fade" id="modal">

<div class="modal-dialog">

<form id="form">

<div class="modal-content">

<div class="modal-header">
<h5>Supplier Form</h5>
<button class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body">

<input type="hidden" name="SupplierID" id="SupplierID">

<input class="form-control mb-2" name="SupplierName" placeholder="Supplier Name" required>
<input class="form-control mb-2" name="ContactName" placeholder="Contact Name">
<input class="form-control mb-2" name="Address" placeholder="Address">
<input class="form-control mb-2" name="City" placeholder="City">
<input class="form-control mb-2" name="Country" placeholder="Country">
<input class="form-control mb-2" name="Phone" placeholder="Phone">

</div>

<div class="modal-footer">
<button class="save-btn" type="submit">Save</button>
</div>

</div>

</form>

</div>

</div>

<!-- JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>

let modal = new bootstrap.Modal(document.getElementById('modal'));

/* TABLE */
let table = $('#supplierTable').DataTable({

ajax:{
    url:'fetch.php',
    dataSrc:'data'
},

columns:[
    { data:'SupplierID' },
    { data:'SupplierName' },
    { data:'ContactName' },
    { data:'Address' },
    { data:'City' },
    { data:'Country' },
    { data:'Phone' },

    {
        data:null,
        render:function(data){
            return `
                <button class="btn btn-sm editBtn" data-id="${data.SupplierID}">Edit</button>
                <button class="btn btn-sm deleteBtn" data-id="${data.SupplierID}">Delete</button>
            `;
        }
    }
]

});

/* ADD */
$('#addBtn').click(function(){
    $('#form')[0].reset();
    $('#SupplierID').val('');
    modal.show();
});

/* SAVE */
$('#form').submit(function(e){
e.preventDefault();

let url = $('#SupplierID').val() ? 'update.php' : 'insert.php';

$.post(url, $(this).serialize(), function(res){

modal.hide();
table.ajax.reload(null,false);

Swal.fire({
icon:'success',
title:'Success',
text:res.message
});

},'json');

});

/* EDIT */
$(document).on('click','.editBtn',function(){

let id = $(this).data('id');

$.get('fetch.php',{id:id},function(res){

let s = res.data ? res.data : res; // safe fix

$('#SupplierID').val(s.SupplierID);
$('[name="SupplierName"]').val(s.SupplierName);
$('[name="ContactName"]').val(s.ContactName);
$('[name="Address"]').val(s.Address);
$('[name="City"]').val(s.City);
$('[name="Country"]').val(s.Country);
$('[name="Phone"]').val(s.Phone);

modal.show();

},'json');

});

/* DELETE */
$(document).on('click','.deleteBtn',function(){

let id = $(this).data('id');

Swal.fire({
title:'Delete supplier?',
icon:'warning',
showCancelButton:true
}).then(res=>{

if(res.isConfirmed){

$.post('delete.php',{id:id},function(r){

table.ajax.reload(null,false);

Swal.fire({
icon:'success',
title:'Deleted',
text:r.message
});

},'json');

}

});

});

</script>

</body>
</html>