<?php
    include_once("conn.php");

    if(isset($_REQUEST['btnadd'])){
        $catid=$_REQUEST['txtcatid'];
        $catname=$_REQUEST['txtcatname'];
        mysqli_query($con,"insert into tblcat values(null,'$catname')") or die("cannot insert category");

    }
    if(isset($_REQUEST['btnupd']))
    {
        $catid=$_REQUEST['txtcatid'];
        $catname=$_REQUEST['txtcatname'];
        mysqli_query($con,"update tblcat set categoryname='$catname' where categoryid='$catid'") or die("cannot update record");
    }
    if(isset($_REQUEST['btndel']))
    {
        $catid=$_REQUEST['txtcatid'];
        $catname=$_REQUEST['txtcatname'];
        mysqli_query($con,"delete from tblcat where categoryid='$catid'") or die("cannot delete");
    }
    
    $qry=mysqli_query($con,"select * from tblcat");
	if (isset($_REQUEST["btnCart"]))
    {
		$uid=$_SESSION["uid"];
		$id=$_REQUEST["pid"];
		$date=date('Y-m-d');

		mysqli_query($con,"insert into tblorder values('null','$id','$date','$uid')");
	}
?>



<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Admin Category</title>
        <link rel="stylesheet" href="assets/bootstrap.min.css">
        <script src="assets/angular.min.js"></script>
        <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
        <script src="assets/angular-route.min.js"></script>
    </head>
    <body ng-app="myApp">
        <!-- Navbar section Start -->
        <nav style="background-color: #DAD4B5;" class="text-dark p-3 d-flex justify-content-between">
            <div>
                <h3 class="mt-3 text-dark px-4"><i><i class="text-danger">Paris</i>Collection</i></h3>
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
                
                    <form class="border border-success p-4 mt-5" method="post" enctype="multipart/form-data">
                        <h1 class="text-center">Category's</h1>
                        <div class="mb-6 p-4">
                            <label class="fs-4 mb-3">Enter CategoryID:</label>
                            <input type="text" class="form-control" name="txtcatid">
                            <label class="fs-4 mb-3">Enter CategoryName:</label>
                            <input type="text" class="form-control" name="txtcatname">
                        </div>
                        <div class="d-flex justify-content-evenly gap-2">
                            <input type="submit" value="INSERT" class="w-25 btn btn-dark" name="btnadd">&nbsp&nbsp&nbsp
                            <input type="submit" value="UPDATE" class="w-25 btn btn-dark" name="btnupd">&nbsp&nbsp&nbsp
                            <input type="submit" value="DELETE" class="w-25 btn btn-dark" name="btndel">&nbsp&nbsp&nbsp
                        </div>

                    </form>

                    <table style="background-color: #DAD4B5;" class="container-fluid table table bordered table responsive table hover text-dark" >
                        <h1 align="center" style="color:ornage;">Category Lists</h1>
                        <tr>
                            <th>CategoryID</th>
                            <th>CategoryName</th>
                        <?php
                        
                            while($x=mysqli_fetch_array($qry))
                            {
                        ?>
                            <tr>
                                <td><?php echo $x['categoryid'] ?></td>
                                <td><?php echo $x['categoryname'] ?></td>
                            </tr>
                        <?php
                            }
                        ?>
                    </table>

                    <?php include_once('footer.php')?>
                </div>
            </div> 
    </body>
</html>