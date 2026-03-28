<?php
$n=0;

require './db_connect_vol.php';
 

          $sql = "SELECT * FROM `companies` WHERE 1";   


            $result=mysqli_query($con,$sql);
            $n=mysqli_num_rows($result);
                if($n>0)
                  {
                    while($row=mysqli_fetch_row($result))                                     //inserting all fetch value to array
                    {
                        if($row != null)
                        {
                            
                            $name = $row[1];
                             $table_name = strtolower("vol_".$name);
                             $table_name = rtrim($table_name);
             $table_name = ltrim($table_name); 
                             echo $table_name;
                        $sql1 = "SET @a = 0;";
                        $result6 = mysqli_query($con,$sql1);     
                        $sql1 = "UPDATE `$table_name` SET entry_number = @a:=@a+1;";
                        $result6 = mysqli_query($con,$sql1); 
                        $sql1 = "DELETE n2 FROM `$table_name` n1, `$table_name` n2,`$table_name` n3 
                        WHERE n1.entry_number < n2.entry_number and n2.entry_number < n3.entry_number AND n2.entry_number < n1.entry_number + 3 AND n3.entry_number < n2.entry_number + 3 AND ABS(n1.ATM_vol - n2.ATM_vol) > 4 and ABS(n2.ATM_vol - n3.ATM_vol) > 4";
                         $result6 = mysqli_query($con,$sql1); 
                        $sql1 = "DELETE FROM `$table_name` WHERE delta < 0.30 or delta > 0.62";
                         $result6 = mysqli_query($con,$sql1); 
                         
                           $sql1 = "DELETE FROM `$table_name` WHERE days_of_expire < 4";
                         $result6 = mysqli_query($con,$sql1); 
                        if($result6)
                        {
                            echo "yess";
                            
                        }
                        else {
                            echo "NO";
                        }
                        }
                    }
                  }
             
                  /*$con_historical=mysqli_connect("192.168.119.24","root","","bliss_historical");

           $sql = "SELECT * FROM `companies` WHERE 1";   


            $result=mysqli_query($con,$sql);
            $n=mysqli_num_rows($result);
                if($n>0)
                  {
                    while($row=mysqli_fetch_row($result))                                     //inserting all fetch value to array
                    {
                        if($row != null)
                        {
                            
                            $name = $row[1];
                             $table_name = strtolower($name);
                             $table_name = rtrim($table_name);
             $table_name = ltrim($table_name); 
                             echo $table_name;
                       
                         
                           $sql1 = "DELETE FROM `$table_name` WHERE date = '2017-11-05'";
                         $result6 = mysqli_query($con_historical,$sql1); 
                        if($result6)
                        {
                            echo "yess";
                            
                        }
                        else {
                            echo "NO";
                        }
                        }
                    }
                  }*/
?>

