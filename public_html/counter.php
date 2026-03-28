<?php

$host="localhost"; // Host name 
$username="root"; // Mysql username 
$password=""; // Mysql password 
$db_name="bliss"; // Database name 
$tbl_name="counter"; // Table name 

// Connect to server and select database.
$cn=mysqli_connect("$host", "$username", "$password")or die("cannot connect to server "); 
mysqli_select_db($cn,"$db_name")or die("cannot select DB");

$sql="SELECT * FROM $tbl_name";
$result=mysqli_query($cn,$sql);
$rows=mysqli_fetch_array($result);
$counter=$rows['counter'];

// if have no counter value set counter = 1
if(empty($counter)){
$counter=1;
$sql1="INSERT INTO $tbl_name(counter) VALUES('$counter')";
$result1=mysql_query($sql1);
}
echo "visitors : ";
echo $counter;

// count more value
$addcounter=$counter+1;
$sql2="update $tbl_name set counter='$addcounter'";
$result2=mysqli_query($cn,$sql2);

mysqli_close($cn);
?>