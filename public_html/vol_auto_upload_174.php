<html>
    <head>
    </head>
    <body>
        <?php
        include("./db_connect.php");
        $con_server = mysqli_connect("www.blissquants.com:3306", "blissquants", "bliss", "bliss");
        $con_all = mysqli_connect("localhost", "root", "", "bliss_vol_all");
        $start = microtime(true);
        include 'excel_reader\excel_reader.php';       // include the class
        $excel = new PhpExcelReader;
// creates object instance of the class
        //$file_path = "07MARCH2014_0130pm.xls";
        $array_spread = array("adanipower_adaniports", "axisbank_icicibank", "hdfcbank_kotakbank", "hdfc_hdfcbank", "nifty_banknifty", "ongc_gail", "pfc_recltd", "powergrid_ntpc", "relcapital_relinfra", "tatamotors_tatamtrdvr");
        $array_spread_name = array("Adani Power - Adani Ports", "Axis Bank - Icici Bank", "HDFC Bank - Kotak Bank", "HDFC - HDFC Bank", "Nifty - Bank Nifty", "ONGC - GAIL", "PFC - REC Limited", "PowerGrid - NTPC", "Reliance capital- Reliance Infra", "Tata Motors-Tata Motors (DVR)");
        //$file_path = $_FILES["files"]["name"];
        $ex_date;
        ini_set('max_execution_time', 300);
        $file_path3 = "//192.168.119.24/tempBliss_192.168.105.174_spider/temp_vol";
        $files1 = scandir($file_path3);
        $file_path2 = "//192.168.119.24/tempBliss_192.168.105.174_spider/temp_vol/" . $files1[2];
        print_r($files1);
        $excel->read($file_path2);
