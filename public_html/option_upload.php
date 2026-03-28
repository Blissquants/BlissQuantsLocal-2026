<html>
    <head>
    </head>
    <body>
        <table id="vol-table" class=" table table-striped text-center table-bordered" >
            <thead>

                <?php
//error_reporting(0);
                $start = microtime(true);
            /*   include("./db_connect.php");
                  include('PHPExcel-1.8/Classes/PHPExcel/IOFactory.php');
                  require_once dirname(__FILE__) . '/PHPExcel-1.8/Classes/PHPExcel.php';
                  /*$servername = "localhost";
                  $username = "root";
                  $password = "";
                  $dbname = "bliss";

                  // Create connection
                  $con = new mysqli($servername, $username, $password, $dbname); */
                //$con_nse=mysqli_connect("localhost","root","","bliss_vol_nse");
                //$con_server= new mysqli("www.blissquants.com:3306","blissquants","bliss","bliss");
                ini_set('max_execution_time', 600);
                // $file_path3 = "//24localbliss/tempBliss_192.168.105.174_spider/option2";
                $file_path3 = "C:/Falguni/BlissQuants/Morning_Data_Upload/BhavCopy/Option2";

                $files1 = scandir($file_path3);
                $file_name = str_split($files1[2], 2);
                echo serialize($file_name);
                $file_path2 = "C:/Falguni/BlissQuants/Morning_Data_Upload/BhavCopy/Option2/" . $files1[2];
// print_r($files1);
                $date = $file_name[3] . $file_name[4] . "-" . $file_name[2] . "-" . $file_name[1];
                $inputFileType = 'CSV';
                $objReader = PHPExcel_IOFactory::createReader($inputFileType);
                //$objReader->setInputEncoding("UCS-2 LE BOM");
                $objPHPExcel = $objReader->load("C:/Falguni/BlissQuants/Morning_Data_Upload/BhavCopy/Option2/" . $files1[2]);
                //$objPHPExcel->getActiveSheet()->getStyle('E:O')->getNumberFormat()->setFormatCode('$#,###');
                $dataArr = array();
                //$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
                $table_row = 0;
                foreach ($objPHPExcel->getWorksheetIterator() as $worksheet) {
                    $worksheetTitle = $worksheet->getTitle();
                    $highestRow = $worksheet->getHighestRow(); // e.g. 10
                    $highestColumn = $worksheet->getHighestColumn(); // e.g 'F'
                    $highestColumnIndex = PHPExcel_Cell::columnIndexFromString($highestColumn);


                    for ($row = 2; $row <= $highestRow; ++$row) {
                        $eq_name = rtrim(ltrim($worksheet->getCellByColumnAndRow(1, $row)));

                        $sql_eq = "SELECT c_name FROM `companies` WHERE c_name LIKE '$eq_name%'"; // check whether table is available or not for particular scrip // and used LIKE becoz for some script = is not working so used LIKE
                        $result_eq = mysqli_query($con, $sql_eq);
                        $n_eq = mysqli_num_rows($result_eq);

                        if ($n_eq > 0) {//echo "<br>".$eq_name."";
                            echo "<tr><td>" . $date . "</td>";
                            for ($col = 0; $col < $highestColumnIndex; ++$col) {


                                $cell = $worksheet->getCellByColumnAndRow($col, $row);
                                $val = $cell->getValue();
                                if ($col == 2) {
                                    $ex_date = explode("/", $val);
                                    //$UNIX_DATE = ($val - 25569) * 86400;
                                    $val = date("Y-m-d", strtotime($ex_date[2] . "-" . $ex_date[1] . "-" . $ex_date[0])); //serialize($ex_date);
                                    $fromDate = new DateTime($date);
                                    $curDate = new DateTime($val);

                                    $day_left = $curDate->diff($fromDate);
                                    $day_left = $day_left->format('%a');
                                    //   $day_left = abs(strtotime($val) - strtotime($date))/ (60 * 60 * 24);
                                    echo "<td>" . $val . " " . $date . " " . $day_left . "</td>";
                                    // echo $day_left;
                                }
                                if ($col == 1) {
                                    $val = rtrim($val);
                                    $val = ltrim($val);
                                    $spot = floatval(get_close($val, $date, $con));

                                    echo "<td>" . $spot . " " . $table_row . "</td>";
                                }
                                $dataArr[$table_row][$col] = rtrim(ltrim(ltrim($val, '0')));
                                echo "<td>" . $dataArr[$table_row][$col] . "</td>";
                                //select s1.date,min(s1.distance),s1.spot,s1.strike,s1.close,s1.day_left from (SELECT date,strike,spot, ABS( strike - spot ) AS distance,close,day_left FROM `tatasteel` where op_type = 'CE' ORDER BY `distance` ASC)s1 group by date
                                //  echo ""."<td>".$date."</td>"."<td>".$date."</td>"."<td>".$date."</td>"."<td>".$date."</td>"."<td>".$date."</td>"."<td>".$date."</td>";
                            }
                            $dataArr[$table_row][$col] = $spot;
                            $dataArr[$table_row][$col + 1] = $day_left;

                            echo "<tr>";
                            $table_row = $table_row + 1;
                        }
                    }
                }
