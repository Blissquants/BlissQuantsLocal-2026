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
                    <li><a  href="BlissIVHighLow.php" class="active">Implied Volatality</a></li> 
                    <li><a href="get_collar.php">Live Strategy</a></li>
                    <li><a  href="Bliss_Daily_Data_Display.php">Daily M2M</a></li>
                    <li><a href="Imbalance_vol_spread.php" >Extra</a></li>
                </ul>  

           </div>
      </div>
           

            <?php
          
            include("header.php");

            include("db_connect_vol_all.php");
error_reporting(0);                                 //mysql_num_rows is showing error so this will not display any error
//ini_set('display_errors', 0);
            ini_set('max_execution_time', 500);

            $n = 0;
            $total_data = 0;
            $array_all = array(array());
            $array2 = (array) null;
            $array3 = (array) null;


            mysqli_set_charset($con, 'utf8');
            $sql6 = "SELECT date,time FROM `vol_nifty` order by entry_number DESC limit 1";                  //select db

            $result6 = mysqli_query($con, $sql6);
            $n6 = mysqli_num_rows($result6);
            if ($n6 > 0) {
                while ($row = mysqli_fetch_row($result6)) {
                    if ($row != null) {
                        $last_date1 = $row[0];                //take last date of updation assuming that vol_acc table is updating properly
                        $datetime = $row[0] . " " . $row[1];       //taking last date and time to variable
                        $last_time = $row[1];
                             
                     $last_time_12h = date("g:i a", strtotime("$last_time"));
                        //echo $last_date1;
                    }
                }
            }
    $time_str = strtotime($last_time);
