<?php

include('layouts/header.php');

?>
<?php 


    include('server/connection.php');

    //return all products

    if(isset($_GET['page_no']) && $_GET['page_no'] != ""){// on va recuperer le numero de page depuis l'url puis en verifier si il est deja existe et non null  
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

    $offset = ($page_no-1) * $total_records_per_page; //Si vous êtes à la page 1, l'offset est (1-1) * 8 = 0, donc vous commencez à afficher depuis le premier produit.

    $previous_page = ($page_no-1);

    $next_page = ($page_no+1);

    $adjacents = "2"; // est généralement utilisé pour afficher un certain nombre de pages autour de la page actuelle dans la pagination, par exemple, afficher les 2 pages précédentes et suivantes.

    $total_no_per_page = ceil($total_records/$total_records_per_page); // sert à calculer le nombre total de pages nécessaires pour afficher tous les produits. ex: 23/8= 2.8 donc il faut 3 page pour afficher tous les produits

    //get all products

    $stmt2 = $conn->prepare("SELECT * FROM product LIMIT $offset,$total_records_per_page");

    $stmt2->execute();
    $products = $stmt2->get_result();

    ?>




    <!--burger-->
    <section id="featured" class="my-5 py-5">
        <div class="container  mt-5 py-5">
            <h3>Our Menu</h3>
            <hr>
            <b>here you can check out our tasty Fast Food </b>
        </div>
    </section>
    <div class="row mx-auto container">

         <?php while($row=$products->fetch_assoc()) {?>
        <div  class="product text-center col-lg-3 col-md-4 col-sm-6">
            <img width="200" height="200" class="img-fluid mb-3" src="assets/images/<?php  echo $row['product_image'];  ?>" />
            <div class="star">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
            </div>
            <h5 class="p-name"><?php  echo $row['product_name'];  ?></h5>
            <h4 class="p-price"><?php  echo $row['product_price'];  ?>DT</h4>
            <a href="single-product.php?product_id=<?php echo $row['product_id']; ?>"><button class="buy-btn">Order Now</button></a>
        </div>

    <?php   }?>    
        



        <nav aria-label ="Page navigation exemple" >
            <ul class="pagination mt-5 ">

                <li class="page-item <?php if($page_no<=1){echo 'disabled';}?>">
         <!--Si $page_no est 1, le lien pointe vers "#" (inutile car désactivé).
                Sinon, il renvoie vers la page précédente (?page_no= suivi du numéro de page précédent).-->
                    <a class="page-link" href="<?php if($page_no <= 1){ echo '#';}else{echo"?page_no=".$page_no-1;}?>">Previous</a>
                </li>


                <li class="page-item"><a class="page-link" href="?page_no=1">1</a></li>
                <li class="page-item"><a class="page-link" href="?page_no=2">2</a></li>
                <li class="page-item"><a class="page-link" href="?page_no=3">3</a></li>
                
                <?php if($page_no>=4){?>
                <li class="page-item"><a class="page-link" href="#">...</a></li>
                <li class="page-item"><a class="page-link" href="<?php echo "?page_no=".$page_no;?>"> <?php echo $page_no ?></a></li>
                <?php } ?>

                <li class="page-item <?php if($page_no>= $total_no_per_page){echo 'disabled';}?>">
                    <a class="page-link" href="<?php if($page_no >= $total_no_per_page){ echo '#';}else{echo"?page_no=".$page_no+1;} ?>">Next</a>
                </li>

            </ul>
        </nav>
    </div>
    </section>


    <?php

include('layouts/footer.php');

?>