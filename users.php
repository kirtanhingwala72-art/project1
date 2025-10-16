<?php
    include_once("conn.php");
	
	$res=mysqli_query($con,"select * from tbluser");

    if(isset($_REQUEST['btnsearch']))
    {
        $sname=$_REQUEST['txtsname'];

        mysqli_query($con,"select * from tbluser where username like '%$sname%'") or die("cannot serach"); 
    }
?>  
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Document</title>
        <link rel="stylesheet" href="assets/bootstrap.min.css">
        <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
        <!--<script src="assets/angular.min.js"></script>
        <script src="assets/angular-route.min.js"></script>-->
    </head>
    <body>
        <!-- Navbar section Start -->
        <nav style="background-color: #DAD4B5;" class="text-dark p-3 d-flex justify-content-between">
            <div>
                <h3>
                    <h3 class="mt-3 text-dark px-4"><i><i class="text-danger">Paris</i>Collection</i></h3>
                </h3>
            </div>
        </nav>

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
                
                <table class="container table table-responsive table-hover">
                    <tr>
                        <th>USER ID</th>
                        <th>USER NAME</th>
                        <th>PASSWORD</th>
                        <th>Email Id</th>
                        <th>GENDER</th>
                        <th>HOBBIES</th>
                    </tr>
                    <tr>
                    <?php
					while($x=mysqli_fetch_array($res))
					{
				    ?>
					<tr>
						<td><?php echo $x['userid']?></td>
						<td><?php echo $x['username']?></td>
						<td><?php echo $x['password']?></td>
						<td><?php echo $x['email']?></td>
						<td><?php echo $x['gender']?></td>
                        <td><?php echo $x['hobbies']?></td>
					</tr>
				    <?php
					}
                    ?>
                    </tr>
                </table>
               
                <?php include_once('footer.php')?>
                </div>
            </div> 
    </body>
</html>