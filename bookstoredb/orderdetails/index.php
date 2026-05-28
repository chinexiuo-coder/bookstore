<?php include '../includes/db.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Order Details Management</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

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
.main{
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

<div class="main">

<div class="top-section">
    <h1>📦 Order Details Management</h1>
    <p>Manage all order items (orders + products)</p>
</div>

<div class="content-card">

<div class="d-flex justify-content-between mb-3">

<h3 style="color:#2d6a4f;">Order Detail Records</h3>

<button class="add-btn" id="addBtn">+ Add Order Detail</button>

</div>

<table id="orderDetailsTable" class="table table-bordered table-striped">

<thead class="table-dark text-center">

<tr>
<th>ID</th>
<th>Order ID</th>
<th>Product</th>
<th>Quantity</th>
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
<h5>Order Detail Form</h5>
<button class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body">

<input type="hidden" name="OrderDetailID" id="OrderDetailID">

<!-- ORDER -->
<div class="mb-3">
<label>Order</label>
<select name="OrderID" class="form-select">

<?php
$orders = $pdo->query("SELECT OrderID FROM orders");
while($o = $orders->fetch()){
?>
<option value="<?= $o['OrderID'] ?>">
Order #<?= $o['OrderID'] ?>
</option>
<?php } ?>

</select>
</div>

<!-- PRODUCT -->
<div class="mb-3">
<label>Product</label>
<select name="ProductID" class="form-select">

<?php
$products = $pdo->query("SELECT ProductID, ProductName FROM products");
while($p = $products->fetch()){
?>
<option value="<?= $p['ProductID'] ?>">
<?= $p['ProductName'] ?>
</option>
<?php } ?>

</select>
</div>

<!-- QTY -->
<div class="mb-3">
<label>Quantity</label>
<input type="number" name="Quantity" class="form-control" required>
</div>

</div>

<div class="modal-footer">
<button type="submit" class="save-btn">Save</button>
</div>

</div>

</form>

</div>
</div>

<!-- JS -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>

let modal = new bootstrap.Modal(document.getElementById('modal'));

let table = $('#orderDetailsTable').DataTable({

ajax:{
    url:'fetch.php',
    dataSrc:'data'
},

columns:[

{ data:'OrderDetailID' },
{ data:'OrderID' },

// product name (from join later)
{ data:'ProductName', defaultContent:'N/A' },

{ data:'Quantity' },

{
data:null,
render:function(data){

return `
<button class="btn btn-sm editBtn" data-id="${data.OrderDetailID}">Edit</button>
<button class="btn btn-sm deleteBtn" data-id="${data.OrderDetailID}">Delete</button>
`;

}
}

]

});

/* ADD */
$('#addBtn').click(function(){
$('#form')[0].reset();
$('#OrderDetailID').val('');
modal.show();
});

/* SAVE */
$('#form').submit(function(e){
e.preventDefault();

let url = $('#OrderDetailID').val() ? 'update.php' : 'insert.php';

$.post(url, $(this).serialize(), function(res){

Swal.fire({
icon:'success',
title:'Success',
text:res.message
});

modal.hide();
table.ajax.reload();

},'json');

});

/* EDIT */
$(document).on('click','.editBtn',function(){

let id = $(this).data('id');

$.get('fetch.php',{id:id},function(data){

$('#OrderDetailID').val(data.OrderDetailID);
$('[name="OrderID"]').val(data.OrderID);
$('[name="ProductID"]').val(data.ProductID);
$('[name="Quantity"]').val(data.Quantity);

modal.show();

},'json');

});

/* DELETE */
$(document).on('click','.deleteBtn',function(){

let id = $(this).data('id');

Swal.fire({
title:'Delete?',
icon:'warning',
showCancelButton:true
}).then((r)=>{

if(r.isConfirmed){

$.post('delete.php',{id:id},function(res){

Swal.fire(res.message);
table.ajax.reload();

},'json');

}

});

});

</script>

</body>
</html>