<?php
//$dat = $_POST['data1'];
//echo $dat;
/* Database connection start */
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "bliss";
//echo $dat;
$conn = mysqli_connect($servername, $username, $password, $dbname) or die("Connection failed: " . mysqli_connect_error());

/* Database connection end */


// storing  request (ie, get/post) global array to a variable  
$requestData= $_REQUEST;


$columns = array( 
// datatable column index  => database column name
	0 =>'date', 
         //=>'day',
	1 => 'time',
	//	2 => 'event',
      
        
);
//$dat1 =  $_POST["data1"]; //get date
//if(isset($_POST["data1"]))
//{
    $dat1 =  $_POST["data1"]; //get date
   //$dat1 = "2015-01-10/2015-09-01";
    $pieces = explode("/", $dat1); // split date with /
    $date1 = $pieces[0]; //take one date
    if(count($pieces)>1) // check whether second date is there or not
    {
        $date2 = $pieces[1]; // insert second date
    }
    else
    {
        $date2 = 0; 
    }
    if($date2 == 0)
        {
           // $sql = "SELECT name,d_name,date,time,max_change FROM `earning2` WHERE date = '$date1' UNION"; 
                 $sql = "SELECT d_name,date,time FROM `earning2` WHERE date = '$date1' UNION SELECT event,date,time FROM `economic_data` WHERE date = '$date1'";
        }
    else 
        {
             // $sql = "select name,d_name,date,time,max_change from `earning2` WHERE date between '$date1' and '$date2' ORDER BY date desc";
                $sql = "select d_name,date,time from `earning2` WHERE date between '$date1' and '$date2' UNION SELECT event,date,time FROM `economic_data` WHERE date between '$date1' and '$date2'";
        }
     
//}
//$sql = "select d_name,date,time,max_change,moment from `earning2` WHERE date = '$dat1'" ;
//$sql.=" FROM earning2";
$query=mysqli_query($conn, $sql) or die("EventCalender_connect.php: get economic_data");
$totalData = mysqli_num_rows($query);
$totalFiltered = $totalData;  // when there is no search parameter then total number rows = total number filtered rows.



if( !empty($requestData['search']['value']) ) {   // if there is a search parameter, $requestData['search']['value'] contains search parameter
	$sql = "SELECT d_name, date, time,changes,moment";
$sql.=" FROM earning2 WHERE 1=1";
	$sql.=" AND ( d_name LIKE '".$requestData['search']['value']."%'";    
	$sql.=" OR date LIKE '".$requestData['search']['value']."%' ";
	$sql.=" OR time LIKE '".$requestData['search']['value']."%')";
  
       
}
 $query=mysqli_query($conn, $sql) or die("EventCalender_connect.php: get economic_data");
$totalFiltered = mysqli_num_rows($query); // when there is a search parameter then we have to modify total number filtered rows as per search result. 
$sql.=" ORDER BY ". $columns[$requestData['order'][0]['column']]."   ".$requestData['order'][0]['dir']."  LIMIT ".$requestData['start']." ,".$requestData['length']."   ";

// $requestData['order'][0]['column'] contains colmun index, $requestData['order'][0]['dir'] contains order such as asc/desc  */	
$query=mysqli_query($conn, $sql) or die("EventCalender_connect.php: get economic_data");

$data = array();
while( $row=mysqli_fetch_array($query) ) {  // preparing an array
	$nestedData=array(); 
            $dt=  $row["date"];
			$dat=date("d M Y", strtotime($dt));
			$day=date("l", strtotime($dt));
			 $tt=$row["time"];
			$time=date("h:i A", strtotime($tt));
       //     echo $row["date"];
            
        //     echo date("l", strtotime($dt));
           
        $nestedData[] = $dat.' | '.$day.' | '.$time ;   
		
        $nestedData[] = $row["d_name"];
	
	$data[] = $nestedData;
}

//echo serialize($data);

$json_data = array(
			"draw"            => intval( $requestData['draw'] ),   // for every request/draw by clientside , they send a number as a parameter, when they recieve a response/data they first check the draw number, so we are sending same number in draw. 
			"recordsTotal"    => intval( $totalData ),  // total number of records
			"recordsFiltered" => intval( $totalFiltered ), // total number of records after searching, if there is no searching then totalFiltered = totalData
			"data"            => $data   // total data array
			);

echo json_encode($json_data);  // send data as json format

?>
