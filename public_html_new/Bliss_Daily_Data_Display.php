<!DOCTYPE html>
<!--
To change this license header, choose License Headers in Project Properties.
To change this template file, choose Tools | Templates
and open the template in the editor.
-->
 <?php
 ob_start(); 
        include './header.php';
         require 'db_connect.php';
         ?>
<html>
      <head>
        <title>Bliss Daily Data</title>   
         <link rel="stylesheet" type="text/css" href="DataTables-1.10.9/media/css/jquery.dataTables.css">
   <script type="text/javascript" language="javascript" src="js/jquery.js"></script>
   <script src="js/jquery-ui.js"></script>
    <script src="js/dateformat.js"></script>
    <script src="js/script.js"></script>
   
     
      <script type="text/javascript" language="javascript" src="DataTables-1.10.9/media/js/jquery.dataTables.js"></script>  
        
      <link rel="stylesheet" type="text/css" href="bootstrap-3.3.4-dist/css/custom.css">      
             <script  type="text/javascript" language="javascript">
                    $(document).on('keypress', 'input', function (e) {
    if (e.which == 13) {
        e.preventDefault();
        // Get all focusable elements on the page
        var $canfocus = $(':focusable');
        var index = $canfocus.index(document.activeElement) + 1;
        if (index >= $canfocus.length) index = 0;
        $canfocus.eq(index).focus();
    }
    });

         </script>
        <style>
  
    .table>tbody>tr>th, .table>tbody>tr>td { 
      
        color: white;
        
        border-top: none !important; 
        width:5%;
        height:auto;
        font-size: 13px;
         padding-bottom: 0px;
         padding-top: 1px;
          text-align: left;
    }
 
/*    .table{
         padding-bottom: 1px;
    }*/
      .form-group{
        margin:1px;
   
    }
    .btn-lg{
        padding-left: 0px;
        font-weight: normal;
        font-size: 15px;
    }
    h3{
        margin-top: 0;
    }
    .form-horizontal{
       text-align: left;
    }
    .control_color_1
    {
     background-color: #474545!important;
    color:#ffffff;
      border-radius: 0px;
         border-color: #474545;
         font-weight:normal;
           font-size: 13px;
           height:25px;
            text-align: center;
    }
      .control_color_8
    {
    background-color: rgb(58, 53, 49);
    color:#ffffff;
      border-radius: 0px;
      font-weight:normal;
       border-color: rgb(58, 53, 49);
         font-size: 13px;
            text-align: center;
            height:25px;
       
    }  
.form-control:focus {
  border-color: #84C225;
  
}
      .btn_effect{
     
      margin-top: 2%;
       padding-top: 0px;
       border-radius: 10px; 
       background-color: #474545;
          padding-top: 1px;
     -webkit-transition: all .8s ease-in-out;
    -moz-transition: all .8s ease-in-out; 
      -o-transition: all .8s ease-in-out; 
    height: 50%;
    color:  rgb(132,194,37);
    font-size: 15px;
    }
    .btn_effect:hover{
     background-color: rgb(132,194,37)!important;
     color: white;  
     font-size: 17px;
     text-decoration: none;
 }
 .btn_effect:focus{
     background-color: rgb(132,194,37)!important;
     color: white;  
     font-size: 17px;
     text-decoration: none;
 }
 .button{
    
    position:relative;
    padding-top: 0px;
     width:70%;
     height:80%;
    left:0%;
  
 }
   @media (min-width: 800px) and (max-width: 1100px) { 
               
             .nav-pills > li > a{     
                width: 100%;
                background-color:  #474545;
                margin-bottom: 3px;
              color: white!important;
                font-size: 10px;
                text-align: left;    
                -webkit-transition: all .5s ease-in-out;
                -moz-transition: all .5s ease-in-out;     
                }
                 .navbar-nav > li{
        
     background-color: #474545;
 font-family: bold;
 
   margin-left: 0.25%;
   font-size: 12px;
    
 
}
            
            }
 @media  (min-width: 320px) and (max-width: 800px) { 
              
             .nav-pills > li > a{     
                width: 100%;
                background-color:  #474545;
                margin-bottom: 3px;
              color: white!important;
                font-size: 10px;
                text-align: left;    
                -webkit-transition: all .5s ease-in-out;
                -moz-transition: all .5s ease-in-out;     
                }
                .navbar-nav > li{
        
     background-color: #474545;
 font-family: bold;
 
   margin-left: 0.25%;
   font-size: 12px;
    
 
}
     
            }
