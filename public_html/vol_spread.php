<?php
include 'db_connect.php';
//error_reporting(0);                                 //mysql_num_rows is showing error so this will not display any error
//ini_set('display_errors', 0);


$n=0;
$total_data = 0;
$array_all = array(array());
$array2 = (array) null;
$array3 = (array) null;

 
mysqli_set_charset($con,'utf8');
  $sql6 = "SELECT date,time FROM `iv_spread` order by id DESC limit 1" ;                  //select db

  $result6 = mysqli_query($con,$sql6);  
            $n6=mysqli_num_rows($result6);     
            
            if($n6>0)
            {
              while($row=mysqli_fetch_row($result6))
              {
                  if($row != null)
                  {  
                     $last_date1 =  $row[0];                //take last date of updation assuming that vol_acc table is updating properly
                     $datetime = $row[0]." ".$row[1];       //taking last date and time to variable
                     $last_time=$row[1];                  
                  }
               }               
            }
           
            $sql3 = "SELECT * FROM `iv_spread` WHERE  date = '$last_date1' and Time = '$last_time'";
        
            $result3 = mysqli_query($con,$sql3);
            $n3=mysqli_num_rows($result3);
         //   echo $n3;
            if($n3>0)
            {
              while($row=mysqli_fetch_row($result3))
              {
                  if($row != null && $row[4] > 2)
                  {     $sql_get_name =  "SELECT d_name FROM `companies` where c_name = '$row[1]'";
                      $result_name = mysqli_query($con,$sql_get_name);
                  //echo    mysqli_errno($con);
                      $row1=mysqli_fetch_row($result_name);
                    //  echo $row1;
                      
                      $array_all[$total_data][6] = "<img src='image/". $row1[0].".jpg' alt='no img' name='$row[1]|$row[8]|$row[4]' height='15' width='20'/>";
                  
                      $array_all[$total_data][4] = $row[7];
                      $array_all[$total_data][3] = $row[6];
                      $array_all[$total_data][5] = $row[8];
                        //echo $check2;
                       $array_all[$total_data][2] = $row[5];
                      $array_all[$total_data][1] = $row[4];
                      $array_all[$total_data][0] = $row[1];
                       //echo $array_all[$total_data][0]."  ".$array_all[$total_data][1]."  ".$array_all[$total_data][2]."  ".$array_all[$total_data][3]."<BR>";
                       $total_data = $total_data + 1;
                  }             
                }            
            }
          
     
            
       
       
       if($total_data == 0)
       {
            echo "No Data";
       }
       else
       {
       echo json_encode(array("a" => $array_all,"b" => $total_data,"last_updation_time"=> $datetime ));  //json code to encrypt
       }
  
?>

