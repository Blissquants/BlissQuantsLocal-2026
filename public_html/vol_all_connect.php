<?php

$con = mysqli_connect("localhost", "root", "", "bliss");
error_reporting(0);                                 //mysql_num_rows is showing error so this will not display any error
ini_set('display_errors', 0);


$n = 0;
$dat1 = $_POST['ar_data'];
$date1 = $dat1['date1'];
$sort = $dat1['sort'];
$search = $dat1['search'];
$strike = $dat1["strike"];
$option = $dat1["option"];
/* $date1 = "2016-01-01/2016-01-18";
  $sort =  "DESC";
  $search = "ASHOKLEY";
  $strike = ""; */
$dates1 = explode("/", $date1);
$check1 = 0;
$check2 = 0;
$total_data = 0;
$array_all = array(array());
$array2 = (array) null;
$array3 = (array) null;
$array_min = (array) null;
$array_vol = (array) null;
$array_eq = (array) null;
$today = date("Y-m-d");
mysqli_set_charset($con, 'utf8');
//select db
if ($search == "") {
    //  $sql = "SELECT * FROM `companies` order by c_name $sort";                                     //FETCHING ALL company namre from db
} else {
    $sql = "SELECT * FROM `companies` WHERE c_name LIKE '$search%'";
}
$result = mysqli_query($con, $sql);
$n = mysqli_num_rows($result);

if ($n > 0) {
    while ($row = mysqli_fetch_row($result)) {                                     //inserting all fetch value to array
        if ($row != null) {
            $array2[] = $row[1];
            $array3[] = $row[2];
        }
    }
    for ($i = 0; $i < $n; $i++) {                                               //calculate last inserted value is maximum of particular or not
        $table_name = strtolower("all_vol_" . $array2[$i]);
        if ($strike == '') {
            $sql3 = "SELECT date,ROUND(ATM_vol,1),ATM,ROUND(delta,2),options FROM `$table_name` WHERE date = (SELECT date FROM `vol_nifty` order by entry_number DESC limit 1) and Time = (SELECT Time FROM `$table_name` ORDER BY entry_number DESC LIMIT 1 )";
        } else {
            $sql3 = "SELECT date,ROUND(ATM_vol,1),ATM,ROUND(delta,2),options FROM `$table_name` WHERE ATM = '$strike' and options = '$option' and date = (SELECT date FROM `vol_nifty` order by entry_number DESC limit 1) and Time = (SELECT Time FROM `$table_name` ORDER BY entry_number DESC LIMIT 1 )";
        }

        $result3 = mysqli_query($con, $sql3);
        $n3 = mysqli_num_rows($result3);
        if ($n3 > 0) {
            while ($row = mysqli_fetch_row($result3)) {
                if ($row != null) {
                    $array_all[$total_data][0] = $array2[$i];

                    //echo $check2;
                    $array_all[$total_data][1] = $row[2];

                    $array_all[$total_data][3] = $row[1];
                    $array_all[$total_data][4] = $row[3];
                    $array_all[$total_data][6] = $row[4];
                    $array_all[$total_data][5] = "<img src='image/" . $array3[$i] . ".jpg' alt='no img' name='$array2[$i]/$row[2]-$row[4]' height='15' width='20'/>";
                }


                $sql2 = "SELECT ROUND(MAX(ATM_vol),1),ROUND(MIN(ATM_vol),1)  FROM `$table_name` WHERE ATM_vol  > 10 and ATM_vol <> '50.0' and ATM = '$row[2]' and options = '$row[4]' and date between '$dates1[0]' and '$dates1[1]'";
                $result2 = mysqli_query($con, $sql2);
                $n2 = mysqli_num_rows($result2);
                if ($n2 > 0) {
                    while ($row = mysqli_fetch_row($result2)) {
                        if ($row != null) {
                            //  $array_all[$total_data][4] = $row[0];
                            $array_all[$total_data][2] = $row[1] . " - " . $row[0];
                        }
                    }
                }

                $total_data = $total_data + 1;
            }
        }
    }
    if ($total_data == 0) {
        echo "No Data";
    } else {
        echo json_encode(array("a" => $array_all, "b" => $total_data));  //json code to encrypt
    }
} else {
    echo "No Data";
}
?>

