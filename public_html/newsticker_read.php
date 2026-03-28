<?php
//getting data from database
$companyresult[]=0;
$timeofresult[]=0;
$eventresult[]=0;
//$company=0;
$i=0;
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "bliss";
//echo $dat;
$conn = mysqli_connect($servername, $username, $password, $dbname) or die("Connection failed: " . mysqli_connect_error());
$date1=  date("y-m-d");
$sql = "SELECT name,d_name,time FROM `earning2` WHERE date = '$date1'"; 
$event="SELECT event,date,time FROM `economic_data` WHERE date = '$date1'";
$query=mysqli_query($conn, $sql);
$query1=mysqli_query($conn, $event);
$total= mysqli_num_rows($query);
if($total > 0)
{
    $v=0;
         $c=0;
    while($row=  mysqli_fetch_array($query))
    {
        $name1=$row["name"];
   
        $result2 = mysqli_query($conn,"SELECT name,d_name,date,time FROM earning2 WHERE name = '$name1' AND changes <> 0 ORDER BY date desc LIMIT 1;"); //get last result time from earning which has changes not zero bcoz we want time from that
        $m =  mysqli_num_rows($result2); 
        while($row1=mysqli_fetch_row($result2)) //fetch row one by one in loop
                                    {
                                        
					$tt=$row1[3];
                                        $time = date("h:i A", strtotime($tt)); 
                                        $timeofresult[$c]=$time;
                                       // $array2[] = $row1[4]; 
                                       /// echo "<br><br>  yes <br><br>";
                                        $c++;
                                    }
     // $tt=$row["time"];
     //  $time =date("h:i ", strtotime( $tt));
        $companyresult[$v] =$row["d_name"];
        $v++;
    }
   
   /* $total=  count($companyresult) -1;
    for($i=0;i<$total;$i++)
{
   //$company +=$companyresult[$i]; 
}*/
$company=implode(",  ", $companyresult);
}

else
{
    $company="";
}
$totalevent=  mysqli_num_rows($query1);
if($totalevent>0)
{
    $v=0;
     while($row=  mysqli_fetch_array($query1))
    {
         $eventresult[$v]=$row["event"];
         $v++;
     }
    $event=  implode(",  ",$eventresult);
}
 else {
     $event="";
}
 
 

