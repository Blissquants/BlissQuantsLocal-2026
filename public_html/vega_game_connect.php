<?php
$n=0;
error_reporting(0);                                 //mysqli_num_rows is showing error so this will not display any error
ini_set('display_errors', 0);
//$dat1 =  $_POST['date1'];

//$dates1 = "2016-11-25";
//$sort =  $dat1['sort'];
$search = $dat1['search'];
$search = "";
$dates1 = "week";
/*allocate table column name according to time filter*/
$array_all_m  = array();;
$total_data = 0;
include('db_connect.php');
$result_nifty = mysqli_query($con,"SELECT date,time FROM `nse_vol_nifty` order by entry_number DESC LIMIT 1");
                    $n_row_nifty =mysqli_num_rows($result_nifty);
                    if($n_row_nifty >0)
                    {
                        while($row=mysqli_fetch_row($result_nifty))
                        {
                            if($row != null)
                            {  
                               $last_date =  $row[0]." ".date("g:i a", strtotime("$row[1]"));                //take last date of updation assuming that vol_acc table is updating properly
                               $last_date1 =  $row[0];
                              
                          // $last_time_12h = ;
                               /*  $datetime = $row[0]." ".$row[1];       //taking last date and time to variable
                               $last_time=$row[1];*/
                             //  echo $last_date1;
                            }
                        }
                    }
        /*if search is empty then retrieve all script having last time */
      $sql = "SELECT * FROM `companies` order by c_name ASC";    
            
            $result_scrip=mysqli_query($con,$sql);
            $n_scrip=mysqli_num_rows($result_scrip);
                if($n_scrip>0)
                  {
                    while($row_scrip=mysqli_fetch_row($result_scrip))                                     //inserting all fetch value to array
                    {  // echo "hello";
                        if($row_scrip != null)
                        {//echo serialize($row);
                            $name = $row_scrip[1];
                           $d_name = $row_scrip[2];
                   
                   $table_name = strtolower("vol_".$name);
                    $nse_table_name = strtolower("nse_vol_".$name);
                    /*get vol from bliss_vol database*/
                     
                    //$sql = "select date,time,spot,ROUND( ATM_price, 2),ATM_vol,days_of_expire,ATM from `$table_name` Group by date DESC LIMIT 1,1";                                     //FETCHING ALL company namre from db
                  $sql = "SELECT a.date,a.time,a.spot,AVG(a.ATM_vol),a.ATM_vol FROM (select date,time,spot,ATM_vol from `$nse_table_name` WHERE DAYS_OF_EXPIRE > 4 order  by entry_number DESC LIMIT 5) a";
                    $result=mysqli_query($con,$sql);
                    $n=mysqli_num_rows($result);
                    /*if there is no search value in highlow_vol table then search in bliss_vol database*/      
                        if($n > 0 )
                        {
                            while($row=mysqli_fetch_row($result))                                     //inserting all fetch value to array
                            {
                                if($row != null)
                                {/*insert high data in array*/
                                    $array_all_m[$total_data][0] = $name; //script name
                                        $array_all_m[$total_data][1] = $row[2]; //script name

                                        $last_date_script = $row[0];
                                        $array_all_m[$total_data][3] = Round($row[4],1);  //high
                                        
                                            $array_all_m[$total_data][6] = Round($row[3],1);
                                       
                                       // $total_data = $total_data + 1;
                                }
                            }
                        }/*retrieve low data only when search is empty*/
       
                        $sql = "select date,time,spot,ROUND( ATM_vol, 1),days_of_expire from `$table_name`  order by entry_number desc limit 1";                                     //FETCHING ALL company namre from db

                         $result=mysqli_query($con,$sql);
                         $n=mysqli_num_rows($result);

                        // $total_data = 0 ;

                         /*if there is no search value in highlow_vol table then search in bliss_vol database*/      
                          if($n > 0 )
                          {
                         while($row=mysqli_fetch_row($result))                                     //inserting all fetch value to array
                         {
                             if($row != null)
                             {/*insert high data in array*/
                                 //echo $array_all_m[$total_data][6]." ".$row[3]." ".$table_name."<br>";
                                 $array_all_m[$total_data][2] = $row[0];     //last vol  
                                      $array_all_m[$total_data][4] = $row[3];  //high
                                      $array_all_m[$total_data][5] = $array_all_m[$total_data][4] - $array_all_m[$total_data][3]; //low

                                  
                             }
                         }
                       }/*retrieve low data only when search is empty*/
                            if(isset($array_all_m[$total_data][0]))
                            {       
                                 if((($array_all_m[$total_data][6] + 1) <  $array_all_m[$total_data][4]) && $last_date_script ==  $last_date1)
                                   {
                                        $total_data = $total_data + 1;
                                   }
                            }
                        }
                     }
                  }
        echo json_encode(array("a" => $array_all_m,"b" => $last_date));  //json code to encrypt
        
    
   /* function subval_sort($a,$subkey) {
	foreach($a as $k=>$v) {
		$b[$k] = strtolower($v[$subkey]);
	}
	asort($b);
	foreach($b as $key=>$val) {
		$c[] = $a[$key];
	}
	return $c;
}*/
function option_implied_volatility($call,$S,$X,$r,$t,$o) { 
// call = Boolean (to calc call, call=True, put: call=false)
// S = stock prics, X = strike price, r = no-risk interest rate
// t = time to maturity
// o = option price
 
// define some temp vars, to minimize function calls
  $sqt = sqrt($t);
  $MAX_ITER = 100;
  $ACC = 0.0001;
 
  $sigma = ($o/$S)/(0.398*$sqt);
  for ($i=0;$i<$MAX_ITER;$i++) {
    $price = black_scholes($call,$S,$X,$r,$sigma,$t);
    $diff = $o-$price;
    if (abs($diff) < $ACC) return $sigma;
    $d1 = (log($S/$X) + $r*$t)/($sigma*$sqt) + 0.5*$sigma*$sqt;
    $vega = $S*$sqt*cumnormdist($d1);
    $sigma = $sigma+$diff/$vega;
  }
  return "Error, failed to converge";
 
}
function black_scholes($call,$S,$X,$r,$v,$t) { 
// call = Boolean (to calc call, call=True, put: call=false)
// S = stock prics, X = strike price, r = no-risk interest rate
// v = volitility (1 std dev of S for (1 yr? 1 month?, you pick)
// t = time to maturity
 
// define some temp vars, to minimize function calls
  $sqt = sqrt($t);
  $Nd2;  //N(d2), used often
  $nd1;  //n(d1), also used often
  $ert;  //e(-rt), ditto
  $delta;  //The delta of the option
 
  $d1 = (log($S/$X) + $r*$t)/($v*$sqt) + 0.5*($v*$sqt);
  $d2 = $d1 - ($v*$sqt);
 
  if ($call) {
    $delta = N($d1);
    $Nd2 = N($d2);
  } else { //put
    $delta = -N(-$d1);
    $Nd2 = -N(-$d2);
  }
 
  $ert = exp(-$r*$t);
  $nd1 = cumnormdist($d1);
 
  $gamma = $nd1/($S*$v*$sqt);
  $vega = $S*$sqt*$nd1;
  $theta = -($S*$v*$nd1)/(2*$sqt) - $r*$X*$ert*$Nd2;
  $rho = $X*$t*$ert*$Nd2;
 
  return ( $S*$delta-$X*$ert *$Nd2);
 
}
function cumnormdist($x)
{
  $b1 =  0.319381530;
  $b2 = -0.356563782;
  $b3 =  1.781477937;
  $b4 = -1.821255978;
  $b5 =  1.330274429;
  $p  =  0.2316419;
  $c  =  0.39894228;

  if($x >= 0.0) {
      $t = 1.0 / ( 1.0 + $p * $x );
      return (1.0 - $c * exp( -$x * $x / 2.0 ) * $t *
      ( $t *( $t * ( $t * ( $t * $b5 + $b4 ) + $b3 ) + $b2 ) + $b1 ));
  }
  else {
      $t = 1.0 / ( 1.0 - $p * $x );
      return ( $c * exp( -$x * $x / 2.0 ) * $t *
      ( $t *( $t * ( $t * ( $t * $b5 + $b4 ) + $b3 ) + $b2 ) + $b1 ));
    }
}
function N($z) {
  $b1 =  0.31938153;
  $b2 = -0.356563782;
  $b3 =  1.781477937;
  $b4 = -1.821255978;
  $b5 =  1.330274429;
  $p  =  0.2316419;
  $c2 =  0.3989423;
  $a= abs($z);
  if ($a>6.0) {return 1.0;} 
  $t = 1.0/(1.0+$a*$p);
  $b = $c2*exp((-$z)*($z/2.0));
  $n = (((($b5*$t+$b4)*$t+$b3)*$t+$b2)*$t+$b1)*$t;
  $n = 1.0-$b*$n;
  if ($z < 0.0) {$n = 1.0 - $n;}
  return $n;
}  
?>

