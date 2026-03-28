<?php

include("db_connect.php");
include("db_connect_server.php");
//$con=mysqli_connect("www.blissquants.com:3306","blissquants","bliss","bliss");
//$script = $_GET['name'];
//$time = $_GET['time'];
//$date = $_GET['date'];
$arraylist;

//$sql="select name,date,time from earning2 where time != '00:00:00' and changes = 0 and High = 0 order by name ";
$sql = "select name,date,time from `earning2` where  changes = 0 and high = 0 order by name ";
$result = mysqli_query($con, $sql);

while ($row = mysqli_fetch_array($result)) {
    //echo $row['name'].$row['date'].$row['time']."<br>";
    $arraylist[] = array($row['name'], $row['date'], $row['time']);
}


//echo    serialize($arraylist);
for ($i = 0; $i < sizeof($arraylist); $i++) {
    if (trim($arraylist[$i][2]) != "00:00:00") {
        echo $arraylist[$i][0] . $arraylist[$i][1] . $arraylist[$i][2] . "<br>";
        //echo $row['name'];
        //echo $row['date'];
        //echo $row['time']."<br>";
        //header(Location: http://192.168.119.24/blissquantslocal/public_html/test3.php?script=JETAIRWAYS&date=2017-09-12&time=18:42:08);
        //    $link = 'http://192.168.119.24/blissquantslocal/public_html/test3.php?script=$row[name]&date=$row[date]&time=$row[time]'; // This the filename that you want to link it to
        //    link($target, $link);

        $time = $arraylist[$i][2];
        $market_time = "15:30:00";
        $date = $arraylist[$i][1];
        if (strtotime($time) < strtotime($market_time))
            $get_date = $date;
        else
            $get_date = date('Y-m-d', (strtotime('+1 day', strtotime($date))));

        $startdate = date('Y-m-d', (strtotime('-7 day', strtotime($date))));

        $con = mysqli_connect("localhost", "root", "");
        mysqli_set_charset($con, 'utf8');

        if (mysqli_connect_errno()) {
            echo "Failed to connect to MySQL: " . mysqli_connect_error();
        } else {
            $sel_db = mysqli_select_db($con, "bliss");



            $script = $arraylist[$i][0];
//for($i=0;$i<2;$i++)
//{

            $script = ltrim($script);
            $script = rtrim($script);
         /*   if ($script == 'BAJAJ-AUTO' || $script == 'bajaj-auto') {
                $script_QUANDL = 'BAJAJ_AUTO';
            } ELSEif ($script == 'MCDOWELL-N') {
                $script_QUANDL = 'MCDHOLDING';
            } else if ($script == 'L&TFH') {
                $script_QUANDL = 'LTFH';
            } else if ($script == 'M&M') {
                $script_QUANDL = 'MM';
            } else if ($script == 'M&MFIN') {
                $script_QUANDL = 'MMFIN';
            }
          else if ($script == 'BOSCH') {
                $script_QUANDL = 'BOSCHLTD';
            } else {*/
                $script_QUANDL = $script;
           // }


            $ohlc_data = get_spot_high_low($script_QUANDL, $startdate, $get_date, $con);
            echo $script . " " . serialize($ohlc_data) . " " . "<br>";
            $o = Round($ohlc_data[0][1], 1);
            $h = Round($ohlc_data[0][2], 1);
            $l = Round($ohlc_data[0][3], 1);
            $c = Round($ohlc_data[0][4], 1);
            $p = Round($ohlc_data[0][5], 1);
            $ch = Round($ch = ($c - $p) * 100 / $p, 1); //%change = (close - pre. close) * 100/ pre. close
            $movement = Round(($h - $l) * 100 / $l, 1);
            $rs = mysqli_query($con, "UPDATE earning2 SET time = '$time',changes = '$ch', open = '$o', high = '$h', low = '$l', close = '$c',p_close = '$p',movement = '$movement' WHERE name='$script' AND date='$date'");
            $rs = mysqli_query($con_server, "UPDATE earning2 SET time = '$time',changes = '$ch', open = '$o', high = '$h', low = '$l', close = '$c',p_close = '$p',movement = '$movement' WHERE name='$script' AND date='$date'");
            if ($rs) {
                /*    $rs =  mysqli_query($con,"DELETE FROM `earning2` WHERE name='$script' AND date <= '$date' and time = '00:00:00'");
                  $rs =  mysqli_query($con_server,"DELETE FROM `earning2` WHERE name='$script' AND date <= '$date' and time = '00:00:00'"); */
            }
//}
        }
    }
}

