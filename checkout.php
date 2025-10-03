<?php

include('layouts/header.php');

?>


<?php

if(!empty($_SESSION["cart"])) {

    //let user in


    //send user to home page
}else{
    header('location: index.php');
}

?>





  <!--check out-->
  <section class="my-5 py-5">
    <div class="container text-center mt-3 pt-5">
        <h2 >Check Out</h2>
        <hr class="mx-auto">
    </div>
    <div class="mx-autp container">
        <form id="checkout-form" method="POST" action="server/place_order.php">

        <p class="text-center" style="color: red;">
            <?php if(isset($_GET['message'])){  echo $_GET['message'];}?>
            <?php if(isset($_GET['message'])){ ?> 
            
                <a href="login.php" class="btn btn-primary">login</a>

            <?php } ?> 
        </p>
            <div class="form-group checkout-small-element">
                <label >name</label>
                <input type="text" class="form-control" id="checkout-name" name="name"placeholder=" Your name" required/>
            </div>

            <div class="form-group checkout-small-element">
                <label >Email</label>
                <input type="text" class="form-control" id="checkout-email" name="email"placeholder=" Your Email" required/>
            </div>

            <div class="form-group checkout-small-element">
                <label >Phone</label>
                <input type="tel" class="form-control" id="Checkout-phone" name="phone"placeholder=" Your Phone Number" required/>
            </div>

            <div class="form-group checkout-small-element">
                <label >City </label>
                <input type="text" class="form-control" id="checkout-city" name="city"placeholder="Your City" required/>
            </div>

            <div class="form-group checkout-large-element">
                <label >Address </label>
                <input type="text" class="form-control" id="checkout-addresse" name="address"placeholder="Your Address" required/>
            </div>


            <div class="form-group checkout-btn-container">
                <p>Total amount : <?php echo $_SESSION['total']; ?>DT</p>
                <input type="submit" class="btn" id="checkout-btn" name="place_order" value="place_order" required/>
            </div>

            
        </form>

    </div>
  </section>

  <?php

include('layouts/footer.php');

?>