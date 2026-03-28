<!DOCTYPE html>
<!--
To change this license header, choose License Headers in Project Properties.
To change this template file, choose Tools | Templates
and open the template in the editor.
-->
 <?php
        include './header.php';
            include './db_connect.php';
        
//         if(isset($_POST['login']))
//          {
//             $username=$_POST['user'];
//             $password=$_POST['pass'];
//             if($username == "blissquants" && $password == "BlissDelta")
//             {
//                  header("Location:Bliss_Daily_Data_Table_Admin.php");
//                  exit;
//             }
//             else if($username == "bliss" && $password == "Bliss")
//             {
////                  header("Location:Bliss_Daily_Data_Table.php");
////                  exit;
//             }
//         }
        
        
        
      ?> 
<html>
      <head>
        <title>Bliss Daily Data Login</title>   
            <link rel="stylesheet" type="text/css" href="DataTables-1.10.9/media/css/jquery.dataTables.css">
   <script type="text/javascript" language="javascript" src="js/jquery.js"></script>
   <script src="js/jquery-ui.js"></script>
    <script src="js/dateformat.js"></script>
    <script src="js/script.js"></script>
   
     
      <script type="text/javascript" language="javascript" src="DataTables-1.10.9/media/js/jquery.dataTables.js"></script>  
        
      <link rel="stylesheet" type="text/css" href="bootstrap-3.3.4-dist/css/custom.css">      
      
 
    </head>
     <body>         
            <div class="row wrap">
               <div class="col-lg-2 col-md-2 col-sm-2">
                    <div class="navbar-header">
                                 <button type="button" class="navbar-toggle  btn-lg" data-toggle="collapse" data-target=".bliss-data-menu">
                                     <span class="title_all">Data-Menu</span><span class="glyphicon glyphicon-th"></span>
                                 </button>
                             </div> 
                    <div class="bliss-data-menu">
                         <ul class="nav nav-stacked nav-pills">                  
                             <li><a  href="BlissIVHighLow.php" >Implied Volatality</a></li> 
                             <li><a href="get_collar.php">Live Strategy</a></li>
                             <li><a  href="Bliss_Daily_Data_Display.php" class="active">Daily M2M</a></li>
                             <li><a href="Imbalance_vol_spread.php" >Extra</a></li>
                         </ul>  
                    </div>
               </div>
                
           <div class="col-lg-9 col-md-9 col-sm-9 text-center">   
              
               <ul class="nav nav-tabs">
         <li > <a href="Bliss_Daily_Data_Display.php" >Daily M2M </a></li>
         <li> <a href="BlissMarginCalculator.php">Margin Calculator </a></li>
      
            
           <li class="active"> <a href="Bliss_odin_certificate.php" >Odin Certificate </a></li>
    </ul>
                  <div class="row">
                    <div class="col-lg-8">
                       <table class="table table-striped text-left" >
                           <thead>
                                   <tr>
                                        <th>CTCL Login Id</th>
                                       <th>Market Segment</th>
                                       <th>CTCL Id</th>
                                       <th>Users</th>
                                         <th>Approved Person Name</th>
                                       <th>Registration No</th>
                                     <th>Validity Date</th>
                                       
                                     
                                      
<!--                                        <th>Tomorrow Sheet</th>-->
                               </tr>
                       </thead>
                       <tbody>
        <?php 
        $sql = mysqli_query($con,"select * from bliss_certificate");
       while($row = mysqli_fetch_array($sql))
       {
echo "<tr><td> " .$row['CTCL Login Id']."	<td> " .$row['Market Segment']."	<td> " .$row['CTCL Id']."<td> " .$row['Users']."<td> " .$row['Approved Person Name']."<td> " .$row['Registration No']."<td> " .$row['Validity Date']."</td></tr>";
       }
           ?>
        
    <!--    <tr><td>ZZJ119	<td>Futures and Options	<td>395002979026<td>Sachin Koladiya	<td>Mr. Vijaykumar D Koladiya	<td>NSE/NISMS08A-1371/18-MAR-17/SURAT-1700045555	<td>17-Mar-20
