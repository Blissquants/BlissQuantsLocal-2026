<!DOCTYPE html>
<?php
include './header.php';
require __DIR__ . '/../vendor/autoload.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if (isset($_SESSION['email'])) {
    $leader_logged = $_SESSION['leader'];
    IF ($leader_logged == 'Admin' || $_SESSION['email'] == 'vineetjain495@gmail.com') {
        require 'db_connect.php';
        require './db_connect_server.php';
        ?>
        <html>
            <head>
                <title>Bliss Daily Data</title>   
                <link rel="stylesheet" type="text/css" href="DataTables-1.10.9/media/css/jquery.dataTables.css">
                <script type="text/javascript" language="javascript" src="js/jquery.js"></script>
                <script src="js/jquery-ui.js"></script>
                <script src="js/dateformat.js"></script>
                <script src="js/script.js"></script>


                <script type="text/javascript" language="javascript" src="DataTables-1.10.9/media/js/jquery.dataTables.js"></script>  

                <link rel="stylesheet" type="text/css" href="bootstrap-3.3.4-dist/css/custom.css">      

                <style>

                    input[readonly] {
                        background-color: #000 !important;
                        /* any other styles */
                    } 
                    .table>tbody>tr>th, .table>tbody>tr>td { 

                        color: white;

                        border-top: none !important; 
                        width:5%;

                        font-size: 15px;
                        padding-bottom: 0px;
                        padding-top: 1px;
                        text-align: left;
                    }
                    .table-striped>tbody>tr:last-child>td, 
                    .table-striped>tbody>tr:last-child>th {
                        background-color: rgb(58, 53, 49);

                        font-size: 13px;
                        color: black;
                        text-align: center;
                        padding: 2px;
                        padding-bottom: 0px;
                        padding-top: 1px;
                        white-space:nowrap;/*width according to table content*/
                    }
                    /*    .table{
                             padding-bottom: 1px;
                        }*/
                    .form-group{
                        margin:1px;

                    }
                    .btn-lg{
                        padding-left: 0px;
                        font-weight: normal;
                        font-size: 15px;
                    }
                    h3{
                        margin-top: 0;
                    }
                    .form-horizontal{
                        text-align: left;
                    }
                    .control_color_1
                    {
                        background-color: #474545!important;
                        color:#ffffff;
                        border-radius: 0px;
                        border-color: #474545;
                        font-weight:normal;
                        font-size: 13px;
                        height:25px;
                        text-align: center;
                    }
                    .control_color_8
                    {
                        background-color: rgb(58, 53, 49);
                        color:#ffffff;
                        border-radius: 0px;
                        font-weight:normal;
                        border-color: rgb(58, 53, 49);
                        font-size: 13px;
                        height:25px;
                        text-align: center;

                    }  
                    .form-control:focus {
                        border-color: #84C225;

                    }
                    .btn_effect{

                        margin-top: 2%;
                        padding-top: 0px;
                        border-radius: 10px; 
                        background-color: #474545;
                        padding-top: 1px;
                        -webkit-transition: all .8s ease-in-out;
                        -moz-transition: all .8s ease-in-out; 
                        -o-transition: all .8s ease-in-out; 
                        height: 50%;
                        color:  rgb(132,194,37);
                        font-size: 15px;
                    }
                    .btn_effect:hover{
                        background-color: rgb(132,194,37)!important;
                        color: white;  
                        font-size: 17px;
                        text-decoration: none;
                    }
                    .btn_effect:focus{
                        background-color: rgb(132,194,37)!important;
                        color: white;  
                        font-size: 17px;
                        text-decoration: none;
                    }
                    .button{

                        position:relative;
                        padding-top: 0px;
                        width:70%;
                        height:80%;
                        left:0%;

                    }
                    @media (min-width: 800px) and (max-width: 1100px) { 

                        .nav-pills > li > a{     
                            width: 100%;
                            background-color:  #474545;
                            margin-bottom: 3px;
                            color: white!important;
                            font-size: 10px;
                            text-align: left;    
                            -webkit-transition: all .5s ease-in-out;
                            -moz-transition: all .5s ease-in-out;     
                        }
                        .navbar-nav > li{

                            background-color: #474545;
                            font-family: bold;

                            margin-left: 0.25%;
                            font-size: 12px;


                        }

                    }
                    @media  (min-width: 320px) and (max-width: 800px) { 

                        .nav-pills > li > a{     
                            width: 100%;
                            background-color:  #474545;
                            margin-bottom: 3px;
                            color: white!important;
                            font-size: 10px;
                            text-align: left;    
                            -webkit-transition: all .5s ease-in-out;
                            -moz-transition: all .5s ease-in-out;     
                        }
                        .navbar-nav > li{

                            background-color: #474545;
                            font-family: bold;

                            margin-left: 0.25%;
                            font-size: 12px;
                        }

                    }
                </style>     

            </head>
            <body>         
                <div class="row wrap">
                    <?php include("ADMIN/Left_admin_tab.php"); ?>

                    <div class="col-lg-10 col-md-10 col-sm-10 text-center">   
                        <div class="row title_all text-center">
                            Daily M2M For Delta Hedgers
                            <span  class="small_font pull-right" id="earning_update"></span>
                        </div>


                        <div class="row">
                            <div class="col-lg-12 col-md-12 col-sm-12">
                                <form class="form-horizontal" action="" method="post" id="daily_m2m_leader_form">
                                    <table id="spreadsheet" cellpadding="0" cellspacing="0" border="0" class="table table-striped" >
                                        <thead>
                                            <tr>
                                                <th>ID</th>
                                                <th>Code</th>
                                                <th>Name</th>
                                                <th>ODIN Code</th>

                                                <th>Used Margin</th>
                                                <th>Today sheet</th>
                                                <th>Yesterday Sheet</th>
                                                <th style="width:10%">Intraday</th>

                                                <th style="width:10%">Theta</th>
                                                <th style="width:10%">10% up</th>

                                                <th style="width:10%">10% down</th>
         <!--                                        <th>Tomorrow Sheet</th>-->
                                            </tr>
                                        </thead>
                                        <?php
                                        $date = date('Y-m-d');
                                        // $date='2016-10-14';

                                        /* select last date(latest) value from table */
                                        /* if(isset($_SESSION['user_id']))
                                          { */



                                        $leader_logged = 'Swati';
                                        //echo $leader_name;
                                        /* $sql = "SELECT date,yesterdaym2m,todaym2m,theta,sheet,current_margin,margin_limit,day_before_yesterday_m2m,odin_code,Name,Id,t.Leader_Name,code,deposit FROM `daily_m2m`t inner join (
                                          select max(date) as MaxDate, Leader_Name as leader_name
                                          from `daily_m2m` where Leader_Name Like '%$leader_name%'
                                          ) tm on t.date = tm.MaxDate and t.Leader_Name = tm.leader_name order by Leader_Name ASC , Name ASC"; */
                                        if (date('l') == "Saturday" || date('l') == "Sunday") {
                                            $readonly = "readonly='readonly'";
                                        } else {
                                            $readonly = "";
                                        }
                                        /* IF( $leader_logged == 'Swati')
                                          {
                                          $sql = "SELECT date,yesterdaym2m,todaym2m,theta,sheet,day_before_yesterday_m2m,current_margin,margin_limit,odin_code,Name,Id,t.Leader_Name,code,morning_attendance,position,ten_up,ten_down,deposit FROM `daily_m2m`t   inner join (
                                          select max(date) as MaxDate, Leader_Name as leader_name
                                          from `daily_m2m` where Leader_Name Like '%$leader_logged%'
                                          ) tm on t.date = tm.MaxDate and t.Leader_Name = tm.leader_name order by Leader_Name ASC , Name ASC" ;
                                          }
                                          else{ */
                                        $sql = "SELECT date,yesterdaym2m,todaym2m,theta,sheet,day_before_yesterday_m2m,current_margin,margin_limit,odin_code,Name,Id,t.Leader_Name,code,morning_attendance,position,ten_up,ten_down,deposit,stoploss FROM `daily_m2m`t   inner join (
                    select max(date) as MaxDate, Leader_Name as leader_name
                    from `daily_m2m` 
                ) tm on t.date = tm.MaxDate  order by Leader_Name ASC , Name ASC";
                                        //  }
                                        error_reporting(0);
                                        include 'excel_reader\excel_reader.php';       // include the class
                                        $excel = new PhpExcelReader;
                                        /* $file_path3 = "//24localbliss/tempBliss_192.168.105.174_spider/position";
                                          $files1 = scandir($file_path3); */
                                        // $file_path2 = "//24localbliss/tempBliss_192.168.105.174_spider/position/Positions.xls";
                                        $file_path2 = "C:/Falguni/BlissQuants/Morning_Data_Upload/Positions/Positions.xls";
                                        //print_r($files1[2]);
