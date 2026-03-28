<?php
require 'db_connect.php';
error_reporting(0);                                 //mysql_num_rows is showing error so this will not display any error
ini_set('display_errors', 0);


$n=0;
$dat1 =  $_POST['ar_data'];
$date1 =  $dat1['date1'];
$sort =  $dat1['sort'];
$search = $dat1['search'];
//$date1 = "2016-07-30";
/*$sort =  "DESC";
$search = "ADANIENT";*/
$dates1 = explode("/", $date1);

if(!isset($dates1[1]))
{
    $dates1[1]= $dates1[0];
}

$check1 = 0;
$check2 = 0;
$total_data = 0;
$array_all = array(array());
$array2 = (array) null;
$array3 = (array) null;
$array_min = (array) null;
$array_vol = (array) null;
$array_eq = (array) null;
 $today = date("Y-m-d");
mysqli_set_charset($con,'utf8');
                             //select db
       if($search == "")
        {
            $sql = "SELECT * FROM `companies` order by c_name $sort";                                     //FETCHING ALL company namre from db
        }
        else
        {
            $sql = "SELECT * FROM `companies` WHERE c_name LIKE '$search%'";    
        }
        $result=mysqli_query($con,$sql);
        $n=mysqli_num_rows($result);
    if($n>0)
      {
        while($row=mysqli_fetch_row($result))                                     //inserting all fetch value to array
        {
            if($row != null)
            {
                $array2[] = $row[0];
                $array3[] = $row[1];
            }
        }
        for ($i = 0 ; $i < $n; $i++)                                               //calculate last inserted value is maximum of particular or not
        {
            $table_name = rtrim(ltrim(strtolower("vol_".$array2[$i])));
            
             $sql3 = "SELECT ROUND(ATM_vol,1) FROM `$table_name`  order by entry_number DESC limit 1";
            $result3 = mysqli_query($con,$sql3);
            $n3=mysqli_num_rows($result3);
            if($n3>0)
            {
              while($row=mysqli_fetch_row($result3))
              {
                  if($row != null)
                  {  
                      $array_all[$total_data][2] = $row[0];
                        //echo $check2;
                  }
              }
            
            $sql2 = "SELECT ROUND(MAX(ATM_vol),1),ROUND(MIN(ATM_vol),1)  FROM `$table_name` WHERE ATM_vol  > 10 and ATM_vol <> '50.0' and date between '$dates1[0]' and '$dates1[1]'";
            $result2 = mysqli_query($con,$sql2);
            $n2=mysqli_num_rows($result2);
            if($n2>0)
            {
              while($row = mysqli_fetch_row($result2))
              {
                  if($row[0] != null)
                  {  
                      //echo serialize($row);                   
                        $array_all[$total_data][0] = $array3[$i];
                        $array_all[$total_data][4] = $row[0];
                        $array_all[$total_data][1] = $row[1]." - ".$row[0];
                  }/*if there are no value it is return null as a value so we have to put else condition here*/
                  else{
                     
                        $sql2 = "SELECT ROUND(MAX(ATM_vol),1),ROUND(MIN(ATM_vol),1)  FROM `$table_name` WHERE ATM_vol  > 10 and ATM_vol <> '50.0' and date = (SELECT date FROM `vol_nifty`  order by entry_number DESC limit 1)";
                      
                        $result2 = mysqli_query($con,$sql2);
                        $n2=mysqli_num_rows($result2);
                        
                        if($n2>0)
                        {
                            while($row = mysqli_fetch_row($result2))
                            {
                                if($row != null)
                                {                      
                                      $array_all[$total_data][0] = $array3[$i];
                                      $array_all[$total_data][4] = $row[0];
                                      $array_all[$total_data][1] = $row[1]." - ".$row[0];
                                }
                            }
                        }
                  }
              }
            }
            

             $array_all[$total_data][3] = "<img src='image/". $array3[$i].".jpg' alt='no img' name='$array2[$i]' height='15' width='20'/>";
            
            $total_data = $total_data + 1;
            }
          
            /*$sql3 = "SELECT ROUND(AVG(ATM_vol),1) FROM `$table_name` WHERE date between '$dates1[0]' and '$dates1[1]'";
            $result3 = mysql_query($sql3,$con);
            $n3=mysql_num_rows($result3);
            if($n3>0)
            {
              while($row=mysql_fetch_row($result3))
              {
                  if($row != null)
                  {  $check2 = $row[0];
                    //echo $check2;
                  }
              }
            }*/
           
            
            /*$sql4 = "SELECT ROUND(MIN(ATM_vol),1) FROM `$table_name` WHERE date between '$dates1[0]' and '$dates1[1]' AND ATM_vol > 2";
            $result4 = mysqli_query($con,$sql4);
            $n4=mysqli_num_rows($result4);
            if($n4>0)
            {
              while($row=mysqli_fetch_row($result4))
              {
                  
                  if($row != null)
                  {  
                    // $array_all[$i][2] = $row[0];
                  }
              }
            }*/
            
           /* if ($check1 == $check2)                                             //check last and maximum value is same or not
            {
                $array_vol[] = $check1;                                          //if same then put it into array
                $array_eq[] = $array2[$i];
                $total_data = $total_data + 1;
            }*/
            
        }
       if($total_data == 0)
       {
            echo "No Data";
       }
       else
       {
       echo json_encode(array("a" => $array_all,"b" => $total_data ));  //json code to encrypt
       }
      }
     else 
       {
       echo "No Data";
       } 
          
?>

