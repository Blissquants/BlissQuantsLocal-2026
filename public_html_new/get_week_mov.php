 <div class="row">
           
      <div class="col-lg-2 col-md-2 col-sm-2">
           <div class="navbar-header">
                        <button type="button" class="navbar-toggle  btn-lg" data-toggle="collapse" data-target=".bliss-data-menu">
                            <span class="title_all">Data-Menu</span><span class="glyphicon glyphicon-th"></span>
                        </button>
                    </div> 
           <div class="bliss-data-menu">
             
                <ul class="nav nav-stacked nav-pills">                  
                    <li><a  href="BlissIVHighLow.php">Implied Volatality</a></li>
                    <li><a href="get_collar.php" class="active">Live Strategy</a></li>
                    <li><a  href="Bliss_Daily_Data_Display.php">Daily M2M</a></li>
                    <li><a href="Imbalance_vol_spread.php" >Extra</a></li>
                </ul>  

           </div>
      </div>
         <div class="col-lg-2 col-md-2 col-sm-2">
<table  class=" table table-striped text-center" >
                        <thead>
                            <tr>
                                <th>Scrip</th>
                                <th>Low</th>
                                <th>Diff</th>
                                <th>Expiry Close</th>
                                 <th>Close 7 day before expiry</th>
                                  <th>high after position</th>
                                   <th>movement close after position</th>
                            </tr>
                        </thead>

                        <tbody>

<?php
include("header.php");
$n=0;
error_reporting(0);
//$dat1 =  $_POST['date1'];

 $array_all_m[0][0] = 'Data is not available for this time duration. Try to change time duration'; //script name
$array_all_m[0][1] = '';     //last vol  
$array_all_m[0][2] = '';  //high
$array_all_m[0][3] = ''; //low
$array_all_m[0][4] = ''; //current
$array_all_m[0][5] = '';
$array_all_m[0][6] = '';
$search = "";
$dates1 = "one_m";
/*allocate table column name according to time filter*/
if($dates1 == "1day")
{
    $high = "high";
    $low = "low";
    $sort1 = "day_max_change";
    $sort2 =  "day_min_change";
    $date = date("Y-m-d");
$startdate= date('Y-m-d',(strtotime ( '-1 day' , strtotime ( $date) ) ));
}
elseif($dates1 == "week")
{
     $high = "w_high";
    $low = "w_low";
      $sort1 = "week_max_change";
    $sort2 = "week_min_change";
    $date = date("Y-m-d");
$startdate= date('Y-m-d',(strtotime ( '-7 day' , strtotime ( $date) ) ));
}
elseif($dates1 == "one_m")
{
     $high = "m_high";
    $low = "m_low";
    $sort1 = "month_max_change";
    $sort2 = "month_min_change";
     $lastdate = date("Y-m-d");
    $date = date('Y-m-d',(strtotime ( '0 day' , strtotime ( $lastdate) ) ));
$startdate= date('Y-m-d',(strtotime ( '-20 day' , strtotime ( $date) ) ));
}
  $con_future = mysqli_connect("localhost", "root", "", "bliss_future");
include('db_connect.php');
        /*if search is empty then retrieve all script having last time */
        
       
            $sql = "SELECT * FROM `companies` WHERE c_name LIKE '$search%'";    
             $m = 0;
            $result=mysqli_query($con,$sql);
            $n=mysqli_num_rows($result);
                if($n>0)
                  {
                    while($row=mysqli_fetch_row($result))                                     //inserting all fetch value to array
                    {
                        if($row != null)
                        {
                            $name = $row[1];
                           $d_name = $row[2];
                            
  $sql_current = "Select Max(week.h),Min(week.l),AVG(week.mn),last.cl,last7.cl,whole.h from (SELECT high as h,low as l,((high-low)*100/low) as mn FROM `$name` WHERE date between '$startdate' and '$date')week, (SELECT close as cl FROM `$name` order by date desc limit 1)last, (SELECT close as cl FROM `$name` order by date desc limit 1)last7,(SELECT Max(high) as h FROM `$name` WHERE date between '$startdate' and '$lastdate')whole";
  
$result_current = mysqli_query($con_future, $sql_current);
    while ($row = mysqli_fetch_row($result_current)) {
                        $call_collar_arr[$m][0] =  $name;                                                    
                        $call_collar_arr[$m][1] = Round($row[5], 1);
                        $call_collar_arr[$m][2] = Round($row[4], 1);
                        $call_collar_arr[$m][3] = Round($row[1], 1);
                        $call_collar_arr[$m][4] =   Round($row[2], 1);
                        $call_collar_arr[$m][5] =  Round($row[3], 1);
                        $call_collar_arr[$m][6] =  Round(($row[4] - $row[1])*100/$row[1]  , 1);
                         $call_collar_arr[$m][7] =  Round(($row[3] - $row[4])*100/$row[4]  , 1);
                      $m++;
      
                        }
                    }

                   
    }
    
}
  array_multisort(array_column($call_collar_arr, 6),      SORT_DESC,
              /*  array_column($call_collar_arr, 3), SORT_DESC,*/
                $call_collar_arr);
 for($i=0;$i<sizeof($call_collar_arr);$i++)
        {
            echo "<tr>
                <td>".$call_collar_arr[$i][0]." </td>"

           
             ."<td>". $call_collar_arr[$i][3] ."</td>"
             ."<td>". $call_collar_arr[$i][6] ."</td>"
                ."<td>". $call_collar_arr[$i][5] ."</td>"
                      ."<td>". $call_collar_arr[$i][2] ."</td>"
                      ."<td>". $call_collar_arr[$i][1] ."</td>"
                      ."<td>". $call_collar_arr[$i][7] ."</td>"
                 
                    
           /*  ."<td>". $one_gamma ."</td>"
             ."<td>". $one_vega ."</td>"
              ."<td>". $one_gamma2 ."</td>"*/
            

          ."</tr>";
        }
function subval_sort($a,$subkey) {
	foreach($a as $k=>$v) {
		$b[$k] = strtolower($v[$subkey]);
	}
	asort($b);
	foreach($b as $key=>$val) {
		$c[] = $a[$key];
	}
	return $c;
}
?>
                            
                        </tbody>
        
 </table>

 </div>