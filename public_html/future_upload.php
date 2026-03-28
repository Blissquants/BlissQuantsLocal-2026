<html>
    <head>
    </head>
    <body>
        <table id="vol-table" class=" table table-striped text-center table-bordered" >
            <thead>

                <?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
                $start = microtime(true);
                include("./db_connect.php");
                $con_server = new mysqli("www.blissquants.com:3306", "blissquants", "bliss", "bliss");
                include('PHPExcel-1.8/Classes/PHPExcel/IOFactory.php');
                require_once dirname(__FILE__) . '/PHPExcel-1.8/Classes/PHPExcel.php';
//$con_historical=mysqli_connect("24localbliss","root","","bliss_historical");
                /* $servername = "localhost";
                  $username = "root";
                  $password = "";
                  $dbname = "bliss";

                  // Create connection
                  $con = new mysqli($servername, $username, $password, $dbname); */
// $con_nse=mysqli_connect("localhost","root","","bliss_vol_nse");
                ini_set('max_execution_time', 300);
                // $file_path3 = "//24localbliss/tempBliss_192.168.105.174_spider/futures";
                $file_path3 = "C:/Falguni/BlissQuants/Morning_Data_Upload/BhavCopy/Future";
                $files1 = scandir($file_path3);
                $file_name = str_split($files1[2], 2);
                //echo serialize($file_name);
                // $file_path2 = "//24localbliss/tempBliss_192.168.105.174_spider/futures/" . $files1[2];
                $file_path2 = "C:/Falguni/BlissQuants/Morning_Data_Upload/BhavCopy/Future" . $files1[2];
// print_r($files1);
                $date = $file_name[3] . $file_name[4] . "-" . $file_name[2] . "-" . $file_name[1];
                $inputFileType = 'CSV';
                $objReader = PHPExcel_IOFactory::createReader($inputFileType);
                //$objReader->setInputEncoding("UCS-2 LE BOM");
                // $objPHPExcel = $objReader->load("//24localbliss/tempBliss_192.168.105.174_spider/futures/" . $files1[2]);
                $objPHPExcel = $objReader->load("C:/Falguni/BlissQuants/Morning_Data_Upload/BhavCopy/Future/" . $files1[2]);
                //$objPHPExcel->getActiveSheet()->getStyle('E:O')->getNumberFormat()->setFormatCode('$#,###');
                $dataArr = array();
                //$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
                $table_name = 0;
                foreach ($objPHPExcel->getWorksheetIterator() as $worksheet) {
                    $worksheetTitle = $worksheet->getTitle();
                    $highestRow = $worksheet->getHighestRow(); // e.g. 10
                    $highestColumn = $worksheet->getHighestColumn(); // e.g 'F'
                    $highestColumnIndex = PHPExcel_Cell::columnIndexFromString($highestColumn);


                    for ($row = 1; $row <= $highestRow; ++$row) {
                        $eq_name = rtrim(ltrim($worksheet->getCellByColumnAndRow(1, $row)));

                        $sql_eq = "SELECT c_name FROM `companies` WHERE c_name LIKE '$eq_name%'";
                        $result_eq = mysqli_query($con, $sql_eq);

                        $n_eq = mysqli_num_rows($result_eq);
                        if ($n_eq > 0) {//echo "<br>".$eq_name."csd";
                            echo "<tr><td>" . $table_name . " " . $date . "</td>";
                            for ($col = 0; $col < $highestColumnIndex; ++$col) {


                                $cell = $worksheet->getCellByColumnAndRow($col, $row);
                                $val = $cell->getValue();

                                if ($col == 1) {
                                    $val = rtrim($val);
                                    $val = ltrim($val);

                                    $spot = "";
                                    //    echo "<td>".$spot."</td>";
                                }
                                if ($col == 2) {
                                    $ex_date = explode("/", $val);
                                    //$UNIX_DATE = ($val - 25569) * 86400;
                                    $val = date("Y-m-d", strtotime($ex_date[2] . "-" . $ex_date[1] . "-" . $ex_date[0])); //serialize($ex_date);
                                    $day_left = intval(floor((strtotime($val) - strtotime($date)) / (60 * 60 * 24)));
                                    // echo "<td>".$day_left."</td>";
                                }
                                $dataArr[$table_name][$col] = rtrim(ltrim(ltrim($val, '0')));
                                echo "<td>" . $col . " " . $dataArr[$table_name][$col] . "</td>";
                                //select s1.date,min(s1.distance),s1.spot,s1.strike,s1.close,s1.day_left from (SELECT date,strike,spot, ABS( strike - spot ) AS distance,close,day_left FROM `tatasteel` where op_type = 'CE' ORDER BY `distance` ASC)s1 group by date
                                //  echo ""."<td>".$date."</td>"."<td>".$date."</td>"."<td>".$date."</td>"."<td>".$date."</td>"."<td>".$date."</td>"."<td>".$date."</td>";
                            }
                            // $dataArr[$row][$col] = $spot;
                            $dataArr[$table_name][$col] = $day_left;
                            echo "<td>" . $col . " " . $dataArr[$table_name][12] . "</td>";
                            echo "<tr>";
                            $table_name = $table_name + 1;
                        }
                    }
                }
                $min_key = array_search('NIFTY', array_column($dataArr, 1));
                ;
                //$min_key = searchForId("NIFTY",$dataArr);
