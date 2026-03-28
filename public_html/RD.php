
<?php
include 'header.php';
include 'db_connect.php';
?>
 <script src="js/jquery-ui.js"></script>    
 <script src="js/jquery-1.10.2.js"></script>  
        <link rel="stylesheet" href="css/jquery-ui.css">
<body >

    <div class="wrap">


        <div class="box-body">
            <table id="example1" class="table table-striped table-bordered">
                <thead>
                <th>name</th>
                <th>Date</th>
                <th>Spot</th>
                <th>Strike</th>
                <th>Type</th>
                <th>expiry</th>


                <th >Mark</th>
                <th >Tool</th>

                </thead>
                <tbody>
                    <?php
                    try {
                        $sql = "SELECT * FROM `companies` order by c_name ASC";                                     //FETCHING ALL company namre from d
                        $result = mysqli_query($con, $sql);
                        // echo "fsdf".$n;
                        $n = mysqli_num_rows($result);
                        if ($n > 0) {
                            while ($row = mysqli_fetch_row($result)) {                                     //inserting all fetch value to array
                                if ($row != null) {
                                    $now = date('Y-m-d');
                                     if($row[0] != "NIFTYIT")
                                             {
                                    $table_name_option = "op_" . strtolower($row[0]);
                                    $table_name_option = rtrim($table_name_option);
                                    $table_name_option = ltrim($table_name_option);
                                    $query = "SELECT * FROM `$table_name_option` where op_type = 'CE' and strike > spot and date = (select date from  `$table_name_option`  order by date DESC limit 1)";
                                     $stmt = mysqli_query($con, $query);
                                     $num_rows = mysqli_num_rows($stmt);
                                             if($num_rows > 0)
                                             {
                                   while ($row1 = mysqli_fetch_array($stmt)) {  
                                        $slug =  $row1['Date']."_".$row1['strike']."_".$row[0];
                                        echo "
                          <tr>
                            <td width='10px'>" . $row[0] . "</td>
                                    <td width='30px'>" . $row1['Date'] . "</td>
							 <td width='30px'>" . $row1['spot'] . "</td>
							 <td width='30px'>" . $row1['strike'] . "</td>
                                                             <td width='30px'>" . $row1['op_type'] . "</td>
                                                             
							 <td width='30px'> " . $row1['exp_date'] . "</td>
												 
                           
                                
<td>".
                             $row1['mark_as_delete'] 
                              
                           ." </td>   
                             
                            <td>
                              <button class='btn btn-success btn-sm edit btn-flat'  data-id='".$slug."'><i class='fa fa-edit1'></i>Mark </button>
                              <button class='btn btn-danger btn-sm delete btn-flat'  data-id='".$slug."'><i class='fa fa-trash1'></i> Delete</button>
                            </td>
                           
                        ";
                                             }}
                                             }
                                }
                            }
                        }
                    } catch (PDOException $e) {
                        echo $e->getMessage();
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>




    <script>

        $(function () {

//alert("id");

            /*$('#example1').DataTable({columnDefs: [
             { type: 'natural', targets: 0 }
             ]});*/
            $(document).on('click', '.edit', function (e) {
                e.preventDefault();
                // alert("id");
                //$('#edit').modal('show');
                var id = $(this).data('id');
                var data = id.split("_");
              //  alert(data);
                //updateRow(id);
                $.ajax({
    type: 'POST',
    url: 'set_mark.php',
    data: {date:data[0],strike:data[1],scrip:data[2]},
    dataType: 'json',
    success: function(response){
        alert(response);
     
     
    }
  });
            });

            $(document).on('click', '.delete', function (e) {
                e.preventDefault();
                $('#delete').modal('show');
                var id = $(this).data('id');
                getRow(id);
            });
            
    });  
    </script>  
</body>
</html>
