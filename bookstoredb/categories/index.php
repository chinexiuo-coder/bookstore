<?php include '../includes/db.php'; ?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Categories Management</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>

/* BASE */
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    background:#f0fbf4;
    font-family:'Poppins', sans-serif;
}

/* SIDEBAR */
.sidebar{
    width:260px;
    height:100vh;
    background:linear-gradient(
        to bottom,
        #7dbb9d,
        #5f9f83
    );
    position:fixed;
    color:white;
    padding-top:25px;
    box-shadow:4px 0 20px rgba(0,0,0,0.08);
}

.logo{
    text-align:center;
    font-size:28px;
    font-weight:700;
    margin-bottom:35px;
}

.sidebar ul{
    list-style:none;
    padding:0;
}

.sidebar ul li{
    margin:8px 15px;
    border-radius:14px;
    transition:0.3s;
}

.sidebar ul li:hover{
    background:rgba(255,255,255,0.15);
}

.sidebar ul li a{
    display:block;
    color:white;
    text-decoration:none;
    padding:14px 18px;
    font-size:15px;
    font-weight:500;
}


/* MAIN */
.main{
    margin-left:260px;
    width:calc(100% - 260px);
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
    color:white;
    border:none;
}

.save-btn{
    background:#40916c;
    border:none;
    color:white;
    padding:10px 18px;
    border-radius:10px;
}

/* TABLE */
.table-dark{
    background:#40916c !important;
}

/* MODAL */
.modal-header{
    background:#40916c;
    color:white;
}

</style>

</head>

<body>

<?php include '../includes/sidebar.php'; ?>

<div class="main">

<div class="top-section">
    <h1>📚 Categories Management</h1>
    <p>Manage bookstore categories (bookstoredb)</p>
</div>

<div class="content-card">

<button class="add-btn mb-3" id="addBtn">+ Add Category</button>

<table id="catTable" class="table table-bordered table-striped align-middle">

<thead class="table-dark text-center">
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Description</th>
    <th>Action</th>
</tr>
</thead>

</table>

</div>
</div>

<!-- MODAL -->
<div class="modal fade" id="catModal">

<div class="modal-dialog">

<form id="catForm">

<div class="modal-content">

<div class="modal-header">
<h5>Category Form</h5>
<button class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body">

<input type="hidden" name="CategoryID" id="CategoryID">

<input type="text" name="CategoryName" class="form-control mb-2" placeholder="Category Name" required>

<textarea name="Description" class="form-control" placeholder="Description"></textarea>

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

let modal = new bootstrap.Modal(document.getElementById('catModal'));

/* DATATABLE */
let table = $('#catTable').DataTable({

ajax:{
    url:'fetch.php',
    dataSrc:'data'
},

columns:[

{ data:'CategoryID' },
{ data:'CategoryName' },
{ data:'Description' },

{
data:null,
render:function(data){
return `
<button class="btn btn-sm editBtn" data-id="${data.CategoryID}">Edit</button>
<button class="btn btn-sm deleteBtn" data-id="${data.CategoryID}">Delete</button>
`;
}
}

]

});

/* ADD */
$('#addBtn').click(function(){
    $('#catForm')[0].reset();
    $('#CategoryID').val('');
    modal.show();
});

/* SAVE */
$('#catForm').submit(function(e){

e.preventDefault();

let url = $('#CategoryID').val() ? 'update.php' : 'insert.php';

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

        // FIX HERE: NO [0]
        let data = res;

        $('#CategoryID').val(data.CategoryID);
        $('[name="CategoryName"]').val(data.CategoryName);
        $('[name="Description"]').val(data.Description);

        modal.show();

    },'json');

});

/* DELETE */
$(document).on('click','.deleteBtn',function(){

let id = $(this).data('id');

Swal.fire({
title:'Delete category?',
icon:'warning',
showCancelButton:true
}).then((r)=>{

if(r.isConfirmed){

$.post('delete.php',{id:id},function(res){

table.ajax.reload(null,false);

Swal.fire({
icon:'success',
title:'Deleted',
text:res.message
});

},'json');

}

});

});

</script>

</body>
</html>