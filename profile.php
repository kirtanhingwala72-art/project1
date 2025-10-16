<?php
    include_once("conn.php");
    
?>
<html lang="en">
<head>
		<meta name="viewport" content="width=device-width,initial-scale=1">
        <script type="text/javascript" src="Assets/bootstrap.min.js"></script>
		<link rel="stylesheet" type="text/css" href="Assets/bootstrap.min.css">
        <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
		<script src="jquery.min.js"></script>
	</head>
    <body ng-app="myApp">
        <!-- Navbar Section Start -->
        <header>
        <nav style="background-color: #DAD4B5;" class="text-dark p-3 d-flex justify-content-between">
            <div>
                <h3 class="mt-3 text-dark px-4"><i><i class="text-danger">Paris</i>Collection</i></h3>
            </div>
        </nav>
    </header>
    
        <!-- Navbar Section End -->
            <div class="row">
                <div class="col-md-3">
                <section class="bg-secondary position-absolute" style="width: 13rem; height: 100rem;">
                        <div class="text-center mt-5">
                            <a href="dashboard.php" style="line-height: 50px;" class="d-block text-decoration-none text-white fs-4">
                                <span style="font-size: 25px;">Dashboard</span>
                            </a>
                            <a href="category.php" style="line-height: 50px;" class="d-block text-decoration-none text-white fs-4">
                                <span style="font-size: 25px;">Category</span>
                            </a>
                            <a href="products.php" style="line-height: 50px;" class="d-block text-decoration-none text-white fs-4">
                                <span style="font-size: 25px;">Products</span>
                            </a>
                            <a href="users.php" style="line-height: 50px;" class="d-block text-decoration-none text-white fs-4">
                                <span style="font-size: 25px;">View Users</span>
                            </a>
                            <a href="profile.php" style="line-height: 50px;" class="d-block text-decoration-none text-white fs-4">
                                <span style="font-size: 25px;">Profile</span>
                            </a>
                        </div>
                    </section>
                </div>
                <div class="col-md-9">
                   <h1 class="pt-3 pb-2">--Admin Profile--</h1>
                   <div class="row justify-content-around align-items-center d-flex">
                        <div class="col-md-6">
                            <img src="images/paris1.jpg" width="80%" class="object-fit-cover">
                        </div>
                        <div class="col-md-6">
                            <label class="fs-3 fw-bold">Name:</label>
                            <span class="fs-4">Vrushal</span><br>

                            <label class="fs-3 fw-bold">Email:</label>
                            <span class="fs-4">Vrushal@gmail.com</span><br>

                            <label class="fs-3 fw-bold">Contact:</label>
                            <span class="fs-4">9601975789</span><br>
                        </div>
                   </div>
                </div>
                <div class="col-md-2"></div>
            </div>
    </body>
</html>