// reads and stores the excel file data

                                        $count = 0;
                                        $i = 0;
                                        $excel->read($file_path2);
                                        if (isset($excel->sheets[0]))
                                            $arr1 = $excel->sheets[0]['cells'];
                                        else
                                            $arr1 = $excel->sheets[1]['cells'];

//echo serialize($arr1);
//echo serialize(sizeof($arr1));



                                        $comp_number = 0;
                                        $totals = array();
                                        foreach ($arr1 as $value) {
                                            //  if($data_summ[ $value[11] ])
                                            $data_summ[$value[2]] = 0;
                                        }
                                        /* below loop calculate sum of column ( today sheet, yesterday, theta etc) group by leader name */
                                        foreach ($arr1 as $list) {
                                            //$number = str_replace( ",", ".", $list[1] ) * 1;
                                            //  if($data_summ[ $list[11] ])
                                            // $data_summ[$list[4]] += $list[20];
                                            $data_summ[$list[4]] += isset($list[20]) ? (float)$list[20] : 0;
                                        }
//echo serialize($data_summ);
                                        unset($excel);
                                        $excel = new PhpExcelReader;
                                        /* $file_path3 = "//24localbliss/tempBliss_192.168.105.174_spider/margin";
                                          $files1 = scandir($file_path3); */
                                        // $file_path4 = "//24localbliss/tempBliss_192.168.105.174_spider/position/margin.xls";
                                        $file_path4 = "C:/Falguni/BlissQuants/Morning_Data_Upload/Positions/margin.xls";
                                        $excel->read($file_path4);
                                        if (isset($excel->sheets[0]))
                                            $arr_margin = $excel->sheets[0]['cells'];
                                        else
                                            $arr_margin = $excel->sheets[1]['cells'];



