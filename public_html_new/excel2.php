<html>
    <head>
    </head>
    <body>
<?php
include 'excel_reader\excel_reader.php';       // include the class
$excel = new PhpExcelReader; 
// creates object instance of the class
 //$file_path = "07MARCH2014_0130pm.xls";
$array_spread = array("adanipower_adaniports", "axisbank_icicibank", "hdfcbank_kotakbank", "hdfc_hdfcbank","nifty_banknifty","ongc_gail","pfc_recltd","powergrid_ntpc","relcapital_relinfra","tatamotors_tatamtrdvr");
$array_spread_name = array("Adani Power - Adani Ports", "Axis Bank - Icici Bank", "HDFC Bank - Kotak Bank", "HDFC - HDFC Bank","Nifty - Bank Nifty","ONGC - GAIL","PFC - REC Limited","PowerGrid - NTPC","Reliance capital- Reliance Infra","Tata Motors-Tata Motors (DVR)");
 $file_path = $_FILES["files"]["name"];
$ex_date;
 ini_set('max_execution_time', 300);
 $file_path2 = "D:/DontChange/".$file_path;
$excel->read($file_path2);
// reads and stores the excel file data
$sheet_name = serialize($file_path);
$count = 0;
$i=0;
/*create table vol_justdial AS
   SELECT *
   FROM vol_acc
//echo $sheet_name;
/*$arr =  preg_split('#\d#i', $file_path); //give month name
$arr2 = preg_split('#[a-z]#i', $file_path);// give year and time
$arr3 = explode("_", $arr2[3]); // split year and time
$dates1 = $arr2[0];
$dates2 = $sheet_name[8].$sheet_name[9].$sheet_name[10].$sheet_name[11].$sheet_name[12];
$dates3 = $arr3[0];
echo serialize($arr);
// convert month from number to word
                    if($arr[2]== "JANUARY")
                    {
                        $month = 1;
                    }
              else if($arr[2]== "FEBRUARY" || $arr[2]== "Feb" )
                    {
                        $month = 2;
                    }
               else if($arr[2]== "MARCH")
                    {
                        $month = 3;
                    }
               else if($arr[2]== "APRIL" || $arr[2]== "April")
                    {
                        $month = 4;
                    }
               else if($arr[2]== "MAY" || $arr[2]== "May")
                    {
                        $month = 5;
                    }
               else if($arr[2]== "JUNE")
                    {
                        $month = 6;
                    }
               else if($arr[2]== "JULY")
                    {
                        $month = 7;
                    }
               else if($arr[2]== "AUGUST")
                    {
                        $month = 8;
                    }
               else if($arr[2]== "SEPTEMBER")
                    {
                        $month = 9;
                    }
               else if($arr[2]== "OCTOBER")
                    {
                        $month = 10;
                    }
               else if($arr[2]== "NOVEMBER")
                    {
                        $month = 11;
                    }
               else if($arr[2]== "DECEMBER")
                    {
                        $month = 12;
                    }
   $or_date = $dates3."-".$month."-".$dates1;
   $or_time = $arr3[1]."00";

//echo $arr3[1];   */          
if(isset($excel->sheets[0]))
$arr1 = $excel->sheets[0]['cells'];
else 
$arr1 = $excel->sheets[1]['cells'];

echo serialize($arr1);
echo serialize(sizeof($arr1[2]));
$comp_number = 0;
   require 'db_connect_vol.php';
       //$tot_arr = intval(sizeof($searchTerm));        
          
