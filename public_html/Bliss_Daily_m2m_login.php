<!DOCTYPE html>
<!--
To change this license header, choose License Headers in Project Properties.
To change this template file, choose Tools | Templates
and open the template in the editor.
-->
 <?php
        include './header.php';
        
        
//         if(isset($_POST['login']))
//          {
//             $username=$_POST['user'];
//             $password=$_POST['pass'];
//             if($username == "blissquants" && $password == "BlissDelta")
//             {
//                  header("Location:Bliss_Daily_Data_Table_Admin.php");
//                  exit;
//             }
//             else if($username == "bliss" && $password == "Bliss")
//             {
////                  header("Location:Bliss_Daily_Data_Table.php");
////                  exit;
//             }
//         }
        
        
        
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
              
              if(username == "bliss" && password == "Bliss$237")
              {
                  location.href = "Bliss_Daily_Data_Table_Admin.php";
              }
              else if(username == "bliss" && password == "Bliss")
              {
                  location.href = "Bliss_Daily_Data.php";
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
/*        margin-top: 50px;
        margin-bottom: 50px;
        margin-right: 0px;*/
        //margin-: 50px;
/*       display:inline-block;*/
        //margin-right: 10px;
        //font-family:'Open Sans','Verdana';
         //font-size: 15px;
}

    /*     .nav-tabs > li.active > a,
.nav-tabs > li.active > a:focus{
    background-color: transparent  !important;
    color: white;
}
.nav-tabs{
    border:none;
}*/




   
/*.btn-default:hover{
    background-color: #84C225 !important;
    color: black !important;  
}
.btn-default:active{
   background-color: #84C225 !important;
}*/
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
    .footer1{
    
   position: relative;
   padding-top: 500px;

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
      .footer1{
    
   position: relative;
   padding-top: 500px;

}      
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
           <div class="bliss-data-menu">
             
                <ul class="nav nav-stacked nav-pills">                  
                    <li><a  href="BlissIVHighLow.php" >Implied Volatality</a></li> 
                    <li><a href="get_collar.php">Live Strategy</a></li>
                    <li><a  href="Bliss_Daily_Data_Display.php">Daily M2M</a></li>
                    <li><a href="Imbalance_vol_spread.php" class="active">Extra</a></li>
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