//$dataArr = removeElementWithValue($dataArr, 3, 0);
                //$min = min(array_column($dataArr, 2));
                //echo "<br>yes  ".$dataArr[3][2]."<br>";
//echo serialize($dataArr);
                /* if($dataArr[0][16] == 0)
                  {
                  $check_date = $dataArr[3][2];
                  }
                  else{
                  $check_date = $dataArr[4][2];
                  } */
                foreach ($dataArr as $key => $value) {
                    // Skip rows where the first column is empty or contains 'OPEN_INT'
                    if (!isset($value[0]) || strpos($value[0], 'OPEN_INT') !== false || trim($value[0]) === '') {
                        continue;
                    }
                    $table_name = "op_" . ltrim(rtrim(strtolower($value[1])));
                    echo "BN";
                    echo $BN_check_date;

                    if ($value[2] == $check_date or (ltrim(rtrim(strtolower($value[1]))) == "banknifty" and $value[2] == $BN_check_date)) {
                        echo "Key: $key." . $table_name . " " . $value[2] . " " . $dataArr[3][2] . "<br>\n";

                        $query = $con->query("INSERT INTO `$table_name` SET date = '" . $con->real_escape_string($date) . "',spot = '" . $con->real_escape_string($value[15]) . "',strike = '" . $con->real_escape_string($value[3]) . "',op_type = '" . $con->real_escape_string($value[4]) . "',exp_date = '" . $con->real_escape_string($value[2]) . "',open = '" . $con->real_escape_string($value[5]) . "', high = '" . $con->real_escape_string($value[6]) . "', low = '" . $con->real_escape_string($value[7]) . "', close = '" . $con->real_escape_string($value[8]) . "', open_int = '" . $con->real_escape_string($value[9]) . "', qty = '" . $con->real_escape_string($value[10]) . "', no_of_cont = '" . $con->real_escape_string($value[11]) . "', trades = '" . $con->real_escape_string($value[12]) . "', notion_value = '" . $con->real_escape_string($value[13]) . "', pr_value = '" . $con->real_escape_string($value[14]) . "', day_left = '" . $con->real_escape_string($value[16]) . "' ON DUPLICATE KEY UPDATE    \n        spot = '" . $con->real_escape_string($value[15]) . "',strike = '" . $con->real_escape_string($value[3]) . "',op_type = '" . $con->real_escape_string($value[4]) . "',exp_date = '" . $con->real_escape_string($value[2]) . "',open = '" . $con->real_escape_string($value[5]) . "', high = '" . $con->real_escape_string($value[6]) . "', low = '" . $con->real_escape_string($value[7]) . "', close = '" . $con->real_escape_string($value[8]) . "', open_int = '" . $con->real_escape_string($value[9]) . "', qty = '" . $con->real_escape_string($value[10]) . "', no_of_cont = '" . $con->real_escape_string($value[11]) . "', trades = '" . $con->real_escape_string($value[12]) . "', notion_value = '" . $con->real_escape_string($value[13]) . "', pr_value = '" . $con->real_escape_string($value[14]) . "', day_left = '" . $con->real_escape_string($value[16]) . "';");
                        if (!$query) {
                            echo "<div style='color:red;'>MySQL Error (option): " . $con->error . "<br>Query: INSERT INTO `$table_name` ...</div>\n";
                        }
                    }

                    //print_r($dataArr);
                }

                // copy($file_path2, 'D:/DontChange/option_old/' . $files1[2]);
                copy($file_path2, 'C:/Falguni/BlissQuants/Morning_Data_Upload/BhavCopy/BhavCopy_Backup/' . $files1[2]);
                unlink($file_path2);

                function removeElementWithValue($array, $key, $value) {
                    foreach ($array as $subKey => $subArray) {
                        if ($subArray[$key] == $value) {
                            unset($array[$subKey]);
                        }
                    }
                    return $array;
                }

                function get_close($script, $date, $con) {
                    $script = "fut_" . $script;
                    $sql = "SELECT date,close FROM `$script` WHERE date = '$date'";

                    $result_beta = mysqli_query($con, $sql);
                    $n_beta = mysqli_num_rows($result_beta);
                    if ($n_beta > 0) {
                        while ($row_scrip = mysqli_fetch_row($result_beta)) {                                     //inserting all fetch value to array  // echo "hello";
                            if ($row_scrip != null) {//echo serialize($row)
                                return $row_scrip[1];
                            } else {
                                return 0;
                            }
                        }
                    } else {
                        return 0;
                    }
                }
                ?>