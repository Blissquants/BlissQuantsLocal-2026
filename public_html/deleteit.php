
<?php

$con=mysqli_connect("192.168.105.179","root","","bliss_vol_all"); 
$sql6 = "SELECT ATM,ATM_price,options FROM `vol_banknifty` WHERE  date = (SELECT date
FROM `vol_banknifty` ORDER BY entry_number DESC  LIMIT 0, 1) and Time = (SELECT Time
FROM `vol_banknifty` ORDER BY entry_number DESC  LIMIT 0, 1) and delta between 0.01 and 0.99 and options = 'CE'";                  //select db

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
                  }
               }
              
            }
         //    echo serialize($data_arr); 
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
   //echo $val1." ".$val2."<br>";
        if($val2 < $data_arr[$size_data - 1])
        {
            $key1 = recursive_array_search($val1, $data_arr); /*give index value of second strike*/
            $key2 = recursive_array_search($val2, $data_arr); /*give index value of third strike*/
            
           if($key1 != 0 && $key2 != 0)
            {
                //echo $key2."fs";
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
    $profit[$i] = (2 * $data_arr[$b2][1]) - ($data_arr[$b1][1] + $data_arr[$b3][1]); /*get fix loss by 2Short - (Long + Long)*/
    $profit[$i] = round($profit[$i]);
    //echo $i;
}
//echo serialize($profit);
 arsort($profit); /*short by minimum loss*/
 
    $h = 0;
   /*get index value as arrange by sorting*/
    foreach($profit as $key=>$value) {
        /*get index of butterfly pair in variables*/
      $f1 =  $arr_index[$key][0];
      $f2 =  $arr_index[$key][1];
      $f3 =  $arr_index[$key][2];
     // echo $data_arr[$f1][0]." ".$data_arr[$f2][0]." ".$data_arr[$f3][0]."<br>";
      /*get diff between first 2 strike for ahead calculation*/
      $diff = $data_arr[$f2][0] - $data_arr[$f1][0];
      /*get max profit by (diff - first strike)*$lot_size1 + (150 * second strike premimum) - ($lot_size1* third strike premium) */
      $max_gain = (($diff - $data_arr[$f1][1]) *$lot_size1 ) + ($lot_size2 * $data_arr[$f2][1]) - ($data_arr[$f3][1] * $lot_size1);
     // echo $data_arr[$f1][1]." ".$data_arr[$f2][1]." ".$data_arr[$f3][1]." ".($profit[$key]*$lot_size1)." ".$max_gain."<br><br>";
   $butterfly[$h][0]= $data_arr[$f1][0]."/".$data_arr[$f1][1];/*first strike and its premium*/
    $butterfly[$h][1]= $data_arr[$f2][0]."/".$data_arr[$f2][1];/*second strike and its premium*/
     $butterfly[$h][2]= $data_arr[$f3][0]."/".$data_arr[$f3][1];/*third strike and its premium*/
   $butterfly[$h][3]= $profit[$key]*$lot_size1;/*profit * lot size*/
   $butterfly[$h][4]= $max_gain;
   $butterfly[$h][5]= $data_arr[$f3][0]." - ".$data_arr[$f1][0]; /*strike range*/
   $butterfly[$h][5]= $butterfly[$h][5]."(".($data_arr[$f3][0] - $data_arr[$f1][0]).")";/*strike range and its difference)*/
   
   if($butterfly[$h][3] >= 0)
   {
      $butterfly[$h][6]= "No Risk:".$max_gain; 
   }
       else
       {
            $butterfly[$h][6]= "1:".round(ABS($max_gain / $butterfly[$h][3]),1);
       }
            $butterfly[$h][7]= $data_arr[$f3][2];
            $h++;
      }
      
    $sql6 = "SELECT ATM,ATM_price,options FROM `vol_banknifty` WHERE  date = (SELECT date
FROM `vol_banknifty` ORDER BY entry_number DESC  LIMIT 0, 1) and Time = (SELECT Time
FROM `vol_banknifty` ORDER BY entry_number DESC  LIMIT 0, 1) and delta between 0.01 and 0.99 and options = 'PE'";                  //select db

  $result6 = mysqli_query($con,$sql6);  
            $n6=mysqli_num_rows($result6);     
            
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
            //   echo serialize($data_arr); 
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
//echo serialize($profit);
 arsort($profit);
    $final =  array_keys($profit, max($profit));
  //  echo serialize($profit);
   // echo $final[0];
   
   
    foreach($profit as $key=>$value) {
        
      $f1 =  $arr_index[$key][0];
      $f2 =  $arr_index[$key][1];
      $f3 =  $arr_index[$key][2];
     // echo $data_arr[$f1][0]." ".$data_arr[$f2][0]." ".$data_arr[$f3][0]."<br>";
      $diff = $data_arr[$f2][0] - $data_arr[$f1][0];
      $max_gain = (($diff - $data_arr[$f1][1]) * $lot_size1 ) + ($lot_size2 * $data_arr[$f2][1]) - ($data_arr[$f3][1] * $lot_size1);
     // echo $data_arr[$f1][1]." ".$data_arr[$f2][1]." ".$data_arr[$f3][1]." ".($profit[$key]*$lot_size1)." ".$max_gain."<br><br>";
   $butterfly[$h][0]= $data_arr[$f1][0]."/".$data_arr[$f1][1];
    $butterfly[$h][1]= $data_arr[$f2][0]."/".$data_arr[$f2][1];
     $butterfly[$h][2]= $data_arr[$f3][0]."/".$data_arr[$f3][1];
   $butterfly[$h][3]= $profit[$key]*$lot_size1;
   $butterfly[$h][4]= $max_gain;
   $butterfly[$h][5]= $data_arr[$f3][0]." - ".$data_arr[$f1][0];
   $butterfly[$h][5]= $butterfly[$h][5]."(".($data_arr[$f3][0] - $data_arr[$f1][0]).")";
   
   if($butterfly[$h][3] >= 0)
   {
      $butterfly[$h][6]= "No Risk:".$max_gain; 
   }
       else
       {
   $butterfly[$h][6]= "1:".round(ABS($max_gain / $butterfly[$h][3]),1);
       }
       $butterfly[$h][7]= $data_arr[$f3][2];
   $h++;
      }
        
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
        include './header.php';
      ?> 
