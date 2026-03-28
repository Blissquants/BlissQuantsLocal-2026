<?php
session_start();

$_SESSION['leader'] = 'Swati';

include('bliss_daily_data_table.php');

/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

?>
<script type="text/javascript">
    //document.getElementById('daily_m2m_leader_form').submit(); // SUBMIT FORM
    //$(document).ready(function(){
       // document.getElementById('daily_m2m_leader_form').submit(); // SUBMIT FORM
        document.getElementById('daily_m2m_submit').click();
        
       /* daily_m2m_submit.addEventListener('click', function() {
  console.log('I was clicked');
}, true);*/
  //  $('#daily_m2m_leader_form').submit());
   // }
   // header("Location:Bliss_Daily_Data_table.php");
</script>