<!doctype html>
<?php
 ob_start(); 
    include 'newsticker_read.php';
   // $date1=  date(d-M-Y);
   date_default_timezone_set('Asia/Kolkata');
?>
<html>
    <head>
        <title>BlissQuants News Ticker Upload</title>
           <link rel="stylesheet" type="text/css" href="bootstrap-3.3.4-dist/css/custom.css">   
             <script type="text/javascript" language="javascript" src="js/jquery.js"></script>
   <script src="js/jquery-ui.js"></script>
   <script>
       setInterval(function() {
    
     document.getElementById('newsticker_sumbit').submit();
    
}, 60 * 5000); // 60 * 1000 milsec
       </script>
   
    </head>
    <body>
        <div class="row wrap">
            <center><h1>News Ticker Upload</h1>
           <form class="form-horizontal" id="newsticker_sumbit" action="news_ticker_submission.php" method="post" onsubmit="return confirm('Are you sure you want to submit this form?');">
               <table >
                   <tr>
                   <input type="hidden" name="date1" value="<?php echo date('d-M-Y').' '.date('h:i a').' IST';?>">
                       <td>Losers (<-5%):-</td>
                       <td><input type="text" name="lcircuit" placeholder="Losers (-5%)" style="background-color:#ff0000" value="<?php echo $lowercircuit;?>"></td>
                   </tr>
                    <tr>
                       <td>Gainers(>+5%):-</td>
                       <td><input type="text" name="ucircuit" placeholder="Gainers(+5%):" value="<?php echo $uppercircuit;?>"></td>
                   </tr>
                   
                    <tr>
                       <td>52 WEEK LOW:-</td>
                       <td><input type="text" name="weeklow" placeholder="Enter 52 Week Low Value" style="background-color:#ff0000" value="<?php echo $wklow1;?>"></td>
                   </tr>
                    <tr>
                       <td>52 WEEK HIGH:-</td>
                       <td><input type="text" name="weekhigh" placeholder="Enter 52 Week High Value" value="<?php echo $wkhigh1;?>"></td>
                   </tr>
                     <tr>
                       <td>Life Time Low:-</td>
                       <td><input type="text" name="lifetimelow" placeholder="Enter life time low Value" style="background-color:#ff0000" value="<?php echo $lifetimelow;?>"></td>
                   </tr>
                    <tr>
                       <td>Life Time High:-</td>
                       <td><input type="text" name="lifetimehigh" placeholder="Enter life time high Value" value="<?php echo $lifetimehigh;?>"></td>
                   </tr>
                   <tr>
                       <td>Security in Ban Period:-</td>
                       <td><input type="text" name="securityban" placeholder="Enter security in ban period" value="<?php echo $securityban;?>"></td>
                   </tr>
                   <tr>
                       <td></td>
                       <td colspan="2"><input type="submit" name="enter" value="Submit" class="button btn"> </td>
                   </tr>
               </table>
               DO Whatever U Want To Do:-<textarea cols="90" rows="15"><?php echo $lowercircuit.''.$uppercircuit.''.$wklow1.''.$wkhigh1.''.$securityban; ?></textarea>
            </form>
 </center>
        </div>
    </body>
</html>
