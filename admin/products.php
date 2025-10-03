<?php 

include('../server/connection.php');



    //return all products

    if(isset($_GET['page_no']) && $_GET['page_no'] != ""){
        //if user has already entered page then page number is the one they selected
        $page_no = $_GET['page_no'];

    }else{
        //if user just entered  the page then default page is 1
        $page_no = 1;
    }

    //retrun number of products
    $stmt1 = $conn->prepare("SELECT count(*) AS total_records FROM product");
    $stmt1->execute();
    $stmt1->bind_result($total_records);
    $stmt1->store_result();
    $stmt1->fetch();
    
    

    // products per page
    
    $total_records_per_page  = 8;

    $offset = ($page_no-1) * $total_records_per_page;

    $previous_page = ($page_no-1);

    $next_page = ($page_no+1);

    $adjacents = "2";

    $total_no_per_page = ceil($total_records/$total_records_per_page);

    //get all products

    $stmt2 = $conn->prepare("SELECT * FROM product LIMIT $offset,$total_records_per_page");

    $stmt2->execute();
    $products = $stmt2->get_result();

 ?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products</title>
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
            <!-- Sidebar -->
            <nav class="col-sm-3 col-md-2 col-lg-2 d-md-block sidebar">
            
                <h4 class="text-center">Dashboard</h4>
                <ul class="nav flex-column">
                    <li class="nav-item"><a class="nav-link" href="index.php">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php">Orders</a></li>
                    <li class="nav-item"><a class="nav-link" href="products.php">Products</a></li>
                    <li class="nav-item"><a class="nav-link" href="add_product.php">Add New Products</a></li>
                </ul>
            </nav>

            <!-- Main Content -->
            <main class="col-md-9 col-sm-9 col-lg-10   ">
                <h1>Dashboard</h1>
                <h2 class="mt-4">Products</h2>
                
                <!-- message of Editing products-->
                <?php if(isset($_GET['edit_success_message'])){?>
                    <p class="text-center" style="color: green"> <?php echo $_GET['edit_success_message'];?></p>
                <?php }?>

                <?php if(isset($_GET['edit_failure_message'])){?>
                    <p class="text-center" style="color: red"> <?php echo $_GET['edit_failure_message'];?></p>
                <?php }?>


                 <!-- message of deleting products-->
                <?php if(isset($_GET['deleted_successfully'])){?>
                    <p class="text-center" style="color: green"> <?php echo $_GET['deleted_successfully'];?></p>
                <?php }?>

                <?php if(isset($_GET['deleted_failure'])){?>
                    <p class="text-center" style="color: red"> <?php echo $_GET['deleted_failure'];?></p>
                <?php }?>

                <!--product created -->
                <?php if(isset($_GET['product_created'])){?>
                    <p class="text-center" style="color: green"> <?php echo $_GET['product_created'];?></p>
                <?php }?>


                <?php if(isset($_GET['product_failed'])){?>
                    <p class="text-center" style="color: red"> <?php echo $_GET['product_failed'];?></p>
                <?php }?>

                 <!--images updated -->
                <?php if(isset($_GET['images_created'])){?>
                    <p class="text-center" style="color: green"> <?php echo $_GET['images_created'];?></p>
                <?php }?>


                <?php if(isset($_GET['images_failed'])){?>
                    <p class="text-center" style="color: red"> <?php echo $_GET['images_failed'];?></p>
                <?php }?>


                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead >
                            <tr>
                                <th>Product Id</th>
                                <th>Product image</th>
                                <th>Product Name</th>
                                <th>Product Category</th>
                                <th>Product Description</th>
                                <th>Product Price</th>
                                <th>Edit Images</th>
                                <th>Edit</th>
                                <th>Delete</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($products as $product) {?>
                              <tr>
                                <td><?php echo $product['product_id'];?>   </td>
                                <td><img src="../assets/images/<?php echo $product['product_image'];?> " style="width:70px; height:70px"/></td>
                                <td><?php echo $product['product_name'];?> </td>
                                <td><?php echo $product['product_category'];?> </td>
                                <td><?php echo $product['product_description'];?> </td>
                                <td><?php echo $product['product_price']."DT";?> </td> 
                                <td><a class="btn btn-success" href="edit_images.php?product_id=<?php echo $product['product_id'];?>">Edit Images</a> </td>   
                                <td><a class="btn btn-primary" href="edit_product.php?product_id=<?php echo $product['product_id'];?>">Edit</a> </td>
                                <td><a class="btn btn-danger" href="delete_product.php?product_id=<?php echo $product['product_id'];?>">Delete</a> </td>
                                
                            </tr>
                            <?php }?>    
                        </tbody>
                    </table>

                    <nav aria-label ="Page navigation exemple" class="mx-auto">
            <ul class="pagination mt-5 mx-auto">

                <li class="page-item <?php if($page_no<=1){echo 'disabled';}?>">
                    <a class="page-link" href="<?php if($page_no <= 1){ echo '#';}else{echo"?page_no=".$page_no-1;}?>">Previous</a>
                </li>


                <li class="page-item"><a class="page-link" href="?page_no=1">1</a></li>
                <li class="page-item"><a class="page-link" href="?page_no=2">2</a></li>
                <li class="page-item"><a class="page-link" href="?page_no=3">3</a></li>
                
                <?php if($page_no>=4){?>
                <li class="page-item"><a class="page-link" href="#">...</a></li>
                <li class="page-item"><a class="page-link" href="<?php echo "?page_no=".$page_no;?>"> <?php echo $page_no?></a></li>
                <?php } ?>

                <li class="page-item <?php if($page_no>= $total_no_per_page){echo 'disabled';}?>">
                    <a class="page-link" href="<?php if($page_no >= $total_no_per_page){ echo '#';}else{echo"?page_no=".$page_no+1;}?>">Next</a>
                </li>

            </ul>
        </nav>





                </div>
            </main>
        </div>



    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
