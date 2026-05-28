<?php include '../includes/db.php'; ?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Products Management</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- DataTables -->
<link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">

<!-- Google Font -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<!-- SweetAlert -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- Bootstrap Icons -->
<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    display:flex;
    background:#f4fbf6;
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


/* MAIN CONTENT */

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
    box-shadow:0 8px 20px rgba(0,0,0,0.08);
}

.top-section h1{
    font-size:38px;
    font-weight:700;
}

.top-section p{
    margin-top:10px;
    font-size:16px;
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

.add-btn:hover{
    background:#2d6a4f;
}

.editBtn{
    background:#b7e4c7;
    border:none;
    color:#1b4332;
    font-weight:600;
}

.deleteBtn{
    background:#d62828;
    border:none;
    color:white;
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

.save-btn{
    background:#40916c;
    border:none;
    padding:10px 18px;
    border-radius:10px;
    color:white;
    font-weight:600;
}

.save-btn:hover{
    background:#2d6a4f;
}

</style>

</head>

<body>

<!-- SIDEBAR -->
<?php include '../includes/sidebar.php'; ?>

<!-- MAIN -->
<div class="main-content">

    <div class="top-section">

        <h1>📚 Products Management</h1>

        <p>Manage bookstore products with categories, pricing, and inventory.</p>

    </div>

    <div class="content-card">

        <div class="d-flex justify-content-between mb-4">

            <h3 style="color:#2d6a4f;">Product Records</h3>

            <button class="add-btn" id="addBtn">+ Add Product</button>

        </div>

        <table id="productTable" class="table table-bordered table-striped">

            <thead class="table-dark text-center">
                <tr>
                    <th>ID</th>
                    <th>Product Name</th>
                    <th>Category</th>
                    <th>Unit</th>
                    <th>Price</th>
                    <th>Action</th>
                </tr>
            </thead>

        </table>

    </div>
</div>

<!-- MODAL -->
<div class="modal fade" id="productModal">

<div class="modal-dialog">

<form id="productForm">

<div class="modal-content">

    <div class="modal-header">
        <h5>Product Form</h5>
        <button class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
    </div>

    <div class="modal-body">

        <input type="hidden" name="ProductID" id="ProductID">

        <div class="mb-3">
            <label>Product Name</label>
            <input name="ProductName" class="form-control">
        </div>

        <div class="mb-3">
            <label>Category</label>
            <select name="CategoryID" class="form-select">

                <option value="">Select Category</option>

                <?php
                $cat = $pdo->query("SELECT * FROM categories");
                while($c = $cat->fetch()){
                    echo "<option value='{$c['CategoryID']}'>{$c['CategoryName']}</option>";
                }
                ?>

            </select>
        </div>

        <div class="mb-3">
            <label>Unit</label>
            <input name="Unit" class="form-control">
        </div>

        <div class="mb-3">
            <label>Price</label>
            <input name="Price" class="form-control" type="number">
        </div>

    </div>

    <div class="modal-footer">

        <button class="save-btn" type="submit">Save</button>

        <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>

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

let table = $('#productTable').DataTable({

    ajax: 'fetch.php',

    columns: [

        { data:'ProductID' },
        { data:'ProductName' },
        { data:'CategoryName' },
        { data:'Unit' },
        { data:'Price' },

        {
            data:null,
            render:function(data){
                return `
                <button class="btn btn-sm editBtn" data-id="${data.ProductID}">Edit</button>
                <button class="btn btn-sm deleteBtn" data-id="${data.ProductID}">Delete</button>
                `;
            }
        }

    ]

});

/* ADD */
$('#addBtn').click(function(){
    $('#productForm')[0].reset();
    $('#ProductID').val('');
    new bootstrap.Modal(document.getElementById('productModal')).show();
});

/* INSERT/UPDATE */
$('#productForm').submit(function(e){

    e.preventDefault();

    let url = $('#ProductID').val() ? 'update.php' : 'insert.php';

    $.post(url, $(this).serialize(), function(res){

        $('#productModal').modal('hide');

        table.ajax.reload();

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

    $.get('fetch.php',{id:id},function(data){

        let p = data[0];

        $('#ProductID').val(p.ProductID);
        $('[name="ProductName"]').val(p.ProductName);
        $('[name="CategoryID"]').val(p.CategoryID);
        $('[name="Unit"]').val(p.Unit);
        $('[name="Price"]').val(p.Price);

        new bootstrap.Modal(document.getElementById('productModal')).show();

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

                table.ajax.reload();

                Swal.fire(res.message);

            },'json');

        }

    });

});

</script>

</body>
</html>