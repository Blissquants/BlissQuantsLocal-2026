<?php
require 'db_connect.php';
$n=0;
$dat1 =  $_POST["date1"]; //get date
//$dat1 = "2014-10-01/2014-10-31";
$pieces = explode("/", $dat1); // split date with /
$date1 = $pieces[0]; //take one date
if(count($pieces)>1) // check whether second date is there or not
{
    $date2 = $pieces[1]; // insert second date
}
else
{
    $date2 = 0; 
}
$array2 = (array) null;
$array3 = (array) null;
$n=0;
$n1=0;

mysqli_set_charset($con,'utf8');
        // Check connection
       
            if($date2 == 0)
            {
                $sql = "SELECT name,d_name,date,time,max_change FROM `earning2` WHERE date = '$date1' ORDER BY date desc"; 
                 $sql1 = "SELECT * FROM `economic_data` WHERE date = '$date1' ORDER BY date desc";
                
            }
            else 
            {
                $sql = "select name,d_name,date,time,max_change from `earning2` WHERE date between '$date1' and '$date2' ORDER BY date desc";
                $sql1 = "SELECT * FROM `economic_data` WHERE date between '$date1' and '$date2' ORDER BY date desc";
                
            }
            $result=mysqli_query($con,$sql); //excute query        
            $n=mysqli_num_rows($result); // give number of rows             
            
            $result1=mysqli_query($con,$sql1); //excute query        
            $n1=mysqli_num_rows($result1); // give number of rows             
            
        if($n>0 || $n1>0)
          {
            if($n>0)
            {
            while($row=mysqli_fetch_row($result)) //fetch row one by one in loop
            {
            if($row != null)
                {
                for($i=0;$i<5;$i++) //till 5 bcoz total 5 column is there in table
                    {
                        if($i == 3)
                        {
                            if($row[$i] == "00:00:00")
                            {
                                $name1 = $row[$i-3];
                                $dt1 = $row[$i-1];
                               $result2 = mysqli_query($con,"SELECT name,d_name,date,time FROM earning2 WHERE name = '$name1' AND changes <> 0 ORDER BY date desc LIMIT 1;"); //get last result time from earning which has changes not zero bcoz we want time from that
                                
                                $m =  mysqli_num_rows($result2); 
                                $p = 0;
                               if($m>0)
                               {
                                while($row1=mysqli_fetch_row($result2)) //fetch row one by one in loop
                                    {
                                        $p = $p + 1;    
                                        if($p == $m)
                                        $array2[] = $row1[3];                                       
                                    }
                               }
                               else
                                {
                                  $array2[] = $row[$i]; 
                               }
                            }
                            else
                            {
                                $array2[] = $row[$i];
                            }
                        }
                        else
                        $array2[] = $row[$i];  //  inserting value in array 
                    }
                }
            }
        }
        if($n1>0)
            {
            while($row=mysqli_fetch_row($result1)) //fetch row one by one in loop
            {
            if($row != null)
                {
                for($i=0;$i<7;$i++) //till 5 bcoz total 5 column is there in table
                    {                        
                        $array3[] = $row[$i];  //  inserting value in array 
                    }
                }
            }
        }
           echo json_encode(array("a" => $array2,"b" => $n,"c" => $array3,"d" => $n1)); // create array of array with values and total number of rows
        }
        else 
        {
            echo "No Data"; //return this, if there is no value
        }          
    
    
?>

