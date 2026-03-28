<?php

//set_error_handler("sqlErrorHandler");
//set_time_limit(12000);
//excel reader file for import data from excel
/* include 'public_html\excel_reader\excel_reader.php';       // include the class
  include("public_html/header.php"); */
include("header.php");
date_default_timezone_set('Asia/Kolkata');
//$excel = new PhpExcelReader;   
// creates object instance of the class
require_once "PHPExcel-1.8/Classes/PHPExcel.php";
//taking file name
//$file_path = $_FILES["files"]["name"]; //only .xls is recieved
//declaration
$ex_date;
$n = 0;
$market_time = "15:30:00";

$affected_row = 0;
$affected_row_server = 0;
//setting maximum execution time 
$tmpfname = "//192.168.119.24/tempBliss_192.168.105.174_spider/lossc.xlsx";
$excelReader = PHPExcel_IOFactory::createReaderForFile($tmpfname);
$excelObj = $excelReader->load($tmpfname);
$worksheet = $excelObj->getSheet(0);
$lastRow = $worksheet->getHighestRow();
$format = 'yyyy-mm-dd';
$affected_row = 0;
//  echo serialize($worksheet);
echo "<table class='table table-striped'>";
/* here we have create 3 for loop because of an error mysql has gone away */
include('db_connect.php');
//    include('public_html/db_connect_server.php'); 
$close = 0;
?>
<thead>
  <th class='col-lg-1'>client id</th>
<th class='col-lg-1'>Client Name</th>
<th class='col-lg-1'>Scrip Name</th>
<th class='col-lg-1'>Current Date</th>
 <th class='col-lg-1'>Ex date </th>
<th class='col-lg-1'> Qty</th>

<th class='col-lg-1'>Rate</th>

<th class='col-lg-1'> Amount</th>
<th class='col-lg-1'><span >  Close Price</span></th>

<th class='col-lg-1'>Book PL </th>
<th class='col-lg-1'>Notional PL</th>
<th class='col-lg-1'>Tota PL</th>
<th class='col-lg-1'>Type</th>
<th class='col-lg-1'>10 Up</th>
<th class='col-lg-1'>10 Down</th>
</thead>
<tbody>

