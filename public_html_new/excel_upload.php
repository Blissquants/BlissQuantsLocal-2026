 <?php include("header.php"); 
    
       ?>
<html>
    <head>
      
        <link rel="stylesheet" href="//code.jquery.com/ui/1.11.0/themes/smoothness/jquery-ui.css">
        <script src="jquery-1.9.1.js"></script>
        <!-- Load jQuery for date picker -->
        <script src="http://code.jquery.com/ui/1.10.3/jquery-ui.js"></script>
        <script>
            $(function() {
            $( "#delete1" ).datepicker('destroy');
                                      $( "#delete1" ).datepicker({ dateFormat: 'yy-mm-dd',yearRange: "1922:2014" , changeYear: true,   background: '#ff0000', dayNamesMin: ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'],  });
            $( "#delete2" ).datepicker('destroy');
                                      $( "#delete2" ).datepicker({ dateFormat: 'yy-mm-dd',yearRange: "1922:2014" , changeYear: true,   background: '#ff0000', dayNamesMin: ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'],  });
            });
        </script>
    </head>
    <body>       
        <div class="marginTop6 BlissColor text-center">  Administration  </div>
        <br>
        <div class="row wrap">  
            <div class="col-lg-6">
                <div class="BlissColor text-center ">Earning Data  </div> <br>
                <form  class="form-inline" role="form" action="../earning_upload.php" method="post" name="form1" enctype="multipart/form-data">
                    <b>  Upload : </b>
                    <label for="file">Filename:</label>
                    <input type="file" class="form-control" name="files" id="files"><br>(only .xls file) See Format :  <a href ='image/earning_excel_format.jpg' > <img src='image/earning_excel_format.jpg' width='3%' height='3%'> </a> <br>
                    <input type="submit" name="submit" class="form-control" value="Submit">
                </form>
                   
               
                <form class="form-inline" role="form" action="earning_delete.php" method="post" name="form1" enctype="multipart/form-data">
                    <b>  Delete Data : </b>
                    <label for="file">Record Date :</label>
                    <input class="form-control" type="text" id="delete1" name="delete1"> - <input class="form-control" type="text" id="delete2" name="delete2"><br>
                    <input class="form-control" type="submit" name="submit" value="Submit">
                </form>
                 <form class="form-inline" role="form" action="earning_update.php" method="post" name="form1" enctype="multipart/form-data">
                    <b>  Update data : </b>
                    <label for="file">Filename:</label>
                    <input type="file" class="form-control" name="files" id="files"><br>
                    <input type="submit" class="form-control" name="submit" value="Submit">
                    <input type="checkbox" class="form-control" name="c1" value="OHLC" style="width:4%; height:4%;vertical-align: bottom" >OHLC
                    <input type="checkbox" class="form-control"  name="c2" value="name" style="width:4%; height:4%;vertical-align: bottom">Name
                </form>
                    
            </div>
            <div class ="col-lg-1"></div>
           <div class ="col-lg-6">      
               <div class="BlissColor text-center">  Vol Data </div> <br>
                    <form class="form-inline" action="excel2.php" method="post" name="form1" enctype="multipart/form-data">
                        <b>  Upload : </b>
                        <label for="file">Filename:</label>
                        <input class="form-control" type="file" name="files" id="files"><br>
                        <input class="form-control" type="submit" name="submit" value="Submit">
                    </form>
                </div>
        </div>
            
      
    </body>
</html>
 <?php
    
    include("html/footer.html");       ?>