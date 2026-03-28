<?php
require_once("admin_header.php");
//ob_start(); 

require_once '../db_connect.php';
require_once '../db_connect_server.php';

        $date= date('Y-m-d');

        
        $rs = mysqli_query($con, "delete from `iv` where Time = '$date' "); //insert data
        $rs = mysqli_query($con_server, "delete from `iv` where Time = '$date' "); //insert data
  sleep(5);
  require_once("../iv_insert_nse.php");
sleep(60);
        $rs = mysqli_query($con, "delete from `iv2` where Time = '$date' "); //insert data
        $rs = mysqli_query($con_server, "delete from `iv2` where Time = '$date' "); //insert data
    sleep(5);
    ?>
    <script type="text/javascript">
window.open('../iv2_insert_nse.php','_newtab1');

</script>
<?php
 
sleep(60);

        $rs = mysqli_query($con, "delete from `iv3` where Time = '$date' "); //insert data
        $rs = mysqli_query($con_server, "delete from `iv3` where Time = '$date' "); //insert data
    sleep(5);
   ?>
    <script type="text/javascript">
window.open('../iv3_insert_nse.php','_newtab1');

</script>
<?php
 
sleep(60);



?>