<tr><td>ZZJ124	<td>Futures and Options	<td>395002979004<td>Pankaj Sojitra	<td>Mr Pankajbhai Mansukhbhai Sojitra	<td>NSE/ED-425/27-DEC-14/SURAT-0023158	<td>26-Dec-17
<tr><td>ZZJ137	<td>Futures and Options	<td>395002979027<td>Harshad Pansuriya	<td>Mr. Harshad Dineshbhai Panseriya	<td>NSE/NISMS08A-1371/18-MAR-17/SURAT-1700045610	<td>17-Mar-20
<tr><td>ZZJ158	<td>Futures and Options	<td>395002979013<td>Navneet Tank	<td>Mr. Batuk Bhovanbhai Tank	<td>NSE/ED-501/11-APR-2015/SURAT-0027637	1<td>0-Apr-18
<tr><td>ZZJ211	<td>Futures and Options	<td>395002979005<td>Vineet Jain	<td>Mr Vineetkumar Sureshkumar Jain	<td>NISM-201500095894	<td>10-Oct-18
<tr><td>ZZJ217	<td>Futures and Options	<td>395002979006<td>Suraya Pratap	<td>Mr Suryapratap B Parmar	<td>NSE/ED-615/25-JUL-15/SURAT-0031844	<td>24-Jul-18
<tr><td>ZZJ218	<td>Futures and Options	<td>395002979007<td>Nimisha Bhagat	<td>Ms Nimisha Chintan Bhagat	<td>NSE/ED-615/25-JUL-15/SURAT-0031821	<td>24-Jul-18
<tr><td>ZZJ220	<td>Futures and Options	<td>395002979008<td>Ritesh Vasoya	<td> Mr Bipinkumar Babubhai Kukadiya	<td>NSE/NISMS08A-59/15-AUG-2015/SURAT-1500104667	<td>15-Aug-18
<tr><td>ZZJ221	<td>Futures and Options	<td>395002979009<td>Jayesh Koladiya	<td>Mr Jayesh D Koladiya	<td>NSE/ED-615/25-JUL-15/SURAT-0031847	<td>24-Jul-18
<tr><td>ZZJ239	<td>Futures and Options	<td>395002979023<td>Pragnesh Suryavanshi	<td>Mr. Pragnesh Dilipbhai Suryavanhi	<td>NISM-201600140565	<td>02-Jan-20
<tr><td>ZZJ246	<td>Futures and Options	<td>395002979028<td>Manoj Patel		<td>Mr. Manojkumar Hirjibhai Patel	<td>NSE/NISMS01A-1371/18-MAR-17/SURAT-1700045632	<td>01-Sep-18

