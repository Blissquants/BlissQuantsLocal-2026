<!DOCTYPE html>
<!--
To change this license header, choose License Headers in Project Properties.
To change this template file, choose Tools | Templates
and open the template in the editor.
-->
 <?php
        include './header.php';
      ?> 
<html>
      <head>
        <title>Bliss Daily Data Login</title>   
            <link rel="stylesheet" type="text/css" href="DataTables-1.10.9/media/css/jquery.dataTables.css">
   <script type="text/javascript" language="javascript" src="js/jquery.js"></script>
   <script src="js/jquery-ui.js"></script>
    <script src="js/dateformat.js"></script>
    <script src="js/script.js"></script>
   
     
      <script type="text/javascript" language="javascript" src="DataTables-1.10.9/media/js/jquery.dataTables.js"></script>  
        
      <link rel="stylesheet" type="text/css" href="bootstrap-3.3.4-dist/css/custom.css">      
      
    <script  type="text/javascript" language="javascript">
        
     $(document).on('keypress', 'input,select', function (e) {
    if (e.which == 13) {
        e.preventDefault();
        // Get all focusable elements on the page
        var $canfocus = $(':focusable');
        var index = $canfocus.index(document.activeElement) + 1;
        if (index >= $canfocus.length) index = 0;
        $canfocus.eq(index).focus();
    }
    });
      // location.href = "www.yoursite.com";
    
                  function apply()
          {
            
               var username=document.getElementById("user").value;
              var password=document.getElementById("pass").value;
              
              if(username == "bliss" && password == "upload")
              {
                  location.href = "Bliss_upload_data.php";
              }
              else
              {
                  alert("Enter Corrent UserName OR Password");
              }
              //alert("aaa");
              
          }

    </script>
        <style>
    
         .tab-pane{
             background-color: transparent !important;             
         }
         
     
   .panel-body  li{
         margin-bottom: 2%;
     }
      .form-group{
        margin:1px;
      //  padding: 10px 20px;
       // height:30px;
    }
    .btn-lg{
        padding-left: 2px;
        font-weight: normal;
        font-size: 15px;
    }
    h3{
        margin-top: 0;
    }
    .form-horizontal{
       text-align: left;
    }
    
        
            

    .ticker {
        margin:20px;
         width: 300px;
	height: auto;
	//overflow: hidden;
	//border: 1px solid #DDD;
	//border-radius: 10px;
	box-shadow: 0px 0px 10px 1px ;
	background-color: transparent;
	text-align: left;
        padding-left:20px;
        padding-bottom:10px;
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
     width:60%;
     height:80%;
    left:0%;
  
 }
    
</style>   

    </head>
     <body>         
            <div class="row wrap">
                <div class="col-lg-2 col-md-2 col-sm-2">
                
                   <div class="navbar-header">
                        <button type="button" class="navbar-toggle  btn-lg" data-toggle="collapse" data-target=".bliss-data-menu">
                            <span class="title_all">Data-Menu</span><span class="glyphicon glyphicon-th"></span>
                        </button>
                    </div> 
                    <div class="navbar-collapse collapse bliss-data-menu">
                      <ul class="nav nav-stacked nav-pills">
                        <li ><a href="BlissEarnings.php">Companies' Result</a></li>
                        <!--   <li><a href="BlissEconomic.php"> BlissData-Economic</a></li>                        
                        <li><a href="BlissSpread.php"> Implied VolatilitySpread</a></li>
                        <li><a href="BlissVol.php"> Implied Volatility</a></li>-->
                        <li><a href="BlissEventCalendar.php"> Financial Calendar</a></li>
                        <li><a href="BlissIndiaVix.php">VIX</a></li>
                        <li><a href="BlissWorldIndex.php">  World Indices</a></li>      
                        <li><a href="Bliss_Fii_Dii_Data.php" >FII / DII Activities</a></li>
                        <li><a href="Bliss_upload_data_login.php"  class="active">Upload Data</a></li>
                    </ul>  
                        </div>
                 </div>
                
           <div class="col-lg-9 col-md-9 col-sm-9 text-center">   
               <div class="row title_all text-center">
              Daily M2M For Delta Hedgers 
               <span  class="small_font pull-right" id="earning_update"></span>
            </div>
                  <div class="row">
                    
                      
                      
                  
                   
                    <div class="col-lg-8">
                        <form class="form-horizontal ticker"  method="post" >
                               
                            <div class="form-group">
                           <label class="col-md-12 btn-lg text-center" id="login" >Login</label>
                         </div> 
                           <div class="form-group">
                              
                                <label class="col-md-4 btn-lg">UserName:-</label>
                                <div class="col-md-6">
                                    <input type="text" id="user" name="user" class="form-control" autofocus="">
                            </div> 
                          </div>
                            <div class="form-group">
                              
                                <label class="col-md-4 btn-lg">Password:-</label>
                                <div class="col-md-6">
                                    <input type="password" id="pass" name="pass" class="form-control" >
                            </div> 
                          </div>
                         
                               <div class="form-group">
                  
              <div class="col-md-10 text-right">
                     <button type="button" name="login" value="Log In" class="button btn btn_effect btn_lg" onclick="apply()">Log In</button>
                 
              </div>
            </div>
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