</style>   

    </head>
     <body >         
            <div class="row wrap">
                 <div class="col-lg-2 col-md-2 col-sm-2">
           <div class="navbar-header">
                        <button type="button" class="navbar-toggle  btn-lg" data-toggle="collapse" data-target=".bliss-data-menu">
                            <span class="title_all">Data-Menu</span><span class="glyphicon glyphicon-th"></span>
                        </button>
                    </div> 
           <div class="bliss-data-menu">
             
                <ul class="nav nav-stacked nav-pills">                  
                    <li><a  href="BlissIVHighLow.php" >Implied Volatality</a></li> 
                    <li><a href="get_collar.php">Live Strategy</a></li>
                    <li><a  href="Bliss_Daily_Data_Display.php" class="active">Daily M2M</a></li>
                    <li><a href="Imbalance_vol_spread.php" >Extra</a></li>
                </ul>  

           </div>
      </div>
                
           <div class="col-lg-9 col-md-9 col-sm-9 text-center">   
              
<ul class="nav nav-tabs">
       <li class="active"> <a href="Bliss_Daily_Data_Display.php">Daily M2M </a></li>
         <li> <a href="BlissMarginCalculator.php">Margin Calculator </a></li>
        
            
           <li> <a href="Bliss_odin_certificate.php" >Odin Certificate </a></li>
    </ul>
               
               <div class="row">
                   <div class="col-lg-12 col-md-12 col-sm-12">
                       <form class="form-horizontal" action="" method="post" >
                   <table id="spreadsheet" cellpadding="0" cellspacing="0" border="0" class="table table-striped" >
                           <thead>
                                   <tr>
                                   <th>ID</th>
                                       <th>Code</th>
                                       <th>Name</th>
                                         <th>ODIN Code</th>
                                        <th>@8:30</th>
                                         <th>Position</th>
                                     <th>StopLoss</th>
                                       <th>Used Margin</th>
                                       <th>Tomorrow Sheet</th>
                                       <th>Today sheet</th>
                                       <th>Yesterday Sheet</th>
                                       <th style="width:10%">Intraday</th>
                                     
                                       <th style="width:10%">Theta</th>
                                        
                                         <th>10% Gap-up M2M</th>
                                          <th>10% Gap-down M2M</th>
                               </tr>
                       </thead>
                           <tbody>

<?php
         $date= date('Y-m-d');
         //$date='2016-07-01';
                 $prev_date = date('Y-m-d', strtotime($date .' -1 day'));
                 
                 
      //  $name= ['Jayesh','Nimisha','Pankaj','Ritesh','Sagar','Sandeep','Sahil','Swati','Navneet','Jignesh','Surya','Vineet','Rupak','Harsal','Nitin','Gaurav','sagar','Prabhat'];
    //   $full_name=['Jayesh Koladiya','Nimisha Bhagat','Pankaj Sojitra','Ritesh Vasoya','Sagar  Dhorajiya','Sandeep Vasoliya','Sahil Balar','Swati Patel','Navneet Tank','Jignesh Avaiya','Suraya Pratap','Vineet Jain','Rupak Shah'];
    //  $odin_code = ['ZZJ 221','ZZJ 218','ZZJ 124','ZZJ 220','ZZJ 355','ZZJ 333','ZZJ 264','ZZJ 84','ZZJ 158','ZZJ 334','ZZJ 217','ZZJ 211','ZZJ 70'];
       // $id=['J668','J665','J534','J673','J401','J795','J707','J618','J664','J801','J441','J678','J428','J000','J000','J000','J000','J000'];
