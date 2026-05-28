<?php include '../includes/db.php'; ?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Orders Management</title>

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
    font-size:15px;
}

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

<div class="main-content">

<div class="top-section">

    <h1>📦 Orders Management</h1>
    <p>Manage bookstore customer orders</p>

</div>

<div class="content-card">

<div class="d-flex justify-content-between mb-3">

    <h3 style="color:#2d6a4f;">Order Records</h3>

    <button class="add-btn" id="addOrderBtn">+ Add Order</button>

</div>

<table id="orderTable" class="table table-bordered table-striped">

<thead class="table-dark text-center">

<tr>
    <th>Order ID</th>
    <th>Customer</th>
    <th>Employee</th>
    <th>Date</th>
    <th>Shipper</th>
    <th>Action</th>
</tr>

</thead>

</table>

</div>

</div>

<!-- MODAL -->
<div class="modal fade" id="orderModal">

<div class="modal-dialog">

<form id="orderForm">

<div class="modal-content">

<div class="modal-header">
    <h5>Order Form</h5>
    <button class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body">

<input type="hidden" name="OrderID" id="OrderID">

<input type="number" name="CustomerID" class="form-control mb-3" placeholder="Customer ID">

<input type="number" name="EmployeeID" class="form-control mb-3" placeholder="Employee ID">

<input type="date" name="OrderDate" class="form-control mb-3">

<input type="number" name="ShipperID" class="form-control mb-3" placeholder="Shipper ID">

</div>

<div class="modal-footer">

<button type="submit" class="save-btn">Save</button>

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

let modal = new bootstrap.Modal(document.getElementById('orderModal'));

let table = $('#orderTable').DataTable({

ajax:{
    url:'fetch.php',
    dataSrc:'data'
},

columns:[

{ data:'OrderID' },
{ data:'CustomerID' },
{ data:'EmployeeID' },
{ data:'OrderDate' },
{ data:'ShipperID' },

{
data:null,
render:function(data){

return `
<button class="btn btn-sm editBtn" data-id="${data.OrderID}">Edit</button>
<button class="btn btn-sm deleteBtn" data-id="${data.OrderID}">Delete</button>
`;

}
}

]

});

/* ADD */
$('#addOrderBtn').click(function(){
    $('#orderForm')[0].reset();
    $('#OrderID').val('');
    modal.show();
});

/* SAVE */
$('#orderForm').submit(function(e){

e.preventDefault();

let url = $('#OrderID').val() ? 'update.php' : 'insert.php';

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

    console.log(data); // debug (optional)

    $('#OrderID').val(data.OrderID);
    $('[name="CustomerID"]').val(data.CustomerID);
    $('[name="EmployeeID"]').val(data.EmployeeID);
    $('[name="OrderDate"]').val(data.OrderDate);
    $('[name="ShipperID"]').val(data.ShipperID);

    modal.show();

},'json');

});

/* DELETE */
$(document).on('click','.deleteBtn',function(){

let id = $(this).data('id');

Swal.fire({
    title:'Delete Order?',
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