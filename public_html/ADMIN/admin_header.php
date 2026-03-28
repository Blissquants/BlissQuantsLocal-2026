<?php
session_start();
$_SERVER['REQUEST_URI'] = "http://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
date_default_timezone_set('Asia/Kolkata');
?>


<html>
    <head>
        <title> BlissQuants - Delta Hedging </title> <!--| Fund Management--> <!-- For title of BlissQuants-->

        <meta http-equiv="Content-Type" content="text/html;charset=UTF-8" /> 
        <meta http-equiv="X-UA-Compatible" content="IE=9" /> 
        <link rel="shortcut icon" href="bliss_icon.ico" > <!-- Link for Bliss icon-->
        <link href='https://fonts.googleapis.com/css?family=Open+Sans' rel='stylesheet' type='text/css'><!--for open seance font--> 
        <script src="../js/jquery-1.9.1.js"></script> <!-- for changing scripts(slides)--> 
       <!--   <script src="js/jquery-ui.js"></script>--
        <link href="bootstrap-3.3.4-dist/css/agency.min.css" rel="stylesheet">-->

        <link rel="stylesheet" type="text/css" href="../bootstrap-3.3.4-dist/css/bootstrap.min.css" />
        <script src="../bootstrap-3.3.4-dist/js/bootstrap.min.js"></script>

        <link href="../font-awesome-4.4.0/css/font-awesome.min.css" rel="stylesheet"><!-- this link for a designing font on down-right side--> 

        <script src="../bootstrap_helper/js/bootstrap-formhelpers-countries.js"></script>
        <link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
        <link rel="stylesheet" href="/resources/demos/style.css">


