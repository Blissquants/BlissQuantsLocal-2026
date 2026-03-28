   <!doctype html>
<?php
include("header.php"); 
if (isset($_SESSION['leader'])) {
    $leader_logged = $_SESSION['leader'];
    IF ($leader_logged == 'Admin') {

        require 'db_connect.php';
mysqli_set_charset($con,'utf8');
          // Check connection
                
                    
            
   ?>
          
<html>
  <head>
    <title>Bliss Trend</title>   
      <link rel="stylesheet" type="text/css" href="DataTables-1.10.9/media/css/jquery.dataTables.css">
   <script type="text/javascript" language="javascript" src="js/jquery.js"></script>
   <script src="js/jquery-ui.js"></script>
    <script src="js/dateformat.js"></script>
    <script src="js/script.js"></script>
   
     
      <script type="text/javascript" language="javascript" src="DataTables-1.10.9/media/js/jquery.dataTables.js"></script>  
        
    <link rel="stylesheet" type="text/css" href="bootstrap-3.3.4-dist/css/custom.css">      
    <style>
       .table>tbody>tr>th, .table>tbody>tr>td { 
      
        color: white;
        
        border-top: none !important; 
        width:5%;
    
        font-size: 15px;
         padding-bottom: 0px;
         padding-top: 1px;
          text-align: left;
    }
  .table-striped>tbody>tr:last-child>td, 
.table-striped>tbody>tr:last-child>th {
   background-color: rgb(58, 53, 49);
  
   font-size: 13px;
   color: black;
   text-align: center;
   padding: 2px;
     padding-bottom: 0px;
         padding-top: 1px;
   white-space:nowrap;/*width according to table content*/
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
         height:25px;
            text-align: center;
           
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
    <script>
        function validate() {
                var value = document.getElementById('foo').value;
                if(!value.match(/\w+\s\w+\s\w+/)) {
                    alert("invalid");
                    return;
                }
                alert("ok");
            }
        </script>
  </head>
  
  <body>       
  <div class="row  wrap">
          <?php  include("./ADMIN/Left_admin_tab.php"); ?>
      
  <div class="col-lg-10 col-md-10 col-sm-10 ">
      <div class="title_all text-center "  <span style="padding-right: 30px"> BlissTrend  </span>   <small style="color:white">We provide stock target and stop loss guidance</small>
       <div class="pull-right"><?php
          
           /* $file_path3 = "//192.168.119.24/tempBliss_192.168.105.174_spider/blisstrend";
 $files1 = scandir($file_path3);
 $file_path2 = "//192.168.119.24/tempBliss_192.168.105.174_spider/blisstrend/".$files1[2];
              if (file_exists($file_path2)) {
                  date_default_timezone_set('Asia/Kolkata');
                  echo "Last updated : " . date ("d M Y|h:iA", filemtime($file_path2));
              }*/
              ?>   
        </div>
          
        
      </div>
      <div>
            <form class="form-horizontal" action="fund_product_connect.php" method="post" >
           <table  class="table table-striped">
          <thead>
               <tr class="BlissColor" >                
                    <td class="tr1" align="center">Account </td>
                    <td class="tr1" style="width: 120px" align="left">Product</td>
                    <td class="tr1" style="width: 80px" align="center">Cash</td>
                     <td class="tr1" style="width: 80px" align="center">Holding</td>
                    <td class="tr1" style="width: 80px" align="center">Coll</td>
                    <td class="tr1" style="width: 80px" align="center">M_used</td>
                     <td class="tr1" style="width : 80px " align="center">M_Avbl</td>
                        <td class="tr1" style="width: 100px" align="center">M2M</td>
                    <td  class="tr1" style="width: auto" align="center">Position
                        <br> Scrip | "FO" | Price | Lot Size <br> Scrp | C/P | Qty | Op | Fut | Vol | Days
                    </td>
                    <!--<td  class="tr1" style="width: auto" align="center">Date </td>-->
                    
                </tr> 
                <?php
                    $sql = "SELECT * FROM `bliss_fund_product` WHERE SERIAL < 5 or SERIAL = 200 order by SERIAL ASC";
                  $result=mysqli_query($con,$sql); //excute query        
            $n=mysqli_num_rows($result); // give number of rows   
                if($n>0)
                {$i = 0;
                    while($row=mysqli_fetch_row($result)) //fetch row one by one in loop
                    {
                      /*  $account_arr[$i][2]= $row[2];
                        $account_arr[$i][3]= $row[3];
                        $account_arr[$i][4]= $row[4];
                        $account_arr[$i][5]= $row[5];
                        $account_arr[$i][6]= $row[6];
                        $account_arr[$i][7]= $row[7];
                        $account_arr[$i][8]= $row[8];
                        $account_arr[$i][9]= $row[9];*/
                        
                                    if($i & 1)
                                    {
                                        $control_class = "control_color_1";
                                    }
                                     else {
                                         $control_class = "control_color_8";
                                     }
                        IF($row[2] != 'REMARK'){
                        echo "
                            <tr >                
                    
                            <td >".$row[2]."</td>
                            <td ><input type='text' size='8'  name='".$row[2]."product' class='form-control ".$control_class."' value=".$row[3]."></td>

                             <td><input type='text' size='8'  name='".$row[2]."cash' class='form-control ".$control_class."' style='text-align:right' value=".$row[4]."></td>
                                 <td><input type='text' size='8'  name='".$row[2]."holding' class='form-control ".$control_class."' style='text-align:right' value=".$row[5]."></td>
                             <td><input type='text' size='8'  name='".$row[2]."mas' class='form-control ".$control_class."' style='text-align:right' value=".$row[6]."></td>
                             <td><input type='text' size='8' name='".$row[2]."margin' class='form-control ".$control_class."' style='text-align:right' value=".$row[7]."></td>
                                <td ><input type='text'  size='14' name='".$row[2]."m_avail' class='form-control ".$control_class."' style='text-align:right'  value=".$row[8]."></td>                   
                                                          
                                <td ><input type='text'  size='14' name='".$row[2]."m2m' class='form-control ".$control_class."' style='text-align:right'  value=".$row[9]."></td>                   
                             <td><textarea cols='40' name='".$row[2]."position'  class='form-control ".$control_class."' style='height: 100px' >".$row[10]."</textarea></td>
                          <!--   <td>".$row[9]."</td> -->
                             </tr>
                             ";
                             }
                             ELSE
                             {echo "
                                 <tr >                
                    
                            <td >".$row[2]."</td>
                            <td COLSPAN='7'><textarea cols='40' name='remark' class='form-control ".$control_class."' >".$row[10]."</textarea></td>
                          
                             </tr>
                             ";}
                        $i++;

                    }
                }
            
                ?>
                   <tr>

                        <td colspan="5"> <button type="submit"  value="Submit" class="button btn btn_effect btn_lg">Submit</button></td>
                         <td colspan="6"> <button type="" name="enter" value="Submit" class="button btn btn_effect btn_lg">Email</button></td>
                  </tr>
                  
          </thead>
       </table>  
               
                </form>
      </div>
     
                              
          
  
         
        
     </div>
  <div class="col-lg-2 ">  </div>
</div>
<?php
  }}
         else{
             echo "Contact Administration";
         }
include("html/footer.html");
?>
       
  </body>
</html>

