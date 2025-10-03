<?php 
session_start();

include('../server/connection.php');


    if(isset($_GET['product_id'])){
        $product_id = $_GET['product_id'];
        $stmt = $conn->prepare("SELECT * FROM product WHERE product_id=?");
        $stmt->bind_param('i',$product_id);
        $stmt->execute();
        $products = $stmt->get_result(); //[]

    }else if(isset($_POST['edit_btn'])){

        $product_id = $_POST['product_id'];
        $title =$_POST['title'];
        $description =$_POST['description'];
        $price =$_POST['price'];
        $category =$_POST['category'];
        $stmt=$conn->prepare("UPDATE product SET product_name=?, product_description=?, product_price=?, product_category=? WHERE product_id=?");
        $stmt->bind_param('ssdsi',$title,$description,$price,$category,$product_id);
       if( $stmt->execute()){
        header('location: products.php?edit_success_message=Product has been updated successfully');
       }else{
        header('location: products.php?edit_failure_message=Error occured , try again');
       }



       

    }else{
        header('location: products.php');
        exit;
    }

?>





<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Products</title>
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
                <ul class="nav flex-column">
                    <li class="nav-item"><a class="nav-link" href="index.php">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php">Orders</a></li>
                    <li class="nav-item"><a class="nav-link" href="products.php">Products</a></li>
                    <li class="nav-item"><a class="nav-link" href="add_product.php">Add New Products</a></li>
                </ul>
            </nav>
 



            <main class="col-md-9 col-sm-9 col-lg-10">
            <h2 class="mt-4">Edit Products</h2>
                <div class="table-responsive">

                    <div class="mx-auto container">

                        <form id="edit-form" method="POST" action="edit_product.php">

                       
                            
                            <?php foreach($products as $product){?>
                                
                                <input type="hidden" name="product_id" value="<?php echo $product['product_id'];?>"/>
                                    <div class="form-group mt-2">
                                        <label >Title</label>
                                        <input type="text" class="form-control" id="product_title" value="<?php echo $product['product_name'];?>" name="title" placeholder=" title" required/>
                                    </div>

                                    <div class="form-group mt-2">
                                        <label >Description</label>
                                        <input type="text" class="form-control" id="product_desc" value="<?php echo $product['product_description'];?>" name="description" placeholder="description" required/>
                                    </div>

                                    <div class="form-group mt-2">
                                        <label >Price</label>
                                        <input type="number" class="form-control" id="product_price" value="<?php echo $product['product_price'];?>" name="price" placeholder="Price" required/>
                                    </div>

                                    <div class="form-group mt-2">
                                        <label >Category </label>
                                        <select class="form_select" required name="category">
                                            <option value="Burger">Burger</option>
                                            <option value="Pizza">Pizza</option>
                                            <option value="special_deal">special_deal</option>
                                        </select>
                                    </div>
                            

                                    <div class="form-group">
                                        <input type="submit" value="Edit" name="edit_btn" class="btn" id="edit_btn" style="background-color: #fb774b;" required/>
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