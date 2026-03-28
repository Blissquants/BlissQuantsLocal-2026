<!doctype html>
<?php
//error_reporting(0);
require_once("header.php");
require_once("db_connect.php");
require_once("db_connect_server.php");
?>
<html>
    <head>
        <title> BlissQuants - Delta Hedging | Fund Management </title>
        <link href="css/BlissVol.css" rel="stylesheet">    
        <script src="js/jquery-ui.js"></script>    
        <link rel="stylesheet" type="text/css" href="DataTables-1.10.9/media/css/jquery.dataTables.css">

        <script type="text/javascript" language="javascript" src="js/jquery.js"></script>
        <script type="text/javascript" language="javascript" src="DataTables-1.10.9/media/js/jquery.dataTables.js"></script>

        <link rel="stylesheet" type="text/css" href="bootstrap-3.3.4-dist/css/custom.css">    
        <script src="js/dateformat.js"></script>

        <style>
            .table{
                text-align: left;
            }
            .table-bordered{
                border:1px solid transparent;
            }
            .table-bordered > thead > tr > th{
                border:1px solid black;
            }
            table.table-bordered > tbody > tr > td{
                border:1px solid black;
            }
            /*css resolution setting*/
            @media (min-width: 800px) and (max-width: 1100px) 
            {                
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
                .navbar-nav > li
                {        
                    background-color: #474545;
                    font-family: bold;
                    margin-left: 0.25%;
                    font-size: 12px;
                }
                .footer1
                {    
                    position: relative;
                    padding-top: 200px;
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
                .footer1{    
                    position: relative;
                    padding-top: 200px;     
                }      
            }   

        </style>  
    </head>
    <body  onload="range_sel('week');">   <!-- by default load 1 day data -->  
        <div class="row wrap">    
            <div id="chartdiv_vol"></div>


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


            <div class="col-lg-9 col-md-9 col-sm-9 text-center "> 

                <span  class="small_font pull-right" id="last_update" style="color:white"></span>

                <ul class="nav nav-tabs">

                    <li class="active" > <a href="Blissvegagame.php" > Beta </a></li>
                </ul>
                <div >



                    <?php
                    date_default_timezone_set('Asia/Kolkata');
                    $txt = " <table border='1' style=' background-color: #474545;  color: #ffffff;' width:40%>
                        <thead>
                            <tr>
                                <th >Name</th>
                                 <th >Today IV</th>
                                   <th >Last Day IV</th>
                            </tr>
                        </thead><tbody>";

                    $sql = "SELECT * FROM `companies` order by c_name ASC";
                    $result_scrip = mysqli_query($con, $sql);
                    $n_scrip = mysqli_num_rows($result_scrip);
                    if ($n_scrip > 0) {
                        while ($row_scrip = mysqli_fetch_row($result_scrip)) {                                     //inserting all fetch value to array  // echo "hello";
                            if ($row_scrip != null) {//echo serialize($row);
                                $name = ltrim(rtrim($row_scrip[0]));



                                $search = rtrim(ltrim(strtolower($name)));

                                $table_name_nse = "nse_vol_" . $search;

                                /* Name, Sector, last vol */

                                $sql = "select date,time,spot,ATM_vol from `$table_name_nse` where 1 order by entry_number DESC limit 2";                                     //FETCHING ALL company namre from db
                                $result = mysqli_query($con, $sql);
                                $n = mysqli_num_rows($result);
                                $row_scrip1 = mysqli_fetch_array($result);
                                $row_scrip2 = mysqli_fetch_array($result);
//echo serialize($row_scrip1);
                                /* if there is no search value in highlow_vol table then search in bliss_vol database */
                                if ($row_scrip1['ATM_vol'] > $row_scrip2['ATM_vol']) {
                                    $txt .= "<tr style='background-color:rgb(132,194,37);  color: #000000; font-weight: bold;'><td>" . $name . "</td>"
                                            . "<td>" . $row_scrip1['ATM_vol'] . "</td>"
                                            . "<td>" . $row_scrip2['ATM_vol'] . "</td></tr>";
                                   /* $last = date('Y-m-d', strtotime('-1 years'));
                                    $sql2 = "select date,ATM_vol from `$table_name_nse` where date = '$last' ";
                                    $result2 = mysqli_query($con, $sql2);*/
                                    
                                }
                            }/* retrieve low data only when search is empty */
                        }
                    }
                    $txt .="</tbody></table>";
                    echo $txt;
                    $to = "rupak.shah99@gmail.com,sikandarsolanki82@gmail.com,Vineet Jain <vineetjain495@gmail.com>,shahnehalb786@gmail.com";
                    // $to ="Vineet Jain <vineet.jain@blissquants.com>";
                    $subject = "Up IV From Last Day ";
                    $headers = 'MIME-Version: 1.0' . "\r\n";
                    $headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
                    //          $headers .="cc:Rupak Shah <rupak.shah99@gmail.com>";
                    $send_mail = mail($to, $subject, $txt, $headers);
                    if ($send_mail) {
                        echo "<script>alert('mail has been sent');  "
                        . "</script>";
                        //header("Location:Bliss_Daily_Data_table.php");
                    } else {
                        echo "<script>alert('mail not sent. There is some problem. Try Later');  </script>";
                    }
                    mysqli_close($con);
                    mysqli_close($con_server);
                    /*  mysqli_close($con);
                      mysqli_close($con_future);
                      mysqli_close($con_historical);
                      mysqli_close($con); */
                    ?>

                    </table>
                </div>



            </div>
            <br><br>


        </div>

    </body>
</html>