<?php
$con=mysqli_connect("localhost","root","","bliss"); 

//$script = $_GET['name'];
//$time = $_GET['time'];
//$date = $_GET['date'];
$arraylist;
$sql="select name,date,time from earning2 where time != '00:00:00' and changes = 0 and High = 0 order by name ";
$result = mysqli_query($con,$sql) or die(mysqli_error()); 
//$target = 'new1.php'; // This is the file that already exists
 
//$result_boundary = mysqli_num_rows($result);
//$max_size = array($result_boundary);
//$index = 0;
                 while( $row= mysqli_fetch_array($result))
                 {  
                    echo $row['name'].$row['date'].$row['time']."<br>";
                    $arraylist[] = array($row['name'],$row['date'],$row['time']);
                 }    
                    
                        
              
                     for($i=0;$i< 1;$i++)
                     {
                    echo $arraylist[$i][0].$arraylist[$i][1].$arraylist[$i][2]."<br>";
                     //echo $row['name'];
                     
                     //echo $row['date'];
                     //echo $row['time']."<br>";
                     //header(Location: http://192.168.119.24/blissquantslocal/public_html/test3.php?script=JETAIRWAYS&date=2017-09-12&time=18:42:08);
              //    $link = 'http://192.168.119.24/blissquantslocal/public_html/test3.php?script=$row[name]&date=$row[date]&time=$row[time]'; // This the filename that you want to link it to
                //    link($target, $link);
                    
                    $time = $arraylist[$i][2];
$market_time = "15:30:00";
    $date = $arraylist[$i][1];
if(strtotime($time) < strtotime($market_time))
$get_date =$date;
else 
$get_date = date('Y-m-d',(strtotime ( '+1 day' , strtotime ( $date) ) ));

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
            $script =$arraylist[$i][0];
//for($i=0;$i<2;$i++)
//{
            
            $script=ltrim($script);
 $script=rtrim($script);
            if($script== 'BAJAJ-AUTO')
            {
                $script_QUANDL='BAJAJ_AUTO';
            }
            ELSEif($script== 'MCDOWELL-N')
            {
                $script_QUANDL='MCDHOLDING';
            }
            else if($script== 'L&TFH')
            {
                $script_QUANDL='LTFH';
            }
            else if($script== 'M&M')
            {
                $script_QUANDL='MM';
            }
             else if($script== 'M&MFIN')
            {
                $script_QUANDL='MMFIN';
            }
             else if($script== 'RNAVAL')
            {
                $script_QUANDL='RDEL';
            }
             else if($script== 'BOSCH')
            {
                $script_QUANDL='BOSCHLTD';
            }
 else {
     $script_QUANDL = $script;
 }
 
 
              $ohlc_data = get_spot_high_low($script_QUANDL,$startdate,$get_date);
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
  ?>