//echo serialize($arr_margin);
                                        foreach ($arr_margin as $value) {
                                            //  if($data_summ[ $value[11] ])
                                            $data_summ_margin[$value[2]] = 0;
                                        }
                                        /* below loop calculate sum of column ( today sheet, yesterday, theta etc) group by leader name */
                                        foreach ($arr_margin as $list) {
                                            //$number = str_replace( ",", ".", $list[1] ) * 1;
                                            //  if($data_summ[ $list[11] ])
                                            // $data_summ_margin[$list[4]] += $list[10];
                                            $data_summ_margin[$list[4]] += isset($list[10]) ? (float)$list[10] : 0;
                                        }

                                        unset($excel);
// ten % up sheet
                                     /*   $excel = new PhpExcelReader;
                                      
                                        $file_path4 = "//24localbliss/tempBliss_192.168.105.174_spider/position/ten up.xls";
                                        $excel->read($file_path4);
                                        if (isset($excel->sheets[0]))
                                            $arr_ten_up = $excel->sheets[0]['cells'];
                                        else
                                            $arr_ten_up = $excel->sheets[1]['cells'];



//echo serialize($arr_ten_up);
                                        foreach ($arr_ten_up as $value) {
                                            //  if($data_summ[ $value[11] ])
                                            $data_summ_ten_up[$value[3]] = 0;
                                        }
                                        $data_summ_ten_up['total'] = 0;
                                      
                                        foreach ($arr_ten_up as $list) {
                                            //$number = str_replace( ",", ".", $list[1] ) * 1;
                                            //  if($data_summ[ $list[11] ])
                                            $data_summ_ten_up[$list[4]] += $list[12];
                                        }
                                        $data_summ_ten_up['total'] = Round($list[12]);
                                        unset($excel);
// ten % down sheet
                                        $excel = new PhpExcelReader;
                                       
                                        $file_path4 = "//24localbliss/tempBliss_192.168.105.174_spider/position/ten down.xls";
                                        $excel->read($file_path4);
                                        if (isset($excel->sheets[0]))
                                            $arr_ten_down = $excel->sheets[0]['cells'];
                                        else
                                            $arr_ten_down = $excel->sheets[1]['cells'];



//echo serialize($arr_ten_down);
                                        foreach ($arr_ten_down as $value) {
                                            //  if($data_summ[ $value[11] ])
                                            $data_summ_ten_down[$value[3]] = 0;
                                        }
                                        $data_summ_ten_down['total'] = 0;
                                      
                                        foreach ($arr_ten_down as $list) {
                                            //$number = str_replace( ",", ".", $list[1] ) * 1;
                                            //  if($data_summ[ $list[11] ])
                                            $data_summ_ten_down[$list[4]] += $list[12];
                                        }
                                        $data_summ_ten_down['total'] = Round($list[12]);*/
