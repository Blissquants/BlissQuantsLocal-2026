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
        <title>Bliss Daily Data</title>   
        <script src="js/jquery-ui.js"></script>
        <link rel="stylesheet" href="css/jquery-ui.css">


        <script type="text/javascript" language="javascript" src="bootstrap-3.3.4-dist/js/news-ticker.js"></script>
       	<script type="text/javascript" language="javascript" src="js/jquery.js"></script>
        <link rel="stylesheet" type="text/css" href="bootstrap-3.3.4-dist/css/custom.css" />
        <script src="js/jquery-1.9.1.js"></script>
        <script  type="text/javascript" language="javascript">

            $(document).ready(function () {


                document.getElementById('ch1').checked = false;
                document.getElementById('ch2').checked = false;
                document.getElementById('ch3').checked = false;
                document.getElementById('ch4').checked = false;
                document.getElementById('ch5').checked = false;
                document.getElementById('done').disabled = true;
                var checkboxes = $("input[type='checkbox']");
                checkboxes.click(function () {

                    if (document.getElementById('ch1').checked === true && document.getElementById('ch2').checked === true && document.getElementById('ch3').checked === true && document.getElementById('ch4').checked === true && document.getElementById('ch5').checked === true)
                    {
                        document.getElementById('done').disabled = false;
                    } else if (document.getElementById('ch1').checked == false || document.getElementById('ch2').checked == false || document.getElementById('ch3').checked == false || document.getElementById('ch4').checked == false || document.getElementById('ch5').checked == false)

                    {
                        // alert("aaaa");
                        document.getElementById('done').disabled = true;
                    }
                });


            });

        </script>
        <style>
            #chartdiv {
                width		: 55%;
                position        :fixed;
                z-index         : 10; 
                height		: 60%;
                left            : 20%;
                top             : 20%;
                border          : 5px solid;
                border-color    : white;
                font-size	: 11px;
                background-color: rgb(58, 53, 49);  
                display: none;
            }


            .tab-pane{
                background-color: transparent !important;             
            }


            .panel-body  li{
                margin-bottom: 2%;
            }
            .form-group{
                margin:1px;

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


            input[type=number]::-webkit-inner-spin-button, 
            input[type=number]::-webkit-outer-spin-button { 
                -webkit-appearance: none; 
                margin: 0; 
            }
            input[type="checkbox"] {
                cursor: pointer;
                -webkit-appearance: none;
                appearance: none;
                background: #ffffff;
                border-radius: 50%;
                box-sizing: border-box;
                position: relative;
                box-sizing: content-box ;
                width: 35px;
                height: 30px;
                border-width: 0;
                transition: all .3s linear;
            }
            input[type="checkbox"]:checked{
                background-color: rgb(132,194,37);
            }
            input[type="checkbox"]:focus{
                outline: 0 none;
                box-shadow: none;
            }


            .ticker {
                margin:10px;
                width: 400px;
                height: auto;
                box-shadow: 0px 0px 10px 1px ;
                background-color: transparent;
                text-align: left;
                padding-left:50px;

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
        </style>   

    </head>
    <body>         
        <div class="row wrap">
            <?php include("./ADMIN/Left_admin_tab.php"); ?>

            <div class="col-lg-9 col-md-9 col-sm-9 text-center">   
                <div class="row title_all text-center">
                    Daily M2M For Delta Hedgers
                    <span  class="small_font pull-right" id="earning_update"></span>
                </div>
                <div class="row">

                    <div class="col-lg-8">
                        <form class="form-horizontal" action="Bliss_Daily_Data_Table.php" method="post" >

                            <div class="form-group">
                                <label class="col-md-12 btn-lg" id="marginrequired" >Daily Data Check List:-</label>
                            </div> 
                            <div class="form-group">
                                <div class="col-md-1">

                                    <input type="checkbox" id="ch1" name="ch1" class="checkbox" >
                                </div>
                                <label class="col-md-8 btn-lg">Current IV is entered into TalkDelta position.</label>

                            </div>
                            <div class="form-group">
                                <div class="col-md-1">
                                    <input type="checkbox" id="ch2" name="ch2"  id="ch2" class="checkbox" >
                                </div>
                                <label class="col-md-8 btn-lg">Manual entries (CTRL H) are removed in TalkDelta.</label>

                            </div> 
                            <div class="form-group">
                                <div class="col-md-1">
                                    <input type="checkbox" id="ch3" name="ch3"  class="checkbox" >
                                </div>
                                <label class="col-md-8 btn-lg">Theta (CTRL R) is checked in TalkDelta.</label>

                            </div> 
                            <div class="form-group">
                                <div class="col-md-1">
                                    <input type="checkbox" id="ch4" name="ch4" class="checkbox">
                                </div>
                                <label class="col-md-8 btn-lg">M2M is checked in ODIN software.</label>

                            </div> 
                            <div class="form-group">
                                <div class="col-md-1">
                                    <input type="checkbox" id="ch5" name="ch5"  id="ch5" class="checkbox" >
                                </div>
                                <label class="col-md-8 btn-lg">Overall protection (call/put) is taken for open position.</label>

                            </div> 
                            <div class="form-group">
                                <label class="col-md-0 btn-lg" ></label>
                                <div class="col-md-6 text-center">
                                    <input type="submit" name="done" id="done" value="Done" class="button btn btn_effect btn_lg"disabled/>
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