<html>
    <head>
           <link rel="stylesheet" type="text/css" href="bootstrap-3.3.4-dist/css/custom.css">
    </head>
    <body>
        <div class="row">
           
      <div class="col-lg-2">
             <ul class="nav nav-stacked nav-pills">
                       <li><a  href="BlissDelta_Data.php" >Delta DashBoard</a></li>
                    <li><a  href="BlissIVHighLow.php" >Implied Volatality</a></li> 
                       
                        <li><a  href="BlissIVSpread.php" >Spread</a></li>                        
                        
                        <li><a  href="BlissSuddenMovement.php">Stock Movement</a></li>
                        <li><a  href="BlissMarginCalculator.php">Margin Calculator</a></li> 
                        <li><a  href="Bliss_Daily_m2m_login.php">Daily M2M</a></li>
                          <li><a href="Blisslivestrategy.php"  class="blinker">Strategy Advisor</a></li>
                              <li><a href="trend_news.php">BlissTrends</a></li>
                      <li><a href="BlissGetButterfly.php" class="active">Live Butterfly</a></li>
             </ul>  
      </div>
      

            <div class=" col-lg-9  " >
                  <div class="title_all text-center "  <span style="padding-right: 30px"> Live Butterfly  </span>  
    
        <table  class="table table-striped text-center">
            <thead>
            <tr>
                <td> Long </td>
                <td> Short </td>
                 <td> Long </td>
                  <td> Fix Loss </td>
                   <td> Max Gain </td>
                    <td> Range </td>
                    <td> Risk/Reward </td>
                     <td> Options </td>
                    
            </tr>
            </thead>
            <?php
            for($i=0;$i<sizeof($butterfly);$i++)
            {
                echo "<tr>".
                    "<td>".$butterfly[$i][0]."</td>".
                         "<td>".$butterfly[$i][1]."</td>".
                         "<td>".$butterfly[$i][2]."</td>".
                         "<td>".$butterfly[$i][3]."</td>".
                         "<td>".$butterfly[$i][4]."</td>".
                        "<td>".$butterfly[$i][5]."</td>".
                          "<td>".$butterfly[$i][6]."</td>".
                         "<td>".$butterfly[$i][7]."</td>".
                        "</tr>";
                
            }
            ?>
        </table>
                  </div></div></div>
            
    </body>
</html>