<?php
for ($row = 2; $row <= $lastRow; $row++) {

    if ($worksheet->getCell('I' . $row)->getFormattedValue() != "" && $worksheet->getCell('I' . $row)->getFormattedValue() != 0) {
        echo "<tr><td>";

        $c_name1 = $worksheet->getCell('B' . $row)->getValue();
        $c_name1 = rtrim(ltrim(strtolower($c_name1)));

        echo $c_name1;
        echo "</td><td>";
        $name = $worksheet->getCell('C' . $row)->getFormattedValue();
        echo $name;
        echo "</td><td>";
        $name = $worksheet->getCell('G' . $row)->getFormattedValue();
        echo $name;
        echo "</td><td>";
        $date = $worksheet->getCell('D' . $row)->getFormattedValue();

       
        $sec_type = $worksheet->getCell('E' . $row)->getFormattedValue();
       
        $op_string = preg_replace('/\s+/', ' ', $worksheet->getCell('F' . $row)->getFormattedValue());

        

        $name = $worksheet->getCell('G' . $row)->getFormattedValue();
        //  echo $strike;                         
       

        $date = $worksheet->getCell('H' . $row)->getFormattedValue();
        if ($date != "") {
            $date = date("Y-m-d", strtotime($date));
            echo $date;
        } else {
            echo $date . "_not";
        }

        // echo $date;
        // echo $name;                         
        echo "</td><td>";
        $date1 = $worksheet->getCell('A' . $row)->getFormattedValue();

        if ($date1 != "") {
            $date1 = date("Y-m-d", strtotime($date1));
            echo $date1;
        } else {
            echo $date1 . "_not";
        }


        echo "</td><td>";
        $qty = $worksheet->getCell('I' . $row)->getFormattedValue();
        echo $qty;
        echo "</td><td>";

        $op_price = $worksheet->getCell('J' . $row)->getFormattedValue();
        echo $op_price;
        echo "</td><td>";
        $name = $worksheet->getCell('K' . $row)->getFormattedValue();
        echo $name;

        echo "</td><td>";
        $name = $worksheet->getCell('L' . $row)->getFormattedValue();
        echo $name;

        echo "</td><td>";
        $name = $worksheet->getCell('M' . $row)->getFormattedValue();
        echo $name;

        echo "</td><td>";
        $name = $worksheet->getCell('N' . $row)->getFormattedValue();
        echo $name;

       

        echo "</td><td>";
        $close = 0;
        $ex_days = 0;
        $iv = 0;
        $spot_ten_change = 0;
        if ($sec_type == 'DERIVATIVES') {

            $split = explode(" ", $op_string);

            if ($op_price != 0 || $op_price != "0") {
                if (count($split) > 2) {
                    echo "</td><td>";

                   
                    $scrip = $split[0];
                    $op_type = $split[2];
                    ;
                    $strike = $split[3];
                    $table_name_fut = "fut_" . $scrip;
                    //  echo $table_name_fut;
                     echo $op_type;
                    $sql_close = "SELECT Close,day_left FROM `$table_name_fut` where Date = '$date1'";

                    $result_close = mysqli_query($con, $sql_close);
                    $n_close = mysqli_num_rows($result_close);
                    if ($n_close > 0) {
                        while ($row1 = mysqli_fetch_row($result_close)) {                                     //inserting all fetch value to array  // echo "hello";
                            if ($row1 != null) {//echo serialize($row);
                                $close = Round($row1[0], 1);
                                $ex_days = Round($row1[1], 1);
                            }
                            if ($op_type == "ce" || $op_type == "CE") {
                                $call = "true";
                                $op = 'c';
                                
                            } elseif ($op_type == "pe" || $op_type == "PE") {
                                $op = 'p';
                                $call = "false";
                            }



                            $spot_ten_change = $close + ($close * 0.1);




                            // $iv =    Round(option_implied_volatility($call,$close,$strike,0,$ex_days/365,$op_price) * 100,1);
                            $option_price = Round(BlackScholes($op, $spot_ten_change, $strike, $ex_days / 365, 0, $iv + 8), 1);

                            // $call = "true";
                            $spot_ten_change = $close - ($close * 0.1);

                            $option_price2 = Round(BlackScholes($op, $spot_ten_change, $strike, $ex_days / 365, 0, $iv + 8), 1);
                            echo "</td><td>";
                            echo $option_price * $qty; //." ".$option_price;
                              echo "</td><td>";
                            echo $option_price2 * $qty; //." ".$option_price;
                            // echo   $op." ".$spot_ten_change." ".$strike." ".$ex_days." ".$iv;
                        }

                        // $
                        //  $ten_change =  ABS((Round($option_price,1) - $position_parts[3]) * ABS($qty)); ; 
                    }
                } else {
                    echo "</td><td>";
                    //$name = $worksheet->getCell('N'.$row)->getFormattedValue();                          
                    echo "FU";
                    echo "</td><td>";
                    echo $spot_ten_change = ($op_price * 0.1) * $qty;
                     echo "</td><td>";
                    echo $spot_ten_change = -($op_price * 0.1) * $qty;
                }
            }
        } else {
            echo "</td><td>";
            //$name = $worksheet->getCell('N'.$row)->getFormattedValue();                          
            echo "EQ";
            echo "</td><td>";
            echo $spot_ten_change = ($op_price * 0.1) * $qty;
               echo "</td><td>";
            echo $spot_ten_change = -($op_price * 0.1) * $qty;
        }

        $name = $worksheet->getCell('O' . $row)->getFormattedValue();
        // echo $name;                         
       
        echo "</td></tr>";
    }
}
echo "</tbody></table>";
function BlackScholes($call_put_flag, $S, $X, $T, $r, $v) {
    $r = $r / 100;
    $v = $v / 100;
    $d1 = ( log($S / $X) + ($r + pow($v, 2) / 2) * $T ) / ( $v * pow($T, 0.5) );
    $d2 = $d1 - $v * pow($T, 0.5);
    if ($call_put_flag == 'c') {
        return $S * CND($d1) - $X * exp(-$r * $T) * CND($d2);
        $nom = "Call Price";
    } else {
        return $X * exp(-$r * $T) * CND(-$d2) - $S * CND(-$d1);
        $nom = 4;
//"Put Price";
    }
}

function CND($x) {
    $Pi = 3.141592653589793238;
    $a1 = 0.319381530;
    $a2 = -0.356563782;
    $a3 = 1.781477937;
    $a4 = -1.821255978;
    $a5 = 1.330274429;
    $L = abs($x);
    $k = 1 / ( 1 + 0.2316419 * $L);
    $p = 1 - 1 / pow(2 * $Pi, 0.5) * exp(-pow($L, 2) / 2) * ($a1 * $k + $a2 * pow($k, 2) + $a3 * pow($k, 3) + $a4 * pow($k, 4) + $a5 * pow($k, 5) );
    if ($x >= 0) {
        return $p;
    } else {
        return 1 - $p;
    }
}

