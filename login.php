<?php

include('layouts/header.php');

?>

<?php

session_start();

include('server/connection.php');

if(isset($_SESSION['logged_in'])){

    header('location: account.php');
    exit();
}

if(isset($_POST['login_btn'])){

    $email = $_POST['email'];
    $password =md5($_POST['password']);

    $stmt = $conn->prepare("SELECT * FROM users WHERE user_email = ? AND user_password = ? LIMIT 1");

    $stmt->bind_param("ss", $email,$password);

    if($stmt->execute()){

        $stmt->bind_result($user_id,$user_name,$user_email,$user_password);  // Associe les colonnes de la requette SQL à des variables PHP.
       
        $stmt->store_result();// stocke les résultats en mémoire, ce qui permet d'utiliser num_rows() et fetch() pour traiter les données.

        if($stmt->num_rows() == 1){
            $row = $stmt->fetch() ;

            $_SESSION['user_id'] = $user_id;
            $_SESSION['user_name'] = $user_name;
            $_SESSION['user_email'] = $user_email;
            $_SESSION['logged_in'] = true;
            header('location: account.php?message=logged in successfully');

        }else{
            header('location: login.php?error=could not verify your account');
        }


    }else{
        //error
        header('location: login.php?error=something went wrong');
    }
}
?>

 
 <!--login-->
  <section class="my-5 py-5">
    <div class="container text-center mt-3 pt-5">
        <h2 class="form-weight-bold">Login</h2>
        <hr class="mx-auto">
    </div>
    <div class="mx-autp container">
        <form id="login-form" method="POST" action="login.php">
        <p style="color : red;" class="text-center"><?php if(isset($_GET['error'])){ echo $_GET['error'];} ?></p>

            <div class="form-group">
                <label >Email</label>
                <input type="text" class="form-control" id="login-email" name="email"placeholder=" Your Email" required/>
            </div>

            <div class="form-group">
                <label >Password</label>
                <input type="password" class="form-control" id="login-password" name="password"placeholder=" Your Password" required/>
            </div>

            <div class="form-group">
                <input type="submit" class="btn" id="login-btn" name="login_btn" value="Login" required/>
            </div>

            <div class="form-group">
               <a id="register-url" class="btn" href="register.php">Don't have account? Register</a>
            </div>
        </form>

    </div>
  </section>

 
  <?php

include('layouts/footer.php');

?>