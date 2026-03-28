<?php 
$con=mysqli_connect("localhost","root","","bliss"); 
//$date1 = "2016-08-11/2016-08-11";
$dat1 =  $_POST["ar_data"];
$date1 = $dat1["date1"];
$c_name2 = $dat1["c_name2"];
$strike = $dat1["strike"];
$option = $dat1["option"];
/*$c_name2 = "ABIRLANUVO";
$strike = "1460 - 1500";
$option = "PE - PE";*/

//$pieces = explode("/", $date1);
//echo "<script>alert('dfsfsdf');</script>";
         
           
           
            $sql = "SELECT date,time,options,spread,strike,vol,premium from `iv_spread` WHERE script = '$c_name2' and options = '$option' and strike = '$strike' and date = '$date1' order by date,time ASC ";
            $result=mysqli_query($con,$sql);
            $n=mysqli_num_rows($result);
            $j=0;
           // echo $n;
                if($n>0)
                  {
                    while($row=mysqli_fetch_row($result))
                    {
                    if($row != null)
                        {
                            
                                for($i=0;$i<7;$i++)
                                {
                                    $array2[] = $row[$i];
                                }
                            
                        }
                     }
                    echo json_encode(array("a" => $array2,"b" => $n));     
                  } 
                else 
                    {
                       echo "No Data";
                    }
        
        ?>
