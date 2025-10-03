<?php

session_start();


?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fast FOOD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="assets/css/style.css" />
</head>

<body>
    <!--nav bar-->
    <nav class="navbar navbar-expand-lg navbar-light bg-white py-3 fixed-top">
        <div class="container">
            <a href="index.php"><img class="logo" src="assets/images/logo.jpg"></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse nav-buttons" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">

                    <li class="nav-item">
                        <b><a class="nav-link" href="index.php">Home</a></b>
                    </li>

                    <li class="nav-item">
                        <b><a class="nav-link" href="About.php">About Us</a></b>
                    </li>

                    <li class="nav-item">
                        <b><a class="nav-link" href="menu.php">Menu</a></b>
                    </li>

                    <li class="nav-item">
                        <b><a class="nav-link" href="contact.php">Contact Us</a></b>
                    </li>

                    <li class="nav-item">
                        <a href="cart.php">
                            <i class="fa-solid fa-bag-shopping">
                                <?php if(isset($_SESSION['quantite']) && $_SESSION['quantite'] != 0) {?>
                                 <span class="cart-quantite"><?php echo $_SESSION['quantite']; ?></span>
                                <?php }?>
                            </i>
                        </a>
                        <a href="account.php"> <i class="fa-solid fa-user"></i></a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