$rs1 = mysqli_query($con, "UPDATE earning2,
(
SELECT name, Max( Abs( changes ) ) AS maxDateForUser
FROM earning2
GROUP BY name
)t
SET max_change = t.maxDateForUser WHERE earning2.name = t.name");

$rs2 = mysqli_query($con, "UPDATE earning2,
(
SELECT name, Min( Abs( movement ) ) AS minmovForUser
FROM earning2  where movement <> 0
GROUP BY name
)t
SET min_Movement = ROUND(t.minmovForUser,1) WHERE earning2.name = t.name");

$rs3 = mysqli_query($con, "UPDATE earning2,
(
SELECT name, Max( Abs( movement ) ) AS maxmovForUser
FROM earning2  where movement <> 0
GROUP BY name
)t
SET max_Movement = ROUND(t.maxmovForUser,1) WHERE earning2.name = t.name");
$rs1 = mysqli_query($con_server, "UPDATE earning2,
(
SELECT name, Max( Abs( changes ) ) AS maxDateForUser
FROM earning2
GROUP BY name
)t
SET max_change = t.maxDateForUser WHERE earning2.name = t.name");

$rs2 = mysqli_query($con_server, "UPDATE earning2,
(
SELECT name, Min( Abs( movement ) ) AS minmovForUser
FROM earning2  where movement <> 0
GROUP BY name
)t
SET min_Movement = ROUND(t.minmovForUser,1) WHERE earning2.name = t.name");

$rs3 = mysqli_query($con_server, "UPDATE earning2,
(
SELECT name, Max( Abs( movement ) ) AS maxmovForUser
FROM earning2  where movement <> 0
GROUP BY name
)t
SET max_Movement = ROUND(t.maxmovForUser,1) WHERE earning2.name = t.name");

function get_spot_high_low($scrip, $startdate, $date, $con) {//https://www.quandl.com/api/v3/datasets/NSE/TATAMOTORS.csv?api_key=Y7iNs1yEoNkuGaVLyEz4&start_date=2017-05-08&end_date=2017-10-08
   $table_name_fut = "fut_".strtolower($scrip);
   $array_all = array();
 /*$startdate = "2019-01-15";
 $date = "2019-01-21";*/
   $total_data = 0 ;
 $sql_current = "SELECT date,open,high,low,close FROM `$table_name_fut` WHERE date between '$startdate' and '$date' order by date desc ";
            $result_current = mysqli_query($con, $sql_current);
           $row = mysqli_fetch_all($result_current);
//echo serialize($row);
            /*    echo "      <tr>
                            <td>" .$row[0][0] ."</td>
                            <td>" . Round($row[0][1], 1) . "</td>
                            <td>" . Round($row[0][2], 1) . "</td>
                            <td>" . Round($row[0][3], 1) . "</td>
                            <td>" . Round($row[0][4], 1) . "</td>
                                <td>" . Round($row[1][4], 1) . "</td>
                        </tr>";*/
    if ($row[1][4]) {
        /* for($i = 1 ;$i < sizeof($csv); $i++)     
          {   if($csv[$i])
          { */
        $date = $date;
        //$date_hl = $date->format('d M Y');
        $date_hl = $date;
        $array_all[$total_data][0] = $date_hl;
        $array_all[$total_data][1] = round($row[0][1], 1);
        $array_all[$total_data][2] = round($row[0][2], 1);
        $array_all[$total_data][3] = round($row[0][3], 1);
        $array_all[$total_data][4] = round($row[0][4], 1);
        $array_all[$total_data][5] = round($row[1][4], 1);
        $total_data = $total_data + 1;
        /*   }
          } */
//$min = min( array_column( $array_all, 2 ) );
//$max = max( array_column( $array_all, 1 ) );
        //echo serialize($array_all);
    }
    return $array_all;
}

function readCSV($csvFile) {
    $file_handle = fopen($csvFile, 'r');
    while (!feof($file_handle)) {
        $line_of_text[] = fgetcsv($file_handle);
    }
    fclose($file_handle);
    return $line_of_text;
}
?>