<script src="../bootstrap-validator-master/dist/validator.js"></script>

        <link rel="stylesheet" type="text/css" href="../bootstrap-3.3.4-dist/css/custom.css" />
        <!-- Load SCRIPT.JS which will create datepicker for input field -->
        <!--[if lte IE 9]>
           <link rel="stylesheet" type="text/css" href="html5shiv-master/html5shiv-master/dist/html5shiv-printshiv.js" />
           <link rel="stylesheet" type="text/css" href="Respond-master/dest/respond.min.js" />
      
            <![endif]-->

        <script>
            $(document).ready(function () {
                $('#login-modal').on('shown.bs.modal', function () {
                    $('#logintext').focus();
                });
            });

            function cForm()
            {
                if (document.register.pw1.value != document.register.pw2.value)
                {
                    alert("password and retype password should be same :");
                    document.register.pw1.focus();
                    return false;
                }
                if (document.register.pw1.value.length < 6)
                {
                    alert("Password too short! It should be greater  than 5");
                    document.register.pw1.focus();
                    return false;
                }

                var patt1 = /[0-9]/;

                if (!patt1.test(document.register.pw1.value))
                {
                    alert("Password must include at least one number!");
                    document.register.pw1.focus();
                    return false;
                }

                var patt2 = /[a-z]/;
                ;

                if (!patt2.test(document.register.pw1.value))
                {
                    alert("Password must include at least one lowercase letter!");
                    document.register.pw1.focus();
                    return false;
                }

                var patt3 = /[A-Z]/;
                ;

                if (!patt3.test(document.register.pw1.value))
                {
                    alert("Password must include at least one Uppercase letter!");
                    document.register.pw1.focus();
                    return false;
                }



                // var patt4 = /^[!@#$%\^&*)(+=._-*$]/;
                var patt4 = /[!@%~?:#$%^&*()=+'"<>_]/;
                if (!patt4.test(document.register.pw1.value))
                {
                    alert("Password must include at least one Special Character!");
                    document.register.pw1.focus();
                    return false;
                }


            }


            function password_strength(password, strlen) {
                //SEARCHES FOR EACH OF THESE PATTERNS FOR VARIETY 
                var lo = /[a-z]+/g;
                var up = /[A-Z]+/g;
                var num = /[0-9]+/g;
                var sym = /[^A-Za-z0-9]+/g;
                //BLANK UNTIL COUNTS VARIETY AND SYMBOLS (DO NOT REMOVE) 
                var variety = 0;
                var symbols = 0;
                //var grade = " 6 to 25 characters";

                if (strlen >= 1 && strlen <= 25) {
                    if (password.match(lo)) {
                        variety++;
                    }
                    if (password.match(up)) {
                        variety = variety + 2;
                    }
                    if (password.match(num)) {
                        variety = variety + 2;
                    }
                    if (password.match(sym)) {
                        variety = variety + 3;
                    }


                    //COUNTS SYMBOLS, USED FOR EXTRA POINTS 
                    for (i = 0; i < strlen; i++) {
                        if (password.substr(i, 1).match(sym)) {
                            symbols++;
                        }
                    }

                    var score = strlen; //POINT GIVEN FOR EVERY CHARACTER
                    //IF THERE ARE 3 VARIETIES, 1.5 FOR EACH & 2 FOR EACH SYMBOL 
                    if (variety == 2) {
                        score += (variety * 1.5) + (symbols * 2);
                    }
                    //IF THERE ARE >=3 VARIETIES, 1.5 FOR EACH & 3 FOR EACH SYMBOL
                    //BUT, IF <= 8 CHARS, ONLY 2 GIVEN FOR EACH SYMBOL 
                    if (variety >= 3) {
                        if (strlen >= 8) {
                            score += (variety * 1.5) + (symbols * 3);
                        } else {
                            score += (variety * 1.5) + (symbols * 2);
                        }
                    }
                    var scale = 25; //MEASURES OUT OF 25 PTS, MAY BE MORE FOR SUPERSTRONG PASSWORDS
                    var percent = (score / scale) * 100; //GETS PERCENT OF THE SCALE
                    //MAY BE > 100%, THEREFORE SCALES BACK TO 100 FOR CSS PURPOSES 
                    if (percent > 100) {
                        percent = 100;
                    }
                    //WIDTH OF THE BAR 
                    var bar = $(".circle").width();
                    //WIDTH OF SHADED AREA 
                    var shade = (percent * bar) / 100;
                    var shade2 = (percent * $(".circle").height()) / 100;

                    //GRADING JUDGMENTS & SHADE BG COLOR 
                    if (percent == 0) {
                        var grade = "";
                        var bg = "#ffffff";
                    }
                    if (percent < 50) {
                        var grade = "Weak";
                        var bg = "#e8f900";
                    }
                    if (percent >= 50 && percent < 70) {
                        var grade = "Fair";
                        var bg = "#54ffff";
                    }
                    if (percent >= 70 && percent < 85) {
                        var grade = "Good";
                        var bg = "#32baed";
                    }
                    if (percent >= 85) {
                        var grade = "Strong";
                        var bg = "#12495d";
                    }
                    if (percent > 99) {
                        var grade = "Strong+";
                        var bg = "#ff0000";
                    }
                    //CHANGES COLOR & WIDTH OF SHADED AREA 
                    $("#score").css({"background": bg, "width": shade + "px", "height": shade2 + "px"});
                    $("#grade").html(grade);
                } else
                {
                    var grade = " ";
                    $("#score").css({"background": "#ffffff", "width": "0px"});
                    // var grade = "min 6 characters"
                    $("#grade").html(grade);

                }
                /* */
            }

        </script>
        <style>

            #flag{
                color: #000;
            }
            .ui-datepicker {
                background: #474545;

                color: #ff0000;
                width: 25%;
                height: 40%;
                font: Euromode;
                position: relative;
                z-index:1050 !important;

            }
            /*UI for selected date*/
            .ui-datepicker-calendar .ui-state-active {  
                background: #84C225; 
                display: none;
            }  
            /* UI for header*/
            .ui-datepicker-header {  
                font: Euromode;
                color: #FFFFFF;  
                font-weight: bold;  
                background:#4f4d4d;
                color: #84C225;

            } 
            /*UI for DAY name*/
            .ui-datepicker th {  

                color: #84C225;  
                background: #1a1919;
                font: Euromode;

            }  

            .circle {

                width: 100%;
                height: 40px;
                background: #ffffff;

            }
            #bar {
                background: #ffffff;
                border: 20px rgb(58, 53, 49);
                height: 100%;
                width: 100%;
                content: " ";
            }
            #score {
                height: 8px;
                width: 0;

            }
            #grade{
                font-size: 10px;
                width : 25px;
                color:black;
            }


            .form-signin
            {
                /*  //  max-width: 330px;*/
                padding: 15px;
                margin: 0 auto;
            }
            .form-signin .form-signin-heading, .form-signin .checkbox
            {
                margin-bottom: 10px;
            }
            .form-signin .checkbox
            {
                font-weight: normal;
            }
            .form-signin .form-control
            {
                position: relative;
                font-size: 16px;
                height: auto;
                padding: 10px;
                -webkit-box-sizing: border-box;
                -moz-box-sizing: border-box;
                box-sizing: border-box;
            }
            .form-signin .form-control:focus
            {
                z-index: 2;
            }
            .form-signin input[type="text"]
            {
                margin-bottom: -1px;
                border-bottom-left-radius: 0;
                border-bottom-right-radius: 0;
            }
            .form-signin input[type="password"]
            {
                margin-bottom: 0px;
                border-top-left-radius: 0;
                border-top-right-radius: 0;
            }
            #date-picker{
                z-index: 200;
            }
            .account-wall
            {
                margin-top: 5px;
                padding: 5px 0px 5px 0px;
                background-color: rgb(58,53,49);;
                -moz-box-shadow: 0 0 24px rgba(0, 0, 0, 0.8);
                -webkit-box-shadow: 0 0 24px rgba(0, 0, 0, 0.8);
                box-shadow: 0 0 24px rgba(0, 0, 0, 0.8);
            }
            .login-title
            {
                color: rgb(132,194,37);
                font-size: 18px;
                font-weight: 400;
                display: block;
            }
            .profile-img
            {
                width: 96px;
                height: 116px;
                margin: 0 auto 10px;
                display: block;
                -moz-border-radius: 50%;
                -webkit-border-radius: 50%;
                border-radius: 50%;
            }
            .need-help
            {
                margin-top: 10px;
            }
            .new-account
            {
                display: block;
                margin-top: 10px;
            }
            .btn-block{
                background-color: rgb(132,194,37);;
                background: linear-gradient(rgb(132,194,37), rgb(100,130,9));
                color: black;
                -moz-box-shadow: 0 0 24px rgba(0, 0, 0, 0.8);
                -webkit-box-shadow: 0 0 24px rgba(0, 0, 0, 0.8);
                box-shadow: 0 0 24px rgba(0, 0, 0, 0.8);
            }
            .dropdown-menu{
                padding: 0;
                width:100px;
            }
            .omb_btn-facebook {background: #3b5998;}
            .omb_btn-twitter {background: #00aced;}
            .omb_btn-google {background: #c32f10;}
            .modal-dialog{
                width:50%;
            }
        </style>
    </style>
</head>

<body>

    <div class="navbar navbar-default navbar-fixed-top" role="navigation"> <!--This navbar class use for create navigation bar From bootstramp    -->
        <div class="navbar-header">
            <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse"><!-- for button pattorn -->
                <span class="sr-only"> Toggle Navigation</span> 
                <span class="icon-bar"></span> <!-- for icon of button -->
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>        
            </button> <!-- button over -->
            <a href="index.php">  <img class="navbar-brand" src="../BlissQuantsTM.jpg" alt="Bliss Image"></a> <!-- for link and image -->
        </div> 
        <div class="navbar-collapse collapse"> <!-- this is a unordered list class --> 
            <ul class="navbar-nav nav">    <!-- unordered list class-->          
                <li><a href="index.php" >Home</a></li> <!-- this is Header list Option (1)Home --> 
                <li class="dropdown"><a href="BlissDeltaData.php" >Option Data</a> <!-- This is Header list option(2)Option data and its class is dropdown --> 

                    <ul class="dropdown-menu"> <!-- this is unordered list of dropdown menu class for Option data-->


                        <li><a  href="BlissIVHighLow.php" >Implied Volatality</a></li>                                            


                        <li><a href="get_collar.php">Live Strategy</a></li><!--This is Live Collar option in option data  -->
                        <li><a  href="Bliss_Daily_Data_Display.php">Daily M2M </a></li><!-- this is Daily M2M option in option data-->
                        <li><a  href="BlissGetBoxSpread.php" >Box Spread</a></li> <!--this is Implied Volatility option in Option data-->
                        <li><a  href="BlissIVHighLow.php" >Extra</a></li> <!--this is Implied Volatility option in Option data-->


                    </ul>
                </li>
                <li class="dropdown"><a href="BlissDelta.php" >Macro Data</a><!--This is Header list option (3)Macro Data and there are use of Dropdown class  -->

                    <ul class="dropdown-menu"><!-- this is unordered list of dropdown menu class for Macro data-->
                        <li><a  href="BlissEarnings.php" >Companies' Result</a></li><!--This is Companies Result option in Macro data    -->
                        <!--                    <li><a  href="BlissVol.php" >Implied Volatility </a></li> -->

                        <li><a  href="BlissEventCalendar.php" >Financial Calendar</a></li> <!-- this is Financial Calendar option in Macro data-->                       
                        <li><a  href="BlissIndiaVix.php">VIX</a></li><!--This is Vix option in Macro data  -->
                        <li><a  href="BlissWorldIndex.php">World Indices</a></li><!--This is World Indices option in Macro data  -->
                        <li><a href="Bliss_Fii_Dii_Data.php">FII / DII Activities</a></li> <!--This is FII / DII Activities option in Macro data  -->
                    </ul>
                </li>
                <li class="dropdown"><a href="BlissProducts.php" >Products</a><!--This is Header list option (4)Products there are use of dropdown class  -->

                    <ul class="dropdown-menu"> <!--This is unordered list of dropdown menu class of Products   -->                                               
                        <li><a  href="BlissCalc_Alpha35.xls">BlissCalc</a></li><!--This is BlissCalc option in Products  -->
                        <li><a  href="TT.rar">Typing Tutor</a></li><!--This is Typing Tutor option in Products  -->
                        <!--<li><a  href="blissdeskvol.php">BlissVol</a></li>--> <!--this is link for TT  -->
                    </ul>
                </li>

                <li class="dropdown"><a href="BlissServices.php" >Services</a><!--This is Header list option (5)Services there are use of dropdown class  -->
                    <ul class="dropdown-menu"><!--This is Unordered list of dropdown menu class of Services   -->   
                        <li><a href="BlissCoach.php">BlissDelta</a></li> <!--This is BlissDelta option in Services  -->
                        <li><a href="BlissInvestment.php">BlissFund</a></li>  <!--This is BlissFund option in Services  -->
                        <li><a href="BlissCall.php">BlissCall</a></li><!--this is Blisscall option in Services  -->


                        <li><a href="BlissKB.php">BlissBlog</a></li> <!--This is BlissBlog option in Services  -->

                        <li><a href="BlissFAQ.php">FAQ</a></li>  <!--This is FAQ option in Services  -->
                    </ul>
                </li>               
                <li class="dropdown"><a href="BlissAboutUs.php#collapseOne">About</a><!--This is Header list option (6)About there are use of dropdown clas  -->
                    <ul class="dropdown-menu"><!--This is Unordered list of dropdown menu class of About  -->   
                        <li><a href="BlissAboutUs.php#collapseOne" onclick="location.reload();">Company</a></li><!--this is Company option in About  -->
                        <li><a href="BlissPeople.php">Team</a></li><!--This is Team option in About  -->  
                        <li><a href="BlissAboutUs.php#collapseThree" onclick="location.reload();">Career</a></li><!--This is Career option in About  -->

                        <li><a href="BlissAboutUs.php#collapseFive" onclick="location.reload();">ContactUs</a></li> <!-- THis is Contact us option in About-->  
                    </ul>
                </li> 
                <?php if (!isset($_SESSION['user_id'])) {
                    ?>     
                    <li id="signInDropdown" class="dropdown navbar-right">                        
                        <a href="#" data-toggle="modal" data-target="#Register-modal">Register</a>  

                    </li>
                    <li  class="dropdown navbar-right">

                        <a href="#" data-toggle="modal" data-target="#login-modal">Login</a>  


                    </li>


                <?php
                } else {
                    ?> 
                    <li  class="dropdown navbar-right"><a>
                            <?php
                            if (isset($_SESSION['leader'])) {
                                echo "" . $_SESSION['leader'];
                            } else if (isset($_SESSION['admin'])) {
                                echo "" . $_SESSION['admin'];
                            } else {
                                echo "" . $_SESSION['user_id'];
                            }
                            ?></a></li>
                    <li  class="dropdown navbar-right">
                        <a href=""><span class="glyphicon glyphicon-chevron-down"></span></a>
                        <ul class="dropdown-menu"><!--This is Unordered list of dropdown menu class of About  -->
                            <li class="text-right"> <a href="#" data-toggle="modal" data-target="#change-modal">Change Password</a></li>
                            <li class="text-right"><a href='logout.php'>Logout</a></li>

                        </ul>
                    </li>

<?php }
?>  
            </ul>    


        </div>    

    </div>
     <div class="modal fade" id="login-modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
        <div class="modal-header">
            <h3 class='text-center'>Login to Bliss Account</h3>
        </div>
        <div class="modal-dialog" style="width: 30%">

            <div class="account-wall">
                <img class="profile-img" src="images/bliss_tree_transpraent.gif"
                     alt="">
                <form class="form-signin" name="login" method="post" action="register_connect.php">
                    <input type="text" name="em" class="form-control" placeholder="Email Or Username" id="logintext" required autofocus><br>



                    <input type="password" name="pw1" class="form-control" placeholder="Password" required><br>
                    <button class="btn btn-lg btn-block" type="submit">
                        Sign in</button>
                    <button class="btn btn-lg btn-block" type="submit" name="forget" onclick="window.location = 'forget_password.php'">forget password</button>
                  
                </form>
            </div>
        </div>
    </div>
    <div class="modal fade" id="Register-modal"  tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
        <div class="modal-header">
            <h3 class='text-center'>Register to Bliss Account</h3>
        </div>
        <div class="modal-dialog">

            <div class="account-wall">

                <!--     <div class="col-xs-4 col-sm-2 col-lg-8 col-md-offset-2 text-center">
                      
                                 <a href="#" class=" btn-lg btn-block omb_btn-facebook">
                                         <i class="fa fa-facebook visible-xs"></i>
                                         <span class="hidden-xs">Register with Facebook</span>
                                 </a>
                         </div>
                         

            <br>
            <br> 
                 <P> OR </p>-->
                <form name="register" action="register_connect.php" data-toggle="validator" role="form" method="post" class="form-signin text-center" >
                    <div class="row">
                        
                        <div class="col-xs-6 col-sm-6 col-lg-6 form-group">
                            <input   class="form-control"   name="name" id="inputName" placeholder="Enter your Full Name" required> 
                             
                        </div>
                             
                       
                        
                        <div class="col-xs-6 col-sm-6 col-lg-6 form-group"> 
                            <input type="text" class="form-control"   name="mobile" id="UserMobile" minlength="10" data-error="please insert valid number"  required>
                             <div class="help-block with-errors"></div>
                        </div>
                        
                      
                    </div> 
                     <br>
                    <div class="row ">

                        <div class="col-xs-6 col-sm-6 col-lg-6 form-group"> 
                            <input type="email" class="form-control" name="em" id="inputEmail" placeholder="Email"  data-error="that email address is invalid" required>
                            <div class="help-block with-errors"></div>
                        </div>
                        <div class="col-xs-6 col-sm-6 col-lg-6 form-group"> 
                            <input  class="form-control"   name="company"  placeholder="Company" required>
                        </div>
                    </div>
                    <br>
                    <div class="row">
                        <div class="col-xs-6 col-sm-6 col-lg-6 ">
                            <div class="col-lg-12  form-group" style='padding: 0'><input type="password"  data-minlength="6" id="inputPassword" class="form-control"   name="pw1"  placeholder="Password"> 
                                <!--    </div><div class="col-lg-2" style='padding: 3px'> <div class="circle"><div id="score"></div><div id="grade">strength</div> </div> 
                                -->
                                <div class="help-block">Minimum of 6 characters</div>
                            </div>   
                        </div>
                        <div class="col-xs-6 col-sm-6 col-lg-6  form-group"> 
                            <input type="password" class="form-control"  name="pw2" id="inputPasswordConfirm" data-match="#inputPassword" data-match-error="Whoops, these don't match"  placeholder="Confirm your Password" required/>
                             <div class="help-block with-errors"></div>
                        </div>
                    </div> 
                    <br>
                    <div class="row form-group">
                        <div class="col-xs-6 col-sm-6 col-lg-6  form-group">
                            <select name="countries" class="form-control" id="countries" >
                                <option value='ad' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag ad" data-title="Andorra">Andorra</option>
                                <option value='ae' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag ae" data-title="United Arab Emirates">United Arab Emirates</option>
                                <option value='af' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag af" data-title="Afghanistan">Afghanistan</option>
                                <option value='ag' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag ag" data-title="Antigua and Barbuda">Antigua and Barbuda</option>
                                <option value='ai' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag ai" data-title="Anguilla">Anguilla</option>
                                <option value='al' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag al" data-title="Albania">Albania</option>
                                <option value='am' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag am" data-title="Armenia">Armenia</option>
                                <option value='an' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag an" data-title="Netherlands Antilles">Netherlands Antilles</option>
                                <option value='ao' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag ao" data-title="Angola">Angola</option>
                                <option value='aq' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag aq" data-title="Antarctica">Antarctica</option>
                                <option value='ar' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag ar" data-title="Argentina">Argentina</option>
                                <option value='as' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag as" data-title="American Samoa">American Samoa</option>
                                <option value='at' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag at" data-title="Austria">Austria</option>
                                <option value='au' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag au" data-title="Australia">Australia</option>
                                <option value='aw' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag aw" data-title="Aruba">Aruba</option>
                                <option value='ax' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag ax" data-title="Aland Islands">Aland Islands</option>
                                <option value='az' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag az" data-title="Azerbaijan">Azerbaijan</option>
                                <option value='ba' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag ba" data-title="Bosnia and Herzegovina">Bosnia and Herzegovina</option>
                                <option value='bb' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag bb" data-title="Barbados">Barbados</option>
                                <option value='bd' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag bd" data-title="Bangladesh">Bangladesh</option>
                                <option value='be' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag be" data-title="Belgium">Belgium</option>
                                <option value='bf' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag bf" data-title="Burkina Faso">Burkina Faso</option>
                                <option value='bg' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag bg" data-title="Bulgaria">Bulgaria</option>
                                <option value='bh' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag bh" data-title="Bahrain">Bahrain</option>
                                <option value='bi' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag bi" data-title="Burundi">Burundi</option>
                                <option value='bj' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag bj" data-title="Benin">Benin</option>
                                <option value='bm' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag bm" data-title="Bermuda">Bermuda</option>
                                <option value='bn' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag bn" data-title="Brunei Darussalam">Brunei Darussalam</option>
                                <option value='bo' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag bo" data-title="Bolivia">Bolivia</option>
                                <option value='br' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag br" data-title="Brazil">Brazil</option>
                                <option value='bs' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag bs" data-title="Bahamas">Bahamas</option>
                                <option value='bt' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag bt" data-title="Bhutan">Bhutan</option>
                                <option value='bv' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag bv" data-title="Bouvet Island">Bouvet Island</option>
                                <option value='bw' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag bw" data-title="Botswana">Botswana</option>
                                <option value='by' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag by" data-title="Belarus">Belarus</option>
                                <option value='bz' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag bz" data-title="Belize">Belize</option>
                                <option value='ca' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag ca" data-title="Canada">Canada</option>
                                <option value='cc' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag cc" data-title="Cocos (Keeling) Islands">Cocos (Keeling) Islands</option>
                                <option value='cd' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag cd" data-title="Democratic Republic of the Congo">Democratic Republic of the Congo</option>
                                <option value='cf' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag cf" data-title="Central African Republic">Central African Republic</option>
                                <option value='cg' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag cg" data-title="Congo">Congo</option>
                                <option value='ch' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag ch" data-title="Switzerland">Switzerland</option>
                                <option value='ci' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag ci" data-title="Cote D'Ivoire (Ivory Coast)">Cote D'Ivoire (Ivory Coast)</option>
                                <option value='ck' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag ck" data-title="Cook Islands">Cook Islands</option>
                                <option value='cl' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag cl" data-title="Chile">Chile</option>
                                <option value='cm' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag cm" data-title="Cameroon">Cameroon</option>
                                <option value='cn' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag cn" data-title="China">China</option>
                                <option value='co' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag co" data-title="Colombia">Colombia</option>
                                <option value='cr' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag cr" data-title="Costa Rica">Costa Rica</option>
                                <option value='cs' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag cs" data-title="Serbia and Montenegro">Serbia and Montenegro</option>
                                <option value='cu' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag cu" data-title="Cuba">Cuba</option>
                                <option value='cv' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag cv" data-title="Cape Verde">Cape Verde</option>
                                <option value='cx' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag cx" data-title="Christmas Island">Christmas Island</option>
                                <option value='cy' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag cy" data-title="Cyprus">Cyprus</option>
                                <option value='cz' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag cz" data-title="Czech Republic">Czech Republic</option>
                                <option value='de' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag de" data-title="Germany">Germany</option>
                                <option value='dj' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag dj" data-title="Djibouti">Djibouti</option>
                                <option value='dk' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag dk" data-title="Denmark">Denmark</option>
                                <option value='dm' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag dm" data-title="Dominica">Dominica</option>
                                <option value='do' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag do" data-title="Dominican Republic">Dominican Republic</option>
                                <option value='dz' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag dz" data-title="Algeria">Algeria</option>
                                <option value='ec' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag ec" data-title="Ecuador">Ecuador</option>
                                <option value='ee' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag ee" data-title="Estonia">Estonia</option>
                                <option value='eg' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag eg" data-title="Egypt">Egypt</option>
                                <option value='eh' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag eh" data-title="Western Sahara">Western Sahara</option>
                                <option value='er' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag er" data-title="Eritrea">Eritrea</option>
                                <option value='es' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag es" data-title="Spain">Spain</option>
                                <option value='et' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag et" data-title="Ethiopia">Ethiopia</option>
                                <option value='fi' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag fi" data-title="Finland">Finland</option>
                                <option value='fj' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag fj" data-title="Fiji">Fiji</option>
                                <option value='fk' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag fk" data-title="Falkland Islands (Malvinas)">Falkland Islands (Malvinas)</option>
                                <option value='fm' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag fm" data-title="Federated States of Micronesia">Federated States of Micronesia</option>
                                <option value='fo' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag fo" data-title="Faroe Islands">Faroe Islands</option>
                                <option value='fr' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag fr" data-title="France">France</option>
                                <option value='fx' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag fx" data-title="France, Metropolitan">France, Metropolitan</option>
                                <option value='ga' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag ga" data-title="Gabon">Gabon</option>
                                <option value='gb' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag gb" data-title="Great Britain (UK)">Great Britain (UK)</option>
                                <option value='gd' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag gd" data-title="Grenada">Grenada</option>
                                <option value='ge' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag ge" data-title="Georgia">Georgia</option>
                                <option value='gf' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag gf" data-title="French Guiana">French Guiana</option>
                                <option value='gh' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag gh" data-title="Ghana">Ghana</option>
                                <option value='gi' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag gi" data-title="Gibraltar">Gibraltar</option>
                                <option value='gl' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag gl" data-title="Greenland">Greenland</option>
                                <option value='gm' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag gm" data-title="Gambia">Gambia</option>
                                <option value='gn' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag gn" data-title="Guinea">Guinea</option>
                                <option value='gp' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag gp" data-title="Guadeloupe">Guadeloupe</option>
                                <option value='gq' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag gq" data-title="Equatorial Guinea">Equatorial Guinea</option>
                                <option value='gr' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag gr" data-title="Greece">Greece</option>
                                <option value='gs' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag gs" data-title="S. Georgia and S. Sandwich Islands">S. Georgia and S. Sandwich Islands</option>
                                <option value='gt' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag gt" data-title="Guatemala">Guatemala</option>
                                <option value='gu' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag gu" data-title="Guam">Guam</option>
                                <option value='gw' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag gw" data-title="Guinea-Bissau">Guinea-Bissau</option>
                                <option value='gy' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag gy" data-title="Guyana">Guyana</option>
                                <option value='hk' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag hk" data-title="Hong Kong">Hong Kong</option>
                                <option value='hm' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag hm" data-title="Heard Island and McDonald Islands">Heard Island and McDonald Islands</option>
                                <option value='hn' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag hn" data-title="Honduras">Honduras</option>
                                <option value='hr' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag hr" data-title="Croatia (Hrvatska)">Croatia (Hrvatska)</option>
                                <option value='ht' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag ht" data-title="Haiti">Haiti</option>
                                <option value='hu' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag hu" data-title="Hungary">Hungary</option>
                                <option value='id' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag id" data-title="Indonesia">Indonesia</option>
                                <option value='ie' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag ie" data-title="Ireland">Ireland</option>
                                <option value='il' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag il" data-title="Israel">Israel</option>
                                <option value='in' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag in" data-title="India" selected="selected">India</option>
                                <option value='io' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag io" data-title="British Indian Ocean Territory">British Indian Ocean Territory</option>
                                <option value='iq' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag iq" data-title="Iraq">Iraq</option>
                                <option value='ir' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag ir" data-title="Iran">Iran</option>
                                <option value='is' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag is" data-title="Iceland">Iceland</option>
                                <option value='it' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag it" data-title="Italy">Italy</option>
                                <option value='jm' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag jm" data-title="Jamaica">Jamaica</option>
                                <option value='jo' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag jo" data-title="Jordan">Jordan</option>
                                <option value='jp' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag jp" data-title="Japan">Japan</option>
                                <option value='ke' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag ke" data-title="Kenya">Kenya</option>
                                <option value='kg' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag kg" data-title="Kyrgyzstan">Kyrgyzstan</option>
                                <option value='kh' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag kh" data-title="Cambodia">Cambodia</option>
                                <option value='ki' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag ki" data-title="Kiribati">Kiribati</option>
                                <option value='km' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag km" data-title="Comoros">Comoros</option>
                                <option value='kn' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag kn" data-title="Saint Kitts and Nevis">Saint Kitts and Nevis</option>
                                <option value='kp' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag kp" data-title="Korea (North)">Korea (North)</option>
                                <option value='kr' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag kr" data-title="Korea (South)">Korea (South)</option>
                                <option value='kw' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag kw" data-title="Kuwait">Kuwait</option>
                                <option value='ky' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag ky" data-title="Cayman Islands">Cayman Islands</option>
                                <option value='kz' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag kz" data-title="Kazakhstan">Kazakhstan</option>
                                <option value='la' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag la" data-title="Laos">Laos</option>
                                <option value='lb' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag lb" data-title="Lebanon">Lebanon</option>
                                <option value='lc' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag lc" data-title="Saint Lucia">Saint Lucia</option>
                                <option value='li' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag li" data-title="Liechtenstein">Liechtenstein</option>
                                <option value='lk' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag lk" data-title="Sri Lanka">Sri Lanka</option>
                                <option value='lr' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag lr" data-title="Liberia">Liberia</option>
                                <option value='ls' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag ls" data-title="Lesotho">Lesotho</option>
                                <option value='lt' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag lt" data-title="Lithuania">Lithuania</option>
                                <option value='lu' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag lu" data-title="Luxembourg">Luxembourg</option>
                                <option value='lv' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag lv" data-title="Latvia">Latvia</option>
                                <option value='ly' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag ly" data-title="Libya">Libya</option>
                                <option value='ma' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag ma" data-title="Morocco">Morocco</option>
                                <option value='mc' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag mc" data-title="Monaco">Monaco</option>
                                <option value='md' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag md" data-title="Moldova">Moldova</option>
                                <option value='mg' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag mg" data-title="Madagascar">Madagascar</option>
                                <option value='mh' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag mh" data-title="Marshall Islands">Marshall Islands</option>
                                <option value='mk' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag mk" data-title="Macedonia">Macedonia</option>
                                <option value='ml' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag ml" data-title="Mali">Mali</option>
                                <option value='mm' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag mm" data-title="Myanmar">Myanmar</option>
                                <option value='mn' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag mn" data-title="Mongolia">Mongolia</option>
                                <option value='mo' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag mo" data-title="Macao">Macao</option>
                                <option value='mp' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag mp" data-title="Northern Mariana Islands">Northern Mariana Islands</option>
                                <option value='mq' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag mq" data-title="Martinique">Martinique</option>
                                <option value='mr' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag mr" data-title="Mauritania">Mauritania</option>
                                <option value='ms' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag ms" data-title="Montserrat">Montserrat</option>
                                <option value='mt' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag mt" data-title="Malta">Malta</option>
                                <option value='mu' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag mu" data-title="Mauritius">Mauritius</option>
                                <option value='mv' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag mv" data-title="Maldives">Maldives</option>
                                <option value='mw' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag mw" data-title="Malawi">Malawi</option>
                                <option value='mx' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag mx" data-title="Mexico">Mexico</option>
                                <option value='my' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag my" data-title="Malaysia">Malaysia</option>
                                <option value='mz' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag mz" data-title="Mozambique">Mozambique</option>
                                <option value='na' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag na" data-title="Namibia">Namibia</option>
                                <option value='nc' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag nc" data-title="New Caledonia">New Caledonia</option>
                                <option value='ne' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag ne" data-title="Niger">Niger</option>
                                <option value='nf' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag nf" data-title="Norfolk Island">Norfolk Island</option>
                                <option value='ng' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag ng" data-title="Nigeria">Nigeria</option>
                                <option value='ni' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag ni" data-title="Nicaragua">Nicaragua</option>
                                <option value='nl' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag nl" data-title="Netherlands">Netherlands</option>
                                <option value='no' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag no" data-title="Norway">Norway</option>
                                <option value='np' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag np" data-title="Nepal">Nepal</option>
                                <option value='nr' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag nr" data-title="Nauru">Nauru</option>
                                <option value='nu' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag nu" data-title="Niue">Niue</option>
                                <option value='nz' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag nz" data-title="New Zealand (Aotearoa)">New Zealand (Aotearoa)</option>
                                <option value='om' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag om" data-title="Oman">Oman</option>
                                <option value='pa' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag pa" data-title="Panama">Panama</option>
                                <option value='pe' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag pe" data-title="Peru">Peru</option>
                                <option value='pf' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag pf" data-title="French Polynesia">French Polynesia</option>
                                <option value='pg' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag pg" data-title="Papua New Guinea">Papua New Guinea</option>
                                <option value='ph' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag ph" data-title="Philippines">Philippines</option>
                                <option value='pk' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag pk" data-title="Pakistan">Pakistan</option>
                                <option value='pl' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag pl" data-title="Poland">Poland</option>
                                <option value='pm' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag pm" data-title="Saint Pierre and Miquelon">Saint Pierre and Miquelon</option>
                                <option value='pn' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag pn" data-title="Pitcairn">Pitcairn</option>
                                <option value='pr' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag pr" data-title="Puerto Rico">Puerto Rico</option>
                                <option value='ps' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag ps" data-title="Palestinian Territory">Palestinian Territory</option>
                                <option value='pt' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag pt" data-title="Portugal">Portugal</option>
                                <option value='pw' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag pw" data-title="Palau">Palau</option>
                                <option value='py' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag py" data-title="Paraguay">Paraguay</option>
                                <option value='qa' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag qa" data-title="Qatar">Qatar</option>
                                <option value='re' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag re" data-title="Reunion">Reunion</option>
                                <option value='ro' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag ro" data-title="Romania">Romania</option>
                                <option value='ru' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag ru" data-title="Russian Federation">Russian Federation</option>
                                <option value='rw' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag rw" data-title="Rwanda">Rwanda</option>
                                <option value='sa' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag sa" data-title="Saudi Arabia">Saudi Arabia</option>
                                <option value='sb' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag sb" data-title="Solomon Islands">Solomon Islands</option>
                                <option value='sc' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag sc" data-title="Seychelles">Seychelles</option>
                                <option value='sd' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag sd" data-title="Sudan">Sudan</option>
                                <option value='se' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag se" data-title="Sweden">Sweden</option>
                                <option value='sg' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag sg" data-title="Singapore">Singapore</option>
                                <option value='sh' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag sh" data-title="Saint Helena">Saint Helena</option>
                                <option value='si' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag si" data-title="Slovenia">Slovenia</option>
                                <option value='sj' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag sj" data-title="Svalbard and Jan Mayen">Svalbard and Jan Mayen</option>
                                <option value='sk' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag sk" data-title="Slovakia">Slovakia</option>
                                <option value='sl' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag sl" data-title="Sierra Leone">Sierra Leone</option>
                                <option value='sm' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag sm" data-title="San Marino">San Marino</option>
                                <option value='sn' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag sn" data-title="Senegal">Senegal</option>
                                <option value='so' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag so" data-title="Somalia">Somalia</option>
                                <option value='sr' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag sr" data-title="Suriname">Suriname</option>
                                <option value='st' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag st" data-title="Sao Tome and Principe">Sao Tome and Principe</option>
                                <option value='su' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag su" data-title="USSR (former)">USSR (former)</option>
                                <option value='sv' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag sv" data-title="El Salvador">El Salvador</option>
                                <option value='sy' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag sy" data-title="Syria">Syria</option>
                                <option value='sz' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag sz" data-title="Swaziland">Swaziland</option>
                                <option value='tc' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag tc" data-title="Turks and Caicos Islands">Turks and Caicos Islands</option>
                                <option value='td' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag td" data-title="Chad">Chad</option>
                                <option value='tf' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag tf" data-title="French Southern Territories">French Southern Territories</option>
                                <option value='tg' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag tg" data-title="Togo">Togo</option>
                                <option value='th' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag th" data-title="Thailand">Thailand</option>
                                <option value='tj' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag tj" data-title="Tajikistan">Tajikistan</option>
                                <option value='tk' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag tk" data-title="Tokelau">Tokelau</option>
                                <option value='tl' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag tl" data-title="Timor-Leste">Timor-Leste</option>
                                <option value='tm' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag tm" data-title="Turkmenistan">Turkmenistan</option>
                                <option value='tn' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag tn" data-title="Tunisia">Tunisia</option>
                                <option value='to' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag to" data-title="Tonga">Tonga</option>
                                <option value='tp' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag tp" data-title="East Timor">East Timor</option>
                                <option value='tr' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag tr" data-title="Turkey">Turkey</option>
                                <option value='tt' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag tt" data-title="Trinidad and Tobago">Trinidad and Tobago</option>
                                <option value='tv' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag tv" data-title="Tuvalu">Tuvalu</option>
                                <option value='tw' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag tw" data-title="Taiwan">Taiwan</option>
                                <option value='tz' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag tz" data-title="Tanzania">Tanzania</option>
                                <option value='ua' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag ua" data-title="Ukraine">Ukraine</option>
                                <option value='ug' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag ug" data-title="Uganda">Uganda</option>
                                <option value='uk' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag uk" data-title="United Kingdom">United Kingdom</option>
                                <option value='um' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag um" data-title="United States Minor Outlying Islands">United States Minor Outlying Islands</option>
                                <option value='us' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag us" data-title="United States">United States</option>
                                <option value='uy' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag uy" data-title="Uruguay">Uruguay</option>
                                <option value='uz' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag uz" data-title="Uzbekistan">Uzbekistan</option>
                                <option value='va' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag va" data-title="Vatican City State (Holy See)">Vatican City State (Holy See)</option>
                                <option value='vc' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag vc" data-title="Saint Vincent and the Grenadines">Saint Vincent and the Grenadines</option>
                                <option value='ve' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag ve" data-title="Venezuela">Venezuela</option>
                                <option value='vg' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag vg" data-title="Virgin Islands (British)">Virgin Islands (British)</option>
                                <option value='vi' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag vi" data-title="Virgin Islands (U.S.)">Virgin Islands (U.S.)</option>
                                <option value='vn' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag vn" data-title="Viet Nam">Viet Nam</option>
                                <option value='vu' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag vu" data-title="Vanuatu">Vanuatu</option>
                                <option value='wf' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag wf" data-title="Wallis and Futuna">Wallis and Futuna</option>
                                <option value='ws' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag ws" data-title="Samoa">Samoa</option>
                                <option value='ye' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag ye" data-title="Yemen">Yemen</option>
                                <option value='yt' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag yt" data-title="Mayotte">Mayotte</option>
                                <option value='yu' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag yu" data-title="Yugoslavia (former)">Yugoslavia (former)</option>
                                <option value='za' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag za" data-title="South Africa">South Africa</option>
                                <option value='zm' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag zm" data-title="Zambia">Zambia</option>
                                <option value='zr' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag zr" data-title="Zaire (former)">Zaire (former)</option>
                                <option value='zw' data-image="images/msdropdown/icons/blank.gif" data-imagecss="flag zw" data-title="Zimbabwe">Zimbabwe</option>
                            </select>
                        </div>
                        <div class="col-xs-6 col-sm-6 col-lg-6  form-group"> 
                            <input type="text" class="form-control" placeholder="pincode" name="pc"  pattern="^.{5,10}$"  required autofocus>
                        </div>
                    </div> 
                    <br>
                    <div class="row">
                        <div class="col-xs-6 col-sm-6 col-lg-6  form-group">  
                           <!-- <input type="text" id="datepicker" class="form-control" placeholder="Year of Birth" name="birthyear"  required autofocus>-->
                            <select class="form-control" id="year" name="birthyear" required autofocus>
                                <option disabled="" selected="">Year of Birth</option>
                                <script>
                                    var myDate = new Date();
                                    var year = myDate.getFullYear();
                                    for (var i = 1900; i < year + 1; i++) {
                                        document.write('<option value="' + i + '">' + i + '</option>');
                                    }
                                </script>
                            </select>
                        </div>
                        <div class="col-xs-6 col-sm-6 col-lg-6  form-group"> 
                            <select class="form-control" name="interest" >
                                <option disabled="" selected="">Interested in (?) </option>
                                <option>Option Delta trading</option>
                                <option>Wealth management</option>
                                <option>Stock data research and Analysis </option>
                                <option>Software development</option>
                            </select>
                        </div>
                    </div> 
                    <br>
                    <button class="btn btn-lg btn-block" type="submit"  >
                        Register
                    </button>

                </form>
            </div>

        </div>
    </div>
    


    <!-- *********** BY AANGI *************  -->

    <div div class="modal fade" id="change-modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">

        <div class="modal-header">


            <h3 class="modal-center">change password</h3>
        </div>
        <div class="modal-dialog" style="width: 30%">
            <div class="account-wall">
                <form class="form-signin" onsubmit=" return validateform()"  name="form"  method="post" action="changepass.php" >

                    <div class="form-group">   
                        <input class="form-control" type="password" name="oldpassword" placeholder="Enter old password"style="color:black">
                    </div>                          


                    <div class="form-group">       
                        <input class="form-control"type="password" name="newpassword"placeholder="Enter new password"style="color:black">

                    </div>

                    <div class="form-group">   
                        <input class="form-control" type="password" name="repeatnewpassword"placeholder="Repeat new password"style="color:black">

                    </div>  



                    <button class="btn btn-lg btn-block" name="submit" type="submit">change password</button>




                </form>  


            </div> 

        </div>

    </div>


    <!-- *********** OVER *************  -->

</body>            
</html>