// reads and stores the excel file data
//$sheet_name = serialize($file_path);
        $count = 0;
        $i = 0;

        if (isset($excel->sheets[0]))
            $arr1 = $excel->sheets[0]['cells'];
        else
            $arr1 = $excel->sheets[1]['cells'];

        echo serialize($arr1);
        echo serialize(sizeof($arr1[2]));
        $comp_number = 0;


        //$tot_arr = intval(sizeof($searchTerm));        

        for ($i = 2; $i < sizeof($arr1) + 1; $i++) {
            if (!isset($arr1[$i][2])) {
                $arr1[$i][2] = "";
            }
            if (!isset($arr1[$i][3])) {
                $arr1[$i][3] = "0000-00-00";
            }
            if (!isset($arr1[$i][4])) {
                $arr1[$i][4] = "00:00:00";
            }
            if (!isset($arr1[$i][5])) {
                $arr1[$i][5] = "";
            }
            if (!isset($arr1[$i][6])) {
                $arr1[$i][6] = "0";
            }
            if (!isset($arr1[$i][7])) {
                $arr1[$i][7] = "0";
            }
            if (!isset($arr1[$i][8])) {
                $arr1[$i][8] = "0";
            }
            if (!isset($arr1[$i][9])) {
                $arr1[$i][9] = "0";
            }
            if (!isset($arr1[$i][10])) {
                $arr1[$i][10] = "0";
            }
            if (!isset($arr1[$i][11])) {
                $arr1[$i][11] = "0";
            }
            if (!isset($arr1[$i][12])) {
                $arr1[$i][12] = "0";
            }
            if (!isset($arr1[$i][13])) {
                $arr1[$i][13] = "0";
            }
            if (!isset($arr1[$i][14])) {
                $arr1[$i][14] = "0";
            }
            if (!isset($arr1[$i][15])) {
                $arr1[$i][15] = "0";
            }
            if (!isset($arr1[$i][16])) {
                $arr1[$i][16] = "0";
            }
            if (!isset($arr1[$i][17])) {
                $arr1[$i][17] = "0";
            }
            $table_name = strtolower("vol_" . $arr1[$i][2]);
            $table_name = ltrim($table_name);
            $table_name = rtrim($table_name);
            // $UNIX_DATE = ($arr1[$i][3] - 25569) * 86400;
            $UNIX_DATE = ($arr1[$i][3] - 25569) * 86400;
            $date1 = gmdate("Y-m-d", $UNIX_DATE);
            //  $result = substr($arr1[$i][4], 2, -2);
            if (strlen($arr1[$i][4]) > 8)
                $time1 = substr($arr1[$i][4], 2, -2);
            else
                $time1 = $arr1[$i][4];
            $ex_date = $arr1[$i][5];
            $eq = $arr1[$i][6];
            $spot = $arr1[$i][7];
            $high = $arr1[$i][8];
            $low = $arr1[$i][9];
            $open = $arr1[$i][10];
            $close = $arr1[$i][11];
            $fifty_h = $arr1[$i][12];
            $fifty_l = $arr1[$i][13];
            $atm = $arr1[$i][14];
            $atm_price = $arr1[$i][15];
            $atm_vol = $arr1[$i][16];
            $ex_days = $arr1[$i][17];
            $delta = $arr1[$i][18];
            $volume = $arr1[$i][25];
            $options = $arr1[$i][20];
            $vega = $arr1[$i][22];
            $theta = $arr1[$i][23];
            $gamma = $arr1[$i][24];

            if ($arr1[$i][2] != "") { // if vol is not zero
                echo $date1 . "-" . $time1 . "-" . $ex_date . "-" . $eq . "-" . $spot . "-" . $high . "-" . $low . "-" . $open . "-" . $close . "-" . $fifty_h . "-" . $fifty_l . "-" . $atm . "-" . $atm_price . "-" . $atm_vol . "-" . $ex_days . "-" . $volume . "-" . $delta . "-" . $vega . "-" . $theta . "-" . $gamma;
                //  echo $nr." ".$vega." ".$theta." ".$gamma."$i<br>";
                // Inserting values in in each company table
                echo "vol upload " . $table_name . " " . $date1 . " " . $time1 . "<br>";
                //     if ($atm_vol != "0" && $delta != "0" && $delta != "1" && $delta < "0.62" && $delta > "0.05" && $volume != "0" && !($ex_days < 0)) {
                if ($table_name == 'vol_nifty' || $table_name == 'vol_banknifty') {
                    $rs = mysqli_query($con_all, "INSERT INTO `$table_name` VALUES (DEFAULT,'$date1','$time1','$ex_date','$eq','$spot','$high','$low','$open','$close','$fifty_h','$fifty_l','$atm','$atm_price','$atm_vol','$ex_days','$volume','$delta','$options','$vega','$theta','$gamma')");
                    if ($delta > '0.45' && $delta < '0.55') {
                        $rs = mysqli_query($con, "INSERT INTO `$table_name` VALUES (DEFAULT,'$date1','$time1','$ex_date','$eq','$spot','$high','$low','$open','$close','$fifty_h','$fifty_l','$atm','$atm_price','$atm_vol','$ex_days','$volume','$delta','$vega','$theta','$gamma')");
                        $rs = mysqli_query($con_server, "INSERT INTO `$table_name` VALUES (DEFAULT,'$date1','$time1','$ex_date','$eq','$spot','$high','$low','$open','$close','$fifty_h','$fifty_l','$atm','$atm_price','$atm_vol','$ex_days','$volume','$delta','$vega','$theta','$gamma')");
                    }
                } else {
                    // $rs = mysqli_query($con_server, "INSERT INTO `$table_name` VALUES (DEFAULT,'$date1','$time1','$ex_date','$eq','$spot','$high','$low','$open','$close','$fifty_h','$fifty_l','$atm','$atm_price','$atm_vol','$ex_days','$volume','$delta','$vega','$theta','$gamma')");
                    $rs = mysqli_query($con, "INSERT INTO `$table_name` VALUES (DEFAULT,'$date1','$time1','$ex_date','$eq','$spot','$high','$low','$open','$close','$fifty_h','$fifty_l','$atm','$atm_price','$atm_vol','$ex_days','$volume','$delta','$vega','$theta','$gamma')");
                    $rs = mysqli_query($con_server, "INSERT INTO `$table_name` VALUES (DEFAULT,'$date1','$time1','$ex_date','$eq','$spot','$high','$low','$open','$close','$fifty_h','$fifty_l','$atm','$atm_price','$atm_vol','$ex_days','$volume','$delta','$vega','$theta','$gamma')");
                }

                // }
                //    $rs =  mysql_query("Delete from `$table_name` where date = '2015-07-27' And time = '13:00:00'");
                if (!$rs) {
                    echo mysqli_error($con);
                }
                //   }
                //to delete    $rs =  mysql_query("Delete from `$table_name` where date = '0000-00-00'");
                //    $rs =  mysql_query("INSERT INTO $table_name VALUES ('$sheet_name[0]','','$op[12]','$op1[12]','$op1[15]','$op1[16]','$op1[17]','$op1[18]','$op1[26]','','45.2','15.0','15.2','hg')");
                //CREATE TABLE `vol_bharatforg` LIKE vol_acc; INSERT `vol_bharatforg` SELECT * FROM vol_acc;
            }
        }

        /*   $sort = "ASC";
          //$search = "";
          //$dates1 = explode("/", $date1);
          $check1 = 0;
          $check2 = 0;
          $check3 = 0;
          $total_data = 0;
          $array_all = array(array()); //array for top 10 of both, max and min vol
          $array_all_m = array(array()); //array for max vol data
          $array_all_n = array(array());  //array for min vol data
          $array2 = (array) null;         //array for companies
          $array_min = (array) null;
          $array_vol = (array) null;
          $array_eq = (array) null;
          $datetime;
          $last_date1;
          $last_date2;
          $last_time;



          $sql = "SELECT * FROM `companies` order by c_name $sort";                                     //FETCHING ALL company namre from db


          $result = mysqli_query($con, $sql);
          //  echo $result."  ".$sql." ".$con;
          $n = mysqli_num_rows($result);

          // echo "fsdf".$n;
          if ($n > 0) {
          while ($row = mysqli_fetch_row($result)) {                                     //inserting all fetch value to array
          if ($row != null) {
          $array2[] = $row[1];
          $array3[] = $row[2];
          }
          }
          //to get last date aND time

          $result6 = mysqli_query($con, "SELECT date,time FROM `vol_nifty` order by entry_number DESC limit 1");
          $n6 = mysqli_num_rows($result6);
          if ($n6 > 0) {
          while ($row = mysqli_fetch_row($result6)) {
          if ($row != null) {
          $last_date1 = $row[0];                //take last date of updation assuming that vol_acc table is updating properly
          $datetime = $row[0] . " " . $row[1];       //taking last date and time to variable
          $last_time = $row[1];
          //  echo $last_date1;
          //  echo $last_time;
          }
          }
          }
          $time_str = strtotime($last_time);
          $time_str = $time_str - (50 * 60);
          $before_time = date("H:i:s", $time_str);
          ;


          $wdate = date('Y-m-d', strtotime('-7 days', strtotime($last_date1)));
          $mdate = date('Y-m-d', strtotime('-30 days', strtotime($last_date1)));
          // echo $date2."gf".$date1;

          $rs = mysqli_query($con, "Delete from `highlow_vol` where date <> '$last_date1' ");
          //$sel_db = mysqli_select_db($con, "bliss");
          for ($i = 0; $i < $n; $i++) {                                               //calculate last inserted value is maximum/minimum of companies or not
          echo "helo" . $n;
          $table_name = strtolower("vol_" . $array2[$i]);
          $table_name = rtrim($table_name);
          $sql3 = "SELECT date, ROUND( ATM_vol, 1 ) as current ,maxv.maxvol,maxv.minvol,wmaxv.maxvol,wmaxv.minvol,mmaxv.maxvol,mmaxv.minvol,spot,wmaxv.week_avg_vol,mmaxv.monthly_avg_vol
          FROM `$table_name`,(SELECT  ROUND( MAX(ATM_vol) ,1 ) as maxvol,ROUND( MIN(ATM_vol),1 ) as minvol FROM `$table_name` where date = '$last_date1'
          )maxv,(SELECT  ROUND( MAX(ATM_vol) ,1 ) as maxvol,ROUND( MIN(ATM_vol),1 ) as minvol,ROUND( AVG(ATM_vol),1 ) as week_avg_vol FROM `$table_name` where date
          BETWEEN '$wdate'
          AND '$last_date1'
          )wmaxv,(SELECT  ROUND( MAX(ATM_vol) ,1 ) as maxvol,ROUND( MIN(ATM_vol),1 ) as minvol,ROUND( AVG(ATM_vol),1 ) as monthly_avg_vol FROM `$table_name` where date
          BETWEEN '$mdate'
          AND '$last_date1'
          )mmaxv
          WHERE date = '$last_date1'
          AND Time between '$before_time' and '$last_time'
          AND (
          SELECT volume
          FROM `$table_name`
          ORDER BY entry_number DESC
          LIMIT 1
          ) <> (
          SELECT volume
          FROM `$table_name`
          ORDER BY entry_number DESC
          LIMIT 1 , 1 ) and (select count(date) FROM `$table_name` where date = '$last_date1') > 2
          ORDER BY entry_number DESC
          LIMIT 1";

          //and ATM_vol <> '50.0'
          $result3 = mysqli_query($con, $sql3);

          $n3 = mysqli_num_rows($result3);
          echo "<br>yess" . $table_name . " " . $wdate . " " . $mdate . " " . $n3 . " " . $last_date1;
          if ($n3 > 0) {
          while ($row = mysqli_fetch_row($result3)) {
          if ($row != null) {
          // $last_date2 = $row[0]; //get last date of inserted data
          $check2 = $row[1];        //taking last vol to variable
          $scrip_code = $array2[$i];
          $scrip_name = $array3[$i];
          $max = $row[2];
          $min = $row[3];
          $wmax = $row[4];
          $wmin = $row[5];
          $mmax = $row[6];
          $mmin = $row[7];
          $cmp = $row[8];
          $wavg = $row[9];
          $mavg = $row[10];
          $max_change = $max - $check2; //, Round((maxv.maxvol - ATM_vol),1), Round((ATM_vol - maxv.minvol),1)
          $min_change = $check2 - $min;
          $wmax_change = $wmax - $check2;
          $wmin_change = $check2 - $wmin;
          $mmax_change = $mmax - $check2;
          $mmin_change = $check2 - $mmin;
          // echo $table_name." ".$row[1]." ".$row[2]." ".$row[3]." ".$ch3." ".$ch4."<br>";
          }
          }




          if ($check2 > 8 && $check2 != 50) {
          //check value exist or not
          $result6 = mysqli_query($con, "SELECT * FROM `highlow_vol` where name = '$scrip_code' and date = '$last_date1' and time = '$last_time'");
          $n6 = mysqli_num_rows($result6);
          if ($n6 < 1) {
          //get diff to compare mininmum and maximum difference
          $rs = mysqli_query($con, "INSERT INTO `highlow_vol` VALUES (DEFAULT,'$scrip_code','$scrip_name','$last_date1','$last_time','$cmp','$max','$min','$wmax','$wmin','$mmax','$mmin','$check2','$max_change','$wmax_change','$mmax_change','$min_change','$wmin_change','$mmin_change','$wavg','$mavg')");
          }
          //insert data related to max vol
          }
          }
          }

          //   $array_all_m = subval_sort($array_all_m,6); //sort according to 3rd index(difference of max vol and last vol)
          // $array_all_n = subval_sort($array_all_n,6); //sort according to 3rd index(difference of min vol and last vol)
          //  echo json_encode(array("a" => $array_all_m,"b" => 40 ,"c" => $array_all_n));  //json code to encrypt
          } else {
          echo "No Data";
          }
          // } */

        mysqli_close($con);
        mysqli_close($con_server);
        copy($file_path2, 'D:/DontChange/vol_temp/' . $files1[2]);
        unlink($file_path2);
        $time_elapsed_secs = microtime(true) - $start;
        echo "<br>" . $time_elapsed_secs;
//echo " <script type='text/javascript'> window.location = 'excel_upload.php'</script>";*/
        ?>