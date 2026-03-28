<?php 
$con=mysqli_connect("localhost","root","","bliss_vol_all"); 
//$date1 = "2015-09-25/2015-10-05";
$dat1 =  $_POST["ar_data"];
$date1 = $dat1["date1"];
$c_name2 = $dat1["c_name2"];
$strike = $dat1["strike"];
$option = $dat1["option"];
//$c_name2 = "BEML";
$pieces = explode("/", $date1);
//echo "<script>alert('dfsfsdf');</script>";
         
            $table_name = strtolower("vol_".$c_name2);
           
            $sql = "SELECT date,ATM_vol,Time,days_of_expire,ROUND(delta,2),ATM,ATM_price,spot from `$table_name` WHERE ATM = '$strike' and options = '$option' and date between '$pieces[0]' and '$pieces[1]' and ATM_vol > 0 and ABS(delta - 0) > 0.0001 and delta < 1 order by date,Time ASC ";
            $result=mysqli_query($con,$sql);
            $n=mysqli_num_rows($result);
            $j=0;
                if($n>0)
                  {
                    while($row=mysqli_fetch_row($result))
                    {
                    if($row != null)
                        {
                            if($row[1] > 10 && $row[1] != "50.0")
                            {
                                for($i=0;$i<8;$i++)
                                {
                                    $array2[] = $row[$i];
                                }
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
