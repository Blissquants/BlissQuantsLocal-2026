<?php
$given=strtotime('last day of previous month');

//It's just that easy ;)
$thuBefore=strtotime("last thursday",$given); //get last thursday
$thuBefore = strtotime("+1 day", $thuBefore);//get a friday next to last thursday to previous month
$firstdate = date('Y-m-d',$thuBefore);
echo $firstdate;
$date = strtotime("+6 day", $thuBefore);//get day 6 day ahead
$lastdate = date('Y-m-d', $date);
echo $lastdate;
$table_name = 'vol_ashokley';

$total_data = 0;
$array_all = array(array());//array for top 10 of both, max and min vol
$array2 = (array) null;         //array for companies

$con=mysqli_connect("localhost","root","");
mysqli_set_charset($con,'utf8');
      
    if (mysqli_connect_errno())
    {
        echo "Failed to connect to MySQL: " . mysqli_connect_error();
    }
     else 
        {
            $sel_db =  mysqli_select_db($con,"bliss_vol");
                  
        
   
            $sql = "SELECT * FROM `companies` order by c_name";                                     //FETCHING ALL company namre from db
        
       
        $result=mysqli_query($con,$sql);
      //  echo $result."  ".$sql." ".$con;
        $n=mysqli_num_rows($result);
     
       // echo "fsdf".$n;
    if($n>0)
      {
        while($row=mysqli_fetch_row($result))                                     //inserting all fetch value to array
        {
            if($row != null)
            {
                $array2[] = $row[1];
                $array3[] = $row[2];
            }
        }
            
            $con_bliss=mysqli_connect("localhost","root","","bliss"); 
           $week_number = "week1";
          //$firstdate = "2016-12-30";
          //$lastdate = "2017-01-05";
       for ($i = 0 ; $i < $n; $i++)                                              
        {
            $table_name = strtolower("vol_".$array2[$i]);
            $table_name = rtrim($table_name);
$sql3 = "SELECT   ROUND( MAX(ATM_vol) ,1 ),ROUND( MIN(ATM_vol),1 ) FROM `$table_name` where date between '$firstdate' and '$lastdate'
ORDER BY entry_number DESC limit 1";
   /* to check number data in particular date is > 2  select count(date) FROM `$table_name` where date = '$last_date1'*/          
                  //and ATM_vol <> '50.0'
            $result3 = mysqli_query($con,$sql3);
            $n3=mysqli_num_rows($result3);
             
            if($n3>0)
            {
              while($row=mysqli_fetch_row($result3))
              {
                  if($row != null)
                  {  
                     // $last_date2 = $row[0]; //get last date of inserted data
                  //    $check2 = $row[1];        //taking last vol to variable
                    $scrip_code =  $array2[$i];
                      $scrip_name =  $array3[$i];
                if($row[0] != 0 and $row[1] != 0)
                {
                     echo $scrip_code." ".$scrip_name." ".$firstdate." ".$lastdate." first week CMP "." ".$row[0]." ".$row[1]."<br>";
                      $rs =  mysqli_query($con_bliss,"INSERT INTO `week_highlow` VALUES (DEFAULT,'$scrip_code','$scrip_name','$firstdate','$lastdate','$week_number','$row[0]','$row[1]')");
                }
                  }
              }
            }
          }
          $lastdate = strtotime($lastdate);
           $lastdate = strtotime("+1 day", $lastdate);
    $firstdate = date('Y-m-d',$lastdate);
    echo $firstdate;
    $date = strtotime("+6 day", $lastdate);
    $lastdate = date('Y-m-d', $date);
    echo $lastdate;
           $week_number = "week2";
       for ($i = 0 ; $i < $n; $i++)                                              
        {
            $table_name = strtolower("vol_".$array2[$i]);
            $table_name = rtrim($table_name);
$sql3 = "SELECT   ROUND( MAX(ATM_vol) ,1 ),ROUND( MIN(ATM_vol),1 ) FROM `$table_name` where date between '$firstdate' and '$lastdate'
ORDER BY entry_number DESC limit 1";
   /* to check number data in particular date is > 2  select count(date) FROM `$table_name` where date = '$last_date1'*/          
                  //and ATM_vol <> '50.0'
            $result3 = mysqli_query($con,$sql3);
            $n3=mysqli_num_rows($result3);
             
            if($n3>0)
            {
              while($row=mysqli_fetch_row($result3))
              {
                  if($row != null)
                  {  
                     // $last_date2 = $row[0]; //get last date of inserted data
                  //    $check2 = $row[1];        //taking last vol to variable
                    $scrip_code =  $array2[$i];
                      $scrip_name =  $array3[$i];
                if($row[0] != 0 and $row[1] != 0)
                {
                     echo $scrip_code." ".$scrip_name." ".$firstdate." ".$lastdate." first week CMP "." ".$row[0]." ".$row[1]."<br>";
                      $rs =  mysqli_query($con_bliss,"INSERT INTO `week_highlow` VALUES (DEFAULT,'$scrip_code','$scrip_name','$firstdate','$lastdate','$week_number','$row[0]','$row[1]')");
                }
                  }
              }
            }
          }
         $lastdate = strtotime($lastdate);
           $lastdate = strtotime("+1 day", $lastdate);
    $firstdate = date('Y-m-d',$lastdate);
    echo $firstdate;
    $date = strtotime("+6 day", $lastdate);
    $lastdate = date('Y-m-d', $date);
    echo $lastdate;
           $week_number = "week3";
       for ($i = 0 ; $i < $n; $i++)                                               //calculate last inserted value is maximum/minimum of companies or not
        {
            $table_name = strtolower("vol_".$array2[$i]);
            $table_name = rtrim($table_name);
$sql3 = "SELECT   ROUND( MAX(ATM_vol) ,1 ),ROUND( MIN(ATM_vol),1 ) FROM `$table_name` where date between '$firstdate' and '$lastdate'
ORDER BY entry_number DESC limit 1";
   /* to check number data in particular date is > 2  select count(date) FROM `$table_name` where date = '$last_date1'*/          
                  //and ATM_vol <> '50.0'
            $result3 = mysqli_query($con,$sql3);
            $n3=mysqli_num_rows($result3);
             
            if($n3>0)
            {
              while($row=mysqli_fetch_row($result3))
              {
                  if($row != null)
                  {  
                     // $last_date2 = $row[0]; //get last date of inserted data
                  //    $check2 = $row[1];        //taking last vol to variable
                    $scrip_code =  $array2[$i];
                      $scrip_name =  $array3[$i];
                if($row[0] != 0 and $row[1] != 0)
                {
                     echo $scrip_code." ".$scrip_name." ".$firstdate." ".$lastdate." first week CMP "." ".$row[0]." ".$row[1]."<br>";
                      $rs =  mysqli_query($con_bliss,"INSERT INTO `week_highlow` VALUES (DEFAULT,'$scrip_code','$scrip_name','$firstdate','$lastdate','$week_number','$row[0]','$row[1]')");
                }
                  }
              }
            }
          }
        

      }
   }
?>