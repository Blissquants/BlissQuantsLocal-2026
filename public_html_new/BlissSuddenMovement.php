<!doctype html>
<?php
include("header.php");

/*$con = mysqli_connect("localhost", "root", "");
if (mysqli_connect_errno()) {
    echo "Failed to connect to MySQL: " . mysqli_connect_error();
} else {
    $sel_db = mysqli_select_db($con, "bliss");
}
error_reporting(0);                                 //mysql_num_rows is showing error so this will not display any error
ini_set('display_errors', 0);


$n = 0;
$total_data = 0;
$array_all = array(array());
$array2 = (array) null;
$array3 = (array) null;


mysqli_set_charset($con, 'utf8');
$sql6 = "SELECT date,time FROM `sudden_movement` order by id DESC limit 1";                  //select db

$result6 = mysqli_query($con, $sql6);
$n6 = mysqli_num_rows($result6);
if ($n6 > 0) {
    while ($row = mysqli_fetch_row($result6)) {
        if ($row != null) {
            $last_date1 = $row[0];                //take last date of updation assuming that vol_acc table is updating properly
            $datetime = $row[0] . " " . $row[1];       //taking last date and time to variable
            $last_time = $row[1];
        }
    }
}
$time = strtotime($last_time);
$startTime = date("H:i:s", strtotime('-30 minutes', $time));
//echo $startTime;
//$endTime = date("H:i", strtotime('+30 minutes', $time));
$sql3 = "SELECT * FROM `sudden_movement` where date = '$last_date1' and time <= '$last_time' and time >= '$startTime' order by id desc";

$result3 = mysqli_query($con, $sql3);
$n3 = mysqli_num_rows($result3);
//echo $n3;
if ($n3 > 0) {
//              while($row=mysqli_fetch_row($result3))
//              {
//                  if($row != null )
//                  {   // $array_all[$total_data][6] = "<img src='image/". $row[1].".jpg' alt='no img' name='$row[1]|$row[8]|$row[4]' height='15' width='20'/>";
//                     /* $array_all[$total_data][3] = $row[1];
//                      $array_all[$total_data][4] = *
//                       $array_all[$total_data][0] = $row[1];
//                         $array_all[$total_data][1] = $row[2];
//                          $array_all[$total_data][2] = $row[3];
//                          $array_all[$total_data][3] = $row[4];
//                           $array_all[$total_data][4] = $row[5];
//                      $array_all[$total_data][5] = round($row[6], 2);
//                        //echo $check2;
//                       //echo $array_all[$total_data][0]."  ".$array_all[$total_data][1]."  ".$array_all[$total_data][2]."  ".$array_all[$total_data][3]."<BR>";
//                       $total_data = $total_data + 1;
//                  }
//                }
}*/





