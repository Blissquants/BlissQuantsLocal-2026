<?php
	include 'db_connect.php';


		$date = $_POST['date'];
				$strike =$_POST['strike'];
                                $scrip = "op_".strtolower($_POST['scrip']);
		//$conn = $pdo->open();

		
 $query = "UPDATE `$scrip` SET mark_as_delete = 1 WHERE date = '$date' and strike = '$strike' and op_type = 'CE'";
                                     $stmt = mysqli_query($con, $query);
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

