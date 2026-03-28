
<?php
// Turn off error reporting
error_reporting(0);

// Report runtime errors
//error_reporting(E_ERROR | E_WARNING | E_PARSE);

// Report all errors
//error_reporting(E_ALL);
$con=mysqli_connect("localhost","root","","bliss_vol_all"); 
$sql6 = "SELECT ATM,ATM_price,options FROM `vol_nifty` WHERE  date = (SELECT date
FROM `vol_nifty` ORDER BY entry_number DESC  LIMIT 0, 1) and Time = (SELECT Time
FROM `vol_nifty` ORDER BY entry_number DESC  LIMIT 0, 1) and delta between 0.05 and 0.80 and options = 'CE'";                  //select db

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
              // echo serialize($data_arr); 
            }
            /*TAKING  all strike,premium and options in $data_arr*/
   $k = 0;   
   $strike_diff = array(50,100,150,200,250,300); /*strike difference that we have to check in butterfly*/
   $lot_size1 = 75;
   $lot_size2 = 150;
   $size_data = sizeof($data_arr);
for($q=0;$q<sizeof($strike_diff);$q++)/* check for every strike diff*/
{
for($j=0;$j<$size_data;$j++)/*check for every strike*/
{  $key1 = $key2 = 0;
$val = $data_arr[$j][0]; //strike
    $val1 = $val + $strike_diff[$q]; /*second strike*/
    $val1= $val1."";
    $val2 = $val1 + $strike_diff[$q];/*third strike*/
    $val2 = $val2."";
   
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
      $max_gain =round((($diff - $data_arr[$f1][1]) *$lot_size1 ) + ($lot_size2 * $data_arr[$f2][1]) - ($data_arr[$f3][1] * $lot_size1));
     // echo $data_arr[$f1][1]." ".$data_arr[$f2][1]." ".$data_arr[$f3][1]." ".($profit[$key]*$lot_size1)." ".$max_gain."<br><br>";
   $butterfly[$h][0]= $data_arr[$f1][0]."&nbsp;   CE    &nbsp;". "<span style='color:yellow'>+ 75  </span> &nbsp;@ ".$data_arr[$f1][1];/*first strike and its premium*/
    $butterfly[$h][1]= $data_arr[$f2][0]."&nbsp;   CE    &nbsp;". "<span style='color:red'>- 150  </span> &nbsp;@ ".$data_arr[$f2][1];/*second strike and its premium*/
     $butterfly[$h][2]= $data_arr[$f3][0]."&nbsp;   CE    &nbsp;". "<span style='color:yellow'>+ 75  </span> &nbsp;@ ".$data_arr[$f3][1];/*third strike and its premium*/
   $butterfly[$h][3]= $profit[$key]*$lot_size1;/*profit * lot size*/
   $butterfly[$h][4]= $max_gain;
   $butterfly[$h][5]= $data_arr[$f3][0]." - ".$data_arr[$f1][0]; /*strike range*/
   $butterfly[$h][5]= $butterfly[$h][5]."(".($data_arr[$f3][0] - $data_arr[$f1][0]).")";/*strike range and its difference)*/
   
   if($butterfly[$h][3] >= 0)
   {
      $butterfly[$h][6]= "No Risk:".$max_gain; 
   }
       else
       {     if(round(ABS($max_gain / $butterfly[$h][3]))>6)
            {
            $butterfly[$h][6]= "1:".round(ABS($max_gain / $butterfly[$h][3]));
            }
       }
            $butterfly[$h][7]= $data_arr[$f3][2];
            $h++;
      }
     unset($data_arr); 
       unset($arr_index);
         unset($profit);
    $sql6 = "SELECT ATM,ATM_price,options FROM `vol_nifty` WHERE  date = (SELECT date
FROM `vol_nifty` ORDER BY entry_number DESC  LIMIT 0, 1) and Time = (SELECT Time
FROM `vol_nifty` ORDER BY entry_number DESC  LIMIT 0, 1) and delta between 0.05 and 0.80 and options = 'PE'";                  //select db

  $result6 = mysqli_query($con,$sql6);  
            $n6=mysqli_num_rows($result6);     
           
            if($n6>0)
            {$i = 0;
              while($row=mysqli_fetch_row($result6))
              {
                  if($row != null)
                  {  //echo "fds";
                     $data_arr[$i][0] =  $row[0];                //take last date of updation assuming that vol_acc table is updating properly
                     $data_arr[$i][1] =  $row[1];  
                     $data_arr[$i][2] =  $row[2];  
                     $i++;          
                  }
               }
             //  echo serialize($data_arr); 
            }
   $k = 0;   
   $strike_diff = array(50,100,150,200,250,300);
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
                //echo $key2."fs";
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
      $max_gain = round((($diff - $data_arr[$f1][1]) * $lot_size1 ) + ($lot_size2 * $data_arr[$f2][1]) - ($data_arr[$f3][1] * $lot_size1));
     // echo $data_arr[$f1][1]." ".$data_arr[$f2][1]." ".$data_arr[$f3][1]." ".($profit[$key]*$lot_size1)." ".$max_gain."<br><br>";
   $butterfly[$h][0]= $data_arr[$f1][0]."&nbsp;   PE    &nbsp;". "<span style='color:yellow'>+ 75  </span> &nbsp;@ ".$data_arr[$f1][1];
    $butterfly[$h][1]= $data_arr[$f2][0]."&nbsp;   PE    &nbsp;". "<span style='color:red'>- 150  </span> &nbsp;@ ".$data_arr[$f2][1];
     $butterfly[$h][2]= $data_arr[$f3][0]."&nbsp;   PE    &nbsp;". "<span style='color:yellow'>+ 75  </span> &nbsp;@ ".$data_arr[$f3][1];
   $butterfly[$h][3]= $profit[$key]*$lot_size1;
   $butterfly[$h][4]= $max_gain;
   $butterfly[$h][5]= $data_arr[$f3][0]." - ".$data_arr[$f1][0];
   $butterfly[$h][5]= $butterfly[$h][5]."(".($data_arr[$f3][0] - $data_arr[$f1][0]).")";
   
   if($butterfly[$h][3] >= 0)
   {
      $butterfly[$h][6]= "No Risk:".$max_gain; 
   }
       else
       {    if(round(ABS($max_gain / $butterfly[$h][3]))>6)
                {    
            $butterfly[$h][6]= "1:".round(ABS($max_gain / $butterfly[$h][3]));
            }
       }
       $butterfly[$h][7]= $data_arr[$f3][2];
   $h++;
      }
      unset($data_arr); 
       unset($arr_index); 
        unset($profit);
       include("banknifty_butterfly.php"); 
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
 $result6 = mysqli_query($con,"SELECT date,time FROM `vol_nifty` order by entry_number DESC limit 1");
            $n6=mysqli_num_rows($result6);
            if($n6>0)
            {
              while($row=mysqli_fetch_row($result6))
              {
                  if($row != null)
                  {  //$last_date1 =  $row[0];                //take last date of updation assuming that vol_acc table is updating properly
                     $datetime = $row[0]." ".$row[1];       //taking last date and time to variable
                    // $last_time=$row[1]; 
                   //  echo $last_date1;
                   //  echo $last_time;
                  }
              }
            }