//echo "****<br><br>".serialize($data_summ_ten_down);
                                        /* foreach($arr1 as $key=>$value){
                                          $arr1[$key]=str_replace(" Total","",$value);
                                          }*
                                          echo serialize($arr1); */

                                        //$key = find_car_with_position($arr1, "J286");



                                        /*   }
                                          else
                                          {
                                          $sql = "SELECT date,yesterdaym2m,todaym2m,theta,sheet,day_before_yesterday_m2m,current_margin,margin_limit,odin_code,Name,Id,Leader_Name,code,morning_attendance,position,ten_up,ten_down FROM `daily_m2m`t   inner join (
                                          select max(date) as MaxDate
                                          from `daily_m2m`
                                          ) tm on t.date = tm.MaxDate order by Leader_Name ASC , Name ASC" ;
                                          } */
                                        $query = mysqli_query($con_server, $sql);
                                        $total_yesterday = 0;
                                        $total_today = 0;
                                        $total_sheet = 0;
                                        $total_theta = 0;
                                        $total_day_before_yesterday = 0;
                                        $total_current_margin = 0;
                                        $total_ten_up = 0;
                                        $total_ten_down = 0;
                                        $count = 0;
                                        $date1;
                                        $margin;
                                        $dailym2m_arr;
                                        while ($row = mysqli_fetch_array($query)) { //echo "yeeaa";
                                            $key = 0;
                                            /* if last date is todays's date then display yesterday, todays sheet, intraday and sheet */
                                            if ($date == $row[0]) {

                                                $dailym2m_arr[$count][0] = $row[0]; //date
                                                $dailym2m_arr[$count][1] = $row[1]; //yesterday
                                                $dailym2m_arr[$count][2] = $row[2]; //today
                                                $dailym2m_arr[$count][3] = $row[3]; //theta
                                                $dailym2m_arr[$count][4] = $row[4]; //sheet
                                                $dailym2m_arr[$count][7] = $row[5]; //day before yesterday
                                                $total_theta = $dailym2m_arr[$count][3] + $total_theta;
                                            } else /* if last day is yesterday dont show todays , sheet,theta column */ {
                                                //$key = array_search($row[12], $arr1); // $key = 2;
                                                //  $get_code = explode($arr1[1][1], " ");
                                                //   $key = array_search('green', $array); // $key = 2;
                                                // echo 
                                                $dailym2m_arr[$count][0] = $row[0]; //date
                                                $dailym2m_arr[$count][1] = $row[4]; //yesterday
                                                $dailym2m_arr[$count][2] = ""; //today
                                                $dailym2m_arr[$count][3] = ""; //theta
                                                $dailym2m_arr[$count][4] = ""; //sheet
                                                $dailym2m_arr[$count][7] = $row[1]; //day before yesterday
                                                //   echo $total_current_margin."<br>";
                                            }



                                            $dailym2m_arr[$count][5] = $row[6]; //current margin
                                            $dailym2m_arr[$count][6] = $row[7]; //margin limit

                                            $dailym2m_arr[$count][8] = $row[8]; //odin
                                            $dailym2m_arr[$count][9] = $row[9]; //name
                                            $name_split = str_replace(' ', '', $dailym2m_arr[$count][9]); //explode(" ",$dailym2m_arr[$count][9]);
                                            //    echo $name_split;
                                            $name[] = $name_split;
                                            //echo $name_split[0];
                                            $dailym2m_arr[$count][10] = $row[12]; //code
                                            //$key = array_search($row[12], $arr1); // $key = 2;
                                            //  $key = array_search($row[12], $data_summ) + 1;


                                            $dailym2m_arr[$count][11] = $row[10]; //id
                                            $dailym2m_arr[$count][12] = $row[11]; //leader name
                                            $dailym2m_arr[$count][13] = $row[13]; //morning_attendance

                                            $dailym2m_arr[$count][15] = $row[15]; //ten_up
                                            $dailym2m_arr[$count][16] = $row[16]; //ten_down
                                            $dailym2m_arr[$count][17] = $row[17]; //deposit

                                            if ($data_summ[$row[12]]) {
                                                //  echo "<br>".$data_summ[$row[12]]." ".$row[12];
                                                $dailym2m_arr[$count][18] = $data_summ[$row[12]]; //deposit
                                            } else {
                                                $dailym2m_arr[$count][18] = 0; //deposit
                                            }


                                            if ($data_summ_margin[$row[12]]) {
                                                $dailym2m_arr[$count][14] = "Y"; //position
                                                //  echo "<br>".$data_summ_margin[$row[12]]." ".$row[12];
                                                $dailym2m_arr[$count][19] = $data_summ_margin[$row[12]]; //deposit
                                            } else {
                                                $dailym2m_arr[$count][14] = "N"; //position
                                                $dailym2m_arr[$count][19] = 0; //deposit
                                            }
                                            $dailym2m_arr[$count][20] = $row[18]; //stoploss
                                            // ten % up sheet array
                                            if ($data_summ_ten_up[$row[12]]) {

                                                $dailym2m_arr[$count][21] = $data_summ_ten_up[$row[12]]; //deposit
                                            } else {
                                                $dailym2m_arr[$count][21] = 0; //deposit
                                            }
                                            // ten % down sheet array
                                            if ($data_summ_ten_up[$row[12]]) {
                                                $dailym2m_arr[$count][22] = $data_summ_ten_down[$row[12]]; //deposit
                                            } else {
                                                $dailym2m_arr[$count][22] = 0; //deposit
                                            }
                                            /* if ($arr1[$key][1] == $row[12]) 
                                              {
                                              echo $arr1[$key][1]." ".$arr1[$key][2]." ".$row[12]." ".$key."<br>";
                                              $dailym2m_arr[$count][18]=$arr1[$key][2];//deposit
                                              }
                                              else {
                                              $dailym2m_arr[$count][18]=0;//deposit
                                              } */
                                            // $dailym2m_arr[$count][19]=$arr1[$key][1];//deposit
                                            /* calculating sum of yesterday, today(m2m) and total sheet(@today) */
                                            // $total_yesterday = $dailym2m_arr[$count][1] + $total_yesterday;
                                            // $total_today = $dailym2m_arr[$count][2] + $total_today;
                                            // $total_sheet = $dailym2m_arr[$count][4] + $total_sheet;

                                            // $total_day_before_yesterday = $dailym2m_arr[$count][7] + $total_day_before_yesterday;
                                            // $total_ten_up = $dailym2m_arr[$count][15] + $total_ten_up;
                                            // $total_ten_down = $dailym2m_arr[$count][16] + $total_ten_down;

                                            // $total_current_margin = $dailym2m_arr[$count][5] + $total_current_margin;
                                            $total_yesterday += (float)$dailym2m_arr[$count][1];
                                            $total_today += (float)$dailym2m_arr[$count][2];
                                            $total_sheet += (float)$dailym2m_arr[$count][4];
                                            $total_day_before_yesterday += (float)$dailym2m_arr[$count][7];
                                            $total_ten_up += (float)$dailym2m_arr[$count][15];
                                            $total_ten_down += (float)$dailym2m_arr[$count][16];
                                            $total_current_margin += (float)$dailym2m_arr[$count][5];
//             }
                                            $count++;
                                        }
                                        /* sort by group
                                         */

                                        // echo $count;
                                        //echo serialize($dailym2m_arr)."<br><br>";
                                        //  $dailym2m_arr = subval_sort($dailym2m_arr,12);
                                        // echo $total_yesterday;
                                        // echo serialize($dailym2m_arr)."<br><br>";
                                        // echo $total_yesterday;
                                        //   $name_arr = [];

                                        /* when submit button pressed to update data in */
                                        if (isset($_POST['enter'])) {
                                            /* get last date and delete previous date data */
                                            $ddd = mysqli_query($con_server, "select max(date) as MaxDate from `daily_m2m`");
                                            while ($row = mysqli_fetch_array($ddd)) {
                                                $maxdate = $row[0];
                                            }
                                            //  $sel = mysqli_query($con,"DELETE FROM `daily_m2m` WHERE date <> '$maxdate'");
                                            $date1 = $maxdate;
                                            /* if data that retrieved of today(intraday, theta , tomorrow sheet will not be blank) */
                                            $total_theta = 0;
                                            $total_yesterday = 0;
                                            $total_today = 0;
                                            $total_sheet = 0;
                                            $total_day_before_yesterday = 0;
                                            $total_current_margin = 0;
                                            $total_margin = 0;

                                            $txt = "<table border='1' style=' background-color: #474545;  color: #ffffff;' width:40%><tr><th>Name</th>"
                                                    . "<th>Odin code</th>"
                                                    . "<th>Used margin</th>"
                                                    . "<th>Margin limit</th>"
                                                    . "<th>Tomorrow Sheet</th>"
                                                    . "<th>Today sheet</th>"
                                                    . "<th>Yesterday sheet</th>"
                                                    . "<th>Intraday</th>"
                                                    . "<th>Theta</th>"
                                                    . "<th>10% up</th>"
                                                    . "<th>10% down</th>"
                                                    . "<th>StopLoss</th>"
                                                    . "</tr>";

                                            for ($i = 0; $i < $count; $i++) {//echo "hello1";
                                                $leader_name[$i] = $dailym2m_arr[$i][12];
                                                $code[$i] = $dailym2m_arr[$i][10];
                                                $margin[$i] = $dailym2m_arr[$i][6];
                                                $name_arr[0] = $dailym2m_arr[$i][9]; //name
                                                $name_arr[1] = $dailym2m_arr[$i][8];


                                                $name_arr[2] = isset($_POST[$name[$i] . "ym2m"]) ? (float)$_POST[$name[$i] . "ym2m"] : 0;
                                                $name_arr[3] = isset($_POST[$name[$i] . "tm2m"]) ? (float)$_POST[$name[$i] . "tm2m"] : 0;
                                                $name_arr[4] = isset($_POST[$name[$i] . "theta"]) ? (float)$_POST[$name[$i] . "theta"] : 0;
                                                // $name_arr[2] = $_POST[$name[$i] . "ym2m"];
                                                // $name_arr[3] = $_POST[$name[$i] . "tm2m"];
                                                // $name_arr[4] = $_POST[$name[$i] . "theta"];
                                                if ($name_arr[3] != "") {
                                                    $name_arr[5] = $name_arr[2] + $name_arr[3];
                                                } else {
                                                    $name_arr[5] = "";
                                                }
                                                $name_arr[6] = isset($_POST[$name[$i] . "dbym2m"]) ? (float)$_POST[$name[$i] . "dbym2m"] : 0;
                                                $name_arr[7] = isset($_POST[$name[$i] . "cmargin"]) ? (float)$_POST[$name[$i] . "cmargin"] : 0;
                                                
                                                // $name_arr[6] = $_POST[$name[$i] . "dbym2m"];
                                                // $name_arr[7] = $_POST[$name[$i] . "cmargin"];

                                                $name_arr[8] = strtoupper($_POST[$name[$i] . "morning_pos"]);
                                                $name_arr[9] = strtoupper($_POST[$name[$i] . "position"]);
                                                $name_arr[10] = isset($_POST[$name[$i] . "ten_up"]) ? (float)$_POST[$name[$i] . "ten_up"] : 0;
                                                $name_arr[11] = isset($_POST[$name[$i] . "ten_down"]) ? (float)$_POST[$name[$i] . "ten_down"] : 0;
                                                // $name_arr[10] = strtoupper($_POST[$name[$i] . "ten_up"]);
                                                // $name_arr[11] = strtoupper($_POST[$name[$i] . "ten_down"]);
                                                $total_theta = $total_theta + $name_arr[4];
                                                $total_today = $total_today + $name_arr[3];
                                                //   echo $total_today."  ".$name_arr[3];;
                                                $total_day_before_yesterday = $total_day_before_yesterday + $name_arr[6];
                                                $total_yesterday = $total_yesterday + $name_arr[2];
                                                $total_current_margin = $total_current_margin + $name_arr[7];
                                                $total_margin = $total_margin + $margin[$i];
                                                $total_sheet = $total_sheet + $name_arr[5];
                                                // $total_ten_up = $total_ten_up + $name_arr[10];
                                                // $total_ten_down = $total_ten_down + $name_arr[11];
                                                $total_ten_up += (float)$name_arr[10];
                                                $total_ten_down += (float)$name_arr[11];
                                            }
                                            $total_current_margin = $total_current_margin * 10;
                                            $txt .= "<tr style='background-color:rgb(132,194,37);  color: #000000; font-weight: bold;'><td>Total</td>"
                                                    . "<td S></td>"
                                                    . "<td>" . $total_current_margin . "</td>"
                                                    . "<td>" . $total_margin . "</td>"
                                                    . "<td>" . $total_sheet . "</td>"
                                                    . "<td>" . $total_yesterday . "</td>"
                                                    . "<td>" . $total_day_before_yesterday . "</td>"
                                                    . "<td>" . $total_today . "</td>"
                                                    . "<td>" . $total_theta . "</td>"
                                                    . "<td>" . $data_summ_ten_up['total'] . "</td>"
                                                    . "<td>" . $data_summ_ten_down['total'] . "</td>"
                                                    . "<td></td>"
                                                    . "</tr>";
                                            for ($i = 0; $i < $count; $i++) {// echo $dailym2m_arr[$i][12];
                                                $leader_name[$i] = $dailym2m_arr[$i][12];
                                                //echo $leader_name[$i];
                                                $code[$i] = $dailym2m_arr[$i][10];
                                                $margin[$i] = $dailym2m_arr[$i][6];
                                                $name_arr[0] = $dailym2m_arr[$i][9];
                                                $name_arr[1] = $dailym2m_arr[$i][8];
                                                $name_arr[2] = $_POST[$name[$i] . "ym2m"];
                                                $name_arr[3] = $_POST[$name[$i] . "tm2m"];
                                                $name_arr[4] = $_POST[$name[$i] . "theta"];
                                                if ($name_arr[3] != "") {
                                                    $name_arr[5] = $name_arr[2] + $name_arr[3];
                                                } else {
                                                    $name_arr[5] = "";
                                                }
                                                $name_arr[6] = $_POST[$name[$i] . "dbym2m"];
                                                $name_arr[7] = $_POST[$name[$i] . "cmargin"];
                                                $name_arr[8] = strtoupper($_POST[$name[$i] . "morning_pos"]);
                                                $name_arr[9] = strtoupper($_POST[$name[$i] . "position"]);
                                                $name_arr[10] = round(strtoupper($_POST[$name[$i] . "ten_up"]));
                                                $name_arr[11] = round(strtoupper($_POST[$name[$i] . "ten_down"]));
                                                $name_arr[12] = $dailym2m_arr[$i][17]; //deposit
                                                $name_arr[13] = $dailym2m_arr[$i][20];
                                                //  echo $leader_name[$i];
                                                /* if($date == $date1)
                                                  {
                                                  $rs =  mysqli_query($con,"UPDATE daily_m2m SET yesterdaym2m='$name_arr[2]',todaym2m='$name_arr[3]',theta='$name_arr[4]',sheet='$name_arr[5]',day_before_yesterday_m2m='$name_arr[6]',current_margin='$name_arr[7]',morning_attendance='$name_arr[8]',position='$name_arr[9]',ten_up='$name_arr[10]',ten_down='$name_arr[11]' WHERE date='$date' and name ='$name_arr[0]'");

                                                  }
                                                  else { */

                                                $rs = mysqli_query($con, "INSERT INTO daily_m2m(date,Leader_Name,code,Name,odin_code,yesterdaym2m,todaym2m,theta,sheet,current_margin,margin_limit,day_before_yesterday_m2m,morning_attendance,position,ten_up,ten_down,deposit,stoploss)  "
                                                        . "VALUES ('$date','$leader_name[$i]','$code[$i]','$name_arr[0]','$name_arr[1]','$name_arr[2]','$name_arr[3]','$name_arr[4]','$name_arr[5]','$name_arr[7]','$margin[$i]','$name_arr[6]','$name_arr[8]','$name_arr[9]','$name_arr[10]','$name_arr[11]','$name_arr[12]','$name_arr[13]')"
                                                        . "ON DUPLICATE KEY UPDATE yesterdaym2m='$name_arr[2]',todaym2m='$name_arr[3]',theta='$name_arr[4]',sheet='$name_arr[5]',day_before_yesterday_m2m='$name_arr[6]',current_margin='$name_arr[7]',morning_attendance='$name_arr[8]',position='$name_arr[9]',ten_up='$name_arr[10]',ten_down='$name_arr[11]'");
                                                $rs = mysqli_query($con_server, "INSERT INTO daily_m2m(date,Leader_Name,code,Name,odin_code,yesterdaym2m,todaym2m,theta,sheet,current_margin,margin_limit,day_before_yesterday_m2m,morning_attendance,position,ten_up,ten_down,deposit,stoploss)  "
                                                        . "VALUES ('$date','$leader_name[$i]','$code[$i]','$name_arr[0]','$name_arr[1]','$name_arr[2]','$name_arr[3]','$name_arr[4]','$name_arr[5]','$name_arr[7]','$margin[$i]','$name_arr[6]','$name_arr[8]','$name_arr[9]','$name_arr[10]','$name_arr[11]','$name_arr[12]','$name_arr[13]')"
                                                        . "ON DUPLICATE KEY UPDATE yesterdaym2m='$name_arr[2]',todaym2m='$name_arr[3]',theta='$name_arr[4]',sheet='$name_arr[5]',day_before_yesterday_m2m='$name_arr[6]',current_margin='$name_arr[7]',morning_attendance='$name_arr[8]',position='$name_arr[9]',ten_up='$name_arr[10]',ten_down='$name_arr[11]'");

                                                if ($name_arr[8] == 'A' && $name_arr[9] == 'Y') {

                                                    $attendance_color = 'style="color: RED"';
                                                } Else {
                                                    $attendance_color = 'style="color: white"';
                                                }
                                                //}
                                                // $sel = mysqli_query($con,"DELETE FROM `daily_m2m` t1 JOIN ( SELECT MAX(date) AS max_id FROM daily_m2m) t2 WHERE t1.date  = t2.max_id)");
                                                $txt .= "</tr><tr><td>" . $name_arr[0] . "</td>"
                                                        . "<td>" . $name_arr[1] . "</td>"
                                                        . "<td>" . $name_arr[7] . "</td>"
                                                        . "<td>" . $margin[$i] . "</td>"
                                                        . "<td>" . $name_arr[5] . "</td>"
                                                        . "<td>" . $name_arr[2] . "</td>"
                                                        . "<td>" . $name_arr[6] . "</td>"
                                                        . "<td>" . $name_arr[3] . "</td>"
                                                        . "<td>" . $name_arr[4] . "</td>"
                                                        . "<td>" . $name_arr[10] . "</td>"
                                                        . "<td>" . $name_arr[11] . "</td>"
                                                        . "<td>" . $name_arr[13] . "</td>"
                                                        . "</tr>";
                                            }


                                            //To bring total at first column of table in mail this code is use
                                            //code ends here..............................


                                            $txt .= "<tr style='background-color:rgb(132,194,37);  color: #000000; font-weight: bold;' ><td>Total</td>"
                                                    . "<td ></td>"
                                                    . "<td>" . $total_current_margin . "</td>"
                                                    . "<td>" . $total_margin . "</td>"
                                                    . "<td>" . $total_sheet . "</td>"
                                                    . "<td>" . $total_yesterday . "</td>"
                                                    . "<td>" . $total_day_before_yesterday . "</td>"
                                                    . "<td>" . $total_today . "</td>"
                                                    . "<td>" . $total_theta . "</td>"
                                                    . "<td>" . $data_summ_ten_up['total'] . "</td>"
                                                    . "<td>" . $data_summ_ten_down['total'] . "</td>"
                                                    . "<td></td>"
                                                    . "</tr>";
                                            $txt .="</table>";
                                            /*  if($_SESSION['leader'] == 'Swati')
                                              { */
                                           $mail = new PHPMailer(true);
                                           $subject = "Morning M2M " . date('Y-M-d');
                                            try {
                                                $mail->isSMTP();
                                                $mail->Host       = 'smtp.gmail.com';
                                                $mail->SMTPAuth   = true;
                                                $mail->Username   = 'sfalguni.v@gmail.com';
                                                $mail->Password   = 'dlwmfiiycakqmsga';
                                                $mail->SMTPSecure = 'tls';
                                                $mail->Port       = 587;

                                                $mail->setFrom('sfalguni.v@gmail.com', 'BlissQuants');

                                                $mail->addAddress('falguni.vahora@blissquants.com');
                                                $mail->addAddress('sfalguni.v@gmail.com');
                                                $mail->addAddress('rupak.shah99@gmail.com');

                                                $mail->isHTML(true);
                                                $mail->Subject = $subject;
                                                $mail->Body    = $txt;

                                                $mail->send();

                                                echo "<script>alert('Mail sent successfully'); 
                                                    window.location = 'daily_m2m_morning_update.php';
                                                    </script>";

                                            } catch (Exception $e) {
                                                echo "Mailer Error: " . $mail->ErrorInfo;
                                            }
                                        }
                                        //     header("Location:Bliss_Daily_Data_table.php");
                                        //  }
                                        //To bring total at first column of table in mail this code is use
                                        //code ends here................
                                        //   }