<tr><td>ZZJ264	<td>Futures and Options	<td>395002979010<td>Sahil Balar	<td>Mr Pravinchandra Raghavbhai Balar	<td>NSE/NISMS08A-69/19-SEP-2015/SURAT-1500123707	<td>19-Sep-18
<tr><td>ZZJ299	<td>Futures and Options	<td>395003988018<td>Prabhat Rath	<td>Mr Prabhat Sitakant Rath	<td>NSE/NISMS08A-972/24-SEP-2016/SURAT-1600156147	<td>23-Sep-19
<tr><td>ZZJ333	<td>Futures and Options	<td>395002979011<td>Sandeep Vasoliya	<td>Mr Ravjibhai Mohanbhai Jodhani	<td>NSE/NISMS08A-515/28-MAY-2016/SURAT-1600074884	<td>27-May-19
<tr><td>ZZJ334	<td>Futures and Options	<td>395002979014<td>Jignesh Avaiya	<td>Mr Jignesh Mansukhbhai Avaiya	<td>NSE/NISMS08A-972/24-SEP-2016/SURAT-1600148749	<td>23-Sep-19
<tr><td>ZZJ35	<td>Futures and Options	<td>395002979024<td>Dharmesh Sojitra	<td>Mr. Dharmeshkumar Durlabhabhai Sojitra	<td>NSE/NISMS08A-1342/04-MAR-2017/AHMEDABAD-1700039791	<td>03-Mar-20
<tr><td>ZZJ355	<td>Futures and Options	<td>395002979015<td>Sagar Dhorajiya	<td>Mr. Sagar Dhanshyambhai Dhorajiya	<td>BSE/ED-24/18-JUL-15/SURAT-0031498	<td>17-Jul-18
<tr><td>ZZJ375	<td>Futures and Options	<td>395003081001<td>Amit Moradiya	<td>Mr. Amitkumar Sureshbhai Moradiya	<td>NSE/ED-425/27-DEC-14/SURAT-0023148	<td>26-Dec-17
<tr><td>ZZJ376	<td>Futures and Options	<td>395003081002<td>Darshak Desai	<td>Mr. Darshakkumar Ravjibhai Desai	<td>NSE/NISMS08A-515/28-MAY-2016/SURAT-1600079117	<td>27-May-19
<tr><td>ZZJ378	<td>Futures and Options	<td>395003081004<td>Akash Moradiya	<td>Mr. Rasikbhai Karamsinhbhai Bhuva	<td>NSE/ED-504/16-MAY-15/SURAT-0028811	<td>15-May-18
<tr><td>ZZJ379	<td>Futures and Options	<td>395003081005<td>Rajesh Panchani	<td>Mr. Rajesh Shambhubai Panchani	<td>NSE/ED-504/16-MAY-15/SURAT-0028812	<td>15-May-18
<tr><td>ZZJ381	<td>Futures and Options	<td>395003081006<td>Hetal kalathiya	<td>Ms. Hetalben Alpeshbhai Kalathiya	<td>NSE/ED-550/11-JUL-15/SURAT-0031389	<td>10-Jul-18
<tr><td>ZZJ382	<td>Futures and Options	<td>395003081007<td>Mansi Vanani	<td>Mr. Arvindbhai Gokalbhai Sangani	<td>NSE/ED-504/16-MAY-15/SURAT-0028810	<td>15-May-18
<tr><td>ZZJ383	<td>Futures and Options	<td>395003081008<td>Ankita Goti	<td>Ms. Shardaben Sureshbhai Moradiya	<td>NSE/ED-550/11-JUL-15/SUART-0031369	<td>10-Jul-18
<tr><td>ZZJ384	<td>Futures and Options	<td>395003081009<td>Bharti Awari	<td>Ms. Anita Deepak Vekaria	<td>NSE/ED-550/11-JUL-15/SUART-0031370	<td>10-Jul-18
<tr><td>ZZJ385	<td>Futures and Options	<td>395003081010<td>Pankaj Suthariya	<td>Mr. Ketan Vinubhai Savaliya	<td>NSE/ED-453/24-JAN-15/SURAT-0024574	<td>23-Jan-18
<tr><td>ZZJ388	<td>Futures and Options / cd nse	<td>395003081012<td>Dipak Vekaria	<td>Mr. Veekaria Deepak Dhirubhai	<td>NISM-201400062507	<td>04-Jan-18
<tr><td>ZZJ391	<td>Futures and Options	<td>395003081014<td>Kalpesh Sonanai	<td>Mr Rameshbhai Hamabhai Sonani	<td>NSE/NISMS08A-742/20-AUG-2016/SURAT-1600128036	<td>19-Aug-19
<tr><td>ZZJ405	<td>Futures and Options	<td>395002979017<td>Nitin Surana	<td>Mr Nitin Srilabhachand Surana	<td>NSE/NISMS08A-972/24-SEP-2016/SURAT-1600148739	<td>23-Sep-19
<tr><td>ZZJ408	<td>Futures and Options	<td>395002979018<td>Satish Hirpara	<td>Mr Satish Navnitbhai Hirpara	<td>NSE/NISMS08A-972/24-SEP-2016/SURAT-1600154379	<td>23-Sep-19
<tr><td>ZZJ409	<td>Futures and Options	<td>395002979019<td>Sagar Sojitra	<td>Mr Sagar Hasmukhbhai Sojitra	<td>NSE/NISMS08A-1144/12-NOV-2016/SURAT-1600176403	<td>11-Nov-19
<tr><td>ZZJ433	<td>Futures and Options	<td>395002979002<td>Deepak Tiwari	<td>Mr. Deepak Rajdatt Tiwari	<td>NSE/NISMS08A-1144/12-NOV-2016/SURAT-1600174805	<td>11-Nov-19
<tr><td>ZZJ434	<td>Futures and Options	<td>395002979020<td>Bhavin Gajera	<td>Mr. Bhavin Jayantibhai Gajera<td>NSE/NISMS08A-1144/12-NOV-2016/SURAT-1600179495	<td>11-Nov-19
<tr><td>ZZJ439	<td>Futures and Options	<td>395002979022<td>Vimal Bhalal	<td>Mr Alpeshbhai Narayanbhai Kalathiya	<td>NSE/NISMS08A-515/28-MAY-2016/SURAT-0016000791	<td>27-May-19
<tr><td>ZZJ45	<td>Futures and Options	<td>395002979025<td>Lalji Vekariya	<td>Mr. Laljibhai Vallabhbhai Vekariya	<td>NSE/NISMS08A-1342/04-MAR-2017/AHMEDABAD-1700039784	<td>03-Mar-20

<tr><td>ZZJ70	<td>Futures and Options	<td>395002979012<td>Rupak Shah	<td>Mr. Samir A Vohra	<td>NISM-201600031609	<td>11-Apr-19
<tr><td>ZZJ84	<td>Futures and Options	<td>395002979003<td>Swati Patel	<td>Ms Swati Mehul Upadhyay<td>NISM-201500018581	<td>16-Apr-18-->
                       <tbody>
                       </table>
                    </div>
                  </div>
  
           </div>
           
 </div>   
                 <?php
               
                 
 include ("./html/footer.html");
        ?>
               
                 
            
         
      
</body>
</html>