//echo serialize($dataArr);
                //echo $min_key;
                //echo $dataArr[$min_key][2]."yes";
                /* for($k = 0 ; $k < sizeof($dataArr)+10    ; $k++)
                  {$table_name = "fut_".ltrim(rtrim($dataArr[$k][1]));
                  $curr_month =  date('m',  strtotime($date));
                  $exp_month =  date('m',  strtotime($dataArr[$k][2]));
                  if($dataArr[$k][12] != 0)
                  {
                  if($dataArr[$k][2] == $dataArr[0][2])
                  {
                  echo "<br>".$table_name."";
                  $query = $con->query("INSERT INTO `$table_name` SET date = '" . $con->real_escape_string($date) . "',exp_date = '" . $con->real_escape_string($dataArr[$k][2]) . "',open = '" . $con->real_escape_string($dataArr[$k][3]) . "', high = '" . $con->real_escape_string($dataArr[$k][4]) . "', low = '" . $con->real_escape_string($dataArr[$k][5]) . "', close = '" . $con->real_escape_string($dataArr[$k][6]) . "', open_int = '" . $con->real_escape_string($dataArr[$k][7]) . "', trade_val = '" . $con->real_escape_string($dataArr[$k][8]) . "', trade_qty = '" . $con->real_escape_string($dataArr[$k][9]). "', no_of_contract = '" . $con->real_escape_string($dataArr[$k][10]). "', no_of_trade = '" . $con->real_escape_string($dataArr[$k][11]). "',  day_left = '" . $con->real_escape_string($dataArr[$k][12]) . "' ON DUPLICATE KEY UPDATE
                  exp_date = '" . $con->real_escape_string($dataArr[$k][2]) . "',open = '" . $con->real_escape_string($dataArr[$k][3]) . "', high = '" . $con->real_escape_string($dataArr[$k][4]) . "', low = '" . $con->real_escape_string($dataArr[$k][5]) . "', close = '" . $con->real_escape_string($dataArr[$k][6]) . "', open_int = '" . $con->real_escape_string($dataArr[$k][7]) . "', trade_val = '" . $con->real_escape_string($dataArr[$k][8]) . "', trade_qty = '" . $con->real_escape_string($dataArr[$k][9]). "', no_of_contract = '" . $con->real_escape_string($dataArr[$k][10]). "', no_of_trade = '" . $con->real_escape_string($dataArr[$k][11]). "',  day_left = '" . $con->real_escape_string($dataArr[$k][12]) . "'");


                  }
                  }
                  else{echo "sec".$k."<br>";
                  if($dataArr[$k][2] == $dataArr[1][2])
                  {
                  echo "<br>".$table_name." ".$dataArr[$k][2]." ".$dataArr[$k][12];
                  $query = $con->query("INSERT INTO `$table_name` SET date = '" . $con->real_escape_string($date) . "',exp_date = '" . $con->real_escape_string($dataArr[$k][2]) . "',open = '" . $con->real_escape_string($dataArr[$k][3]) . "', high = '" . $con->real_escape_string($dataArr[$k][4]) . "', low = '" . $con->real_escape_string($dataArr[$k][5]) . "', close = '" . $con->real_escape_string($dataArr[$k][6]) . "', open_int = '" . $con->real_escape_string($dataArr[$k][7]) . "', trade_val = '" . $con->real_escape_string($dataArr[$k][8]) . "', trade_qty = '" . $con->real_escape_string($dataArr[$k][9]). "', no_of_contract = '" . $con->real_escape_string($dataArr[$k][10]). "', no_of_trade = '" . $con->real_escape_string($dataArr[$k][11]). "',  day_left = '" . $con->real_escape_string($dataArr[$k][12]) . "' ON DUPLICATE KEY UPDATE
                  exp_date = '" . $con->real_escape_string($dataArr[$k][2]) . "',open = '" . $con->real_escape_string($dataArr[$k][3]) . "', high = '" . $con->real_escape_string($dataArr[$k][4]) . "', low = '" . $con->real_escape_string($dataArr[$k][5]) . "', close = '" . $con->real_escape_string($dataArr[$k][6]) . "', open_int = '" . $con->real_escape_string($dataArr[$k][7]) . "', trade_val = '" . $con->real_escape_string($dataArr[$k][8]) . "', trade_qty = '" . $con->real_escape_string($dataArr[$k][9]). "', no_of_contract = '" . $con->real_escape_string($dataArr[$k][10]). "', no_of_trade = '" . $con->real_escape_string($dataArr[$k][11]). "',  day_left = '" . $con->real_escape_string($dataArr[$k][12]) . "'");


                  }
                  }
                  } */
                if ($dataArr[0][12] == 0) {
                    $check_date = $dataArr[1][2];
                } else {
                    $check_date = $dataArr[0][2];
                }
				$data_inserted = array();
				$BN_check_date = "";
                foreach ($dataArr as $key => $value) {
                    // $arr[3] will be updated with each value from $arr...
                    $table_name = strtolower("fut_" . ltrim(rtrim($value[1])));
					echo $table_name. " " .$value[2]." check_date fut ".$check_date. "<br>\n";
                    // if ($value[0] == "FUTIDX"):

                    if ($value[0] == "FUTIDX" and !in_array($value[1], $data_inserted)){
                        echo "Key: $key." . $table_name . " " . $value[2];
                    }
                    if ($value[2] == $check_date or ($value[0] == "FUTIDX" and !in_array($value[1], $data_inserted))) {//if($dataArr[$k][2] == '2018-01-25')
                        echo $value[0];
						echo $data_inserted;
						if ($value[0] == "FUTIDX") {
							if ($value[1] == "BANKNIFTY"){
								$BN_check_date = $value[2];
							}
                            //$data_inserted[] = $value[1];
							//echo "data_inserted";
							//echo $value[1];
							array_push($data_inserted,$value[1]);
                        }
						//echo $data_inserted;
						echo "Key: $key." . $table_name . " " . $value[2] . " " . $dataArr[3][2] . " " . $value[12] . "<br>\n";
							
                        $query = $con->query("INSERT INTO `$table_name` SET date = '" . $con->real_escape_string($date) . "',exp_date = '" . $con->real_escape_string($value[2]) . "',open = '" . $con->real_escape_string($value[3]) . "', high = '" . $con->real_escape_string($value[4]) . "', low = '" . $con->real_escape_string($value[5]) . "', close = '" . $con->real_escape_string($value[6]) . "', open_int = '" . $con->real_escape_string($value[7]) . "', trade_val = '" . $con->real_escape_string($value[8]) . "', trade_qty = '" . $con->real_escape_string($value[9]) . "', no_of_contract = '" . $con->real_escape_string($value[10]) . "', no_of_trade = '" . $con->real_escape_string($value[11]) . "',  day_left = '" . $con->real_escape_string($value[12]) . "' ON DUPLICATE KEY UPDATE    \n           exp_date = '" . $con->real_escape_string($value[2]) . "',open = '" . $con->real_escape_string($value[3]) . "', high = '" . $con->real_escape_string($value[4]) . "', low = '" . $con->real_escape_string($value[5]) . "', close = '" . $con->real_escape_string($value[6]) . "', open_int = '" . $con->real_escape_string($value[7]) . "', trade_val = '" . $con->real_escape_string($value[8]) . "', trade_qty = '" . $con->real_escape_string($value[9]) . "', no_of_contract = '" . $con->real_escape_string($value[10]) . "', no_of_trade = '" . $con->real_escape_string($value[11]) . "',  day_left = '" . $con->real_escape_string($value[12]) . "'");
                        if (!$query) {
                            echo "<div style='color:red;'>MySQL Error (local): " . $con->error . "<br>Query: INSERT INTO `$table_name` ...</div>\n";
                        }
                        $query = $con_server->query("INSERT INTO `$table_name` SET date = '" . $con_server->real_escape_string($date) . "',exp_date = '" . $con_server->real_escape_string($value[2]) . "',open = '" . $con_server->real_escape_string($value[3]) . "', high = '" . $con_server->real_escape_string($value[4]) . "', low = '" . $con_server->real_escape_string($value[5]) . "', close = '" . $con_server->real_escape_string($value[6]) . "', open_int = '" . $con_server->real_escape_string($value[7]) . "', trade_val = '" . $con_server->real_escape_string($value[8]) . "', trade_qty = '" . $con_server->real_escape_string($value[9]) . "', no_of_contract = '" . $con_server->real_escape_string($value[10]) . "', no_of_trade = '" . $con_server->real_escape_string($value[11]) . "',  day_left = '" . $con_server->real_escape_string($value[12]) . "' ON DUPLICATE KEY UPDATE    \n          exp_date = '" . $con_server->real_escape_string($value[2]) . "',open = '" . $con_server->real_escape_string($value[3]) . "', high = '" . $con_server->real_escape_string($value[4]) . "', low = '" . $con_server->real_escape_string($value[5]) . "', close = '" . $con_server->real_escape_string($value[6]) . "', open_int = '" . $con_server->real_escape_string($value[7]) . "', trade_val = '" . $con_server->real_escape_string($value[8]) . "', trade_qty = '" . $con_server->real_escape_string($value[9]) . "', no_of_contract = '" . $con_server->real_escape_string($value[10]) . "', no_of_trade = '" . $con_server->real_escape_string($value[11]) . "',  day_left = '" . $con_server->real_escape_string($value[12]) . "'");
                        if (!$query) {
                            echo "<div style='color:red;'>MySQL Error (server): " . $con_server->error . "<br>Query: INSERT INTO `$table_name` ...</div>\n";
                        }
                        //  $rs =  mysqli_query($con_server,"INSERT INTO `$table_name` VALUES ('$date','$value[2]','$value[3]','$value[4]','$value[5]','$value[6]','$value[7]','$value[8]','$value[9]','$value[10]','$value[11]','$value[12]')");
                    }
                }
                //print_r($dataArr);
//$objWriter->save("//24localbliss/tempBliss_192.168.105.174_spider/option bhavcopy/xsc.xlsx");
//echo " <script type='text/javascript'> window.location = 'excel_upload.php'</script>";*/

                // copy($file_path2, 'D:/DontChange/future_old/' . $files1[2]);
                copy($file_path2, 'C:/Falguni/BlissQuants/Morning_Data_Upload/BhavCopy/BhavCopy_Backup/' . $files1[2]);
                unlink($file_path2);

                function searchForId($id, $array) {
                    foreach ($array as $key => $val) {
                        if ($val['uid'] === $id) {
                            return $key;
                        }
                    }
                    return null;
                }
                ?>