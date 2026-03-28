<?php
    error_reporting(0);
    $cmp = get_cmp("BANKNIFTY");
/*bliss defined function get_cmp to get market price from google api*/
function get_cmp($eq_name) {

 
    $file = "http://www.alphavantage.co/query?function=GLOBAL_QUOTE&symbol=NSE:$eq_name&apikey=TVNR";
   
    $quote = file_get_contents($file);
   
    $link1 = explode(":", $quote);
    $link2 = explode('"', $link1[4]);
   
   return  floatval($link2[1]);
}    
$con=mysqli_connect("localhost","root","","bliss_vol_all"); 
$sql6 = "SELECT ATM,ATM_price,options,days_of_expire,date,time FROM `vol_banknifty` WHERE  date = (SELECT date
FROM `vol_banknifty` ORDER BY entry_number DESC  LIMIT 0, 1) and Time = (SELECT Time
FROM `vol_banknifty` ORDER BY entry_number DESC  LIMIT 0, 1) and delta between 0.20 and 0.85 and options = 'CE'  and days_of_expire < 7";                  //select db

  $result6 = mysqli_query($con,$sql6);  
            $n6=mysqli_num_rows($result6);     
            
            if($n6>0)
            {$i = 0;
              while($row=mysqli_fetch_row($result6))
              {
                  if($row != null)
                  {  
                     $data_arr[$i][0] =  $row[0];       /*strike*/
                     $data_arr[$i][1] =  $row[1];  /*premium*/
                     $data_arr[$i][2] =  $row[2];  /*options*/
                     $i++;         
                     $days_of_expire = $row[3];
                      $last_date1 = $row[4];   
                         $last_time = $row[5];
                   $last_time_12h = date("g:i a", strtotime("$last_time"));
                  }
               }
              
            }
           // echo $days_of_expire;
             //echo serialize($data_arr); 
            /*TAKING  all strike,premium and options in $data_arr*/
   $k = 0;   
   $strike_diff = array(100,200,300,400,500,600,700,800); /*strike difference that we have to check in butterfly*/
   $lot_size1 = 40;
   $lot_size2 = 80;
   $key1 = $key2 = 0;
   $val1 = $val2 = 0;
   $size_data = sizeof($data_arr);
   
for($q=0;$q<sizeof($strike_diff);$q++)/* check for every strike diff*/
{
for($j=0;$j<$size_data;$j++)/*check for every strike*/
    {  $key1 = $key2 = 0;
    $val1 = $val2 = 0;
    $val = $data_arr[$j][0];
        $val1 = $val + $strike_diff[$q]; /*second strike*/
        $val1= $val1."";
        $val2 = $val1 + $strike_diff[$q];/*third strike*/
        $val2 = $val2."";
       //echo $val1." ".$val2." ".$data_arr[$size_data - 1][0]."<br>";
            if($val2 < $data_arr[$size_data - 1][0])
            {
                $key1 = recursive_array_search($val1, $data_arr); /*give index value of second strike*/
                $key2 = recursive_array_search($val2, $data_arr); /*give index value of third strike*/

               if($key1 != 0 && $key2 != 0)
                {//echo $val1." ".$val2." ".$data_arr[$size_data - 1][0]."<br>";
                  //  echo $key2."fs";
                    $arr_index[$k][0] = $j; /* first strike */
                    $arr_index[$k][1] = $key1; /* second strike */
                    $arr_index[$k][2] = $key2; /* third strike */
                    $k++;
                }
            }            
    }
}


//echo serialize($arr_index);

