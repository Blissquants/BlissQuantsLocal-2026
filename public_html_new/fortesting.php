<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<form  method="post">
                          <input type="date" name="datee"> 
                          <input type="submit" name="sub">
                        
                      </form>
                      <?php

                          if(isset($_POST['sub'])){
                              $date = $_POST['datee'];
                              // echo $date;
                              // $command = escapeshellcmd('python ok.py');
                              
                              $out = exec("python ok.py \" $date \"");
                              // var_dump($err);
                              // print($output[0]);
                              // echo $resval;
                              echo $out;
                              
                          }


                        ?> 
    
</body>
</html>