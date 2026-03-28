<?php

include "config.php";
 
session_start();  
    class register {  
        private $db;
                function __construct() {  
              
           $this->db = new mysqli(DB_HOST, DB_USER, DB_PASSWORD, DB_DATABSE);
            if(mysqli_connect_errno()) {

                echo "Error: Could not connect to database.";

                    exit;
            }

        }  
        // destructor  
        function __destruct() {  
              
        }  
        public function UserRegister($user_id, $email, $password, $country, $pincode, $birthyear, $interest, $role){  
             $db = $this->db;
              $today = date('y-m-d');
              //  $password = md5($password); 
                $encrypted_password=password_hash($password,PASSWORD_DEFAULT);
                $qr = mysqli_query($db,"INSERT INTO bliss_register(user_id, email, password,country, pincode,birthyear,interest,role,register_date) values('".$user_id."','".$email."','".$encrypted_password."','".$country."','".$pincode."','".$birthyear."','".$interest."','".$role."','".$today."')") or die(mysql_error());  
                return $qr;  
               
        }  
         public function confirm_update($passkey, $email){  
             $db = $this->db;
              //  $password = md5($password); 
               echo $passkey." ".$email ;
                $qr = mysqli_query($db,"UPDATE bliss_register SET email = '$email' where email = '$passkey'") or die(mysql_error());  
                return $qr;  
               
        }
        public function Login($email, $password){
              $db = $this->db;
             //  $encrypted_password=password_hash($password,PASSWORD_DEFAULT);
            $res = mysqli_query($db,"SELECT * FROM bliss_register WHERE (email = '".$email."' OR user_id = '".$email."') ");  
            $user_data = mysqli_fetch_array($res);  
            //print_r($user_data);  
            $no_rows = mysqli_num_rows($res);  
              $register_date = $user_data['register_date'];
              //Convert it into a timestamp.
          //Convert it into a timestamp.
        $now = strtotime(date('Y-m-d'));
        //Get the current timestamp.
        $then = strtotime($register_date);

            //Calculate the difference.
            $difference = $now - $then;
             //echo $difference;
            //Convert seconds into days.
            $day_diff = floor($difference / (60*60*24) );
            
            if($day_diff < 30 || $register_date == '0000-00-00')
                {
                    if ($no_rows == 1)   
                    {  
                         if (password_verify($password,$user_data['password']))
                                {

                                    $_SESSION['login'] = true;  
                                  //  $_SESSION['uid'] = $user_data['id'];  
                                    $_SESSION['user_id'] = $user_data['user_id'];  
                                    $_SESSION['email'] = $user_data['email']; 
                                    if($user_data['role'] == 'leader')
                                    {
                                        $_SESSION['leader'] = $user_data['leader_name']; 
                                    }
                                    elseif($user_data['role'] == 'admin'){
                                        $_SESSION['admin'] = $user_data['leader_name']; 
                                    }
                                    return TRUE;  
                                }
                    }  
                    else  
                    {  
                        return FALSE;  
                    } 
                }
                else{
                    return FALSE; 
                }
               
                   
        }  
        public function isUserExist($email){  
              $db = $this->db; 
            $qr = mysqli_query($db,"SELECT * FROM bliss_register WHERE email = '".$email."'");  
            echo $row = mysqli_num_rows($qr);  
            if($row > 0){  
                return true;  
            } else {  
                return false;  
            }  
        }  
    }  