for($i=0;$i<sizeof($arr_index);$i++)
{/*get index value for butterfly pair*/
    $b1 = $arr_index[$i][0]; 
    $b2 = $arr_index[$i][1];
    $b3 = $arr_index[$i][2];
    /**/
    //echo $data_arr[$b1][0]." ".$data_arr[$b2][0]. " ".$i." <br>";
    $profit[$i] = (2 * $data_arr[$b2][1]) - ($data_arr[$b1][1] + $data_arr[$b3][1]); /*get fix loss by 2Short - (Long + Long)*/
    $profit[$i] = round($profit[$i]);
    //echo $i;
}
//echo serialize($profit);
 arsort($profit); /*short by minimum loss*/
            $total= $cmp * 80;
              $margins=($total * 7.5) / 100;
            $interest=($margins * 1) /100;
            $oneday=$interest / 30;
            $int_till_Expiry = $oneday * $days_of_expire;
 $cut_off_by_cmp = $cmp * 0.015;
    $h = 0;
 //   echo serialize($profit);
   /*get index value as arrange by sorting*/
    foreach($profit as $key=>$value) {
        /*get index of butterfly pair in variables*/
      $f1 =  $arr_index[$key][0];
      $f2 =  $arr_index[$key][1];
      $f3 =  $arr_index[$key][2];
    //  echo $data_arr[$f1][0]." ".$data_arr[$f2][0]." ".$data_arr[$f3][0]."<br>";
      /*get diff between first 2 strike for ahead calculation*/
 if($data_arr[$f2][0] < $cmp + $cut_off_by_cmp) 
 {  
      $diff = $data_arr[$f2][0] - $data_arr[$f1][0];
      /*get max profit by (diff - first strike)*$lot_size1 + (150 * second strike premimum) - ($lot_size1* third strike premium) */
      $max_gain = Round((($diff - $data_arr[$f1][1]) *$lot_size1 ) + ($lot_size2 * $data_arr[$f2][1]) - ($data_arr[$f3][1] * $lot_size1) -  ABS($int_till_Expiry) );
     // echo $data_arr[$f1][1]." ".$data_arr[$f2][1]." ".$data_arr[$f3][1]." ".($profit[$key]*$lot_size1)." ".$max_gain."<br><br>";
   $butterfly_bn[$h][0]= $data_arr[$f1][0]. "&nbsp;   CE    &nbsp;". "<span style='color:yellow'>+ 40  </span> &nbsp;@ " .$data_arr[$f1][1];/*first strike and its premium*/
    $butterfly_bn[$h][1]= $data_arr[$f2][0]."&nbsp;   CE    &nbsp;". "<span style='color:red'>- 80  </span> &nbsp;@ ".$data_arr[$f2][1];/*second strike and its premium*/
     $butterfly_bn[$h][2]= $data_arr[$f3][0]."&nbsp;   CE    &nbsp;". "<span style='color:yellow'>+ 40  </span> &nbsp;@ ".$data_arr[$f3][1];/*third strike and its premium*/
   $butterfly_bn[$h][3]= Round(($profit[$key]*$lot_size1) - ABS($int_till_Expiry));/*profit * lot size*/
   $butterfly_bn[$h][4]= $max_gain;
   $butterfly_bn[$h][5]= $data_arr[$f3][0]." - ".$data_arr[$f1][0]; /*strike range*/
   $butterfly_bn[$h][5]= $butterfly_bn[$h][5]." (".($data_arr[$f3][0] - $data_arr[$f1][0]).")";/*strike range and its difference)*/
  $butterfly_bn[$h][6]=0;
   if($butterfly_bn[$h][3] >= 0)
   {
      $butterfly_bn[$h][6]= "No Risk:".$max_gain; 
   }
       else
       {     if(round(ABS($max_gain / $butterfly_bn[$h][3]))>1 and ($data_arr[$f3][0] - $data_arr[$f1][0]) > 200)
            {
            $butterfly_bn[$h][6]= "1:".round(ABS($max_gain / $butterfly_bn[$h][3]));
            }
       }
            $butterfly_bn[$h][7]= $data_arr[$f3][2];
            $h++;
    }
      }
     unset($data_arr); 
       unset($arr_index); 
        unset($profit);  
    $sql6 = "SELECT ATM,ATM_price,options FROM `vol_banknifty` WHERE  date = (SELECT date
FROM `vol_banknifty` ORDER BY entry_number DESC  LIMIT 0, 1) and Time = (SELECT Time
FROM `vol_banknifty` ORDER BY entry_number DESC  LIMIT 0, 1) and delta between 0.20 and 0.85 and options = 'PE'  and days_of_expire < 7";                  //select db

  $result6 = mysqli_query($con,$sql6);  
            $n6=mysqli_num_rows($result6);     
            // echo $n6;
            if($n6>0)
            {$i = 0;
              while($row=mysqli_fetch_row($result6))
              {
                  if($row != null)
                  {  
                     $data_arr[$i][0] =  $row[0];                //take last date of updation assuming that vol_acc table is updating properly
                     $data_arr[$i][1] =  $row[1];  
                     $data_arr[$i][2] =  $row[2];  
                     $i++;          
                  }
               }
             //  echo serialize($data_arr); 
            }
   $k = 0;   
    $strike_diff = array(100,200,300,400,500,600,700,800); /*strike difference that we have to check in butterfly*/
 
   $size_data = sizeof($data_arr);