//       if($total_data == 0)
//       {
//            echo "No Data";
//       }
//       else
//       {
//       echo json_encode(array("sudden_movement" => $array_all));  //json code to encrypt
//       }
//echo $current_date;
?>
<html>
    <head>
        <title> BlissQuants - Delta Hedging | Fund Management </title>
        <link rel="stylesheet" type="text/css" href="DataTables-1.10.9/media/css/jquery.dataTables.css">
        <script type="text/javascript" language="javascript" src="js/jquery.js"></script>
        <script src="js/jquery-ui.js"></script>
        <script src="js/dateformat.js"></script>
        <script src="js/script.js"></script>
        <script src="sudden_movement.js"></script>

        <script type="text/javascript" language="javascript" src="DataTables-1.10.9/media/js/jquery.dataTables.js"></script>
        <link rel="stylesheet" type="text/css" href="css/BlissEventCalendar.css" />
        <link rel="stylesheet" type="text/css" href="bootstrap-3.3.4-dist/css/custom.css">

        <style>
            .tab-pane{
                background-color: transparent !important;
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
            /*     .nav-tabs > li.active > a,
        .nav-tabs > li.active > a:focus{
            background-color: transparent  !important;
            color: white;
        }
        .nav-tabs{
            border:none;
        }*/





            /*.btn-default:hover{
                background-color: #84C225 !important;
                color: black !important;
            }
            .btn-default:active{
               background-color: #84C225 !important;
            }*/

        </style>
    </head>
    <body >

        <div class="row wrap">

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

                        <li><a  href="BlissSuddenMovement.php" class="active">Stock Movement</a></li>
                        <li><a  href="BlissMarginCalculator.php">Margin Calculator</a></li>
                        <li><a  href="Bliss_Daily_Data_Display.php">Daily M2M</a></li>
                          <li><a  href="Bliss_odin_certificate.php" >Odin Certificate</a></li>
                        <li ><a href="Blisslivestrategy.php"  >Strategy Advisor</a></li>
                        <li><a href="trend_news.php">BlissTrends&nbsp;<img src="images/new.GIF" height="20px" width="40px"></a></li>
                        <li><a href="BlissGetButterfly.php">Live Butterfly</a></li>
                         <li><a href="get_collar.php">Live Collar&nbsp;<img src="images/new.GIF" height="20px" width="40px"></a></li>
                    </ul>
                </div>
            </div>


            <div class="col-lg-8 col-md-8 col-sm-8 text-center ">
                <div class="row title_all text-center " >
                    Bliss Sudden Movement
                    <span  class="small_font pull-right" id=""style="color:white">Data May Be Delay by 10-15 Min.</span>
                </div>





               
                    <div class=" col-lg-10 col-lg-offset-1 " >
                        <!--                <form class="form-inline" role="form">
                                                                            <div class="input-group input-group-lg control_color_1">
                                             <div class="input-group-btn " id="b1">
                                                 <input type='button' class="form-control control_color_1" name='b1' onclick="range_sel(this.value)" value="<<" >
                                             </div>
                                             <div class="input-group-btn " id="range_text">
                                                 <input type='text' size="15" name='day' id='day1' class="form-control control_color_1" placeholder="From"  > -
                                             </div>
                                             <div class="input-group-btn ">
                                                      <input type='text' size="15"class="form-control control_color_1"  name='day' id='day2' placeholder="To"  >
                                             </div>
                                             <div class="input-group-btn" id="b2">
                                                 <input type='button' class="form-control control_color_1" name='b2' onclick="range_sel(this.value)" value=">>">
                                             </div>
                                             <div class="input-group-btn" id="b3">
                                                 <input type='button' class="form-control control_color_1" name='b3' onclick="range_sel(this.value)" value="Go">
                                             </div>
                                             <div class="input-group-btn"  width="100%">
                                                 <select name="range" onchange="range_sel(this.value)" class="form-control control_color_1" id="range">
                                                     <option value=""></option>
                                                     <option value="today" >Today</option>
                                                     <option value="week" selected="selected">Week</option>
                                                     <option value="month"> Month</option>
                                                      <option value="range">Range</option>
                                                 </select>
                                             </div>
                                                    </div>
                                        </form>     -->
                        <div >
                            <table id="suddenmovement"  cellpadding="0" cellspacing="0" border="0" class=" table table-striped text-center ex1 "  >
                                <thead >
                                    <tr>
                                        <th >Scrip</th>
                                        <th >Date</th>
                                        <th>Time</th>
                                        <th>Previous Price</th>
                                        <th>Last Price</th>
                                        <th>% Change</th>
                                    </tr>
                                </thead>

                                <tbody>
<?php
/*while ($row = mysqli_fetch_row($result3)) {
    if ($row != null) {
        ?>
                                            <tr>
                                                <td><?php echo $row[1]; ?></td>
                                                <td><?php echo $row[2]; ?></td>
                                                <td><?php echo $row[3]; ?></td>
                                                <td><?php echo $row[4]; ?></td>
                                                <td><?php echo $row[5]; ?></td>
                                                <td><?php echo round($row[6], 2); ?></td>
                                            </tr>
                                            <?php
                                        }
                                    }*/
                                    ?>
                                </tbody>
                            </table>
                        </div>
                 
<h1>Coming Soon..</h1>
	<p></p>
	<hr>
                </div>

            </div>


        </div>
<?php
include("html/footer.html");
?>
    </body>
</html>