//        $max=  mysqli_query($con,"SELECT Max(date) From `daily_m2m`");
//        echo $max;
       if(isset($_SESSION['leader']))
         { 
             header("location:Bliss_Daily_Data.php"); 
         }
         if(isset($_SESSION['admin']))
         { 
             header("location:Bliss_Daily_Data_table_admin.php"); 
         }           
    if(isset($_SESSION['user_ids']))
      {    
      $sql = "SELECT date,yesterdaym2m,todaym2m,theta,sheet,day_before_yesterday_m2m,current_margin,odin_code,Name,Id,Leader_Name,code,morning_attendance,position,ten_up,ten_down,stoploss FROM `daily_m2m`t inner join (
                    select max(date) as MaxDate
                    from `daily_m2m`
                ) tm on t.date = tm.MaxDate order by Leader_Name ASC , Name ASC"; 
        
        $query=mysqli_query($con, $sql);
        $total_yesterday = 0;
                $total_today = 0;
                $total_sheet = 0;
                $total_theta = 0;
                $total_day_before_yesterday=0;
                $total_current_margin=0;
                 $total_ten_up=0;
                 $total_ten_down=0;
        $count = 0;
         while($row=  mysqli_fetch_array($query))
            {
             if($date == $row[0])
             {
//                 $date1=$row[0];
//                 $yesterday[]=$row[1];
//                 $today[]=$row[2];
//                 $theta[]=$row[3];
//             $sheet[]=$row[4];
             
                $dailym2m_arr[$count][0]=$row[0]; //date
                $dailym2m_arr[$count][1]=$row[1]; //yesterday
                $dailym2m_arr[$count][2]=$row[2]; //today
                $dailym2m_arr[$count][3]=$row[3]; //theta
                $dailym2m_arr[$count][4]=$row[4]; //sheet
                $dailym2m_arr[$count][5]=$row[6]; //current margin
                $dailym2m_arr[$count][6]=$row[5]; //day before yesterday
                $dailym2m_arr[$count][7]=$row[7]; //odin
                $dailym2m_arr[$count][8]=$row[8];//name
                $dailym2m_arr[$count][9]=$row[11];//code
                  $dailym2m_arr[$count][11]=$row[9];//id
                 $dailym2m_arr[$count][12]=$row[10];//leader name
                 $dailym2m_arr[$count][13]=$row[12];//morning attendance
                 $dailym2m_arr[$count][14]=$row[13];//position
                   $dailym2m_arr[$count][15]=$row[14];//ten_up
                   $dailym2m_arr[$count][16]=$row[15];//ten_down
                  
           //  $day_before_yesterday[]=$row[5];
            // $current_margin[]=$row[6];
             $total_yesterday =$dailym2m_arr[$count][1]+ $total_yesterday;
             $total_today = $dailym2m_arr[$count][2]+ $total_today;
             $total_sheet = $dailym2m_arr[$count][4] + $total_sheet;
             $total_theta=$dailym2m_arr[$count][3] + $total_theta;
             $total_day_before_yesterday= $dailym2m_arr[$count][6] + $total_day_before_yesterday;
          //   if($count<18)
            // {
              $total_ten_up = $dailym2m_arr[$count][15] + $total_ten_up;
              $total_ten_down = $dailym2m_arr[$count][16] + $total_ten_down;
             $total_current_margin=$dailym2m_arr[$count][5]+ $total_current_margin;
         //    }
        
           //  echo $total_current_margin." ".$count."<br>";
           // $total_yesterday +=$yesterday[$count];
         }
         else 
             {
//             $yesterday[]=$row[4];
//             $day_before_yesterday[]=$row[1];
//               $today[]='';
//             $sheet[]='';
//              $theta[]='';
//             $current_margin[]=$row[6];
             
              $dailym2m_arr[$count][0]=$row[0]; //date
             $dailym2m_arr[$count][1]=$row[4];//yesterday
             $dailym2m_arr[$count][2]="";//today
              $dailym2m_arr[$count][3]="";//theta
             $dailym2m_arr[$count][4]="";//sheet
             $dailym2m_arr[$count][5]=$row[6]; //current margin
             //    $dailym2m_arr[$count][6]=$row[7]; //margin limit
             $dailym2m_arr[$count][6]=$row[1];//day before yesterday
             $dailym2m_arr[$count][7]=$row[7]; //odin
             $dailym2m_arr[$count][8] = $row[8];//name
              $dailym2m_arr[$count][9]=$row[11];//code
                $dailym2m_arr[$count][11]=$row[9];//id
                 $dailym2m_arr[$count][12]=$row[10];//leader name
                  $dailym2m_arr[$count][13]=$row[12];//morning attendance
                 $dailym2m_arr[$count][14]=$row[13];//position
                   $dailym2m_arr[$count][15]=$row[14];//ten_up
                   $dailym2m_arr[$count][16]=$row[15];//ten_down
             $total_yesterday =  $dailym2m_arr[$count][1] + $total_yesterday;
             $total_today = $dailym2m_arr[$count][2]+ $total_today;
             $total_sheet = $dailym2m_arr[$count][4] + $total_sheet;
              $total_day_before_yesterday= $dailym2m_arr[$count][6]+ $total_day_before_yesterday;
            //  if($count<18)
            // {
              
              $total_ten_up = $dailym2m_arr[$count][15] + $total_ten_up;
              $total_ten_down = $dailym2m_arr[$count][16] + $total_ten_down;
             $total_current_margin=$dailym2m_arr[$count][5] + $total_current_margin;
            // }
           
         //   echo $total_current_margin."<br>";
            }
             $dailym2m_arr[$count ][17]=$row[16];//stoploss
              $count++;
            // $count++;
            
        }
        //  $dailym2m_arr = subval_sort($dailym2m_arr,12);
      //   echo $total_yesterday;
         $name_arr = [];
                
                 
                // echo $prev_date;
              //   echo $date1;
               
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
//                 if(isset($_POST['enter']))
//                    {
//                     $to = 'paakashg@gmail.com';
//
//                        $subject = 'Website Change Request';
//
//                        //$headers = "From: " . strip_tags($_POST['req-email']) . "\r\n";
//                        $message = '<html><body>';
//                        $message = '<p>hello Aakash Gandhi</p>';
//                        $message = '</body></html>';
//                        mail($to, $subject, $message);
//                        echo 'message send';
//                 }
                   // header("Location:Bliss_daily_data_redirect.php");
      ?> 

                               <?php
                                for($i=0;$i<$count;$i++)
                                {
                                    if($i & 1)
                                    {
                                        $control_class = "control_color_1";
                                    }
                                     else {
                                         $control_class = "control_color_8";
                                     }
                                   if($dailym2m_arr[$i][13] == 'A' && $dailym2m_arr[$i][14] == 'Y')
                                   {
                                       
                                            $attendance_color = 'style="color: RED"';
                                   }
                                   Else{
                                       $attendance_color = 'style="color: white"';
                                   } 
                               ?>
                               <tr >
                                     <td><?php echo $i+1;//id ?></td>
                                       <td><?php echo $dailym2m_arr[$i][9]; ?></td>
                                       <td><?php echo $dailym2m_arr[$i][8]; ?></td>
                                       <td><?php echo $dailym2m_arr[$i][7]; ?></td>
                                        <td <?php echo $attendance_color; ?>><?php echo $dailym2m_arr[$i][13]; ?></td>
                                       <td <?php echo $attendance_color; ?>><?php echo $dailym2m_arr[$i][14]; ?></td>
                                       <td><?php echo $dailym2m_arr[$i][17]; ?></td>
                                       <td><label class="form-control <?php echo $control_class; ?>"><?php if(isset($dailym2m_arr[$i][5])) echo $dailym2m_arr[$i][5]; else echo ''; ?></label></td>
                                          <td style="color: rgb(132,194,37);  text-align: center; padding-top: 8px !important;"><?php if(isset($dailym2m_arr[$i][4])) echo $dailym2m_arr[$i][4]; else echo ''; ?></td>
                                      
                                       <td><label class="form-control <?php echo $control_class; ?>"><?php if(isset($dailym2m_arr[$i][1])) echo $dailym2m_arr[$i][1]; else echo ''; ?></label></td>
                                       <td><label class="form-control <?php echo $control_class; ?>"><?php if(isset($dailym2m_arr[$i][6])) echo $dailym2m_arr[$i][6]; else echo ''; ?></label></td>
                                         <td><label class="form-control <?php echo $control_class; ?>"><?php if(isset($dailym2m_arr[$i][2])) echo $dailym2m_arr[$i][2]; else echo ''; ?></label></td>
                                      
                                       <td ><label class="form-control <?php echo $control_class; ?>"><?php if(isset($dailym2m_arr[$i][3])) echo $dailym2m_arr[$i][3]; else echo "0"; ?></label></td>
                                        <td style="color: rgb(255,255,0);  text-align: center; padding-top: 8px !important;"><?php if(isset($dailym2m_arr[$i][15])) echo $dailym2m_arr[$i][15]; else echo ''; ?></td>
                                      <td style="color: rgb(255,255,0);  text-align: center; padding-top: 8px !important;"><?php if(isset($dailym2m_arr[$i][16])) echo $dailym2m_arr[$i][16]; else echo ''; ?></td>
                                      
                               </tr>
                              
                               <?php
                                }
                               ?>
                                <tr>
                                      <td colspan="7"><label>Total</label></td>
                                        <td style="color: rgb(132,194,37); text-align: center; "><?php  echo $total_current_margin; ?></td>
                                          <td style="color: rgb(132,194,37);  text-align: center; padding-top: 2px !important;"><?php  if($total_sheet == '0')echo '';else {echo $total_sheet;} ?></td>
                              
                                      <td style="color: rgb(132,194,37); text-align: center; "><?php  echo $total_yesterday; ?></td>
                                      <td style="color: rgb(132,194,37);  text-align: center;"><?php  echo $total_day_before_yesterday ?></td>
                                      <td style="color: rgb(132,194,37);  text-align: center;"><?php  if($total_today == '0')echo '';else {echo $total_today;} ?></td>
                                    
                                        <td style="color: rgb(132,194,37); text-align: center;"><?php  if($total_theta == '0')echo '';else {echo $total_theta;} ?></td>
                                           <td style="color: rgb(255,255,0);  text-align: center; padding-top: 2px !important;"><?php  if($total_ten_up == '0')echo '';else {echo $total_ten_up;} ?></td>
                                   <td style="color: rgb(255,255,0);  text-align: center; padding-top: 2px !important;"><?php  if($total_ten_down == '0')echo '';else {echo $total_ten_down;} ?></td>
                                   
                               
                                  
                                </tr>
<!--                                <tr>
                                    <input type="submit" name="enter" value="Submit" class="button btn btn_effect ">
                                </tr>-->
                                  
                                 
                       </tbody>
                       <?php
                             }
      else
      {
         echo " <div class='panel-heading'> You have no acccess
                
                    </div>";
      }
                             ?>
                   </table>
                        
                     </form>
                   </div>
               </div>
            
           </div>
           
 </div>   
                 <?php
                
 include ("./html/footer.html");
        ?>
               
                 
            
         
      
</body>
</html>



