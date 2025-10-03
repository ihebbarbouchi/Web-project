<?php

    include('layouts/header.php');

?>



    <!-- home page-->
    <section id="home">
        <div class="container">
            <h5>START FROM 9DT </h5>
            <h1><span>Tasty</span> Burger! </h1>
            <p>Burger offers the best Fast Food for the most affordable prices</p>
            <button>ORDER NOW</button>
        </div>
    </section>



    

    <!--featured-->
    <section id="featured" class="my-5 pb-5">
        <div class="container text-center mt-5 py-5">
            <h2><b>Our <span> Popular Items</span></b></h2>
            <hr class="mx-auto">
            <b> specials ITEMS</b>
        </div>
        <div class="row mx-auto container-fluid">

        <?php include('server/get_populaire_product.php'); ?>

    <!-- fetch_assoc(): est utilise pour recuprer une seule ligne de resultats sous
         forme de tableau associatif(clé-valeur)-->
        <?php while($row= $populaire_product->fetch_assoc()){ ?>

            <div class="product text-center col-lg-3 col-md-4 col-sm-6">
                <img class="img-fluid mb-3" src="assets/images/<?php echo $row['product_image']; ?>" />
                <div class="star">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                </div>
                <h5 class="p-name"><?php echo $row['product_name']; ?></h5>
                <h4 class="p-price"><?php echo $row['product_price']; ?>DT</h4>
                <!--Ajoute product_id dans l'URL sous la forme d'un paramètre GET (?product_id=...)-->
                <a href="single-product.php?product_id=<?php echo $row['product_id']; ?>"><button class="buy-btn">Order Now</button></a>
            </div>

            <?php }?>
        </div>
    </section>



    <!--banner-->
    <section id="banner">
        <div class="container">
            <h5>In this website, you can savor the most delicious </h5>
            <h5> burgers,crafted to perfection just for you!</h5><br>
            <h1></h1>
            <button class="text-uppercase" ><a  href="menu.php">order now</a></button>
        </div>
    </section>

    <!--special_deal nugets and burgers-->
    <section id="featured" class="my-5 py-5">
        <div class="container  mt-5 py-5">
            <h3>Our <span>Special Deals</span> </h3>
            <hr >
            <b>here you can check out our Special Deals </b>
        </div>
        <div class="row mx-auto container-fluid">
        
        <?php include('server/get_special_deal.php'); ?>

        <?php while($row=$special_deal->fetch_assoc()){
    
        ?>
            <div class="product text-center col-lg-3  col-md-4 col-sm-6">
                <img class="img-fluid mb-3" src="assets/images/<?php echo $row['product_image'];?>" />
                <div class="star">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                </div>
                <h5 class="p-name"><?php echo $row['product_name'];?></h5>
                <h4 class="p-price"><?php echo $row['product_price'];?>DT</h4>
                <a href="single-product.php?product_id=<?php echo $row['product_id']; ?>"><button class="buy-btn">Order Now</button></a>
            </div>
    
          <?php }?>  
        </div>
    </section>
    

    <!--pub-->
    <div class="container my-5">
        <div class="row align-items-center">
            <div class="col-md-8">
                <div class="row text-center">
                    <div class="col-lg-3 col-md-6 col-sm-12 mb-4 ">
                        <h1 >500+</h1>
                        <p>Order was Delivered</p>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-12 mb-4 ">
                        <h1>4.9</h1>
                        <p>Our Google Score</p>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-12 mb-4 ">
                        <h1 >200+</h1>
                        <p>Natural Product we use</p>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-12 mb-4 ">
                        <h1 >60+</h1>
                        <p>Receipts we have</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 text-center">
                <div class="image">
                    <img src="assets/images/bbf.jpg" alt="Burger and Fries" class="img-fluid">
                </div>
            </div>
        </div>
    </div>

    <!--team-->
     <section id="featured" class="my-5 py-5">
        <div class="container  mt-5 py-5">
            <h3>Our Dynamic<span style="color: coral;"> Fast Food Team</span></h3>
            <hr >
            <b>Burger Team</b>
        </div>

        <div class="row mx-auto container-fluid">
            <div class="t text-center col-lg-3 col-md-4 col-sm-6">
                <img class="img-fluid mb-3" src="assets/images/t1.jpg" />
                <h4 class="p-name">Sarah Johnson</h4>
                <p>Waiter</p>
            </div>

            <div class="t text-center col-lg-3 col-md-4 col-sm-6">
                <img class="img-fluid mb-3" src="assets/images/t2.jpg" />
                <h4 class="p-name"> Ethan Rodriguez</h4>
                <p>Head Chef</p>
            </div>

            <div class="t text-center col-lg-3 col-md-4 col-sm-6">
                <img class="img-fluid mb-3" src="assets/images/t3.jpg" />
                <h4 class="p-name">Emily Brooks</h4>
                <p>Head Chef</p>
            </div>

            <div class="t text-center col-lg-3 col-md-4 col-sm-6">
                <img class="img-fluid mb-3" src="assets/images/t4.jpg" />
                <h4 class="p-name">Megan Robinson</h4> 
                <p>waiter</p>
            </div>
        </div>
    </section>

    <!--review-->
    <div class="testimonial-section">
        <div class="testimonial-header">
          <p>— RAVE REVIEWS HERE</p>
          <h1>What Our Customers Say</h1>
          <p>Discover why everyone loves our fast food! Fresh ingredients, incredible flavors, and service with a smile.</p>
        </div>
      
        <div class="testimonial-grid">
          <div class="testimonial-card">
            <div class="testimonial-image">
              <img src="assets/images/cu1.jpg" alt="Customer 1">
            </div>
            <div class="testimonial-text">
              <p>"The burgers here are out of this world! Juicy, flavorful, and cooked to perfection every single time."</p>
              <p><strong>Sarah Johnson | Customer</strong></p>
            </div>
          </div>
      
          <div class="testimonial-card">
            <div class="testimonial-image">
              <img src="assets/images/cu2.jpg" alt="Customer 2">
            </div>
            <div class="testimonial-text">
              <p>"Amazing food and fantastic service! I always recommend this place to my friends and family."</p>
              <p><strong>Michael Smith | Customer</strong></p>
            </div>
          </div>
      
          <div class="testimonial-card">
            <div class="testimonial-image">
              <img src="assets/images/cu3.jpg" alt="Customer 3">
            </div>
            <div class="testimonial-text">
              <p>"Burger the best restaurant in town. The attention to detail and flavor is incredible."</p>
              <p><strong> Mike Davis  | Customer</strong></p>
            </div>
          </div>
        </div>
      </div>
      
      <?php

include('layouts/footer.php');

?>