<?php
        include './header.php';
      
// Turn off error reporting
error_reporting(0);

// Report runtime errors
//error_reporting(E_ERROR | E_WARNING | E_PARSE);

// Report all errors
//error_reporting(E_ALL);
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
$sql_call = "SELECT ATM,ATM_price,options,days_of_expire,date,time FROM `vol_banknifty` WHERE  date = (SELECT date
FROM `vol_banknifty` ORDER BY entry_number DESC  LIMIT 0, 1) and Time = (SELECT Time
FROM `vol_banknifty` ORDER BY entry_number DESC  LIMIT 0, 1) and delta between 0.05 and 0.80 and options = 'CE' and days_of_expire < 7";                  //select db

  $result6 = mysqli_query($con,$sql_call);  
            $n6=mysqli_num_rows($result6);     
            
            if($n6>0)
            {$i = 0;
            
              while($row=mysqli_fetch_row($result6))
              {
                  if($row != null)
                  {  
                     $data_arr_call[$i][0] =  $row[0];       /*strike*/
                     $data_arr_call[$i][1] =  $row[1];  /*premium*/
                     $data_arr_call[$i][2] =  $row[2];  /*options*/
                     $i++;     
                     $days_of_expire = $row[3];
                         $last_date1 = $row[4];                //take last date of updation assuming that vol_acc table is updating properly
                      
                        $last_time = $row[5];
   $last_time_12h = date("g:i a", strtotime("$last_time"));
                  }
               }
           //    echo serialize($data_arr_call)."<br><br>"; 
            }
            
    $con=mysqli_connect("localhost","root","","bliss_vol_all"); 
$sql_put = "SELECT ATM,ATM_price,options FROM `vol_banknifty` WHERE  date = (SELECT date
FROM `vol_banknifty` ORDER BY entry_number DESC  LIMIT 0, 1) and Time = (SELECT Time
FROM `vol_banknifty` ORDER BY entry_number DESC  LIMIT 0, 1) and delta between 0.05 and 0.80 and options = 'PE' and days_of_expire < 7";                  //select db

  $result6 = mysqli_query($con,$sql_put);  
            $n6=mysqli_num_rows($result6);     
            
            if($n6>0)
            {$i = 0;
            
              while($row=mysqli_fetch_row($result6))
              {
                  if($row != null)
                  {  
                     $data_arr_put[$i][0] =  $row[0];       /*strike*/
                     $data_arr_put[$i][1] =  $row[1];  /*premium*/
                     $data_arr_put[$i][2] =  $row[2];  /*options*/
                     $i++;          
                  }
               }
             //  echo serialize($data_arr_put)."<br><br>"; 
            }
             $k = 0;     
    $strike_diff = array(100,200,300,2000,500,600); /*strike difference that we have to check in butterfly*/
   $lot_size1 = 200;
  //if(isset($data_arr_call))
   $size_data = sizeof($data_arr_call);
