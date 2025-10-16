<?php
    include_once("conn.php");
    $id = $_SESSION['uid'];

    // $res = mysqli_query($con, "select * from tblorder o,tblpro p,tbluser u where o.productid=p.productid and o.userid=u.userid and o.userid=$id");
    $cunt = mysqli_query($con, "select sum(p.price) as totalPrice from tblorder o,tblpro p,tbluser u where o.productid=p.productid and o.userid=u.userid and o.userid=$id");
    if (isset($_REQUEST['did'])) {
        $did = $_REQUEST['did'];
        $qry = "delete from tblorder where orderid=$did";

        mysqli_query($con, $qry);
    }
    $res = mysqli_query($con, "select * from tblorder o,tblpro p,tbluser u where o.productid=p.productid and o.userid=u.userid and o.userid=$id");
?>

<!DOCTYPE html>
<html>

    <head>
           <?php include "topscript.php" ?>
    </head>

    <body>
        <?php include "nav.php"?>       

        <div class="mt-5" align="center" style="color:black;/*#707478*/;font-family: serif;">
            <h2>Your Orders</h2>
        </div>
        <div class="container w-100 h-100">
            <div class="row p-3">
                <table border="1" style="max-width:1000px" cellpadding="5px" cellspacing="5px" class="container table table-light table-hover mt-5">
                    <tr>
                        <th>Order Id</th>
                        <th>product Name</th>
                        <th>product Image</th>
                        <th>Product Price</th>
                        <th>product size</th>
                        <th>Order Date</th>
                        <th>Operations</th>
                    </tr>

                    <?php
                    while ($x = mysqli_fetch_array($res)) {
                        ?>
                        <tr>
                            <td><?= $x['orderid'] ?></td>
                            <td><?= $x['title'] ?></td>

                            <td><img height="100px" width="100px" src="images/<?= $x['img'] ?>"
                                    style="background-size:cover;object-fit:cover;" alt="">
                            </td>
                            <td><?= $x['price'] ?></td>
                            <td><?= $x['selected_size'] ?></td>
                            <td><?= $x['orderdate'] ?></td>
                            <td>
                                <form method="post">
                                    <input type="hidden" name="did" value="<?= $x['orderid'] ?>">
                                    <input type="submit" class="btn btn-dark" value="Delete" name="btnDel" />
                                </form>
                            </td>
                        </tr>
                        <?php
                    }
                    ?>
                    <tr>
                        <td colspan="3" class="text-center" style="font-size:30px">Total Price</td>

                        <?php
                        while ($y = mysqli_fetch_array($cunt)) {
                            ?>
                            <td colspan="3" class="text-center" style="font-size:30px"><?= $y['totalPrice'] ?></td>
                            <?php
                        }
                        ?>
                    </tr>
                </table>
            </div>
        </div>
        
        <?php include "footer.php" ?>   

    </body>

</html>