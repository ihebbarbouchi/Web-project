<?php

include('layouts/header.php');

?>

<?php

include('server/connection.php');

    if(isset($_GET['product_id'])){
        $stmt = $conn->prepare("SELECT * FROM product WHERE product_id =?");

        $stmt->bind_param("i", $_GET["product_id"]);

        $stmt->execute();

        $product = $stmt->get_result();

    }else{
        header('location: index.php');
    }
?>

    <section class="single-product my-5 pt-5">
        <div class="row mt-5">
            <?php while($row = $product->fetch_assoc()){?><!--pour parcourir les résultats d'une requête SQL exécutée avec MySQLi-->
           
                
                <div class="col-lg-5 col-md-6 col-sm-12">
                <img class="img-fluid w-75 mx-5 pb-1" src="assets/images/<?php echo $row['product_image'];?>" id="mainImg"/>
                <div class="small-img-group">
                    <div class="small-img-col">
                        <img src="assets/images/<?php echo $row['product_image'];?>" width="100%" class="small-img"/>
                    </div>
                    <div class="small-img-col">
                        <img src="assets/images/<?php echo $row['product_image2'];?>" width="100%" class="small-img"/>
                    </div>
                    <div class="small-img-col">
                        <img src="assets/images/<?php echo $row['product_image3'];?>" width="100%" class="small-img"/>
                    </div>
                    <div class="small-img-col">
                        <img src="assets/images/<?php echo $row['product_image4'];?>" width="100%" class="small-img"/>
                    </div>
                </div>
            </div>
           

            <div class=" spa col-lg-6 col-md-12 col-12" >
                <h3 class="py-3"> <?php echo $row['product_name'];?> </h3>
                <h2 class="mb-3"><?php echo $row['product_price'];?>DT</h2>
                
                <form  method="POST" action="cart.php">

                <input type="hidden" name="product_id" value="<?php echo $row['product_id'];?>" />
                    <input type="hidden" name="product_image" value="<?php echo $row['product_image'];?>" />
                    <input type="hidden" name="product_name" value="<?php echo $row['product_name'];?>" />
                    <input type="hidden" name="product_price" value="<?php echo $row['product_price'];?>" />
                    <button class="buy-btn" type="submit" name="order_now">ORDER NOW</button>

                </form>
                
                <h4 class="mt-3 mb-3">Burger detail</h4>
                <span>A perfectly stacked cheeseburger</span><br>
                <span>with a pink sauce drizzling down,</span><br>
                <span> ready to satisfy any cravings.</span>
            </div>

            
            <?php } ?>
        </div>
    </section>



    <!--realated product-->
    <section id="realated-product" class="my-5 pb-5">
        <div class="container text-center mt-5 py-5">
            <h2><b>other <span> Burgers</span></b></h2>
            <hr class="mx-auto">
            <b> other ITEMS</b>
        </div>
        <div class="row mx-auto container-fluid">
            <div class="product text-center col-lg-3 col-md-4 col-sm-6">
                <img class="img-fluid mb-3" src="assets/images/brand1.jpg" />
                <div class="star">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                </div>
                <h5 class="p-name">Crunch GrillHouse</h5>
                <h4 class="p-price">15T</h4>
                <button class="buy-btn">Order Now</button>
            </div>

            <div class="product text-center col-lg-3 col-md-4 col-sm-6">
                <img class="img-fluid mb-3" src="assets/images/dmb.jpg" />
                <div class="star">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                </div>
                <h5 class="p-name">Sizzle Snap Burger</h5>
                <h4 class="p-price">15DT</h4>
                <button class="buy-btn">Order Now</button>

            </div>

            <div class="product text-center col-lg-3 col-md-4 col-sm-6">
                <img class="img-fluid mb-3" src="assets/images/cb.jpg" />
                <div class="star">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                </div>
                <h5 class="p-name"> Snap Burgers</h5>
                <h4 class="p-price">15DT</h4>
                <button class="buy-btn">Order Now</button>

            </div>
            <div class="product text-center col-lg-3 col-md-4 col-sm-6">
                <img class="img-fluid mb-3" src="assets/images/dcb.jpg" />
                <div class="star">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                </div>
                <h5 class="p-name">Tasty Thump Burgers</h5>
                <h4 class="p-price">15DT</h4>
                <button class="buy-btn">Order Now</button>

            </div>
        </div>
    </section>




    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4"
        crossorigin="anonymous"></script>

    <script>
        var mainImg = document.getElementById("mainImg");
        var smallImg=document.getElementsByClassName("small-img");

        for(let i=0; i<4; i++){
            smallImg[i].onclick = function(){
            mainImg.src = smallImg[i].src;
        }
        }
        
    </script>

<?php

    include('layouts/footer.php');

?>