/*else 
   $size_data = 0;*/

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
                    <li><a  href="BlissIVHighLow.php" >Implied Volatality</a></li> 
                    <li><a href="get_collar.php">Live Strategy</a></li>
                    <li><a  href="Bliss_Daily_Data_Display.php">Daily M2M</a></li>
                    <li><a href="Imbalance_vol_spread.php" class="active">Extra</a></li>
                </ul>  

           </div>
      </div>
      

            <div class=" col-lg-9 col-md-9 col-sm-9" >
                  <div class="title_all text-center ">  <span style="padding-right: 30px"> Box Strategy  </span><span  class='small_font pull-right'  style='color:white'> Last Update Time : <?php echo $last_date1."   ".$last_time_12h ; ?></span>
   
     </div>     
                <ul class="nav nav-tabs">
                    <li ><a href="BlissGetBoxSpread.php">Long Nifty Box</a></li>
                    <li><a href="Bliss_Nifty_ShortBox.php">Short Nifty Box</a></li>
                    <li ><a href="BlissBanknifty_LongBox.php">Long BankNifty Box</a></li>
                    <li class="active"><a href="BlissBN_ShortBox.php">Short BankNifty Box</a></li>
                </ul>
                <?php
                
                 echo"<div class = 'col-lg-10 col-md-10 col-sm-10'><table class='table table-striped '><thead><tr>
                                                 <td>Strategy CMP : ".$cmp."</td>"
                                                     
                                                       
                                                        
                                                      
                ."<td>Profit / Loss (Margin Around 7.5L)</td>"
                 
                                                   ."</tr></thead><tbody>";
                $m = 0;   
                for($q=0;$q<sizeof($strike_diff);$q++)/* check for every strike diff*/
{
for($j=0;$j<$size_data;$j++)/*check for every strike*/
{  $key1 = $key2 = 0;
$val = $data_arr_call[$j][0]; //strike
    $val1 = $val + $strike_diff[$q]; /*second strike*/
    $val1= $val1."";
    /*$val2 = $val1 + $strike_diff[$q];
    $val2 = $val2."";*/
   
            $key0  = recursive_array_search($val1, $data_arr_call); /*give index value of second strike*/
            $key2 = recursive_array_search($val1, $data_arr_put); /*give index value of second strike*/
            $key1 = recursive_array_search($val, $data_arr_put); /*give index value of third strike*/
            
           if($key1 != 0 && $key2 != 0 && $key0 != 0)
            {
                //echo $key2."fs";
                $arr_index[$k][0] = $val; /* first strike */
                $arr_index[$k][1] = $val1; /* second strike */
                $arr_index[$k][3] = $key1; /* first strike */
                $arr_index[$k][4] = $key2; /* second strike */
            //    $arr_index[$k][2] = $key2; /* third strike */
                $ITM_call = $data_arr_call[$j][1];
                $OTM_call = $data_arr_call[$key0][1];
                $ITM_put = $data_arr_put[$key2][1];
                $OTM_put = $data_arr_put[$key1][1];
               $total_intrinsic = $strike_diff[$q] * 200;
                $total_premium = (($ITM_call + $ITM_put) - ($OTM_call + $OTM_put));
             
            //interest calculation
                 $total= $val1 * 400;
              $margins=($total * 7.5) / 100;
            $interest=($margins * 1) /100;
            $oneday=$interest / 30;
            $int_till_Expiry = $oneday * $days_of_expire;
         //  echo $int_till_Expiry." ".$int_till_Expiry."<br>";
              $profit = (($total_premium - $strike_diff[$q]) * 200) - $int_till_Expiry;
               /*if($profit > 0)
               {*/
                    $ShortBox_Nifty_arr[$m][0] = $val;
               $ShortBox_Nifty_arr[$m][1] = Round($ITM_call,1);
               $ShortBox_Nifty_arr[$m][2] = $val1;
               $ShortBox_Nifty_arr[$m][3] = Round($OTM_call,1);
               $ShortBox_Nifty_arr[$m][4] = Round($OTM_put,1);
               $ShortBox_Nifty_arr[$m][5] = Round($ITM_put,1);
                 $ShortBox_Nifty_arr[$m][6] = $profit;
                $m++;
              /*    echo"<tr> <td>".$val." CE <span style='color:Red'>-200</span>  @ ".$ITM_call."<br> ".$val1." CE <span style='color:Yellow'>200</span> @  ".$OTM_call." <br><br> ".$val." PE <span style='color:Yellow'>200</span>  @  ".$OTM_put." <br> ".$val1." PE <span style='color:Red'>-200</span> @ ".$ITM_put."</td>"
                                                     
                                                     
                ."<td>".round($profit)."</td>"
                 
                                                   ."</tr>";*/
             //  }
            }
       
            
}
} 
if(isset($ShortBox_Nifty_arr))
{
 $ShortBox_Nifty_arr = subval_sort($ShortBox_Nifty_arr,6); 
 for($i = 0 ; $i < sizeof($ShortBox_Nifty_arr) ; $i++)
 {
 echo"<tr> <td>".$ShortBox_Nifty_arr[$i][0]." CE <span style='color:Red'>-200</span> @ ".$ShortBox_Nifty_arr[$i][1]."<br> ".$ShortBox_Nifty_arr[$i][2]." CE <span style='color:Yellow'>200</span> @  ".$ShortBox_Nifty_arr[$i][3]." <br><br> ".$ShortBox_Nifty_arr[$i][0]." PE <span style='color:Yellow'>200</span>  @  ".$ShortBox_Nifty_arr[$i][4]." <br> ".$ShortBox_Nifty_arr[$i][2]." PE <span style='color:Red'>-200</span> @ ".$ShortBox_Nifty_arr[$i][5]."</td>"
                                                     
                                                     
                ."<td>".round($ShortBox_Nifty_arr[$i][6])."</td>"
                 
                                                   ."</tr>";
 
 }
}
echo"</tbody></table></div></div>";
                ?>
                
                
                     </div>
            
           <?php
include("html/footer.html");
?>
    </body>
</html>


<?php

function recursive_array_search($needle,$haystack) {
    foreach($haystack as $key=>$value) {
        $current_key=$key;
        if($needle===$value OR (is_array($value) && recursive_array_search($needle,$value) !== false)) {
            return $current_key;
        }
    }
    return false;
}
function subval_sort($a,$subkey) {
	foreach($a as $k=>$v) {
		$b[$k] = strtolower($v[$subkey]);
	}
	asort($b);
	foreach($b as $key=>$val) {
		$c[] = $a[$key];
	}
	return $c;
}
//echo serialize($arr_index);   