//echo $event;
//echo $company." ".$pieces;
//getting data from file
$j=0;
    $last_price[]=0;
    $change[]=0;
    
 /*  for($j=0;$j<13;$j++)
    {
        if($j==0)
        {
             $file = "http://finance.google.com/finance/info?client=ig&q=INDEXBOM:sensex";     
        }
        elseif ($j==1)
            {
                 $file = "http://finance.google.com/finance/info?client=ig&q=NSE:nifty";
            }
        elseif($j==2)
        {
             $file = "http://finance.google.com/finance/info?client=ig&q=NSE:banknifty";
        }
        elseif($j==3)
        {
             $file = "http://finance.google.com/finance/info?client=ig&q=NSE:indiavix";
        }
        elseif($j==4)
        {
             $file = "http://finance.google.com/finance/info?client=ig&q=NSE:cnxenergy";
        }
        elseif($j==5)
        {
             $file = "http://finance.google.com/finance/info?client=ig&q=NSE:cnxfmcg";
        }
        elseif($j==6)
        {
             $file = "http://finance.google.com/finance/info?client=ig&q=NSE:cnxit";
        }
        elseif($j==7)
        {
             $file = "http://finance.google.com/finance/info?client=ig&q=NSE:cnxinfra";
        }
        elseif($j==8)
        {
             $file = "http://finance.google.com/finance/info?client=ig&q=NSE:cnxmnc";
        }
        elseif($j==9)
        {
             $file = "http://finance.google.com/finance/info?client=ig&q=NSE:cnxpsubank";
        }
        elseif($j==10)
        {
             $file = "http://finance.google.com/finance/info?client=ig&q=NSE:cnxpharma";
        }
        elseif($j==11)
        {
             $file = "http://finance.google.com/finance/info?client=ig&q=NSE:cnxrealty";
        }
        else
        {
             $file = "http://finance.google.com/finance/info?client=ig&q=NSE:NIFTYMIDCAP50";
        }
      
        
        
   if (file_exists($file)) {         
   $quote =     curl_get_contents($file); 
//echo $quote."dfz";
  //Remove CR's from ouput - make it one line
    $json = str_replace("\n", "", $quote);
    
  //Remove //, [ and ] to build qualified string  
    $data = substr($json, 4, strlen($json) -5);
 
  //decode JSON data
    $json_output = json_decode(utf8_decode($data));
     
     $last_price[$j] = floatval(str_replace(',', '',$json_output->l));
      $change[$j] = floatval(str_replace(',', '',$json_output->c));
       $time = str_replace(',', '',$json_output->ltt);
       $date=str_replace(',', '',$json_output->lt);
   }
    }
   $time=  explode("G", $time);
   $time=$time[0];
   $time=substr_replace($time, ' ' . substr($time, -3), -3);;
   
   $date= explode(" ", $date);
   $date=$date[1]."-".$date[0];
    $sensex=$last_price[0];
    $sensex_change1=$change[0];
    $nifty1=$last_price[1];
    $nifty_change1=$change[1];
      $banknifty=$last_price[2];
   $banknifty_change1=$change[2];
     $indiavix=$last_price[3];
   $indiavix_change1=$change[3];
    $niftyenery=$last_price[4];
    $niftyenery_change1=$change[4];
    $niftyfmcg=$last_price[5];
    $niftyfmcg_change1=$change[5];
    $niftyit=$last_price[6];
    $niftyit_change1=$change[6];
    $niftyinfra=$last_price[7];
    $niftyinfra_change1=$change[7];
    $niftymnc=$last_price[8];
    $niftymnc_change1=$change[8];
    $niftypsubank=$last_price[9];
    $niftypsubank_change1=$change[9];
    $niftypharma=$last_price[10];
    $niftypharma_change1=$change[10];
    $niftyrealty=$last_price[11];
    $niftyrealty_change1=$change[11];
    $niftymidcap100=$last_price[12];
    $niftymidcap100_change1=$change[12];
    if($sensex_change1>0)
    {
        $sensex_change="+".$sensex_change1."&nbsp;)&nbsp;&nbsp;&uarr;&nbsp;";
    }
 else {
         $sensex_change=$sensex_change1."&nbsp;)&nbsp;&nbsp;&darr;&nbsp;";
}
   
     if($nifty_change1>0)
    {
        $nifty_change="+".$nifty_change1."&nbsp;)&nbsp;&nbsp;&uarr;&nbsp;";
    }
 else {
         $nifty_change=$nifty_change1."&nbsp;)&nbsp;&nbsp;&darr;&nbsp;";
}
 
     if($banknifty_change1>0)
    {
        $banknifty_change="+".$banknifty_change1."&nbsp;)&nbsp;&nbsp;&uarr;&nbsp;";
    }
 else {
         $banknifty_change=$banknifty_change1."&nbsp;)&nbsp;&nbsp;&darr;&nbsp;";
}
 
     if($indiavix_change1>0)
    {
        $indiavix_change="+".$indiavix_change1."&nbsp;)&nbsp;&nbsp;&uarr;&nbsp;";
    }
 else {
         $indiavix_change=$indiavix_change1."&nbsp;)&nbsp;&nbsp;&darr;&nbsp;";
}
 if($niftyenery_change1>0)
    {
       $niftyenery_change="+".$niftyenery_change1."&nbsp;)&nbsp;&nbsp;&uarr;&nbsp;";
    }
 else {
        $niftyenery_change=$niftyenery_change1."&nbsp;)&nbsp;&nbsp;&darr;&nbsp;";
}
if($niftyfmcg_change1>0)
    {
       $niftyfmcg_change="+".$niftyfmcg_change1."&nbsp;)&nbsp;&nbsp;&uarr;&nbsp;";
    }
 else {
        $niftyfmcg_change=$niftyfmcg_change1."&nbsp;)&nbsp;&nbsp;&darr;&nbsp;";
}
if($niftyit_change1>0)
    {
       $niftyit_change="+".$niftyit_change1."&nbsp;)&nbsp;&nbsp;&uarr;&nbsp;";
    }
 else {
        $niftyit_change=$niftyit_change1."&nbsp;)&nbsp;&nbsp;&darr;&nbsp;";
}
if($niftyinfra_change1>0)
    {
       $niftyinfra_change="+".$niftyinfra_change1."&nbsp;)&nbsp;&nbsp;&uarr;&nbsp;";
    }
 else {
        $niftyinfra_change=$niftyinfra_change1."&nbsp;)&nbsp;&nbsp;&darr;&nbsp;";
}
if($niftymnc_change1>0)
    {
       $niftymnc_change="+".$niftymnc_change1."&nbsp;)&nbsp;&nbsp;&uarr;&nbsp;";
    }
 else {
        $niftymnc_change=$niftymnc_change1."&nbsp;)&nbsp;&nbsp;&darr;&nbsp;";
}
if($niftypsubank_change1>0)
    {
       $niftypsubank_change="+".$niftypsubank_change1."&nbsp;)&nbsp;&nbsp;&uarr;&nbsp;";
    }
 else {
        $niftypsubank_change=$niftypsubank_change1."&nbsp;)&nbsp;&nbsp;&darr;&nbsp;";
}
if($niftypharma_change1>0)
    {
       $niftypharma_change="+".$niftypharma_change1."&nbsp;)&nbsp;&nbsp;&uarr;&nbsp;";
    }
 else {
        $niftypharma_change=$niftypharma_change1."&nbsp;)&nbsp;&nbsp;&darr;&nbsp;";
}
if($niftyrealty_change1>0)
    {
       $niftyrealty_change="+".$niftyrealty_change1."&nbsp;)&nbsp;&nbsp;&uarr;&nbsp;";
    }
 else {
        $niftyrealty_change=$niftyrealty_change1."&nbsp;)&nbsp;&nbsp;&darr;&nbsp;";
}
if($niftymidcap100_change1>0)
    {
       $niftymidcap100_change="+".$niftymidcap100_change1."&nbsp;)&nbsp;&nbsp;&uarr;&nbsp;";
    }
 else {
        $niftymidcap100_change=$niftymidcap100_change1."&nbsp;)&nbsp;&nbsp;&darr;&nbsp;";
}*/
 $file=  fopen(""
         . "news.txt","r");
          while(!feof($file))
          {
              $read=  fgets($file);
              $myArray[] =$read;
           }
          // $company=$myArray[0];
             
            
              $datetime=$myArray[0];
              $uppercircuit=$myArray[1];
              $lowercircuit=$myArray[2];
              $lifetimehigh=$myArray[3];
              $lifetimelow=$myArray[4];
              $wkhigh1=$myArray[5];
              $wklow1=$myArray[6];
              $securityban=$myArray[7];
        //  echo $com;
       //  echo serialize($myArray);
          fclose($file);
           function curl_get_contents($url)
{
    $ch = curl_init();

    curl_setopt($ch, CURLOPT_HEADER, 0);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_URL, $url);

    $data = curl_exec($ch);
    curl_close($ch);

    return $data;
}
 ?>
 <script>
  
   /*  (function() {
         
     alert("Fsd");
     $.getJSON('http://data.colorado.gov/resource/4ykn-tg5h.json?entityStatus=Good%20Standing&principalZipCode=' + zip, function (data) {
 
            // do all this on success       
            var items = [],
                $ul;
 
            $.each(data, function (key, val) {
                //iterate through the returned data and build a list
             //   items.push('<li id="' + key + '"><span class="name">' + val.entityname + '</span><br><span class="addr">' + val.principaladdress1 + '</span> <span class="city">' + val.principalcity + '</span></li>');
            });
            });
            */
    </script>