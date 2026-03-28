<?php
$area = $_POST["data"];
        //continent name from where index belong
        $country = array("Asia Pacific","Asia Pacific","Asia Pacific","Asia Pacific","Asia Pacific","Asia Pacific","Asia Pacific","Asia Pacific" ,"America"   ,"America"  ,"America"     ,"America"       ,"America" ,"America"  ,"America"  ,"America","America"    ,"America"          ,"Europe"   ,"Europe","Europe"  ,"Europe"   ,"Europe"       ,"Europe"           ,"Europe","Europe"              ,"Europe"   ,"Europe"           ,"Europe"   ,"Europe"   ,"Europe"       ,"Africa/Middle East"   ,"Africa/Middle East"   );
        //country from where index belong
        $country2 = array("China"      ,"Indonesia"   ,"Malaysia"    ,"Japan"       ,"New Zealand","Singapore"    ,"South Korea","Taiwan"        ,"Argentina","Brazil"     ,"Canada"      ,"Mexico"       ,"US"      ,"US"       ,"US"       ,"US"     ,"US"         ,"US"              ,"Belgium"  ,"France","Germany" ,"Austria"  ,"Norway"       ,"Sweden"           ,"Sweden","Switzerland"         ,"UK"       ,"Czech Republic"   ,"Russia"   ,"Greece"   ,"Germany"      ,"Egypt"                ,"Israel"              );
       //index name
        $Indices = array("Hang Seng"   ,"Jakarta"     ,"FTSE Malasia"        ,"Nikkei 225"  ,"NZX 50"     ,"Straits Times","KOSPI"      ,"Taiwan(TWSE)"  ,"MERVAL"     ,"Bovespa"   ,"S&P/TSX(CAD)","IPC index"    ,"S&P 500","Nasdaq 100","NYSE Amex","S&P 100","BATS 1000"  , "Russell 2000 "  ,"BEL20" ,"CAC 40","DAX"     ,"ATX"      ,"OSE All Share","OMX Stockholm_PI" ,"OMXS30","Swiss Market(SMI)"   ,"FTSE 100" ,"PX(Prague)"        ,"MICEX 10" ,"Athex"    ,"Euro Stoxx 50","EGX 70"               ,"Tel Aviv Ta-100 ind"  );
    
        $countryzone = array("shanghai" ,"Jakarta"   ,"kuala_lumpur"  ,"tokyo"       ,"fiji"      ,"Singapore"     ,"seoul"      ,"taipei"        ,"buenos_aires","sao_paulo" ,"toronto"     ,"Mexico_city" ,"toronto","new_york" ,"new_york"  ,"toronto","new_york"   ,"new_york"       ,"Brussels" ,"paris","berlin" ,"vienna"  ,"oslo"       ,"stockholm"           ,"stockholm","zurich"         ,"london"       ,"prague"         ,"Moscow"   ,"athens"   ,"berlin"         ,"cairo"                ,"johannesburg"           );
        $i = 0; 
        //code of stock/index
        $quote='^HSI+^JKSE+^KLSE+^N225+^NZ50+^STI+^KS11+^TWII+^MERV+^BVSP+^GSPTSE+^MXX+^GSPC+^NDX+^XAX+^OEX+^BATSK+^RUT+^BFX+^FCHI+^GDAXI+^ATX+^OSEAX+^OMXSPI+^OMX+^SSMI+^FTSE+FPXAA.PR+MICEXINDEXCF.ME+GD.AT+^STOXX50E+^CCSI+^TA100';
        $data2[] = 0;
        //yahoo link to get data
        $file = "http://download.finance.yahoo.com/d/quotes.csv?s=$quote&f=l1t1p2c1&e=.csv"; //s= symbol, n= name, l1 = last traded price, p2 = percent change, c1 = change
        //open file
        $handle = fopen($file, "r");
        //fetch data 
        $v = 0;
        while($data = fgetcsv($handle, 4096, ','))
        {
            if($area == 0){
                $data2[$v] = $data;
                $data2[$v][4] = $country2[$i]; //including indices;
                $data2[$v][5] = $country[$i]; //including indices;
                $data2[$v][6] = $Indices[$i]; //including indices;
                $data2[$v][7] = $countryzone[$i];
                $data2[$v][2] = str_replace("%","",$data2[$v][2]); //for sortind properly and remove decimal point , % sign is removed
                $v++;
            }
             elseif ($area == 1 && $i >= 0 && $i < 8) {
                $data2[$v] = $data;
                $data2[$v][4] = $country2[$i]; //including indices;
                $data2[$v][5] = $country[$i]; //including indices;
                $data2[$v][6] = $Indices[$i]; //including indices;
                   $data2[$v][7] = $countryzone[$i];
                $data2[$v][2] = str_replace("%","",$data2[$v][2]); //for sortind properly and remove decimal point , % sign is removed
                $v++;
         }
         elseif ($area == 2 && $i >= 8 && $i < 18) {
                $data2[$v] = $data;
                $data2[$v][4] = $country2[$i]; //including indices;
                $data2[$v][5] = $country[$i]; //including indices;
                $data2[$v][6] = $Indices[$i]; //including indices;
                $data2[$v][7] = $countryzone[$i];
                $data2[$v][2] =    str_replace("%","",$data2[$v][2]); //for sortind properly and remove decimal point , % sign is removed
                $v++;
         }
         elseif ($area == 3 && $i >= 18 && $i < 36) {
                $data2[$v] = $data;
                $data2[$v][4] = $country2[$i]; //including indices;
                $data2[$v][5] = $country[$i]; //including indices;
                  $data2[$v][7] = $countryzone[$i];
                $data2[$v][6] = $Indices[$i]; //including indices;
                $data2[$v][2] =    str_replace("%","",$data2[$v][2]); //for sortind properly and remove decimal point , % sign is removed
                $v++;
         }
             $i++;
        }
       //close file
       
        fclose($handle);
      
        if($area == 0 || $area == 1 || $area == 2)
        {
        // $k = $v;    
        //continent name from where index belong
        $country_goog = array("Asia Pacific","Asia Pacific","Asia Pacific","Asia Pacific","America",);
        //country from where index belong
        $country2_goog = array("India","India","India","Japan","US");
        $countryzone_goog = array("kolkata","kolkata","kolkata","tokyo","new_york" );
        //index name
        $Indices_goog = array("Nifty","Sensex","BankNifty","TOPIX","Dow Jones");
        $i = 0; 
        //code of stock/index
        $quote_goog=array("Nifty","Sensex","Banknifty","INDEXTOPIX:TOPIX",".DJI");
        //  $data2[][] = 0;
        $m = 0;
        $n = 0;
        
        if($area == 1)
        {
            $m = 0;
            $n = 4;
        }
        else if($area == 2)
        {
            $m = 4;
            $n = 5;
        }
        else if($area == 0)
        {
            $m = 0;
            $n = 5;
        }
        
        for($j=$m;$j<$n;$j++)
        {
            $i=0;
            $data3;
            if($j == 1)
            {
                 $file = "http://finance.google.com/finance/info?client=ig&q=INDEXBOM:sensex";              
            } 
            else if($j == 3)
            {
                 $file = "http://finance.google.com/finance/info?client=ig&q=INDEXTOPIX:TOPIX";              
            }
            else if($j == 4)
            {
                 $file = "http://finance.google.com/finance/info?client=ig&q=INDEXDJX:.DJI";              
            } 
            else {
                $file = "http://finance.google.com/finance/info?client=ig&q=NSE:$quote_goog[$j]";
            }
     // $json_string = file_get_contents("http://finance.google.com/finance/info?client=ig&q=NSE:$quote_goog[$j]");
  //Obtain Quote Info
 $quote = file_get_contents($file);

  //Remove CR's from ouput - make it one line
    $json = str_replace("\n", "", $quote);

  //Remove //, [ and ] to build qualified string  
    $data = substr($json, 4, strlen($json) -5);

  //decode JSON data
    $json_output = json_decode(utf8_decode($data));

  // get the last price
    $last_price = floatval(str_replace(',', '',$json_output->l));
    $previous_close = floatval(str_replace(',', '',$json_output->pcls_fix));
    $time = str_replace(',', '',$json_output->ltt);
    $change = floatval(str_replace(',', '',$json_output->c));
    $change_per = floatval(str_replace(',', '',$json_output->cp));
 
        $data2[$v][0] =  $last_price;//price 
        $time2 = explode(" ", $time);
        $data2[$v][1] = $time2[0];//pchange 
          $data2[$v][2] = $change_per;//pchange 
        $data2[$v][3] = $change;//change
       
       // echo $data2[$v][2]."---".$data3[$i - 1][1]."<br>";
        $data2[$v][4] = $country2_goog[$j]; //symbol 
       //  echo $data2[$v][3]."---"."<br>";
        $data2[$v][5] =$country_goog[$j]; //symbol  
       $data2[$v][6] = $Indices_goog[$j]; //index
          $data2[$v][7] = $countryzone_goog[$j]; 
       $v++;
        }
      
        }
       
        $t=0;
        for($t=0;$t<$v;$t++)
        { 
            if($data2[$t][5] == "Asia Pacific")
            {
               
                if($data2[$t][7] == "fiji")
                {
                     $userTimezone = new DateTimeZone('Pacific/'.$data2[$t][7]);
                }
                else
                {
                    $userTimezone = new DateTimeZone('Asia/'.$data2[$t][7]);
                }
             
            }
            else if($data2[$t][5] == "America")
            {
                 $userTimezone = new DateTimeZone('America/'.$data2[$t][7]);
                 
            }
            else if($data2[$t][5] == "Europe")
            {
                 $userTimezone = new DateTimeZone('Europe/'.$data2[$t][7]);
            }
            else {
                  $userTimezone = new DateTimeZone('Africa/'.$data2[$t][7]);
                  
            }
               $gmtTimezone = new DateTimeZone('Asia/Kolkata');
                $data2[$t][1] = new DateTime($data2[$t][1], $userTimezone);
                $data2[$t][1]->setTimezone($gmtTimezone);
                 $data2[$t][1]= $data2[$t][1]->format('h:i A');
                    //  $data2[$t][1]=$data2[$t][1][0];
               // $data2[$t][1] = $userTimezone->getOffset($myDateTime);
               // echo $data2[$t][5];
              
        }
       echo json_encode(array("a" => $data2,"b" => $v)); 
     
?>
