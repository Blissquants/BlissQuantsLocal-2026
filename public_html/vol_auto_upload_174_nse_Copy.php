<html>
    <head>
    </head>
    <body>


        <table id="vol-table" class=" table table-striped text-center table-bordered" >
            <thead>

                <?php
                include 'header.php';
                include("./db_connect.php");
                $con_server = mysqli_connect("www.blissquants.com:3306", "blissquants", "bliss", "bliss");

                error_reporting(0);
                $today = date('Y-m-d');
                $day_before = date('Y-m-d', strtotime('-6 days', strtotime($today)));

                $comp_number = 0;
                $affected_row_server = 0;
                $affected_row = 0;
                // $sql = "SELECT * FROM `companies` order by c_name ASC";                                     //FETCHING ALL company namre from d
                // $result = mysqli_query($con, $sql);
                // // echo "fsdf".$n;
                // $n = mysqli_num_rows($result);
                // if ($n > 0) {
                //     while ($row = mysqli_fetch_row($result)) {                                     //inserting all fetch value to array
                //         if ($row != null) {
                //             $array2[] = $row[0];
                //             $array3[] = $row[1];
                //         }
                //     }
                //     //to get last date aND time
                // } else {
                //     echo "No Data";
                // }
                
                $array2[] = "BANKNIFTY";
                // $array3[] = $row[1];
                // $rs = mysqli_query($con, "select date from `op_nifty`  order by date desc limit 1");
                $last_trade_date = "2024-05-10"; //mysqli_fetch_row($rs);

                //  $array2 = array('MRF');
                for ($i = 0; $i < sizeof($array2); $i++) {                                               //calculate last inserted value is maximum/minimum of companies or not
                    $table_name_option = "op_" . strtolower($array2[$i]);
                    $table_name_option = rtrim($table_name_option);
                    $table_name_option = ltrim($table_name_option);
                    echo $table_name_option." ".serialize($last_trade_date);
                    $vol_data;
					/* date > "2020-03-01" */
                    $table_name_fut = rtrim(ltrim("fut_" . strtolower($array2[$i])));
                    $rs = mysqli_query($con, "select s1.date,s1.exp_date,s1.spot,s1.strike,s1.close,min(s1.distance),s1.day_left,s1.qty from (SELECT date,exp_date,strike,spot, ABS( strike - spot ) AS distance,close,day_left,qty FROM `$table_name_option` where date = '$last_trade_date' and  op_type = 'CE' and mark_as_delete = 0 and day_left >0 and CAST(strike as DECIMAL(10,2)) > cast(spot as DECIMAL(10,2)) ORDER BY `distance` ASC)s1 group by date order by date asc");
                    $n = mysqli_num_rows($rs);

                    echo "fsdf".$n;
                    if ($n > 0) {
                        while ($row = mysqli_fetch_row($rs)) {                                     //inserting all fetch value to array
                            if ($row != null) {
                                $vol_data[] = $row;
                            }
                            }
                        //to get last date aND time
                    }
                    $table_name = strtolower("nse_vol_" . strtolower($array2[$i]));
                    $table_name = rtrim($table_name);
                    $table_name = ltrim($table_name);
                    echo $vol_data;
                    for ($k = 0; $k < sizeof($vol_data); $k++) {
                        $spot = 0;
                        $date1 = $vol_data[$k][0];
                        //  $rs = mysqli_query($con,"DELETE FROM `$table_name` where date = '$date1'");
                        $rs_future = mysqli_query($con, "select close from `$table_name_fut` where date = '$date1'");

                        while ($row = mysqli_fetch_row($rs_future)) {                                     //inserting all fetch value to array
                            if ($row != null) {
                                $spot = $row[0];
                            }
                        }

                        $time1 = "16:00:00";
                        $ex_date = $vol_data[$k][1];
                        $atm = floatval($vol_data[$k][3]);
                        $eq = floatval($vol_data[$k][2]);
                        $atm_price = $vol_data[$k][4];
                        $ex_days = $vol_data[$k][6];
                        $volume = $vol_data[$k][7];
                        if (($spot > $atm && ($spot - $atm) > $atm_price) || $spot == 0) {
                            $atm_vol = 0.00;
                            $delta = 0.00;
                            // $atm_vol = 0;
                        } else {
                            $atm_vol = option_implied_volatility(true, $spot, $atm, 0, $ex_days / 365, $atm_price);
                            $delta = OptionDelta("C", $spot, $atm, $ex_days / 365, 0.01, $atm_vol, 0.01);
                            $atm_vol = Round($atm_vol * 100, 1);
                        }


                        // $atm_vol = "<script> option_implied_volatility(true,1401.95,1400,0,20/365,35.4); <script>";
                        //   option_implied_volatility(true,1327.85,1320,0,16/365,30.4)*100 ; 
                        echo "<tr>"
                        . "<td>" . $table_name_option . "</td>"
                        . "<td>" . $date1 . "</td>"
                        . "<td>" . $time1 . "</td>"
                        . "<td>" . $ex_date . "</td>"
                        . "<td>" . $eq . "</td>"
                        . "<td>" . $spot . "</td>"
                        . "<td></td>"
                        . "<td></td>"
                        . "<td></td>"
                        . "<td></td>"
                        . "<td></td>"
                        . "<td></td>"
                        . "<td>" . $atm . "</td>"
                        . "<td>" . $atm_price . "</td>"
                        . "<td>" . $atm_vol . "</td>"
                        . "<td>" . $ex_days . "</td>"
                        . "<td>" . $volume . "</td>"
                        . "<td>" . $delta . "</td>"
                        . "<td>" . $affected_row . "</td>"
                        . "<td></td>"
                        . "<td></td>"
                        . "<tr>";
                        if ($atm_vol != 0 || $delta != 0) {
                            $rs = mysqli_query($con, "INSERT INTO `$table_name` VALUES (DEFAULT,'$date1','$time1','$ex_date','$eq','$spot','','','','','','','$atm','$atm_price','$atm_vol','$ex_days','$volume','$delta','','','') ON DUPLICATE KEY UPDATE time = '$time1', expiry_date = '$ex_date',	spot = '$spot',ATM_price = '$atm_price',ATM_vol = '$atm_vol',days_of_expire = '$ex_days',delta ='$delta' ");
                            $affected_row = $affected_row + mysqli_affected_rows($con);
                            $rs = mysqli_query($con_server, "INSERT INTO `$table_name` VALUES (DEFAULT,'$date1','$time1','$ex_date','$eq','$spot','','','','','','','$atm','$atm_price','$atm_vol','$ex_days','$volume','$delta','','','') ON DUPLICATE KEY UPDATE time = '$time1', expiry_date = '$ex_date',	spot = '$spot',ATM_price = '$atm_price',ATM_vol = '$atm_vol',days_of_expire = '$ex_days',delta ='$delta' ");
                            $affected_row_server = $affected_row_server + mysqli_affected_rows($con_server);
                        }
                    }
                    unset($vol_data);
                }
                if ($affected_row == 0) {
                    $status = "unchanged";
                } else {
                    $status = "changed";
                }
                if ($affected_row_server == 0) {
                    $status_server = "unchanged";
                } else {
                    $status_server = "changed";
                }
                $date_stamp = date('Y-m-d H:i:s');
                // $rs = mysqli_query($con, "INSERT INTO `bliss_upload_status` values (DEFAULT,'NSE_data_local','$status','$affected_row','$date_stamp')");
                //      $rs = mysqli_query($con, "INSERT INTO `bliss_upload_status` values (DEFAULT,'NSE_data_server','$status_server','$affected_row_server','$date_stamp')  ");
                $rs = mysqli_query($con, "UPDATE `bliss_upload_status` SET status = '$status',num_row_change = '$affected_row',date = '$date_stamp' where table_name = 'NSE_data_local'");
                $rs = mysqli_query($con, "UPDATE `bliss_upload_status` SET status = '$status_server',num_row_change = '$affected_row_server',date = '$date_stamp' where table_name = 'NSE_data_server'");

                mysqli_close($con);
                mysqli_close($con_server);
                /* $txt = "Data Uploaded Successfully";
                  $to ="Falguni Vahora <falguni.vahora@blissquants.com>,Falguni Vahora <sfalguni.v@gmail.com>,Vineet Jain <vineet.jain@blissquants.com>";
                  // $to ="Vineet Jain <vineet.jain@blissquants.com>";
                  $subject="NSE Option Data uploaded    ".  $today;
                  $headers  = 'MIME-Version: 1.0' . "\r\n";
                  $headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
                  //          $headers .="cc:Rupak Shah <rupak.shah99@gmail.com>";
                  mail($to, $subject, $txt, $headers); */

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

//echo serialize($vol_data);
//echo " <script type='text/javascript'> window.location = 'excel_upload.php'</script>";*/
                ?>
            </thead>
    </body>