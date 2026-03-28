
<?php
include 'excel_reader\excel_reader.php';       // include the class
$excel = new PhpExcelReader; 
// creates object instance of the class
 //$file_path = "07MARCH2014_0130pm.xls";
$array_spread = array("adanipower_adaniports", "axisbank_icicibank", "hdfcbank_kotakbank", "hdfc_hdfcbank","nifty_banknifty","ongc_gail","pfc_recltd","powergrid_ntpc","relcapital_relinfra","tatamotors_tatamtrdvr");
$array_spread_name = array("Adani Power - Adani Ports", "Axis Bank - Icici Bank", "HDFC Bank - Kotak Bank", "HDFC - HDFC Bank","Nifty - Bank Nifty","ONGC - GAIL","PFC - REC Limited","PowerGrid - NTPC","Reliance capital- Reliance Infra","Tata Motors-Tata Motors (DVR)");
 //$file_path = $_FILES["files"]["name"];
$ex_date;
 ini_set('max_execution_time', 300);
 $file_path3 = "//192.168.119.24/tempBliss_192.168.105.174_spider/blisstrend";
 
 $files1 = scandir($file_path3, SCANDIR_SORT_DESCENDING);
 $file_path2 = "//192.168.119.24/tempBliss_192.168.105.174_spider/blisstrend/".$files1[0];
 print_r(serialize($files1));
 //$file_path2 = "//192.168.119.24/tempBliss_192.168.105.174_spider/blisstrend/".$files1[2];
 //print_r($files1);
$excel->read($file_path2);
// reads and stores the excel file data
 
$count = 0;
$i=0;
      
if(isset($excel->sheets[0]))
$arr1 = $excel->sheets[0]['cells'];
else 
$arr1 = $excel->sheets[1]['cells'];

echo serialize($arr1);
echo serialize(sizeof($arr1));
$comp_number = 0;
    include('db_connect.php');
          mysqli_query($con,"delete from trend");
       //$tot_arr = intval(sizeof($searchTerm));        
       mysqli_set_charset($con,'utf8');
for($i=5;$i<sizeof($arr1) + 3 ;$i++)
{    
        if (!isset($arr1[$i][2]))
        {
            $arr1[$i][2] = "";
        
        }
        if (!isset($arr1[$i][3]))
        {
            $arr1[$i][3] = "";
        
        }
        if (!isset($arr1[$i][4]))
        {
            $arr1[$i][4] = "";
        
        }
        if (!isset($arr1[$i][5]))
        {
            $arr1[$i][5] = "";
        
        }
        if (!isset($arr1[$i][6]))
        {
            $arr1[$i][6] = "";
        
        }
        if (!isset($arr1[$i][7]))
        {
            $arr1[$i][7] = "";
        
        }
        if (!isset($arr1[$i][8]))
        {
            $arr1[$i][8] = "";
        
        }
       if (!isset($arr1[$i][9]))
        {
            $arr1[$i][9] = "";
        
        }
     
        $table_name = strtolower("trend");
     
     
        
      
        $scrip = $arr1[$i][1];
        $buysell = $arr1[$i][2];
        $target = $arr1[$i][3];
        $stoploss = $arr1[$i][4];
        $tsl = $arr1[$i][5];
        $support = $arr1[$i][6];
        $resistance = $arr1[$i][7];
        $comments = mysqli_real_escape_string($con,$arr1[$i][8]); //to remove speacial character
        $advise = mysqli_real_escape_string($con,$arr1[$i][9]);
       
            
            if($arr1[$i][1] != "") // if vol is not zero
            {
                /* $result1 = mysql_query("SELECT * FROM `$table_name` WHERE date = '$date1'  And ( Time = '$time1' or '$volume' = (SELECT concat(volume) FROM `$table_name` where date = '$date1' ORDER BY entry_number DESC LIMIT 1 , 1 )) ORDER BY entry_number DESC LIMIT 1"); // checking value is exist or not   
                $nr =  mysql_num_rows($result1);
                       if (!$result1)
                            {
                                echo mysql_error();
                            }
                 if($nr < 1)
                    {*/
                     
                  $rs =  mysqli_query($con,"INSERT INTO `trend` VALUES ('$scrip','$buysell','$target','$stoploss','$tsl','$support','$resistance','$comments','$advise')");
                        echo $scrip;
                     //    $rs =  mysql_query("Delete from `$table_name` where date = '2015-07-27' And time = '13:00:00'");
                        if($rs)
                        {
                         echo "done";
                        }
                    else
                        {
                            echo mysql_error();
                        }
                  //  }
 //to delete    $rs =  mysql_query("Delete from `$table_name` where date = '0000-00-00'");
             //    $rs =  mysql_query("INSERT INTO $table_name VALUES ('$sheet_name[0]','','$op[12]','$op1[12]','$op1[15]','$op1[16]','$op1[17]','$op1[18]','$op1[26]','','45.2','15.0','15.2','hg')");
            //CREATE TABLE `vol_bharatforg` LIKE vol_acc; INSERT `vol_bharatforg` SELECT * FROM vol_acc;
                        
            }       
}
 
  
             
/*copy($file_path2, 'D:/DontChange/'.$files1[2]);
unlink($file_path2);
//echo " <script type='text/javascript'> window.location = 'excel_upload.php'</script>";*/
?>