$time_str = $time_str - (30 * 60);
$before_time =  date("H:i:s", $time_str);;
//echo $last_time;
            $sql = "SELECT * FROM `companies` order by c_name ASC";                                     //FETCHING ALL company namre from db

            $result = mysqli_query($con, $sql);
            $n = mysqli_num_rows($result);
            echo"<div class = 'col-lg-9 col-md-9 col-sm-9'> <span  class='small_font pull-right'  style='color:white'> Last Update Time : ".$last_date1."   ".$last_time_12h."</span>
                <ul class='nav nav-tabs'>
                <li class='active'><a href='Imbalance_vol_spread.php'>Call Spread</a></li>
                <li ><a href='Imbalance_put_spread.php'>Put Spread </a></li>
                <li ><a href='BlissIVSpread.php'>Spread</a></li>
                 <li ><a href='Blisslivestrategy.php' >Strategy Advisor</a></li>
                  <li ><a href='trend_news.php'>BlissTrends</a></a></li>
                               
                  
            </ul><table class='table table-striped '><thead><tr>
               <td>Strategy</td>"
            . "<td>Delta Neutral @</td>"
            . "<td>Spread [ Vol diff in % ]</td>"
            . "<td>Fix Loss</td>"
            . "<td>Fix Profit</td>"
            . "<td>Risk/Reward</td>"
            . "<td>Margin</td>"
            . "</tr></thead><tbody>";
            if ($n > 0) {
                while ($row = mysqli_fetch_row($result)) {                                     //inserting all fetch value to array
                    if ($row != null) {
                        if ($row[1] != 'BANKNIFTY' OR $row[1] != 'NIFTY')
                        {
                            $array2[] = $row[1];
                        $array3[] = $row[2];
                        $lot_size[] = $row[3];
                        }
                    }
                }
                $qty = 2;
                for ($i = 0; $i < $n; $i++) {                                               //calculate last inserted value is maximum of particular or not  // $sel_db =  mysql_select_db("",$con);
                    $table_name = strtolower("vol_" . $array2[$i]);
                    $table_name = rtrim($table_name);

                 /*   $sql4 = "Select bTable.ATM ,iTables.ATM ,bTable.ATM_vol , iTables.en, ROUND((iTables.en - bTable.ATM_vol),1),iTables.ATM_price ,bTable.ATM_price, iTables.options, bTable.options,iTables.delta,iTables.gamma,iTables.days_of_expire,iTables.vega,bTable.delta,bTable.gamma,bTable.days_of_expire,bTable.vega 
                            FROM (SELECT ATM_vol as en,ATM,date,ATM_price,options,delta,gamma,days_of_expire,vega 
                        FROM `$table_name`
                        WHERE delta > '0.16'
                        AND delta < '0.45'
                        AND Time = (
                        SELECT Time
                        FROM `$table_name`
                        ORDER BY entry_number DESC
                        LIMIT 1 ) and options = 'PE'  )iTables, (select ATM_vol,ATM,date,ATM_price,options,delta,gamma,days_of_expire,vega FROM `$table_name` WHERE delta > '0.16'
                        AND delta < '0.45'
                        AND Time = (
                        SELECT Time
                        FROM `$table_name`
                        ORDER BY entry_number DESC
                        LIMIT 1) and options = 'PE' ORDER BY ATM DESC limit 1 )bTable where iTables.date = '$last_date1'  and bTable.date = '$last_date1'  order by (iTables.en - bTable.ATM_vol) DESC limit 1";

                  * // echo $table_name;
                  */
                  /*   $sql4 = "select ptable.a, ctable.a,ptable.v,ctable.v, ROUND((ptable.v - ctable.v),1),ctable.p,ptable.p,ptable.o,ctable.o,ptable.d,ctable.d,ptable.veg,ctable.veg,ptable.g,ctable.g,ctable.s,ctable.de from "
                                  . "(select spot as s,ATM as a ,ATM_price as p,ATM_vol as v,Options as o,delta as d,gamma as g,days_of_expire as de,vega as veg from `$table_name` "
                                  . "where date = '$last_date1' and time between '$before_time' and '$last_time' and options='PE' and delta between '0.15' and '0.23' order by delta desc limit 1) as ctable,"
                                  . "(select ATM as a ,ATM_price as p,ATM_vol as v,Options as o,delta as d,gamma as g,vega as veg from `$table_name` "
                                  . "where date = '$last_date1' and time between '$before_time' and '$last_time' and options='PE' "
                                  . "and delta between '0.30' and '0.51' order by delta desc limit 1) as ptable ";
                    $result3 = mysqli_query($con, $sql4);
                    $n3 = mysqli_num_rows($result3);
                    //   echo $n3;
                    if ($n3 > 0) {
                        while ($row = mysqli_fetch_row($result3)) {
                            if ($row != null && $row[4] > 2) {
                                $lot = $lot_size[$i];

                                $array_all[$total_data][0] = "" . strtoupper($array2[$i]) . "<bR>" . $row[1] . "&nbsp;   PE    &nbsp;" . "<span style='color:red'>-" . $qty * $lot . " </span> &nbsp;@ " . Round($row[5], 1) . "&nbsp; <BR>" . $row[0] . "&nbsp;  PE  &nbsp;   " . "<span style='color:Yellow'>  +" . $lot . " </span> &nbsp;@ " . $row[6] . " <br>CMP  &nbsp; <span style='color:Yellow'> -" . $lot . "</span>&nbsp;@  " . $row[1] . "";
                                ;

                                $array_all[$total_data][1] = "";
                                $fix_loss = ( (2 * $row[5]) - $row[6]) * $lot;
                                $fix_profit = (($row[0] - $row[1]) * $lot ) + $fix_loss;
                                $array_all[$total_data][2] = $fix_loss;
                                $array_all[$total_data][3] = $fix_profit;
                                $margins = Round(($row[0] * $lot * $qty * 16) / (100 * 1000));
                                $array_all[$total_data][4] = $margins / 100;
                                if ($fix_loss < 0) {
                                    $profit_ratio = ABS(Round($fix_profit / $fix_loss));
                                    $rr = "1:" . Round($profit_ratio);
                                    $profit_sort = 1;
                                } else {
                                    $profit_ratio = ABS(Round($fix_profit / 100));
                                    $rr = "0:" . Round($profit_ratio);
                                    $profit_sort = 0;
                                }
                                $array_all[$total_data][5] = $rr;
                                $array_all[$total_data][6] = $profit_sort;
                                $array_all[$total_data][7] = round($row[4], 1);

                              


                                //echo $check2;
                                //echo $array_all[$total_data][0]."  ".$array_all[$total_data][1]."  ".$array_all[$total_data][2]."  ".$array_all[$total_data][3]."<BR>";
                                $total_data = $total_data + 1;
                                //}
                            }
                        }
                    }
                  /* $sql3 = "Select bTable.ATM ,iTables.ATM ,bTable.ATM_vol , iTables.en, ROUND((iTables.en - bTable.ATM_vol),1),iTables.ATM_price ,bTable.ATM_price, iTables.options, bTable.options, iTables.delta, bTable.delta, iTables.vega, bTable.vega, iTables.gamma, bTable.gamma, bTable.spot FROM (SELECT ATM_vol as en,ATM,date,ATM_price,options,delta,vega,gamma
                          FROM `$table_name`
                          WHERE delta > '0.16'
                          AND delta < '0.45'
                          AND Time = (
                          SELECT Time
                          FROM `$table_name`
                          ORDER BY entry_number DESC
                          LIMIT 1 ) and options = 'CE' )iTables, (select ATM_vol,ATM,date,ATM_price,options,delta,vega,gamma,spot FROM `$table_name` WHERE delta > '0.16'
                          AND delta < '0.45'
                          AND Time = (
                          SELECT Time
                          FROM `$table_name`
                          ORDER BY entry_number DESC
                          LIMIT 1) and options = 'CE' ORDER BY ATM ASC limit 1 )bTable where iTables.date = '$last_date1'  and bTable.date = '$last_date1'  order by (iTables.en - bTable.ATM_vol) DESC limit 1";
*/
                  $sql3 = "select ptable.a, ctable.a,ptable.v,ctable.v, ROUND((ptable.v - ctable.v),1),ctable.p,ptable.p,ptable.o,ctable.o,ptable.d,ctable.d,ptable.veg,ctable.veg,ptable.g,ctable.g,ctable.s,ctable.de from "
                                  . "(select spot as s,ATM as a ,ATM_price as p,ATM_vol as v,Options as o,delta as d,gamma as g,days_of_expire as de,vega as veg from `$table_name` "
                                  . "where date = '$last_date1' and time between '$before_time' and '$last_time' and options='CE' and delta between '0.15' and '0.23' order by delta desc limit 1) as ctable,"
                                  . "(select ATM as a ,ATM_price as p,ATM_vol as v,Options as o,delta as d,gamma as g,vega as veg from `$table_name` "
                                  . "where date = '$last_date1' and time between '$before_time' and '$last_time' and options='CE' "
                                  . "and delta between '0.30' and '0.51' order by delta desc limit 1) as ptable ";
                    $result3 = mysqli_query($con, $sql3);
                    $n3 = mysqli_num_rows($result3);
                     //echo $n3;
                    if ($n3 > 0) {
                        while ($row = mysqli_fetch_row($result3)) {
                            if ($row != null) {
                                $lot = $lot_size[$i];
                               // echo "hello";
                                $cmp = "";
                                $atm_delta = $row[9];
                                $otm_delta = $row[10];
                                $atm_vega = $row[11];
                                $otm_vega = $row[12];
                                $atm_vol = $row[2];
                                $otm_vol = $row[3];
                                $one_gamma_atm = round($row[13] * $lot);
                                $one_gamma_otm = round($row[14] * -$lot * $qty);
                                $total_gamma = $one_gamma_atm - $one_gamma_otm;
                                $delta_diff = $otm_vol - $atm_vol;
                                $decreased_delta = $delta_diff * $otm_vol;
                                $new_delta_otm = $otm_vega - $decreased_delta;
                                $delta_val_atm = $atm_delta * (- $lot * $qty);
                                $delta_val_otm = $new_delta_otm * (2 * $lot * $qty);
                                $spot = $row[15];
                                $delta_neutral = $delta_val_atm + $delta_val_otm;
                                if($total_gamma != 0)
                                $delta_clear = ($delta_neutral / $total_gamma) + $spot;
                            //    echo $delta_diff." ".$new_delta_otm." ".$spot." ".$delta_clear." ".$atm_delta." ".$otm_delta." ".$atm_vega." ".$otm_vega." ".$atm_vol." ".$otm_vol;
                                /*  if($one_gamma != 0)
                                  $delta_clear = Round(($delta_neutral / $one_gamma) + $collar_all_script[$k][0],1); */

                                //   $array_all[$total_data][8]  = round($cmp,1);
                                $fix_loss = ( (2 * $row[5]) - $row[6]) * $lot;
                                
                                if( $fix_loss > -4001)
                                {
                                $array_all[$total_data][0] = "" . strtoupper($array2[$i]) . "<bR>" . $row[1] . "&nbsp;   CE    &nbsp;" . "<span style='color:red'>-" . $qty * $lot . " </span> &nbsp;@ " . Round($row[5], 1) . "&nbsp; <BR>" . $row[0] . "&nbsp;  CE  &nbsp;   " . "<span style='color:Yellow'>  +" . $lot . " </span> &nbsp;@ " . $row[6] . " <br>CMP  &nbsp; <span style='color:Yellow'> " . $cmp . "</span>";
                                ;

                                $array_all[$total_data][1] = "";
                             
                                $fix_profit = (($row[1] - $row[0]) * $lot ) + $fix_loss;
                                $array_all[$total_data][2] = Round($fix_loss);
                                $array_all[$total_data][3] = Round($fix_profit);
                                $margins = Round(($row[0] * $lot * $qty * 16) / (100 * 1000));
                                $array_all[$total_data][4] = $margins / 100;
                                if ($fix_loss < 0) {
                                    $profit_ratio = ABS(Round($fix_profit / $fix_loss));
                                    $rr = "1:" . Round($profit_ratio);
                                    $profit_sort = 1;
                                } else {
                                    $profit_ratio = ABS(Round($fix_profit / 1000));
                                    $rr = "0:" . Round($profit_ratio);
                                    $profit_sort = 0;
                                }
                                $array_all[$total_data][5] = $rr;
                                $array_all[$total_data][6] = $profit_sort;
                                $array_all[$total_data][7] = ABS(round($row[4], 1));

                                /* $array_all[$total_data][5] = $row[7]." - ".$row[8];
                                  $array_all[$total_data][6] = $table_name;
                                  $array_all[$total_data][7] = $row[9];
                                  $array_all[$total_data][8] = $row[10];
                                  $array_all[$total_data][9] = $row[11];
                                  $array_all[$total_data][10] = $row[12];
                                  $array_all[$total_data][11] = $row[13];
                                  $array_all[$total_data][12] = $row[14];
                                  $array_all[$total_data][13] = $row[15];
                                  $array_all[$total_data][14] = $row[16];
                                  $array_all[$total_data][15] = $lot;

                                  $array_all[$total_data][16] = $fix_loss;
                                  $array_all[$total_data][16] = $fix_profit; */


                                //echo $check2;
                                //echo $array_all[$total_data][0]."  ".$array_all[$total_data][1]."  ".$array_all[$total_data][2]."  ".$array_all[$total_data][3]."<BR>";
                                $total_data = $total_data + 1;
                                }
                                //}
                            }
                        }
                    }
                }
            }
         //   echo serialize($array_all);
            array_multisort(array_column($array_all, 6), SORT_ASC, array_column($array_all, 3), SORT_DESC, $array_all);
            for ($i = 0; $i < sizeof($array_all); $i++) {
                echo "<tr>
                <td>" . $array_all[$i][0] . " </td>"
                . "<td>~" . $array_all[$i][1] . "</td>"
                . "<td>" . $array_all[$i][7] . "</td>"
                . "<td>" . $array_all[$i][2] . "</td>"
                . "<td>" . $array_all[$i][3] . "</td>"
                . "<td>" . $array_all[$i][5] . "</td>"
                . "<td>" . $array_all[$i][4] . "</td>"
                . "</tr>";
            }
            echo"</tbody></table></div></div>";


            if ($total_data == 0) {
                echo "No Data";
            } else {
                //  echo json_encode(array("a" => $array_all,"b" => $total_data,"last_updation_time"=> $datetime ));  //json code to encrypt
            }

            /* bliss defined function get_cmp to get market price from google api */

            function get_cmp($eq_name) {

                //$file = "http://www.google.com/finance/info?q=NSE:$eq_name";
                $file = "http://www.alphavantage.co/query?function=GLOBAL_QUOTE&symbol=NSE:$eq_name&apikey=TVNR";
                //  echo $file;
                //Obtain Quote Info
                $quote = file_get_contents($file);
                //  echo serialize($quote);

                /* get value from string */
                $link1 = explode(":", $quote);
                $link2 = explode('"', $link1[4]);
                // echo serialize($link2[1]);
                //  $link1 = explode("{", $link1[2]);
                /* $json = str_replace("\n", "", $quote);
                  //  echo $json;
                  //Remove //, [ and ] to build qualified string
                  $data = substr($json, 4, strlen($json) - 5);

                  //decode JSON data
                  $json_output = json_decode(utf8_decode($data));

                  $cmp = floatval(str_replace(',', '', $json_output->l));
                  return $cmp; */
                return floatval($link2[1]);
            }
            ?>
        </div>

    </body>
</html>