for($i=2;$i<sizeof($arr1) + 1 ;$i++)
{    
        if (!isset($arr1[$i][2]))
        {
            $arr1[$i][2] = "";
        
        }
        if (!isset($arr1[$i][3]))
        {
            $arr1[$i][3] = "0000-00-00";
        
        }
        if (!isset($arr1[$i][4]))
        {
            $arr1[$i][4] = "00:00:00";
        
        }
        if (!isset($arr1[$i][5]))
        {
            $arr1[$i][5] = "";
        
        }
        if (!isset($arr1[$i][6]))
        {
            $arr1[$i][6] = "0";
        
        }
        if (!isset($arr1[$i][7]))
        {
            $arr1[$i][7] = "0";
        
        }
        if (!isset($arr1[$i][8]))
        {
            $arr1[$i][8] = "0";
        
        }
       if (!isset($arr1[$i][9]))
        {
            $arr1[$i][9] = "0";
        
        }
       if (!isset($arr1[$i][10]))
        {
            $arr1[$i][10] = "0";
        
        }
        if (!isset($arr1[$i][11]))
        {
            $arr1[$i][11] = "0";
        
        }
        if (!isset($arr1[$i][12]))
        {
            $arr1[$i][12] = "0";
        
        }
        if (!isset($arr1[$i][13]))
        {
            $arr1[$i][13] = "0";            
        }
        if (!isset($arr1[$i][14]))
        {
            $arr1[$i][14] = "0";
            
        }
        if (!isset($arr1[$i][15]))
        {
            $arr1[$i][15] = "0";
        
        }
        if (!isset($arr1[$i][16]))
        {
            $arr1[$i][16] = "0";
        
        }
        if (!isset($arr1[$i][17]))
        {
            $arr1[$i][17] = "0";
        
        }
        $table_name = strtolower("vol_".$arr1[$i][2]);
        $UNIX_DATE = ($arr1[$i][3] - 25569) * 86400;
        $date1 = gmdate("Y-m-d", $UNIX_DATE);
        
        $time1 = date('H:i:s',  strtotime($arr1[$i][4]));
        $ex_date = $arr1[$i][5];
        $eq = $arr1[$i][6];
        $spot = $arr1[$i][7];
        $high = $arr1[$i][8];
        $low = $arr1[$i][9];
        $open = $arr1[$i][10];
        $close= $arr1[$i][11];
        $fifty_h = $arr1[$i][12];
        $fifty_l = $arr1[$i][13];
        $atm = $arr1[$i][14];
        $atm_price = $arr1[$i][15];
        $atm_vol = $arr1[$i][16];
        $ex_days = $arr1[$i][17];
            
            if($arr1[$i][2] != "") // if vol is not zero
            {
                echo " ".$table_name." ".$date1." ".$time1."$i<br>";
                 $result1 = mysql_query("SELECT * FROM `$table_name` WHERE date = '$date1' And time = '$time1'"); // checking value is exist or not
                       $nr =  mysql_num_rows($result1);
                       if (!$result1)
                            {
                                echo mysql_error();
                            }
                 if($nr < 1)
                    {
                        //  echo $nr." ".$table_name." ".$date1." ".$time1."$i<br>";
                        // Inserting values in in each company table
                        if($atm_vol != "0")
                      $rs =  mysql_query("INSERT INTO `$table_name` VALUES (DEFAULT,'$date1','$time1','$ex_date','$eq','$spot','$high','$low','$open','$close','$fifty_h','$fifty_l','$atm','$atm_price','$atm_vol','$ex_days')");
                     //    $rs =  mysql_query("Delete from `$table_name` where date = '2015-07-27' And time = '13:00:00'");
                        if (!$rs)
                        {
                            echo mysql_error();
                        }
                    }
 //to delete    $rs =  mysql_query("Delete from `$table_name` where date = '0000-00-00'");
             //    $rs =  mysql_query("INSERT INTO $table_name VALUES ('$sheet_name[0]','','$op[12]','$op1[12]','$op1[15]','$op1[16]','$op1[17]','$op1[18]','$op1[26]','','45.2','15.0','15.2','hg')");
            //CREATE TABLE `vol_bharatforg` LIKE vol_acc; INSERT `vol_bharatforg` SELECT * FROM vol_acc;
                        
            }       
}
/*for($i=0;$i<sizeof($array_spread);$i++)
{
   $get_table = explode("_", $array_spread[$i]);
   $table1 = "vol_".$get_table[0];
   $table2 = "vol_".$get_table[1]; //SELECT ROUND( vol_ongc.ATM_vol, 2 ) , ROUND( vol_gail.ATM_vol, 2 ) , ROUND( vol_gail.ATM_vol - vol_ongc.ATM_vol, 2 )FROM vol_ongc, vol_gail WHERE vol_ongc.date = '2015-03-16' AND vol_gail.date = '2015-03-16' AND vol_ongc.time = '13:00:00' AND vol_gail.time = '13:00:00'  
   $table1_vol = $table1.".ATM_vol";
   $table2_vol = $table2.".ATM_vol";
   $table1_date = $table1.".date";
   $table2_date = $table2.".date";
   $table1_time = $table1.".time";
   $table2_time = $table2.".time";*/
 //  $sql2 = "SELECT  `$table1_vol`, `$table2_vol`,  `$table2_vol` - `$table1_vol` FROM `$table1`, `$table2` WHERE `$table1_date` = '$date1'  AND `$table1_time` = '$time1' AND `$table2_date` = '$date1'  AND `$table2_time` = '$time1'";
    
   $sql2 = "INSERT INTO spread_tatamotors_tatamtrdvr( s_name, date, time, vol1, vol2, vol_difference )
