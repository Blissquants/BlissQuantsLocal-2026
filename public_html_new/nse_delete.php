<?php
	include 'db_connect.php';
include 'db_connect_server.php';

		$date = $_POST['date'];
				$strike =$_POST['ATM'];
                                $scrip = "nse_vol_".strtolower($_POST['scrip']);
		//$conn = $pdo->open();

		
 $query = "delete from `$scrip`  WHERE date = '$date' and ATM = '$strike'";
                                     $stmt = mysqli_query($con, $query);
                                     $stmt = mysqli_query($con_server, $query);
                                     if($stmt)
                                     {
                                         echo json_encode("Success");
                                     }
                                     else{
                                         echo json_encode(mysqli_error_list($con));
                                     }
			
           //// $row = $stmt->fetch();
            		//$pdo->close();
      //  echo json_encode($row);			
		
?>