for($q=0;$q<sizeof($strike_diff);$q++)
{
for($j=0;$j<$size_data;$j++)
{  $key1 = $key2 = 0;
$val = $data_arr[$j][0];
    $val1 = $val + $strike_diff[$q];
    $val1= $val1."";
    $val2 = $val1 + $strike_diff[$q];
    $val2 = $val2."";
   
        if($val2 < $data_arr[$size_data - 1])
        {
            $key1 = recursive_array_search($val1, $data_arr);
            $key2 = recursive_array_search($val2, $data_arr);
            
           if($key1 != 0 && $key2 != 0)
            {
               // echo $key2." ";
                $arr_index[$k][0] = $j;
                $arr_index[$k][1] = $key1;
                $arr_index[$k][2] = $key2   ;
                $k++;
            }
        }
            
}
}  
    for($i=0;$i<sizeof($arr_index);$i++)
{
    $b1 = $arr_index[$i][0];
    $b2 = $arr_index[$i][1];
    $b3 = $arr_index[$i][2];
    $profit[$i] = (2 * $data_arr[$b2][1]) - ($data_arr[$b1][1] + $data_arr[$b3][1]);
    $profit[$i] = round($profit[$i]);
    //echo $i;
}
//echo $arr_index[1][1];
 arsort($profit);
 
 $total= $cmp * 80;
              $margins=($total * 7.5) / 100;
            $interest=($margins * 1) /100;
            $oneday=$interest / 30;
            $int_till_Expiry = $oneday * $days_of_expire;
    $final =  array_keys($profit, max($profit));
  //  echo serialize($profit);
   // echo $final[0];
   
   
    foreach($profit as $key=>$value) {
        
      $f1 =  $arr_index[$key][0];
      $f2 =  $arr_index[$key][1];
      $f3 =  $arr_index[$key][2];
     // echo $data_arr[$f1][0]." ".$data_arr[$f2][0]." ".$data_arr[$f3][0]."<br>";
      $diff = $data_arr[$f2][0] - $data_arr[$f1][0];
      $max_gain = Round((($diff - $data_arr[$f1][1]) * $lot_size1 ) + ($lot_size2 * $data_arr[$f2][1]) - ($data_arr[$f3][1] * $lot_size1)  -  ABS($int_till_Expiry) );
     // echo $data_arr[$f1][1]." ".$data_arr[$f2][1]." ".$data_arr[$f3][1]." ".($profit[$key]*$lot_size1)." ".$max_gain."<br><br>";
   $butterfly_bn[$h][0]= $data_arr[$f1][0]."&nbsp;   PE    &nbsp;". "<span style='color:yellow'>+ 40  </span> &nbsp;@ ".$data_arr[$f1][1];
   $butterfly_bn[$h][1]= $data_arr[$f2][0]."&nbsp;   PE    &nbsp;". "<span style='color:red'>- 80  </span> &nbsp;@ ".$data_arr[$f2][1];
   $butterfly_bn[$h][2]= $data_arr[$f3][0]."&nbsp;   PE    &nbsp;". "<span style='color:yellow'>+ 40  </span> &nbsp;@ ".$data_arr[$f3][1];
   $butterfly_bn[$h][3]= Round(($profit[$key]*$lot_size1) - ABS($int_till_Expiry));
   $butterfly_bn[$h][4]= $max_gain;
   $butterfly_bn[$h][5]= $data_arr[$f3][0]." - ".$data_arr[$f1][0];
   $butterfly_bn[$h][5]= $butterfly_bn[$h][5]." (".($data_arr[$f3][0] - $data_arr[$f1][0]).")";
   $butterfly_bn[$h][6]=0;
   if($butterfly_bn[$h][3] >= 0)
   {$profit_ratio =  ABS(Round($max_gain/100));
      $butterfly_bn[$h][6]= "0:".$profit_ratio; 
       $profit_sort = $profit_ratio;
   }
       else
       {
            if(round(ABS($max_gain / $butterfly_bn[$h][3]))>1 and ($data_arr[$f3][0] - $data_arr[$f1][0]) > 200)
            {
                $butterfly_bn[$h][6]= "1:".round(ABS($max_gain / $butterfly_bn[$h][3]));
                $profit_sort = ABS($max_gain / $butterfly_bn[$h][3]);
            }
       }
       $butterfly_bn[$h][7]= $data_arr[$f3][2];
        $butterfly_bn[$h][8]=  $profit_sort;
   $h++;
      }
      array_multisort(/* array_column($butterfly_bn, 6),      SORT_ASC,*/
                array_column($butterfly_bn, 8), SORT_DESC,
               
                $butterfly_bn);
  unset($data_arr); 
       unset($arr_index); 
        unset($profit); 
        //    echo $key;
            
