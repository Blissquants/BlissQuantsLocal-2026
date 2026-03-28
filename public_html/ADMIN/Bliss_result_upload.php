<?php
include("admin_header.php");
if (isset($_SESSION['leader'])) {
    $leader_logged = $_SESSION['leader'];
    IF ($leader_logged == 'Admin' || $_SESSION['email'] == 'vineetjain495@gmail.com') {
        include("./Result_check.php");

        $check_obj = new Admin_data;


        include("../db_connect.php");
        include("../db_connect_server.php");
//echo serialize($array);
        $today = date('Y-m-d');
        //$day_before = date('Y-m-d', strtotime('-3 days', strtotime($today)));
        if (isset($_POST['enter'])) {
            $array = $check_obj->get_past_non_updated($today);
            // echo serialize($_POST);
            if ($array != 0) {
                foreach ($array as $key => $value) {
                    $scrip = $value[0];
                    $date = $_POST[$value[0] . "_date"];
                    $time = $_POST[$value[0] . "_time"];
                    $rs = mysqli_query($con, "UPDATE earning2 SET time = '$time' where name = '$scrip' and date = '$date'  ");
                    $rs = mysqli_query($con_server, "UPDATE earning2 SET time = '$time' where name = '$scrip' and date = '$date'  ");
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
        if (isset($_POST['delete_result'])) {

            $date = $_POST["today_date"];
            $scrip = $_POST["script"];
            $rs = mysqli_query($con, "delete from earning2 where  name = '$scrip' and date = '$date'  ");
            $rs = mysqli_query($con_server, "delete from earning2 where name = '$scrip' and date = '$date'  ");
        }
        if (isset($_POST['add_result'])) {

            $date = $_POST["today_date"];
            $scrip = $_POST["script"];
             $rs = mysqli_query($con, "INSERT INTO `earning2`  VALUES (Default,'$scrip','','$date','00:00:00','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0') ON DUPLICATE KEY UPDATE time = '00:00:00'");
            $rs = mysqli_query($con_server, "INSERT INTO `earning2`  VALUES (Default,'$scrip','','$date','00:00:00','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0') ON DUPLICATE KEY UPDATE time = '00:00:00'");
                
                  $rs = mysqli_query($con, "UPDATE `iv` set result_date = '$date' where name = '$scrip' ");
                                            $rs = mysqli_query($con_server, "UPDATE `iv` set result_date = '$date' where name = '$scrip' ");
                                        $rs = mysqli_query($con, "UPDATE `iv2` set result_date = '$date' where name = '$scrip' ");
                                                                       
            
            
        }
        ?>
        <?php include("Left_admin_tab_2.php"); ?>
        <form class="row form-horizontal col-lg-5 " action="Bliss_result_upload.php" method="post" id="daily_m2m_leader_form">
            <table border='1' class="table table-striped"  ><thead><tr><th>Name</th>

                        <th>Date</th>
                        <th>Time</th>

                    </tr></thead>

        <?php
        $array = $check_obj->get_past_non_updated($today);
        if ($array != 0) {
            foreach ($array as $key => $value) {
                // echo $value;
                ?>
                        <tr>
                            <td><?php echo $value[0]; //id ?></td>
                            <td><input type="text"  value = <?php echo $value[1]; ?> name="<?php echo $value[0] . "_date"; ?>" id="<?php echo $value[0] . "_date"; ?>" class="form-control  control_color_1" value="<?php echo $value[1]; ?>" size="10" ></td>
                            <td> <input type="text"  value = <?php echo $value[2]; ?> name="<?php echo $value[0] . "_time"; ?>" id="<?php echo $value[0] . "_time"; ?>" class="form-control  control_color_1" value="<?php echo $value[2]; ?>" size="10" ></td>
                        </tr>                      
                        <?php
                    }
                    echo "<td colspan='9'> <button type='submit' name='enter' value='Submit' id='daily_m2m_submit' class='button btn btn_effect btn_lg'>Submit</button></td></table></form>";
                }
            }
        } else {
            echo "No Data";
        }
        ?>
    </table>
</form>
<div class="col-lg-3">
    <form class="form-horizontal" action="" method="post" >
        <div class="form-group ">
            <label class="col-lg-5 col-md-5 col-sm-5 btn-lg" for="Script">Script :-</label>
            <div class="col-lg-6 col-md-6 col-sm-6">
               
                 <select name="script" class="form-control control_color_1 selectpicker " Placeholder="Company Code"  id="script" value="">
                                        <option placeholder="Search Scrip" value = ""> Select Stock</option>  
                                        <?php
                                         $sql_all_companies = "SELECT c_name FROM `companies`";
                                                $result_all_companies = mysqli_query($con, $sql_all_companies);
                                                //$all_company = mysqli_fetch_array($result_companies);
                                                while ($row = mysqli_fetch_array($result_all_companies)) {

                                                               echo "<option data-tokens='".$row['c_name']."'>".$row['c_name']."</option>";
                                                            }
                                        
                                        ?>
                                           
                                          
                                          </select>
            </div>
        </div>
        <div class="form-group ">
            <label class="col-lg-5 col-md-5 col-sm-5 btn-lg" for="today_date">Date :-</label>
            <div class="col-lg-6 col-md-6 col-sm-6">
                <input type="text" name="today_date" class="form-control" Placeholder="YYYY-MM-DD" id="today_date" style=" color:#000000" value="" >
            </div>
        </div>


        <div class="form-group">
            <label class="col-md-12 btn-lg" ></label>
            <div class="col-md-5 text-center">
                <button type="submit" name="delete_result" value="Delete Data" class="btn BlissColor" >Delete Data</button>
            </div>
             <div class="col-md-5 text-center">
                <button type="submit" name="add_result" value="Add Data" class="btn BlissColor" >Add Data</button>
            </div>
        </div>

    </form>
</div>


