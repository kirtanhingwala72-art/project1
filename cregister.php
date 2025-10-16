<?php
include_once("conn.php");
if(isset($_REQUEST['BtnReg']))
{
	$uname=$_REQUEST['txtuname'];
	$pwd=$_REQUEST['txtpwd'];
	$mail=$_REQUEST['txtemail'];
	$gen=$_REQUEST['gender'];
	$hbb=implode(",",$_REQUEST['hbb']);
	$qry="insert into tbluser values(null,'$uname','$pwd','$mail','$gen','$hbb')";
	$x=mysqli_query($con,$qry) or die($qry);
}
?>

<html>
	<head>
		<title>Register Page</title>
		<meta charset="utf-8">
        <meta name="viewport" content="width=device-width,initial-scale=1">
        <link rel="stylesheet" type="text/css" href="Assets/bootstrap.min.css">
        <link rel="stylesheet" type="text/css" href="Assets/bootstrap.min.js">
        <link href="Assets/bootstrap.min.css" rel="stylesheet">
        <link href="https://getbootstrap.com/docs/5.2/assets/css/docs.css" rel="stylesheet">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
	</head>

	<body>
		<form method="post">
			<div class="container mt-5">
			<table align="center" class="table table-border">
				<h2 class="text-center">--:Register Here:--</h2>
				<tr>
					<td>Enter Username</td>
					<td>
						<input type="text" name="txtuname" class="form-control">
					</td>
				</tr>
				<tr>
					<td>Enter Password</td>
					<td>
						<input type="password" name="txtpwd" class="form-control">
					</td>
				</tr>
				<tr>
					<td>Enter Email</td>
					<td>
						<input type="text" name="txtemail" class="form-control">
					</td>
				</tr>
				<tr>
					<td>Select Gender</td>
					<td>
						Male<input type="radio" value="Male" name="gender" >
						Female<input type="radio" value="Female" name="gender">
					</td>
				</tr>
				<tr>
					<td>Select Hobbies</td>
					<td>
						Cricket<input type="checkbox" value="Cricket" name="hbb[]" class="form-checked-input">
						Vollyball<input type="checkbox" value="Vollyball" name="hbb[]" class="form-checked-input">
						Hockey<input type="checkbox" value="Hockey" name="hbb[]" class="form-checked-input">
						Football<input type="checkbox" value="Football" name="hbb[]" class="form-checked-input">
					</td>
				</tr>
				<tr>
					<td colspan="2">
						<input type="submit" value="Register" name="BtnReg" class="btn btn-outline-danger">
					</td>
				</tr>
			</table>
			</div>
			<?php
			if(isset($x))
			{
				if($x>0)
				{
			?>
					<p align="center">Registered Successfully..<a href="clogin.php"> Go To Login </a></p>
			<?php	
				}
			}
			?>
		</form>
	</body>
</html>