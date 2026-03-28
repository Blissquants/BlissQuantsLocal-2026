<?php
include("../config.php");
include("../config_server.php");
Class Admin_data
{  private $db;
    function __construct(){
        
         $this->db = new mysqli(DB_HOST, DB_USER, DB_PASSWORD, DB_DATABSE);
         if (mysqli_connect_errno()) {

            echo "Error: Could not connect to database.";

            exit;
        }
    }
    
    function __destruct(){
        
    }
    function get_today_result(){
        $db = new mysqli(DB_HOST, DB_USER, DB_PASSWORD, DB_DATABSE);
        $today = date('Y-m-d');
        $query = mysqli_query($db,"select name from `earning2` where date = '$today'");
        $n = mysqli_num_rows($query);
        if($n > 0)
        {
            $result_scrip = mysqli_fetch_all($query);
            return $result_scrip;
        }
        else{
            return 0;
        }
        
    }
    function get_past_non_updated($today){
        $db = new mysqli(DB_HOST, DB_USER, DB_PASSWORD, DB_DATABSE);
        
        $query = mysqli_query($db,"select name,date,time from `earning2` where date <= '$today' and time = '00:00:00'");
        $n = mysqli_num_rows($query);
        if($n > 0)
        {
            $result_scrip = mysqli_fetch_all($query);
              return $result_scrip;
        }
        else{
            return 0;
        }
    }
    function get_user_detail(){
        $db = new mysqli(DB_HOST_SERVER, DB_USER_SERVER, DB_PASSWORD_SERVER, DB_DATABSE_SERVER);
        
        $query = mysqli_query($db,"select user_id,email,register_date from `bliss_register` ");
        $n = mysqli_num_rows($query);
        if($n > 0)
        {
            $result_scrip = mysqli_fetch_all($query);
              return $result_scrip;
        }
        else{
            return 0;
        }
    }
    function get_local_user_detail(){
        $db = new mysqli(DB_HOST, DB_USER, DB_PASSWORD, DB_DATABSE);
        
        $query = mysqli_query($db,"select user_id,email,register_date,session_id from `bliss_register` ");
        $n = mysqli_num_rows($query);
        if($n > 0)
        {
            $result_scrip = mysqli_fetch_all($query);
              return $result_scrip;
        }
        else{
            return 0;
        }
    }
    function get_all_data_status(){
        $db = new mysqli(DB_HOST, DB_USER, DB_PASSWORD, DB_DATABSE);
       
        $query = mysqli_query($db,"select * from `bliss_upload_status`");
        $n = mysqli_num_rows($query);
        if($n > 0)
        {
            $result_scrip = mysqli_fetch_all($query);
            return $result_scrip;
        }
        else{
            return 0;
        }
        
    }
}