function recursive_array_search($needle,$haystack) {
    foreach($haystack as $key=>$value) {
        $current_key=$key;
        if($needle===$value OR (is_array($value) && recursive_array_search($needle,$value) !== false)) {
            return $current_key;
        }
    }
    return false;
}

?>
<?php
        include 'header.php';
      ?> 
<html>
    <head>
           <link rel="stylesheet" type="text/css" href="bootstrap-3.3.4-dist/css/custom.css">
    </head>
    <body>
        <div class="row">
           
     <div class="col-lg-2 col-md-2 col-sm-2">
           <div class="navbar-header">
                        <button type="button" class="navbar-toggle  btn-lg" data-toggle="collapse" data-target=".bliss-data-menu">
                            <span class="title_all">Data-Menu</span><span class="glyphicon glyphicon-th"></span>
                        </button>
                    </div> 
           <div class="bliss-data-menu">
             
                <ul class="nav nav-stacked nav-pills">                  
                    <li><a  href="BlissIVHighLow.php" >Implied Volatality</a></li> 
                    <li><a href="get_collar.php">Live Strategy</a></li>
                    <li><a  href="Bliss_Daily_Data_Display.php">Daily M2M</a></li>
                    <li><a href="Imbalance_vol_spread.php" class="active">Extra</a></li>
                </ul>  

           </div>
      </div>
      

            <div class="col-lg-9 col-md-9 col-sm-9" >
                  <span  class="small_font pull-right" id="" style="color:white"> <?php echo "Last Update Time : ".$last_date1."   ".$last_time_12h ; ?> </span> 
     
                <ul class="nav nav-tabs">
                     <li ><a href='get_collar.php'>Stock Collar</a></li>
                <li ><a href='Bliss_Banknifty_collar.php'>Bank Nifty Collar </a></li>
                <li><a href='Bliss_put_collar.php'> Put Collar </a></li>
        <li ><a href="banknifty_butterfly.php">Monthly BN</a></li>
        <li ><a href="BlissGetButterfly.php">Nifty </a></li>
        <li class="active"><a href="BlissBN_Butterfly.php"> Weekly BN </a></li>
    </ul>
       <table  class="table table-striped text-left">
            <thead>
            <tr>
               <!--  <td> Options </td>
                <td> Long </td>
                <td> Short </td>
                 <td> Long </td>
                  <td> Fix Loss </td>
                   <td> Max Gain </td>
                    <td> Range </td>
                    <td> Risk/Reward </td> -->
                
                    <td> Strategy </td>
                    <td> Fix Loss </td>
                    <td> Max Gain </td>
                    <td> Range </td>
                    <td> Risk/Reward </td>
                    
                    
            </tr>
            </thead>
            <?php
           for($i=0;$i<sizeof($butterfly_bn);$i++)
            {   if($butterfly_bn[$i][6]!= "")
                 {
            
                 /*added by jignesh*/    
                echo "<tr>".
                         
                         "<td>".$butterfly_bn[$i][0]."<br>".$butterfly_bn[$i][1]."<br>".$butterfly_bn[$i][2]."</td>".
                     
                         "<td>".$butterfly_bn[$i][3]."</td>".//fix loss
                          "<td>".$butterfly_bn[$i][4]."</td>".//max gain
                        "<td>".$butterfly_bn[$i][5]."</td>".//range
                         "<td>".$butterfly_bn[$i][6]."</td>".//risk/reward   
                          //"<td>".$butterfly_bn[$i][7]."</td>".//option type
                        "</tr>";
                 }
            }
            ?>
        </table>
                </div></div>
            
    </body>
</html>
        

