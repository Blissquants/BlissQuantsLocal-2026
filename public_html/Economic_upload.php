<!doctype>
<html>
    <head>
    </head>
    <body>
        <?php
        error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING);
        include 'header.php';
        include 'db_connect.php';
        $con_server = mysqli_connect("www.blissquants.com:3306", "blissquants", "bliss", "bliss");
        require_once "PHPExcel-1.8/Classes/PHPExcel.php";

        $alphabet = range('A', 'Z');

//echo $alphabet[7]; // returns D

        // $tmpfname = "//24localbliss/tempBliss_192.168.105.174_spider/economic/EconomicsData_upload.xlsx";
        $tmpfname = "C:/Falguni/BlissQuants/Morning_Data_Upload/Ecomonics_Data/EconomicsData_upload.xlsx";
        $excelReader = PHPExcel_IOFactory::createReaderForFile($tmpfname);
        $excelObj = $excelReader->load($tmpfname);
        $worksheet = $excelObj->getSheet(0);
        $lastRow = $worksheet->getHighestRow();
        $format = 'yyyy-mm-dd';
        $affected_row = 0;
        echo "<table class='table'>";
        for ($row = 2; $row <= $lastRow; $row++) {
            //for($j = 0 ; $j < 26; $j+=4)
            //{
            if ($worksheet->getCell('B' . $row)->getValue()) {
                echo "<tr><td>";
                $event = $worksheet->getCell('A' . $row)->getValue();
                echo $event;
                echo "</td><td>";
                $date = date('Y-m-d', PHPExcel_Shared_Date::ExcelToPHP($worksheet->getCell('B' . $row)->getValue()));
                if ($worksheet->getCell('B' . $row)->getValue()) {
                    echo $date;
                } else {
                    echo $date;
                }
                echo "</td><td>";
                $time = $worksheet->getCell('C' . $row)->getFormattedValue();
                echo $time;
                echo "</td><td>";
                $actual = $worksheet->getCell('D' . $row)->getFormattedValue();
                echo $actual;
                echo "</td><td>";
                $forecast = $worksheet->getCell('E' . $row)->getFormattedValue();
                echo $forecast;
                echo "</td><td>";
                $previous = $worksheet->getCell('F' . $row)->getFormattedValue();
                echo $previous;
                echo "</td><tr>";
                $rs = mysqli_query($con, "INSERT INTO economic_data (id,event,date,time,actual,forecast,previous) values (DEFAULT,'$event','$date','$time','$actual','$forecast','$previous') ON DUPLICATE KEY UPDATE time = '$time', actual = '$actual',forecast = '$forecast',previous = '$previous'  ");
                $rs = mysqli_query($con_server, "INSERT INTO economic_data (id,event,date,time,actual,forecast,previous) values (DEFAULT,'$event','$date','$time','$actual','$forecast','$previous') ON DUPLICATE KEY UPDATE time = '$time', actual = '$actual',forecast = '$forecast',previous = '$previous'  ");
                $affected_row = $affected_row + mysqli_affected_rows($con);
            }
            if ($worksheet->getCell('G' . $row)->getValue()) {
                echo "<tr><td>";
                $event = $worksheet->getCell('A' . $row)->getValue();
                echo $event;
                echo "</td><td>";
                $date = date('Y-m-d', PHPExcel_Shared_Date::ExcelToPHP($worksheet->getCell('G' . $row)->getValue()));
                if ($worksheet->getCell('G' . $row)->getValue()) {
                    echo $date;
                } else {
                    echo $date;
                }
                echo "</td><td>";
                $time = $worksheet->getCell('H' . $row)->getFormattedValue();
                echo $time;
                echo "</td><td>";
                $actual = $worksheet->getCell('I' . $row)->getFormattedValue();
                echo $actual;
                echo "</td><td>";
                $forecast = $worksheet->getCell('J' . $row)->getFormattedValue();
                echo $forecast;
                echo "</td><td>";
                $previous = $worksheet->getCell('K' . $row)->getFormattedValue();
                echo $previous;
                echo "</td><tr>";
                $rs = mysqli_query($con, "INSERT INTO economic_data (id,event,date,time,actual,forecast,previous) values (DEFAULT,'$event','$date','$time','$actual','$forecast','$previous') ON DUPLICATE KEY UPDATE time = '$time', actual = '$actual',forecast = '$forecast',previous = '$previous'  ");
                $rs = mysqli_query($con_server, "INSERT INTO economic_data (id,event,date,time,actual,forecast,previous) values (DEFAULT,'$event','$date','$time','$actual','$forecast','$previous') ON DUPLICATE KEY UPDATE time = '$time', actual = '$actual',forecast = '$forecast',previous = '$previous'  ");
                if(!$rs)
                {
                   echo("Error description: " . mysqli_error($con));
                }
              
                $affected_row = $affected_row + mysqli_affected_rows($con);
            }

            if ($worksheet->getCell('L' . $row)->getValue()) {
                echo "<tr><td>";
                $event = $worksheet->getCell('A' . $row)->getValue();
                echo $event;
                echo "</td><td>";
                $date = date('Y-m-d', PHPExcel_Shared_Date::ExcelToPHP($worksheet->getCell('L' . $row)->getValue()));
                if ($worksheet->getCell('L' . $row)->getValue()) {
                    echo $date;
                } else {
                    echo $date;
                }
                echo "</td><td>";
                $time = $worksheet->getCell('M' . $row)->getFormattedValue();
                echo $time;
                echo "</td><td>";
                $actual = $worksheet->getCell('N' . $row)->getFormattedValue();
                echo $actual;
                echo "</td><td>";
                $forecast = $worksheet->getCell('O' . $row)->getFormattedValue();
                echo $forecast;
                echo "</td><td>";
                $previous = $worksheet->getCell('P' . $row)->getFormattedValue();
                echo $previous;
                echo "</td><tr>";
                $rs = mysqli_query($con, "INSERT INTO economic_data (id,event,date,time,actual,forecast,previous) values (DEFAULT,'$event','$date','$time','$actual','$forecast','$previous') ON DUPLICATE KEY UPDATE time = '$time', actual = '$actual',forecast = '$forecast',previous = '$previous'  ");
                $rs = mysqli_query($con_server, "INSERT INTO economic_data (id,event,date,time,actual,forecast,previous) values (DEFAULT,'$event','$date','$time','$actual','$forecast','$previous') ON DUPLICATE KEY UPDATE time = '$time', actual = '$actual',forecast = '$forecast',previous = '$previous'  ");
                $affected_row = $affected_row + mysqli_affected_rows($con);
            }
            if ($worksheet->getCell('Q' . $row)->getValue()) {
                echo "<tr><td>";
                $event = $worksheet->getCell('A' . $row)->getValue();
                echo $event;
                echo "</td><td>";
                $date = date('Y-m-d', PHPExcel_Shared_Date::ExcelToPHP($worksheet->getCell('Q' . $row)->getValue()));
                if ($worksheet->getCell('Q' . $row)->getValue()) {
                    echo $date;
                } else {
                    echo $date;
                }
                echo "</td><td>";
                $time = $worksheet->getCell('R' . $row)->getFormattedValue();
                echo $time;
                echo "</td><td>";
                $actual = $worksheet->getCell('S' . $row)->getFormattedValue();
                echo $actual;
                echo "</td><td>";
                $forecast = $worksheet->getCell('T' . $row)->getFormattedValue();
                echo $forecast;
                echo "</td><td>";
                $previous = $worksheet->getCell('U' . $row)->getFormattedValue();
                echo $previous;
                echo "</td><tr>";
                $rs = mysqli_query($con, "INSERT INTO economic_data (id,event,date,time,actual,forecast,previous) values (DEFAULT,'$event','$date','$time','$actual','$forecast','$previous') ON DUPLICATE KEY UPDATE time = '$time', actual = '$actual',forecast = '$forecast',previous = '$previous'  ");
                $rs = mysqli_query($con_server, "INSERT INTO economic_data (id,event,date,time,actual,forecast,previous) values (DEFAULT,'$event','$date','$time','$actual','$forecast','$previous') ON DUPLICATE KEY UPDATE time = '$time', actual = '$actual',forecast = '$forecast',previous = '$previous'  ");
                $affected_row = $affected_row + mysqli_affected_rows($con);
            }
        }
        echo "</table>";
        if (!$rs) {
            mysqli_error($con);
        }
        if ($affected_row == 0) {
            $status = "unchanged";
        } else {
            $status = "changed";
        }
        $date_stamp = date('Y-m-d H:i:s');
        $rs = mysqli_query($con, "UPDATE `bliss_upload_status` SET status = '$status',num_row_change = '$affected_row',date = '$date_stamp' where table_name = 'economic_data_local'");
        $rs = mysqli_query($con, "UPDATE `bliss_upload_status` SET status = '$status',num_row_change = '$affected_row',date = '$date_stamp' where table_name = 'economic_data_server'");

        //$rs = mysqli_query($con, "UPDATE `bliss_upload_status` values (DEFAULT,'economic_data_server','$status','$affected_row','$date_stamp')  ");
        //  ON DUPLICATE KEY UPDATE time = '$time', actual = '$actual',forecast = '$forecast',previous = '$previous'  
        ?>

    </body>
</html>