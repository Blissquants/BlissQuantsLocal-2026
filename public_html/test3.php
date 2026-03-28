<?php
$time = $_GET['time'];;
$market_time = "15:30:00";
$date = $_GET['date'];
if(strtotime($time) < strtotime($market_time))
$get_date = $_GET['date'];
else 
$get_date = date('Y-m-d',(strtotime ( '+1 day' , strtotime ( $_GET['date']) ) ));

 $startdate= date('Y-m-d',(strtotime ( '-7 day' , strtotime ( $date) ) ));

$con=mysqli_connect("localhost","root","");
mysqli_set_charset($con,'utf8');
      
    if (mysqli_connect_errno())
    {
        echo "Failed to connect to MySQL: " . mysqli_connect_error();
    }
     else 
        {
            $sel_db =  mysqli_select_db($con,"bliss");
                  
        
   
           /* $sql = "SELECT * FROM `companies` order by c_name ASC";                                     //FETCHING ALL company namre from db
        
       
        $result=mysqli_query($con,$sql);
      //  echo $result."  ".$sql." ".$con;
        $n=mysqli_num_rows($result);
     
       // echo "fsdf".$n;
    if($n>0)
      {
        while($row=mysqli_fetch_row($result))                                     //inserting all fetch value to array
        {
            if($row != null)
            {
                $array2[] = $row[1];
              //  $array3[] = $row[2];
            }
        }
      }*/
            $script = $_GET['script'];
//for($i=0;$i<2;$i++)
//{
              $ohlc_data = get_spot_high_low($script,$startdate,$get_date);
echo $script." ".  serialize($ohlc_data)." "."<br>";
$o = Round($ohlc_data[0][1],1);
$h = Round($ohlc_data[0][2],1);
$l = Round($ohlc_data[0][3],1);
$c = Round($ohlc_data[0][4],1);
$p = Round($ohlc_data[0][5],1);
$ch =  Round($ch = ($c - $p)*100/$p,1); //%change = (close - pre. close) * 100/ pre. close
$movement = Round(($h - $l)* 100/$l,1);
 $rs =  mysqli_query($con,"UPDATE earning2 SET time = '$time',changes = '$ch', open = '$o', high = '$h', low = '$l', close = '$c',p_close = '$p',movement = '$movement' WHERE name='$script' AND date='$date'");
        
//}
        }
        function get_spot_high_low($scrip,$startdate,$date)
{//https://www.quandl.com/api/v3/datasets/NSE/TATAMOTORS.csv?api_key=Y7iNs1yEoNkuGaVLyEz4&start_date=2017-05-08&end_date=2017-10-08
        $csvFile = "https://www.quandl.com/api/v3/datasets/NSE/$scrip.csv?&api_key=Y7iNs1yEoNkuGaVLyEz4&start_date='$startdate'&end_date='$date'";
$total_data = 0;
$max = 0 ;
$min = 0;
$csv = readCSV($csvFile);
if($csv)
{
/*for($i = 1 ;$i < sizeof($csv); $i++)     
     {   if($csv[$i])
        {*/
           $date = $date;
            //$date_hl = $date->format('d M Y');
$date_hl = $date;
           $array_all[$total_data][0] = $date_hl;
             $array_all[$total_data][1] = round( $csv[1][1] , 1);
              $array_all[$total_data][2] = round( $csv[1][2] , 1);
                $array_all[$total_data][3] = round( $csv[1][3] , 1);
              $array_all[$total_data][4] = round( $csv[1][5] , 1);
               $array_all[$total_data][5] = round( $csv[2][5] , 1);
               $total_data = $total_data + 1;
     /*   }
     }*/  
//$min = min( array_column( $array_all, 2 ) );
//$max = max( array_column( $array_all, 1 ) );
     //echo serialize($array_all);
}
     return $array_all;

}

function readCSV($csvFile){
    $file_handle = fopen($csvFile, 'r');
    while (!feof($file_handle) ) {
        $line_of_text[] = fgetcsv($file_handle);
    }
    fclose($file_handle);
    return $line_of_text;
}