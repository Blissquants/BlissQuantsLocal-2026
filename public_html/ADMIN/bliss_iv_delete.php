<?php
include("admin_header.php");
//ob_start(); 

require '../db_connect.php';
require '../db_connect_server.php';
if (isset($_SESSION['leader'])) {
    $leader_logged = $_SESSION['leader'];
   // echo $leader_logged;
    IF ($leader_logged == 'Admin' || $leader_logged == 'Vineet') {
        $date_today= date('Y-m-d');
if (isset($_POST['delete_iv'])) {
    echo "Gvzxdfg".$_POST['delete_date']."tgfd";
    if (isset($_POST['delete_date']) || $_POST['delete_date'] == "") {
        $date = $_POST['delete_date'];
        $rs = mysqli_query($con, "delete from `iv` where Time = '$date' "); //insert data
        $rs = mysqli_query($con_server, "delete from `iv` where Time = '$date' "); //insert data
    } else {
        $rs = mysqli_query($con, "delete from `iv` where 1 "); //insert data
        $rs = mysqli_query($con_server, "delete from `iv` where 1 "); //insert data
    }
}
if (isset($_POST['delete_iv2'])) {
    echo "iv2 deleted".$_POST['iv2_delete_date'];
    if (isset($_POST['iv2_delete_date']) || $_POST['iv2_delete_date'] == "") {
        $date = $_POST['iv2_delete_date'];
        $rs = mysqli_query($con, "delete from `iv2` where Time = '$date' "); //insert data
        $rs = mysqli_query($con_server, "delete from `iv2` where Time = '$date' "); //insert data
    } else {
        $rs = mysqli_query($con, "delete from `iv2` where 1 "); //insert data
        $rs = mysqli_query($con_server, "delete from `iv2` where 1 "); //insert data
    }
}
if (isset($_POST['delete_iv3'])) {
    echo "iv3 deleted".$_POST['iv3_delete_date'];
    if (isset($_POST['iv3_delete_date']) || $_POST['iv3_delete_date'] == "") {
        $date = $_POST['iv3_delete_date'];
        $rs = mysqli_query($con, "delete from `iv3` where Time = '$date' "); //insert data
        $rs = mysqli_query($con_server, "delete from `iv3` where Time = '$date' "); //insert data
    } else {
        $rs = mysqli_query($con, "delete from `iv3` where 1 "); //insert data
        $rs = mysqli_query($con_server, "delete from `iv3` where 1 "); //insert data
    }
}
print_r("<script> alert(Data deleted); </script>");
?>
<div class="row">
   <?php  include("Left_admin_tab_2.php"); ?>

    <div class="col-lg-4 col-md-4 col-sm-4">

        <div class="row title_all text-center " >
            Delete IV data (BlissData) 

        </div>
        <form class="form-horizontal" action="" method="post" >

            <div class="form-group ">
                <label class="col-lg-5 col-md-5 col-sm-5 btn-lg" for="today_date">Date :-</label>
                <div class="col-lg-6 col-md-6 col-sm-6">
                    <input type="text" name="delete_date" placeholder="YYYY-MM-DD" class="form-control"  style=" color:#000000" value="<?php echo $date_today; ?>" >
                </div>
            </div>


            <div class="form-group">
                <label class="col-md-5 btn-lg" ></label>
                <div class="col-md-3 text-center">
                    <button type="submit" name="delete_iv" value="Delete Data" class="btn BlissColor" >Delete IV Data</button>
                </div>
            </div>

        </form>
         <a href="../iv_insert_nse.php"  >Add IV data</a>
          <form class="form-horizontal" action="" method="post" >

            <div class="form-group ">
                <label class="col-lg-5 col-md-5 col-sm-5 btn-lg" for="today_date">Date :-</label>
                <div class="col-lg-6 col-md-6 col-sm-6">
                    <input type="text" name="iv2_delete_date" placeholder="YYYY-MM-DD" class="form-control"  style=" color:#000000" value="<?php echo $date_today; ?>" >
                </div>
            </div>


            <div class="form-group">
                <label class="col-md-5 btn-lg" ></label>
                <div class="col-md-3 text-center">
                    <button type="submit" name="delete_iv2" value="Delete Data" class="btn BlissColor" >Delete IV2 Data</button>
                </div>
            </div>

        </form>
          <a href="../iv2_insert_nse.php"  >Add IV2 data</a>
            <form class="form-horizontal" action="" method="post" >

            <div class="form-group ">
                <label class="col-lg-5 col-md-5 col-sm-5 btn-lg" for="today_date">Date :-</label>
                <div class="col-lg-6 col-md-6 col-sm-6">
                    <input type="text" name="iv3_delete_date" placeholder="YYYY-MM-DD" class="form-control"  style=" color:#000000" value="<?php echo $date_today; ?>" >
                </div>
            </div>


            <div class="form-group">
                <label class="col-md-5 btn-lg" ></label>
                <div class="col-md-3 text-center">
                    <button type="submit" name="delete_iv3" value="Delete Data" class="btn BlissColor" >Delete IV3 Data</button>
                </div>
            </div>

        </form>
          <a href="../iv3_insert_nse.php"  >Add IV3 data</a>
    </div>
</div>
<?php
         }}
         else{
             echo "Contact Administration";
         }


?>
