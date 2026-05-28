<?php include 'includes/db.php'; ?>

<?php

/* TOTAL COUNTS */

$customers = $pdo->query("
    SELECT COUNT(*) as total
    FROM customers
")->fetch();

$products = $pdo->query("
    SELECT COUNT(*) as total
    FROM products
")->fetch();

$orders = $pdo->query("
    SELECT COUNT(*) as total
    FROM orders
")->fetch();

$suppliers = $pdo->query("
    SELECT COUNT(*) as total
    FROM suppliers
")->fetch();

$employees = $pdo->query("
    SELECT COUNT(*) as total
    FROM employees
")->fetch();

$categories = $pdo->query("
    SELECT COUNT(*) as total
    FROM categories
")->fetch();

/* RECENT ORDERS */

$recentOrders = $pdo->query("
    SELECT
        orders.OrderID,
        customers.CustomerName,
        orders.OrderDate
    FROM orders
    JOIN customers
    ON orders.CustomerID = customers.CustomerID
    ORDER BY orders.OrderID DESC
    LIMIT 5
");

/* PRODUCT LIST */

$productList = $pdo->query("
    SELECT ProductName, Unit, Price
    FROM products
    ORDER BY ProductID DESC
    LIMIT 5
");

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
      content="width=device-width, initial-scale=1.0">

<title>Bookstore Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
      rel="stylesheet">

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

/* MAIN */

.main-content{
    margin-left:260px;
    width:100%;
    padding:30px;
}

/* HERO */

.hero{
    background:linear-gradient(
        135deg,
        #a8d5ba,
        #c9e4ca
    );
    border-radius:30px;
    padding:40px;
    margin-bottom:30px;
    box-shadow:0 8px 20px rgba(0,0,0,0.05);
}

.hero h1{
    color:white;
    font-size:42px;
    font-weight:700;
}

.hero p{
    color:white;
    margin-top:10px;
    font-size:16px;
}

/* STATS CARD */

.stats-card{
    border-radius:24px;
    padding:25px;
    position:relative;
    overflow:hidden;
    transition:0.3s;
    cursor:pointer;
    text-decoration:none;
    display:block;
    color:#2f5d50;
    box-shadow:0 6px 18px rgba(0,0,0,0.05);
}

.stats-card:hover{
    transform:translateY(-5px);
}

.stats-card i{
    position:absolute;
    right:20px;
    bottom:20px;
    font-size:42px;
    opacity:0.25;
}

.stats-card h5{
    font-size:15px;
    margin-bottom:10px;
}

.stats-card h2{
    font-size:38px;
    font-weight:700;
}

/* CARD COLORS */

.bg1{
    background:#d8f3dc;
}

.bg2{
    background:#b7e4c7;
}

.bg3{
    background:#95d5b2;
}

.bg4{
    background:#74c69d;
    color:white;
}

.bg5{
    background:#52b788;
    color:white;
}

.bg6{
    background:#cdeccd;
}

/* CONTENT BOX */

.content-box{
    background:white;
    border-radius:24px;
    padding:25px;
    margin-top:30px;
    box-shadow:0 5px 18px rgba(0,0,0,0.05);
}

.content-box h4{
    color:#40916c;
    font-weight:700;
    margin-bottom:20px;
}

/* TABLE */

.table{
    border-radius:15px;
    overflow:hidden;
}

.table thead{
    background:#40916c;
    color:white;
}

.table td{
    vertical-align:middle;
}

/* BADGES */

.badge-stock{
    background:#198754;
}

.badge-low{
    background:#ffc107;
    color:black;
}

.badge-out{
    background:#dc3545;
}

/* NOTIFICATION */

.notification{
    padding:15px;
    border-radius:14px;
    margin-bottom:15px;
    font-weight:500;
}

.notif1{
    background:#d8f3dc;
}

.notif2{
    background:#ffe5d9;
}

.notif3{
    background:#d9f0ff;
}

.open-btn{
    background:#40916c;
    color:white;
    border:none;
    border-radius:10px;
    padding:8px 14px;
    text-decoration:none;
}

.open-btn:hover{
    background:#2d6a4f;
    color:white;
}

</style>

</head>

<body>

<!-- SIDEBAR -->

<div class="sidebar">

    <div class="logo">
         📚 Bookstore
    </div>

    <ul>

        <li>
            <a href="index.php">
                Dashboard
            </a>
        </li>

        <li>
            <a href="customers/index.php">
                Customers
            </a>
        </li>

        <li>
            <a href="products/index.php">
                Products
            </a>
        </li>

        <li>
            <a href="orders/index.php">
                Orders
            </a>
        </li>

        <li>
            <a href="orderdetails/index.php">
                Order Details
            </a>
        </li>

        <li>
            <a href="categories/index.php">
                Categories
            </a>
        </li>

        <li>
            <a href="employees/index.php">
                Employees
            </a>
        </li>

        <li>
            <a href="suppliers/index.php">
                Suppliers
            </a>
        </li>

        <li>
            <a href="shippers/index.php">
                Shippers
            </a>
        </li>

    </ul>

</div>

<!-- MAIN -->

<div class="main-content">

    <!-- HERO -->

    <div class="hero">

        <h1>
            📚 Bookstore Dashboard
        </h1>

        <p>
            Elegant bookstore management system for products, customers, suppliers, employees, and orders.
        </p>

    </div>

    <!-- STATS -->

    <div class="row g-4">

        <div class="col-md-4 col-lg-2">

            <a href="customers/index.php"
               class="stats-card bg1">

                <h5>
                    Customers
                </h5>

                <h2>
                    <?php echo $customers['total']; ?>
                </h2>

                <i class="bi bi-people-fill"></i>

            </a>

        </div>

        <div class="col-md-4 col-lg-2">

            <a href="products/index.php"
               class="stats-card bg2">

                <h5>
                    Products
                </h5>

                <h2>
                    <?php echo $products['total']; ?>
                </h2>

                <i class="bi bi-book-fill"></i>

            </a>

        </div>

        <div class="col-md-4 col-lg-2">

            <a href="orders/index.php"
               class="stats-card bg3">

                <h5>
                    Orders
                </h5>

                <h2>
                    <?php echo $orders['total']; ?>
                </h2>

                <i class="bi bi-cart-fill"></i>

            </a>

        </div>

        <div class="col-md-4 col-lg-2">

            <a href="suppliers/index.php"
               class="stats-card bg4">

                <h5>
                    Suppliers
                </h5>

                <h2>
                    <?php echo $suppliers['total']; ?>
                </h2>

                <i class="bi bi-truck"></i>

            </a>

        </div>

        <div class="col-md-4 col-lg-2">

            <a href="employees/index.php"
               class="stats-card bg5">

                <h5>
                    Employees
                </h5>

                <h2>
                    <?php echo $employees['total']; ?>
                </h2>

                <i class="bi bi-person-badge-fill"></i>

            </a>

        </div>

        <div class="col-md-4 col-lg-2">

            <a href="categories/index.php"
               class="stats-card bg6">

                <h5>
                    Categories
                </h5>

                <h2>
                    <?php echo $categories['total']; ?>
                </h2>

                <i class="bi bi-tags-fill"></i>

            </a>

        </div>

    </div>

    <!-- CONTENT -->

    <div class="row">

        <div class="col-lg-8">

            <div class="content-box">

                <h4>
                    <i class="bi bi-book"></i>
                    Product Inventory
                </h4>

                <table class="table table-hover">

                    <thead>

                        <tr>

                            <th>Product</th>
                            <th>Unit</th>
                            <th>Price</th>
                            <th>Status</th>

                        </tr>

                    </thead>

                    <tbody>

                    <?php while($p = $productList->fetch()) { ?>

                        <tr>

                            <td>
                                <?php echo $p['ProductName']; ?>
                            </td>

                            <td>
                                <?php echo $p['Unit']; ?>
                            </td>

                            <td>
                                ₱ <?php echo number_format($p['Price'],2); ?>
                            </td>

                            <td>

                                <?php

                                if($p['Price'] <= 300){

                                    echo "
                                    <span class='badge badge-out'>
                                        Low Price
                                    </span>
                                    ";

                                }elseif($p['Price'] <= 500){

                                    echo "
                                    <span class='badge badge-low'>
                                        Medium
                                    </span>
                                    ";

                                }else{

                                    echo "
                                    <span class='badge badge-stock'>
                                        Premium
                                    </span>
                                    ";

                                }

                                ?>

                            </td>

                        </tr>

                    <?php } ?>

                    </tbody>

                </table>

            </div>

        </div>

        <div class="col-lg-4">

            <div class="content-box">

                <h4>
                    <i class="bi bi-bell"></i>
                    Notifications
                </h4>

                <div class="notification notif1">
                    New bookstore orders were added.
                </div>

                <div class="notification notif2">
                    Some books are running low.
                </div>

                <div class="notification notif3">
                    Supplier shipments are arriving soon.
                </div>

            </div>

        </div>

    </div>

    <!-- RECENT ORDERS -->

    <div class="content-box">

        <h4>
            <i class="bi bi-receipt"></i>
            Recent Orders
        </h4>

        <table class="table table-hover">

            <thead>

                <tr>

                    <th>Order ID</th>
                    <th>Customer</th>
                    <th>Date</th>
                    <th>Action</th>

                </tr>

            </thead>

            <tbody>

            <?php while($o = $recentOrders->fetch()) { ?>

                <tr>

                    <td>
                        #<?php echo $o['OrderID']; ?>
                    </td>

                    <td>
                        <?php echo $o['CustomerName']; ?>
                    </td>

                    <td>
                        <?php echo $o['OrderDate']; ?>
                    </td>

                    <td>

                        <a href="orders/index.php"
                           class="open-btn">

                            Open

                        </a>

                    </td>

                </tr>

            <?php } ?>

            </tbody>

        </table>

    </div>

</div>

</body>
</html>