?>
<?php
        include './header.php';
      ?> 
<html>
   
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
                       <li><a  href="BlissDelta_Data.php" >Delta DashBoard</a></li>
                    <li><a  href="BlissIVHighLow.php" >Implied Volatality</a></li> 
                       
                        <li><a  href="BlissIVSpread.php" >Spread</a></li>                        
                        
                        <li><a  href="BlissSuddenMovement.php">Stock Movement</a></li>
                        <li><a  href="BlissMarginCalculator.php">Margin Calculator</a></li> 
                        <li><a  href="Bliss_Daily_Data_Display.php">Daily M2M</a></li>
                          <li><a  href="Bliss_odin_certificate.php" >Odin Certificate</a></li>
                          <li><a href="Blisslivestrategy.php"  >Strategy Advisor&nbsp;<img src="images/new.GIF" height="20px" width="40px"></a></li>
                              <li><a href="trend_news.php">BlissTrends</a></li>
                      <li><a href="BlissGetButterfly.php" class="active">Live Butterfly</a></li>
                       <li><a href="get_collar.php">Live Collar&nbsp;<img src="images/new.GIF" height="20px" width="40px"></a></li>
             </ul>  
           </div>
      </div>
      

            <div class=" col-lg-9 col-md-9 col-sm-9" >
                  <div class="title_all text-center "  <span style="padding-right: 30px"> Live Butterfly  </span> <span  class="small_font pull-right" id="" style="color:white"> <?php echo "Last Update Time : ".$datetime; ?></span>
   
     </div>     
                       <label class="form-inline btn ">
                <a href="#tab_default_1" data-toggle="tab" > BankNifty </a>
            </label> 

            <label class="btn btn-default btn-default">
                <a href="#tab_default_2" data-toggle="tab"> Nifty </a>
            </label> 
            <div class="tab-content">
            <div class="tab-pane  col-lg-12" id="tab_default_1">

            
                      <table  class="table table-striped text-left">
            <thead>
            <tr>
                 <!--<td> Options </td>
                <td> Long </td>
                <td> Short </td>
                 <td> Long </td>
                  <td> Fix Loss </td>
                   <td> Max Gain </td>
                    <td> Range </td>
                    <td> Risk/Reward </td>-->
                    
                <!--Above code commented and Below code written by Jignesh-->
                
                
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
                /*echo "<tr>".
                        "<td>".$butterfly_bn[$i][7]."</td>".
                    "<td>".$butterfly_bn[$i][0]."</td>".
                         "<td>".$butterfly_bn[$i][1]."</td>".
                         "<td>".$butterfly_bn[$i][2]."</td>".
                         "<td>".$butterfly_bn[$i][3]."</td>".
                         "<td>".$butterfly_bn[$i][4]."</td>".
                        "<td>".$butterfly_bn[$i][5]."</td>".
                          "<td>".$butterfly_bn[$i][6]."</td>".
                         
                        "</tr>";*/
                
                // Above code commented and Below code written by Jignesh
                
                echo "<tr>".
                         
                         "<td>".$butterfly_bn[$i][0]."<br>".$butterfly_bn[$i][1]."<br>".$butterfly_bn[$i][2]."</td>".
                      //  "<td> Bank Nifty <br>".$butterfly_bn[$i][0]."<br>".$butterfly_bn[$i][1]."<br>".$butterfly_bn[$i][2]."</td>".
                       /*  "<td>".$butterfly_bn[$i][1]."</td>".
                         "<td>".$butterfly_bn[$i][2]."</td>".*/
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
            </div>
            <div class="tab-pane active col-lg-12" id="tab_default_2">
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
                    <td> Risk/Reward </td>-->
                    
                <!--Above code commented and Below code written by Jignesh-->
                
                     <td> Strategy </td>
                    <td> Fix Loss </td>
                    <td> Max Gain </td>
                    <td> Range </td>
                    <td> Risk/Reward </td>
                    
                    
            </tr>
            </thead>
            <?php
            for($i=0;$i<sizeof($butterfly);$i++)
            {  if($butterfly[$i][6]!= "")
                 {
               /* echo "<tr>".
                        "<td>".$butterfly[$i][7]."</td>".
                    "<td>".$butterfly[$i][0]."</td>".
                         "<td>".$butterfly[$i][1]."</td>".
                         "<td>".$butterfly[$i][2]."</td>".
                         "<td>".$butterfly[$i][3]."</td>".
                         "<td>".$butterfly[$i][4]."</td>".
                        "<td>".$butterfly[$i][5]."</td>".
                          "<td>".$butterfly[$i][6]."</td>".
                         
                        "</tr>";*/
                // Above code commented and Below code written by Jignesh
                echo "<tr>".
                         
                         "<td>".$butterfly[$i][0]."<br>".$butterfly[$i][1]."<br>".$butterfly[$i][2]."</td>".
                      //  "<td> Bank Nifty <br>".$butterfly_bn[$i][0]."<br>".$butterfly_bn[$i][1]."<br>".$butterfly_bn[$i][2]."</td>".
                       /*  "<td>".$butterfly_bn[$i][1]."</td>".
                         "<td>".$butterfly_bn[$i][2]."</td>".*/
                         "<td>".$butterfly[$i][3]."</td>".//fix loss
                          "<td>".$butterfly[$i][4]."</td>".//max gain
                        "<td>".$butterfly[$i][5]."</td>".//range
                         "<td>".$butterfly[$i][6]."</td>".//risk/reward   
                          //"<td>".$butterfly_bn[$i][7]."</td>".//option type
                        "</tr>";
                 }
                
            }
            ?>
        </table>
                   
            </div>
        </div>
       
                 </div></div>
           <?php
include("html/footer.html");
?>
    </body>
</html>

