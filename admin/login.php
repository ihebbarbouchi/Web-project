<?php



session_start();

include('../server/connection.php');

if(isset($_SESSION['admin_logged_in'])){

    header('location: index.php');
    exit();
}

if(isset($_POST['login_btn'])){

    $email = $_POST['email'];
    $password =md5($_POST['password']);

    $stmt = $conn->prepare("SELECT * FROM admins WHERE admin_email = ? AND admin_password = ? ");

    $stmt->bind_param("ss", $email,$password);

    if($stmt->execute()){
        $stmt->bind_result($admin_id,$admin_name,$admin_email,$admin_password); //vous pouvez utiliser bind_result() pour associer les colonnes du résultat à des variables PHP.
        $stmt->store_result();

        if($stmt->num_rows() == 1){
            $row = $stmt->fetch() ;

            $_SESSION['admin_id'] = $admin_id;
            $_SESSION['admin_name'] = $admin_name;
            $_SESSION['admin_email'] = $admin_email;
            $_SESSION['admin_logged_in'] = true;
            header('location: index.php?message=logged in successfully');

        }else{
            header('location: login.php?error=could not verify your account');
        }


    }else{
        //error
        header('location: login.php?error=something went wrong');
    }
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        
        #admin-login-form input{
        width: 50%;
        margin: 7px auto;
    }
        #admin-login-form #login-btn{
        background-color: #fb744b;
        color: #fff;
    }
        #admin-login-form #register-url{
        color:#fb744b;
    }
    </style>


    
    </head>
<body>
    <header class="navbar navbar-dark sticky-top bg-dark flex-md-nowrap p-0 shadow">
    <a class="navbar-brand col-md-3 col-lg-2 me-0 px-3" href="index.php">Burger</a>
    </header>


<section class="my-5 py-5">
    <div class="container text-center ">
        <h2 class="form-weight-bold">Login</h2>
        <hr class="mx-auto">
    </div>
    <div class=" container">
    <form id="admin-login-form" method="POST" action="login.php">
            <div class="form-group text-center">
                <label >Email</label>
                <input type="text" class="form-control" id="login-email" name="email"placeholder=" Your Email" required/>
            </div>

            <div class="form-group text-center">
                <label >Password</label>
                <input type="password" class="form-control" id="login-password" name="password"placeholder=" Your Password" required/>
            </div>

            <div class="form-group text-center">
                <input type="submit" class="btn" id="login-btn" name="login_btn" value="Login" required/>
            </div>
        
    </form>
    </div>
    </section>
   
        



    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
</body>
</html>