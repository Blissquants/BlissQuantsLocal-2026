<?php
   // if(isset($_POST['enter']))
   // {
       
        $date_time=$_POST['date1']."\n";
        $upper_circuit=$_POST['ucircuit']."\n";
        $lower_circuit=$_POST['lcircuit']."\n";
        $life_time_low=$_POST['lifetimelow']."\n";
        $life_time_high=$_POST['lifetimehigh']."\n";
        $wk_high=$_POST['weekhigh']."\n";
        $wk_low=$_POST['weeklow']."\n";
        $security_ban=$_POST['securityban'];
        $newsticker = "news.txt";
        
            $f = fopen($newsticker, "w");
          
             fwrite($f,$date_time);
            fwrite($f,$upper_circuit);
            fwrite($f,$lower_circuit);
            fwrite($f,$life_time_high);
            fwrite($f,$life_time_low);
            fwrite($f,$wk_high);
            fwrite($f,$wk_low);
            fwrite($f,$security_ban);
            fclose($f);
         
       header("Location:newsticker_upload.php");
   // }
?>