Function OptionDelta($OptionType, $s, $x, $t, $r, $V, $d) {
    If ($x == 0 Or $V == 0 Or $V == 1 Or $t == 0) {
        return 0;
    } Else {
        If ($OptionType == "C") {
            If ($t == 0) {
                If ($s == $x)
                    $OptionDelta = 0.5;
                ElseIf ($s > $x)
                    $OptionDelta = 1;
                ElseIf ($s < $x)
                    $OptionDelta = 0;
            }
            Else {
                $OptionDelta = ndist(dOne($s, $x, $t, $r, $V, $d));
            }
        } ElseIf ($OptionType == "P") {
            If ($t == 0) {
                If ($s == $x)
                    $OptionDelta = -0.5;
                ElseIf ($s > $x)
                    $OptionDelta = 0;
                ElseIf ($s < $x)
                    $OptionDelta = -1;
            }
            Else {
                $OptionDelta = ndist(dOne($s, $x, $t, $r, $V, $d)) - 1;
            }
        }
        return $OptionDelta;
    }
}

Function dOne($s, $x, $t, $r, $V, $d) {
    $log = log($s / $x);
    $sqrt = (sqrt($t));
    $sqr = pow($V, 2);
    $dOne = (log($s / $x) + ($r - $d + 0.5 * $sqr) * $t) / ($V * (sqrt($t)));

    return $dOne;
}

function option_implied_volatility($call, $S, $X, $r, $t, $o) {
// call = Boolean (to calc call, call=True, put: call=false)
// S = stock prics, X = strike price, r = no-risk interest rate
// t = time to maturity
// o = option price
// define some temp vars, to minimize function calls
    $sqt = sqrt($t);
    $MAX_ITER = 100;
    $ACC = 0.0001;

    $sigma = ($o / $S) / (0.398 * $sqt);
    for ($i = 0; $i < $MAX_ITER; $i++) {
        $price = black_scholes($call, $S, $X, $r, $sigma, $t);
        $diff = $o - $price;
        if (abs($diff) < $ACC)
            return $sigma;
        $d1 = (log($S / $X) + $r * $t) / ($sigma * $sqt) + 0.5 * $sigma * $sqt;
        $vega = $S * $sqt * ndist($d1);
        $sigma = $sigma + $diff / $vega;
    }
    return "Error, failed to converge";
}

function ndist($z) {
    return (1.0 / (sqrt(2 * PI()))) * exp(-0.5 * $z);
    //??  Math.exp(-0.5*z*z)
}

function black_scholes($call, $S, $X, $r, $v, $t) {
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

    $d1 = (log($S / $X) + $r * $t) / ($v * $sqt) + 0.5 * ($v * $sqt);
    $d2 = $d1 - ($v * $sqt);

    if ($call) {
        $delta = N($d1);
        $Nd2 = N($d2);
    } else { //put
        $delta = -N(-$d1);
        $Nd2 = -N(-$d2);
    }

    $ert = exp(-$r * $t);
    $nd1 = ndist($d1);

    $gamma = $nd1 / ($S * $v * $sqt);
    $vega = $S * $sqt * $nd1;
    $theta = -($S * $v * $nd1) / (2 * $sqt) - $r * $X * $ert * $Nd2;
    $rho = $X * $t * $ert * $Nd2;

    return ( $S * $delta - $X * $ert * $Nd2);
}

function cumnormdist($x) {
    $b1 = 0.319381530;
    $b2 = -0.356563782;
    $b3 = 1.781477937;
    $b4 = -1.821255978;
    $b5 = 1.330274429;
    $p = 0.2316419;
    $c = 0.39894228;

    if ($x >= 0.0) {
        $t = 1.0 / ( 1.0 + $p * $x );
        return (1.0 - $c * exp(-$x * $x / 2.0) * $t *
                ( $t * ( $t * ( $t * ( $t * $b5 + $b4 ) + $b3 ) + $b2 ) + $b1 ));
    } else {
        $t = 1.0 / ( 1.0 - $p * $x );
        return ( $c * exp(-$x * $x / 2.0) * $t *
                ( $t * ( $t * ( $t * ( $t * $b5 + $b4 ) + $b3 ) + $b2 ) + $b1 ));
    }
}

function N($z) {
    $b1 = 0.31938153;
    $b2 = -0.356563782;
    $b3 = 1.781477937;
    $b4 = -1.821255978;
    $b5 = 1.330274429;
    $p = 0.2316419;
    $c2 = 0.3989423;
    $a = abs($z);
    if ($a > 6.0) {
        return 1.0;
    }
    $t = 1.0 / (1.0 + $a * $p);
    $b = $c2 * exp((-$z) * ($z / 2.0));
    $n = (((($b5 * $t + $b4) * $t + $b3) * $t + $b2) * $t + $b1) * $t;
    $n = 1.0 - $b * $n;
    if ($z < 0.0) {
        $n = 1.0 - $n;
    }
    return $n;
}

?>