//                      mysqli_query($con,"DELETE * FROM daily_m2m where date != ")
//                      DELETE FROM `daily_m2m` t1 join (Select MAX(date) as tf from `daily_m2m`)t Where t1.date <> t.tf
                                        //header("Location:Bliss_Daily_Data_Display.php");
                                        // }
                                        unset($_POST['enter']);
                                        unset($name_arr);

                                        /*    function subval_sort($a,$subkey) {
                                          foreach($a as $k=>$v) {
                                          $b[$k] = strtolower($v[$subkey]);
                                          }
                                          asort($b);
                                          foreach($b as $key=>$val) {
                                          $c[] = $a[$key];
                                          }
                                          return $c;
                                          } */
                                        // header("Location:Bliss_daily_data_redirect.php");
                                        ?> 


                                        <tbody>
                                            <?php
                                            for ($i = 0; $i < $count; $i++) {
                                                if ($i & 1) {
                                                    $control_class = "control_color_1";
                                                } else {
                                                    $control_class = "control_color_8";
                                                }
                                                ?>
                                                <tr >
                                                    <td><?php echo $i + 1; //id   ?></td>
                                                    <td><?php echo $dailym2m_arr[$i][10]; ?></td>
                                                    <td><?php echo$dailym2m_arr[$i][9]; ?></td>
                                                    <td><?php echo $dailym2m_arr[$i][8]; ?></td>


                                                    <td> <input type="text"  name="<?php echo $name[$i] . "cmargin"; ?>" id="<?php echo $name[$i] . "cmargin"; ?>" class="form-control  <?php echo $control_class; ?>" value="<?php
                                                        if (isset($dailym2m_arr[$i][19]))
                                                            echo Round($dailym2m_arr[$i][19] / 100000, 2);
                                                        else
                                                            echo '0';
                                                        ?>" size="10" ></td>
                                                    <td> <input type="text"  name="<?php echo $name[$i] . "ym2m"; ?>" id="<?php echo $name[$i] . "ym2m"; ?>"  class="form-control  <?php echo $control_class; ?>" value="<?php
                                                        if (isset($dailym2m_arr[$i][18]))
                                                            echo Round($dailym2m_arr[$i][18]);
                                                        else
                                                            echo '0';
                                                        ?>" size="10" <?php echo $readonly; ?> ></td>
                                                    <td> <input type="text"  name="<?php echo $name[$i] . "dbym2m"; ?>" id="<?php echo $name[$i] . "dbym2m"; ?>"  class="form-control  <?php echo $control_class; ?>" value="<?php
                                                        if (isset($dailym2m_arr[$i][7]))
                                                            echo $dailym2m_arr[$i][7];
                                                        else
                                                            echo '0';
                                                        ?>" size="10" <?php echo $readonly; ?>  ></td>
                                                    <td><input type="text" name="<?php echo $name[$i] . "tm2m"; ?>" placeholder="<?php echo$dailym2m_arr[$i][9]; ?> "id="<?php echo $name[$i] . "tm2m"; ?>"  class="form-control <?php echo $control_class; ?>" value="<?php
                                                        if (isset($dailym2m_arr[$i][2]))
                                                            echo $dailym2m_arr[$i][2];
                                                        else
                                                            echo '0';
                                                        ?>" size="10"  autofocus <?php echo $readonly; ?> ></td>

                                                    <td><input type="text" name="<?php echo $name[$i] . "theta"; ?>" placeholder="<?php echo$dailym2m_arr[$i][9]; ?>" id="<?php echo $name[$i] . "theta"; ?>"  class="form-control <?php echo $control_class; ?>" value="<?php
                                                        if (isset($dailym2m_arr[$i][3]))
                                                            echo $dailym2m_arr[$i][3];
                                                        else
                                                            echo "0";
                                                        ?>"size="30" <?php echo $readonly; ?> ></td>
                                                    <td><input style="color: rgb(255,255,0);  text-align: center; padding-top: 2px !important;" type="text" name="<?php echo $name[$i] . "ten_up"; ?>" placeholder="<?php echo$dailym2m_arr[$i][21]; ?>" id="<?php echo $name[$i] . "ten_up"; ?>"  class="form-control <?php echo $control_class; ?>" value="<?php
                                                        if (isset($dailym2m_arr[$i][21]))
                                                            echo Round($dailym2m_arr[$i][21]);
                                                        else
                                                            echo "0";
                                                        ?>"size="50"></td>
                                                    <td><input style="color: rgb(255,255,0);  text-align: center; padding-top: 2px !important;" type="text" name="<?php echo $name[$i] . "ten_down"; ?>" placeholder="<?php echo$dailym2m_arr[$i][22]; ?>" id="<?php echo $name[$i] . "ten_down"; ?>"  class="form-control <?php echo $control_class; ?>" value="<?php
                                                        if (isset($dailym2m_arr[$i][22]))
                                                            echo Round($dailym2m_arr[$i][22]);
                                                        else
                                                            echo "0";
                                                        ?>"size="50"></td>
            <!--                                        <td style="color: rgb(132,194,37);  text-align: center;"><?php
                                                    if (isset($dailym2m_arr[$i][4]))
                                                        echo $dailym2m_arr[$i][4];
                                                    else
                                                        echo '';
                                                    ?></td>-->

                                                </tr>

                                                <?php
                                            }
                                            ?>
                                            <tr>
                                                <td colspan="3"><label>Total</label></td>
                                                <td></td>
                                                <td style="color: rgb(132,194,37); text-align: center; "><?php echo $total_current_margin; ?></td>
                                                <td style="color: rgb(132,194,37); text-align: center; "><?php echo $total_yesterday; ?></td>
                                                <td style="color: rgb(132,194,37);  text-align: center;"><?php echo $total_day_before_yesterday ?></td>
                                                <td style="color: rgb(132,194,37);  text-align: center;"><?php echo $total_today; ?></td>

                                                <td style="color: rgb(132,194,37); text-align: center;"><?php echo $total_theta; ?></td>
        <!--                                            <td style="color: rgb(132,194,37);  text-align: center;"><?php echo $total_sheet; ?></td>-->
                                                <td style="color: rgb(255,255,0);  text-align: center; padding-top: 2px !important;"><?php
                                                    if ($data_summ_ten_up['total'] == '0')
                                                        echo '';else {
                                                        echo $data_summ_ten_up['total'];
                                                    }
                                                    ?></td>
                                                <td style="color: rgb(255,255,0);  text-align: center; padding-top: 2px !important;"><?php
                                                    if ($data_summ_ten_down['total'] == '0')
                                                        echo '';else {
                                                        echo $data_summ_ten_down['total'];
                                                    }
                                                    ?></td>

                                            </tr>
                                            <tr>
                                                <td colspan="9"> <button type="submit" name="enter" value="Submit" id="daily_m2m_submit" class="button btn btn_effect btn_lg">Submit</button></td>
                                            </tr>

                                        </tbody>
                                        <?php ?>
                                    </table>

                                </form>

                            </div>
                        </div>

                    </div>

                </div>   
                <?php
            }
        } else {
            echo "Contact Administration";
        }
        include ("./html/footer.html");
        ?>





    </body>
</html>