SELECT 'Tata Motors-Tata Motors (DVR)', vol_tatamtrdvr.date, vol_tatamtrdvr.Time, ROUND( vol_tatamotors.ATM_vol, 2 ) , ROUND( vol_tatamtrdvr.ATM_vol, 2 ) , ROUND( vol_tatamtrdvr.ATM_vol - vol_tatamotors.ATM_vol, 2 )
FROM vol_tatamtrdvr, vol_tatamotors
WHERE  vol_tatamotors.date = '$date1'  AND vol_tatamotors.Time = '$time1' AND vol_tatamtrdvr.date = '$date1'  AND vol_tatamtrdvr.Time = '$time1'";        
   $result2 = mysql_query($sql2,$con);            
   $n2=mysql_num_rows($result2);
   $sql2 = "INSERT INTO spread_relcapital_relinfra( s_name, date, time, vol1, vol2, vol_difference )
SELECT 'Reliance capital- Reliance Infra', vol_relinfra.date, vol_relinfra.Time, ROUND( vol_relcapital.ATM_vol, 2 ) , ROUND( vol_relinfra.ATM_vol, 2 ) , ROUND( vol_relinfra.ATM_vol - vol_relcapital.ATM_vol, 2 )
FROM vol_relinfra, vol_relcapital
WHERE  vol_relcapital.date = '$date1'  AND vol_relcapital.Time = '$time1' AND vol_relinfra.date = '$date1'  AND vol_relinfra.Time = '$time1'";        
   $result2 = mysql_query($sql2,$con);            
   $n2=mysql_num_rows($result2);
   
   $sql2 = "INSERT INTO spread_powergrid_ntpc( s_name, date, time, vol1, vol2, vol_difference )
SELECT 'PowerGrid - NTPC', vol_ntpc.date, vol_ntpc.Time, ROUND( vol_powergrid.ATM_vol, 2 ) , ROUND( vol_ntpc.ATM_vol, 2 ) , ROUND( vol_ntpc.ATM_vol - vol_powergrid.ATM_vol, 2 )
FROM vol_ntpc, vol_powergrid
WHERE  vol_powergrid.date = '$date1'  AND vol_powergrid.Time = '$time1' AND vol_ntpc.date = '$date1'  AND vol_ntpc.Time = '$time1'";        
   $result2 = mysql_query($sql2,$con);            
   $n2=mysql_num_rows($result2);
   
   $sql2 = "INSERT INTO spread_pfc_recltd( s_name, date, time, vol1, vol2, vol_difference )
SELECT 'PFC- REC Limited', vol_recltd.date, vol_recltd.Time, ROUND( vol_pfc.ATM_vol, 2 ) , ROUND( vol_recltd.ATM_vol, 2 ) , ROUND( vol_recltd.ATM_vol - vol_pfc.ATM_vol, 2 )
FROM vol_recltd, vol_pfc
WHERE  vol_pfc.date = '$date1'  AND vol_pfc.Time = '$time1' AND vol_recltd.date = '$date1'  AND vol_recltd.Time = '$time1'";        
   $result2 = mysql_query($sql2,$con);
   
   $sql2 = "INSERT INTO spread_ongc_gail( s_name, date, time, vol1, vol2, vol_difference )
SELECT 'ONGC - GAIL', vol_gail.date, vol_gail.Time, ROUND( vol_ongc.ATM_vol, 2 ) , ROUND( vol_gail.ATM_vol, 2 ) , ROUND( vol_gail.ATM_vol - vol_ongc.ATM_vol, 2 )
FROM vol_gail, vol_ongc
WHERE  vol_ongc.date = '$date1'  AND vol_ongc.Time = '$time1' AND vol_gail.date = '$date1'  AND vol_gail.Time = '$time1'";        
   $result2 = mysql_query($sql2,$con); 
   
   $sql2 = "INSERT INTO spread_nifty_banknifty( s_name, date, time, vol1, vol2, vol_difference )
