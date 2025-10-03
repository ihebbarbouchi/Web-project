<?php 
session_start();

include('../server/connection.php');


    if(isset($_GET['order_id'])){
        $order_id = $_GET['order_id'];
        $stmt = $conn->prepare("SELECT * FROM orders WHERE order_id=?");
        $stmt->bind_param('i',$order_id);
        $stmt->execute();
        $order = $stmt->get_result(); //[]

    }else if(isset($_POST['edit_order'])){

        $order_status = $_POST['order_status'];
        $order_id = $_POST['order_id'];

        $stmt=$conn->prepare("UPDATE orders SET order_status=?  WHERE order_id=?");
        $stmt->bind_param('si',$order_status,$order_id);
       if($stmt->execute()){
        header('location: index.php?order_updated=Order has been updated successfully');
       }else{
        header('location: index.php?order_failed=Error occured , try again');
       }



       

    }else{
        header('location: index.php');
        exit;
    }

?>





<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Orders</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        .sidebar {
            height: 100vh;
            background-color: #f8f9fa;
            padding-top: 20px;
        }
        .sidebar a {
            text-decoration: none;
            color: #007bff;
            display: block;
            padding: 10px 15px;
        }
        .sidebar a:hover {
            color:rgb(219, 116, 14);
            border-radius: 5px;
        }
        
    </style>
</head>
<body>

    <header class="navbar navbar-dark sticky-top bg-dark flex-md-nowrap p-0 shadow">
    <a class="navbar-brand col-md-3 col-lg-2 me-0 px-3" href="index.php">Burger</a>
   

    <div class="navbar-nav">
        <div class="nav-item text-nowrap">
            <a class="nav-link px-3" href="logout.php?logout=1">log out</a>
        </div>
    </div>
    </header>
    <div class="container-fluid">
        <div class="row">
            
            <nav class="col-sm-3 col-md-2 col-lg-2 d-md-block sidebar">
            
                <h4 class="text-center">Dashboard</h4>
                <ul class="nav flex-column"><!--pour créer une navigation verticale-->
                    <li class="nav-item"><a class="nav-link" href="index.php">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php">Orders</a></li>
                    <li class="nav-item"><a class="nav-link" href="products.php">Products</a></li>
                    <li class="nav-item"><a class="nav-link" href="add_product.php">Add New Products</a></li>
                </ul>
            </nav>
 



            <main class="col-md-9 col-sm-9 col-lg-10">
            <h2 class="mt-4">Edit Order</h2>
                <div class="table-responsive">

                    <div class=" container">

                        <form id="edit-form" method="POST" action="edit_order.php">

                      
                            
                            <?php foreach($order as $r){?>

                                <input type="hidden" name="order_id" value="<?php echo $r['order_id'];?>"/>

                                    <div class="form-group my-3">
                                        <label >order ID</label>
                                        <p class="my-4"><?php echo $r['order_id'];?></p>
                                    </div>

                                    <div class="form-group my-3">
                                        <label >Order Price</label>
                                        <p class="my-4"><?php echo $r['order_cost']."DT" ;?></p>
                                    </div>


                                    <div class="form-group my-3">
                                        <label >Order Status </label>
                                        <select class="form_select" required name="order_status">
                                            <option value="Not Paid" <?php if($r['order_status']=='Not Paid'){ echo "selected";}?>>Not Paid</option>
                                            <option value="paid" <?php if($r['order_status']=='paid'){ echo "selected";}?>>Paid</option>
                                            <option value="delivered" <?php if($r['order_status']=='delivered'){ echo "selected";}?>>Delivered</option>
                                        </select>
                                    </div>

                                    <div class="form-group my-3">
                                        <label >Order Date</label>
                                       <p class="my-4"><?php echo $r['order_date'];?></p>
                                    </div>
                            

                                    <div class="form-group">
                                        <input type="submit" value="Edit" name="edit_order" class="btn" id="edit_btn" style="background-color: #fb774b;" />
                                    </div>
                         
                            <?php }?>   

                        </form>

                    </div>



                </div>
            </main>

        </div>
    </div>



    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>