

<?php
include("./Result_check.php");

$check_obj = new Admin_data;

include("admin_header.php");
include("../db_connect.php");
include("../db_connect_server.php");
echo "t1";
if (isset($_SESSION['email'])) {
    $leader_logged = $_SESSION['leader'];
	//echo "t1";
    IF ($leader_logged == 'Admin' || $_SESSION['email'] == 'vineetjain495@gmail.com') {
		echo "t1";
        //$today = date('Y-m-d');
		 echo isset($_POST['enter']);
		 echo "t1";
        //$day_before = date('Y-m-d', strtotime('-3 days', strtotime($today)));
        /*if (isset($_POST['enter'])) {
			echo "t1";
            $array = $check_obj->get_user_detail();
           //echo serialize($_POST);
		   echo serialize($array);
            if ($array != 0) {
				//echo serialize($array);
                foreach ($array as $key => $value) {
                    $user_id = $value[0];
                    $user_id_rep = str_replace(".", "", $value[0]); // . is not accepted in post
                    $email = $_POST[$user_id_rep . "_email"];
                    $register_date = $_POST[$user_id_rep . "_register_date"];
                    #$rs =  mysqli_query($con,"UPDATE bliss_resgiter SET register_date = '$register_date' where email = '$scrip' and date = '$date'  ");
                    $rs = mysqli_query($con_server, "UPDATE bliss_register SET register_date = '$register_date' where email = '$email' and user_id = '$user_id'  ");
                    // $rs =  mysqli_query($con_server,"UPDATE earning2 SET time = '$time' ehere  d_name = '$name' and date = '$formatted'");
                     echo"      <tr>
                      <td>$value[0]</td>
                      <td>".$_POST[$value[0]."_date"]."</td>
                      <td>".$_POST[$value[0]."_time"]."</td>
                      </tr>  "; 
                }
            } else {
                echo "No Data";
            }
        }*/
        if (isset($_POST['local_enter'])) {
            $array = $check_obj->get_local_user_detail();
            // echo serialize($_POST);
            if ($array != 0) {
                foreach ($array as $key => $value) {
                    $user_id = $value[0];
                    $user_id_rep = str_replace(".", "", $value[0]); // . is not accepted in post
                    $email = $_POST[$user_id_rep . "_email"];
                    $session_id = $_POST[$user_id_rep . "_session_id"];
                    $register_date = $_POST[$user_id_rep . "_register_date"];
                    #$rs =  mysqli_query($con,"UPDATE bliss_resgiter SET register_date = '$register_date' where email = '$scrip' and date = '$date'  ");
                    $rs = mysqli_query($con, "UPDATE bliss_register SET register_date = '$register_date', session_id = '$session_id' where email = '$email' and user_id = '$user_id'  ");
                    // $rs =  mysqli_query($con_server,"UPDATE earning2 SET time = '$time' ehere  d_name = '$name' and date = '$formatted'");
                    /* echo"      <tr>
                      <td>$value[0]</td>
                      <td>".$_POST[$value[0]."_date"]."</td>
                      <td>".$_POST[$value[0]."_time"]."</td>
                      </tr>  "; */
                }
            } else {
                echo "No Data";
            }
        }
        ?>
        <?php include("Left_admin_tab_2.php"); ?>

        <!--<form class="row form-horizontal col-lg-10 " action="Bliss_update_registration.php" method="post" id="daily_m2m_leader_form">
            <div class="row title_all text-center " >
                Godaddy Server

            </div>
            <table border='1' id="iv_reg-table" class="table table-striped"  >
                <thead>
                    <tr>
                        <th>User id</th>

                        <th>Email</th>
                        <th>Register Date</th>

                    </tr>
                </thead>
                <tbody>  
                    <?php
                    $array = $check_obj->get_user_detail();
                    if ($array != 0) {
                        foreach ($array as $key => $value) {
                            // echo $value;
                            $user_id_rep = str_replace(".", "", $value[0]); // . is not accepted in post
                            ?>
                            <tr>
                                <td><?php echo $value[0]; //id     ?></td>

                                <td><input type="text"  value = <?php echo $value[1]; ?> name="<?php echo $user_id_rep . "_email"; ?>" id="<?php echo $user_id_rep . "_email"; ?>" class="form-control  control_color_1" value="<?php echo $value[1]; ?>" size="10" ></td>
                                <td> <input type="text"  value = <?php echo $value[2]; ?> name="<?php echo $user_id_rep . "_register_date"; ?>" id="<?php echo $user_id_rep . "_register_date"; ?>" class="form-control  control_color_1" value="<?php echo $value[2]; ?>" size="10" ></td>
                                </tr>                      
                            <?php
                        }
                        echo "<tr><td> <button type='submit' name='enter' value='Submit' id='daily_m2m_submit' class='button btn btn_succes btn_lg'>Submit</button></td><td></td><td></td></tr>";
                    } else {
                        echo "No Data";
                    }
                    ?>
                </tbody>

            </table>
        </form>-->

        <form class="row form-horizontal col-lg-10 " action="Bliss_update_registration.php" method="post" id="daily_m2m_leader_form">
            <div class="row title_all text-center " >
                Local Server

            </div>
            <table border='1' class="table table-striped"  ><thead><tr><th>User id</th>

                        <th>Email</th>
                        <th>Register Date</th>
<th>Session ID</th>
                    </tr></thead>

                <?php
                $array = $check_obj->get_local_user_detail();
                if ($array != 0) {
                    foreach ($array as $key => $value) {
                        // echo $value;
                        $user_id_rep = str_replace(".", "", $value[0]); // . is not accepted in post
                        ?>
                        <tr>
                            <td><?php echo $value[0]; //id     ?></td>

                            <td><input type="text"  value = <?php echo $value[1]; ?> name="<?php echo $user_id_rep . "_email"; ?>" id="<?php echo $user_id_rep . "_email"; ?>" class="form-control  control_color_1" value="<?php echo $value[1]; ?>" size="10" ></td>
                            <td> <input type="text"  value = <?php echo $value[2]; ?> name="<?php echo $user_id_rep . "_register_date"; ?>" id="<?php echo $user_id_rep . "_register_date"; ?>" class="form-control  control_color_1" value="<?php echo $value[2]; ?>" size="10" ></td>
                           <td> <input type="text"  name="<?php echo $user_id_rep . "_session_id"; ?>" id="<?php echo $user_id_rep . "_session_id"; ?>" class="form-control  control_color_1" value="<?php echo  $value[3]; ?>" size="10" ></td>
                         
                        </tr>                      
                        <?php
                    }
                    echo "<td colspan='9'> <button type='submit' name='local_enter' value='Submit' id='daily_m2m_submit' class='button btn btn_effect btn_lg'>Submit</button></td></table></form>";
                }
            }
        } else {
            echo "No Data";
        }
        ?>
    </table>
</form>
<link rel="stylesheet" type="text/css" href="../DataTables-1.10.9/media/css/jquery.dataTables.css">

<script type="text/javascript" language="javascript" src="../js/jquery.js"></script>
<script type="text/javascript" language="javascript" src="../DataTables-1.10.9/media/js/jquery.dataTables.js"></script>
<script>
    var curr_link;






    $(document).ready(function () {

        var table = $('#iv_reg-table').DataTable({
            "bDestroy": true, //destroy last table 
            "processing": true,
            "deferRender": true,
            "iDisplayLength": 5,
            "bSort": false,
            "scrollY": "600px",
            "bPaginate": false,
            "dom": ' <"top">t<"bottom"p>',
            "order": [[0, "desc"]]
        });



    });
    //  alert("df");

</script>