SELECT 'Nifty - Bank Nifty', vol_banknifty.date, vol_banknifty.Time, ROUND( vol_nifty.ATM_vol, 2 ) , ROUND( vol_banknifty.ATM_vol, 2 ) , ROUND( vol_banknifty.ATM_vol - vol_nifty.ATM_vol, 2 )
FROM vol_banknifty, vol_nifty
WHERE  vol_nifty.date = '$date1'  AND vol_nifty.Time = '$time1' AND vol_banknifty.date = '$date1'  AND vol_banknifty.Time = '$time1'";        
   $result2 = mysql_query($sql2,$con);
   
   $sql2 = "INSERT INTO spread_hdfc_hdfcbank( s_name, date, time, vol1, vol2, vol_difference )
SELECT 'HDFC - HDFC Bank', vol_hdfcbank.date, vol_hdfcbank.Time, ROUND( vol_hdfc.ATM_vol, 2 ) , ROUND( vol_hdfcbank.ATM_vol, 2 ) , ROUND( vol_hdfcbank.ATM_vol - vol_hdfc.ATM_vol, 2 )
FROM vol_hdfcbank, vol_hdfc
WHERE  vol_hdfc.date = '$date1'  AND vol_hdfc.Time = '$time1' AND vol_hdfcbank.date = '$date1'  AND vol_hdfcbank.Time = '$time1' ";        
   $result2 = mysql_query($sql2,$con);            
   
   $sql2 = "INSERT INTO spread_hdfcbank_kotakbank( s_name, date, time, vol1, vol2, vol_difference )
SELECT 'HDFC Bank - Kotak Bank', vol_kotakbank.date, vol_kotakbank.Time, ROUND( vol_hdfcbank.ATM_vol, 2 ) , ROUND( vol_kotakbank.ATM_vol, 2 ) , ROUND( vol_kotakbank.ATM_vol - vol_hdfcbank.ATM_vol, 2 )
FROM vol_kotakbank, vol_hdfcbank
WHERE  vol_hdfcbank.date = '$date1'  AND vol_hdfcbank.Time = '$time1' AND vol_kotakbank.date = '$date1'  AND vol_kotakbank.Time = '$time1'";        
   $result2 = mysql_query($sql2,$con); 
   
   $sql2 = "INSERT INTO spread_axisbank_icicibank( s_name, date, time, vol1, vol2, vol_difference )
SELECT 'Axis Bank - Icici Bank', vol_icicibank.date, vol_icicibank.Time, ROUND( vol_axisbank.ATM_vol, 2 ) , ROUND( vol_icicibank.ATM_vol, 2 ) , ROUND( vol_icicibank.ATM_vol - vol_axisbank.ATM_vol, 2 )
FROM vol_icicibank, vol_axisbank
WHERE  vol_axisbank.date = '$date1'  AND vol_axisbank.Time = '$time1' AND vol_icicibank.date = '$date1'  AND vol_icicibank.Time = '$time1'";        
   $result2 = mysql_query($sql2,$con);  
   
   $sql2 = "INSERT INTO spread_adanipower_adaniports( s_name, date, time, vol1, vol2, vol_difference )
SELECT 'Adani Power - Adani Ports', vol_adaniports.date, vol_adaniports.Time, ROUND( vol_adanipower.ATM_vol, 2 ) , ROUND( vol_adaniports.ATM_vol, 2 ) , ROUND( vol_adaniports.ATM_vol - vol_adanipower.ATM_vol, 2 )
FROM vol_adaniports, vol_adanipower
WHERE  vol_adanipower.date = '$date1'  AND vol_adanipower.Time = '$time1' AND vol_adaniports.date = '$date1'  AND vol_adaniports.Time = '$time1'";        
   $result2 = mysql_query($sql2,$con); 
   
          //  echo $array_spread_name[$i]."-".$date1."-".$time1."-".$row[0]."-".$row[1]."-".$row[2].$n2;
  
            /*if($n2>0)
            {
              while($row = mysql_fetch_row($result2))
              { echo $array_spread_name[$i]."-".$date1."-".$time1."-".$row[0]."-".$row[1]."-".$row[2];
                $table_name = strtolower("spread_".$array_spread[$i]);
                $rs =  mysql_query("INSERT INTO `$table_name` VALUES (DEFAULT,'$array_spread_name[$i]','$date1','$time1','$row[0]','$row[1]','$row[2]')");
              }
            }    */
//}     
                    if($rs)
                        {
                         echo " <script type='text/javascript'> alert('You are successfully entered!!');</script>";
                        }
                    else
                        {
                          echo " <script type='text/javascript'> alert('Error!!');</script>";
                        }     


//echo " <script type='text/javascript'> window.location = 'excel_upload.php'</script>";*/
?>