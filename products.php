<?php
	include_once("conn.php");
    
	if(isset($_REQUEST['btnadd']))
	{
		$title=$_REQUEST['txttitle'];
		$mrp=$_REQUEST['txtmrp'];
		$price=$_REQUEST['txtp'];
		$size=$_REQUEST['txts'];
		$desc=$_REQUEST['txtdes'];
		$catid=$_REQUEST['txtcid'];
		$image=$_FILES['fup']['name'];

		copy($_FILES['fup']['tmp_name'],'images/'.$image) or die("cannot insert image");

		mysqli_query($con,"insert into tblpro values(null,'$title','$mrp','$price','$size','$catid','$desc','$image')") or die("cannot insert");
	}

    if(isset($_REQUEST['btnupd']))
	{
        $pid=$_REQUEST['txtpid'];
		$title=$_REQUEST['txttitle'];
		$mrp=$_REQUEST['txtmrp'];
		$price=$_REQUEST['txtp'];
        $size=$_REQUEST['txts'];
		$desc=$_REQUEST['txtdes'];
		$catid=$_REQUEST['txtcid'];
		$image=$_FILES['fup']['name'];
        $pid=$_REQUEST['txtpid'];

		copy($_FILES['fup']['tmp_name'],'images/'.$image) or die("cannot update");

		mysqli_query($con,"update tblpro set title='$title',mrp='$mrp',price='$price',size='$size',categoryid='$catid',des='$desc',img='$image' where productid='$pid'") ;
    }
    if(isset($_REQUEST['btndel']))
	{
		$title=$_REQUEST['txttitle'];
		$mrp=$_REQUEST['txtmrp'];
		$price=$_REQUEST['txtp'];
        $size=$_REQUEST['txts'];
		$desc=$_REQUEST['txtdes'];
		$catid=$_REQUEST['txtcid'];
		$image=$_FILES['fup']['name'];
        $pid=$_REQUEST['txtpid'];

		mysqli_query($con,"delete from tblpro where productid='$pid'") or die("cannot insert");
	}

    $qry=mysqli_query($con,"select * from tblpro p,tblcat c where p.categoryid=c.categoryid");
	if (isset($_REQUEST["btnCart"]))
    {
		$uid=$_SESSION["uid"];
		$id=$_REQUEST["pid"];
		$date=date('Y-m-d');

		mysqli_query($con,"insert into tblorder values('null','$id','$date','$uid')");
		header("location:orders.php");
	}
    $cat=mysqli_query($con,"select * from tblcat");
?>


<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Product</title>
    <link rel="stylesheet" href="assets/bootstrap.min.css" type="text/css"> 
    <script src="assets/angular.min.js"></script>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <script src="assets/angular-route.min.js"></script>
</head>
<body>

     <!-- Navbar section Start -->
     <nav style="background-color: #DAD4B5;" class="text-dark p-3 d-flex justify-content-between">
            <div>
                <h3 class="mt-3 text-dark px-4"><i><i class="text-danger">Paris</i>Collection</i></h3>
            </div>
        </nav>
        

        <div class="row">
            <div class="col-md-4">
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
            <div class="col-md-6">
                <form class="border border-success p-4 mt-5" method="post" enctype="multipart/form-data">
                    <h3 class="text-center">Product's</h3>
                    <div class="mb-3">
                        <label class="fs-4 mb-3">Product ID:-</label>
                         <input type="text" class="form-control" name="txtpid" id="">
                      </div>
                     <div class="mb-3">
                        <label class="fs-4 mb-3">Title:-</label>
                        <input type="text" class="form-control" name="txttitle" id="">
                      </div>
                     <div class="mb-3">
                         <label class="fs-4 mb-3">MRP:-</label>
                         <input type="text" class="form-control" name="txtmrp" id="">
                     </div>
                    <div class="mb-3">
                            <label class="fs-4 mb-3">Price:-</label>
                            <input type="text" class="form-control" name="txtp" id="">
                    </div>
                    <div class="mb-3">
                            <label class="fs-4 mb-3">size:-</label>
                            <input type="text" class="form-control" name="txts" id="">
                    </div>
                    <div class="mb-3">
                            <label class="fs-4 mb-3">Categroy </label>
                            <select name="txtcid" class="form-control">
                                <?php
                                    while($c=mysqli_fetch_array($cat))
                                    {
                                ?>
                                    <option  value="<?php echo $c['categoryid'] ?>"><?php echo $c['categoryname'] ?></option>
                                <?php
                                    }
                                ?>
                            </select>
                    </div>
                    
                    <div class="mb-3">
                            <label class="fs-4 mb-3">Description:-</label>
                            <input type="text" class="form-control" name="txtdes" id="">
                    </div>

                    <div class="mb-3">
                            <label class="fs-4 mb-3">Image:-</label>
                            <input type="file" class="form-control" name="fup" id="">
                    </div>

                    <div class="d-flex justify-content-evenly">
                            <input type="submit" value="INSERT" class="w-25 btn btn-dark" name="btnadd">&nbsp&nbsp&nbsp
                            <input type="submit" value="UPDATE" class="w-25 btn btn-dark" name="btnupd">&nbsp&nbsp&nbsp
                            <input type="submit" value="DELETE" class="w-25 btn btn-dark" name="btndel">&nbsp&nbsp&nbsp
                    </div>
                </form>

                <table style="background-color: #DAD4B5;" class="container-fluid table table bordered table responsive table hover text-dark" >
                        <h1 align="center" style="color:ornage;">Products Lists</h1>
                        <tr>
                            <th>ProductID</th>
                            <th>Title</th>
                            <th>MRP</th>
                            <th>Price</th>
                            <th>Size</th>
                            <th>CategoryID</th>
                            <th>Description</th>
                            <th>IMG</th>
                        </tr>
                        <?php
                        
                            while($x=mysqli_fetch_array($qry))
                            {
                        ?>
                            <tr>
                                <td><?php echo $x['productid'] ?></td>
                                <td><?php echo $x['title'] ?></td>
                                <td><?php echo $x['mrp'] ?></td>
                                <td><?php echo $x['price'] ?></td>
                                <td><?php echo $x['size'] ?></td>
                                <td><?php echo $x['categoryid'] ?></td>
                                <td><?php echo $x['des'] ?></td>
                                <td>
                                    <img height="150px" src="images/<?php echo $x['img']?>">
                                </td>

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