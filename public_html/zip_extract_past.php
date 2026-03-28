l̥l̥<?php

if(isset($_GET['file_name']))
{
$file_name = $_GET['file_name'];
$file_name  = "fo".str_replace("/", "", $file_name).".zip";
}
else{
    $file_name =  date('Y-m-d');
   $file_name = date('d/m/Y', strtotime('-1 days', strtotime($file_name)));
    $file_name  = "fo".str_replace("/", "", $file_name).".zip";
}

//$url = "https://www.nseindia.com/archives/equities/bhavcopy/pr/PR101018.zip";
//$url = "https://www1.nseindia.com/archives/fo/mkt/".$file_name;
$url = "https://archives.nseindia.com/archives/fo/mkt/".$file_name;
// $zipFile = "//24localbliss/tempBliss_192.168.105.174_spider/option bhavcopy/".$file_name;
$zipFile = "C:/Falguni/BlissQuants/Morning_Data_Upload/BhavCopy/Option_BhavCopy/".$file_name;


$ch = curl_init($url);
curl_setopt($ch, CURLOPT_HEADER, false);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0');
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false); 
$output = curl_exec($ch);
$httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
// if($httpcode != 200){
// 	printf(_pstr("Bhavcopy not found at %s. HTTP error: %s", 'error'), $url, $httpcode);
// 	exit();	
// }
if($httpcode != 200){
	printf("Bhavcopy not found at %s. HTTP error: %s", $url, $httpcode);
	exit();	
}
$fh = fopen($zipFile, 'w');
fwrite($fh, $output);
fclose($fh);


$zip = new ZipArchive;
//$files1 = scandir($file_path3);
// $path= '//24localbliss/tempBliss_192.168.105.174_spider/option bhavcopy/' ; //PR150318.zip';
$path='C:/Falguni/BlissQuants/Morning_Data_Upload/BhavCopy/Option_BhavCopy/';
$files1 = scandir($path);

$path2 =  $path."".$files1[2];
//$path2 = "C:/Users/bliss/Downloads/PR150318.zip";
 /* $fo_file = str_replace("PR","FO",$files1[2]);
    $path2 =  $path2. "/".$fo_file;*/
//echo serialize($files1);
/*header('Content-type: application/zip');
    header('Content-Disposition: attachment; filename="' . basename($path2). '"'); */
    //ob_end_flush();
    ob_end_clean(); 
if ($zip->open($path2) === TRUE) {
    /* $fo_file = str_replace("PR","FO",$files1[2]);
    $path2 =  $path. "/".$fo_file;*/
    $zip->extractTo($path);
    
    /*$fo_file = str_replace("PR","fo",$files1[2]);
    $fo_file = str_replace("18.","2018.", $fo_file);
    $path2 =  $path. "/".$fo_file;
    if ($zip->open($path2) === TRUE) {
         $zip->extractTo($path);
   */
    $fo_file = $files1[2];
    //echo 'ok';
    $filename_fut = str_replace(".zip",".csv", $fo_file);;
     $fo_file = $path."".$filename_fut;
     //echo $fo_file;
     //copy($fo_file, 'D:/tempBliss_192.168.105.174_spider/futures/'.$filename_fut);
      $option =   str_replace("fo","op", $fo_file);
      $filename_op =   str_replace("fo","op", $filename_fut);
      //echo $option;
    //   copy($option, 'D:/tempBliss_192.168.105.174_spider/option2/'.$filename_op);
      copy($option, 'C:/Falguni/BlissQuants/Morning_Data_Upload/BhavCopy/Option2/'.$filename_op);
      $path= glob($path."*");
      $zip->close();
      foreach($path as $file){ // iterate files
  if(is_file($file))
    unlink($file); // delete file
}
/*} else {
    echo 'failed';
}*/
   // $zip->extractTo($path2);
   // $path3 =  $path. $files1[2];
    
    
    //echo 'ok';
} else {
    //echo 'failed';
}
include("future_upload.php");
sleep(20);
include("option_upload.php");
sleep(100);
include("vol_auto_upload_174_nse.php");
sleep(100);
include 'bliss_iv_delete_all.php';
mysqli_close($con);
?>
