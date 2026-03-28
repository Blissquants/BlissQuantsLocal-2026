/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */
var date2 = "2014-01-09/2014-12-31",day1,day2,day3,week_date;

$(document).ready(function() { 
    range_sel_qe("week");
    //code    
    var table_name = "economic_data";
    $.ajaxSetup({async: false});                                               // to run jquery ajax fast we have to false syncronization    
    $.post('get_update_time.php', { table_name: table_name }, function(result) {         // retrieve OHLC value from ohlc_connect.php by company code name
   
    var obj = jQuery.parseJSON(result); 
    document.getElementById("economic_update").innerHTML = obj;
    });
    
});

function range_sel_qe(duration) //passing selected duration today,week or month
{  
    var select1 = document.getElementById("range_qe").value; 
   //check selected box value is range or not   
     if(select1 === 'range')                                                         // in range display two editfield
     {
         $('#range_text_qe').show(); 
         $('#b1_qe').hide();
         $('#b2_qe').hide();
         $('#b3_qe').show();
          document.getElementById("day2_qe").size = "15";
     }
     else                                                                           // or  display only one editfield
     {
         $('#b1_qe').show();
         $('#b2_qe').show();
         $('#b3_qe').hide();
         $('#range_text_qe').hide();
          document.getElementById("day2_qe").size = "40";        
     }      
    var get_duration;
    // according to select option date will display
    if(duration === 'today')
    {
        var c_date = new Date();                                                    // take today's date
        var firstDay = new Date(c_date);                                            // take date according to parameter 
        firstDay.setDate(firstDay.getDate());                                       // it will give you first day of date 

        var lastDay = new Date(c_date.getFullYear(), c_date.getMonth() + 1, 0);
        day1 = dateFormat(firstDay, "yyyy-mm-dd");
        day2 = day1;
        day3 = dateFormat(lastDay, "yyyy-mm-dd");
        //week_date = day3;                                                           //week date for not going beyond some date when we forwarding date
        document.getElementById('day2_qe').value = day1;                               // inserting date bcoz we need this date again as this textfield is disable
        document.getElementById('day1_qe').value = day1;                               // inserting for displaying date
    }
    else if(duration === 'week')
     { 
         var c_date = new Date();
         var firstDay = new Date(c_date);
         firstDay.setDate(firstDay.getDate() - firstDay.getDay() + 1);              // it will give you first day of week
         var lastDay = new Date(c_date);
         lastDay.setDate(lastDay.getDate() - lastDay.getDay() +  7);                // it will give you last day of week
         day1 = dateFormat(firstDay, "yyyy-mm-dd");                                 //formating date
         day2 = dateFormat(lastDay, "yyyy-mm-dd");
       
         var lastdisplay_Day = new Date(c_date.getFullYear(), c_date.getMonth() + 4, 0);
         day4 = dateFormat(lastdisplay_Day, "yyyy-mm-dd");
         week_date = day4;
          
         document.getElementById('day2_qe').value = "From "+day1+" To "+day2;
         document.getElementById('day1_qe').value = day1;         
     }
    else if(duration === 'month')
     {
         var date = new Date();
         var firstDay = new Date(date.getFullYear(), date.getMonth(), 1);           // it will give first day of month
         var lastDay = new Date(date.getFullYear(), date.getMonth() + 1, 0);        // it will give last day of month (month +1 means next month, 0 for previous month last date
         day1 = dateFormat(firstDay, "yyyy-mm-dd");
         day2 = dateFormat(lastDay, "yyyy-mm-dd");
         day3 = dateFormat(firstDay, "mmm yyyy");
        // week_date = day2;
         document.getElementById('day2_qe').value = day3;
         document.getElementById('day1_qe').value = day1;
     }
    else if(duration === 'year')
     {                 
         var date = new Date();
         var firstDay = new Date(date.getFullYear(), 0, 1);
         var lastDay = new Date(date.getFullYear() + 1, 0, 0);                  
         day1 = dateFormat(firstDay, "yyyy-mm-dd");
         day2 = dateFormat(lastDay, "yyyy-mm-dd");
         day3 = dateFormat(firstDay, "yyyy");
         week_date = day2;
         document.getElementById('day2_qe').value = day3;
         document.getElementById('day1_qe').value = day1;
      }
    else if(duration === 'range')      
    {
        document.getElementById('day2_qe').value = "";                                // if range is seleected then day2 textfield will become enable and we need blank textfield for user                      
        document.getElementById('day1_qe').value = "";
    }
    else if(duration === 'Go')                                                       //if range is selected then go is enable
     {
         day1 = document.getElementById('day1_qe').value;
         day2 = document.getElementById('day2_qe').value;
     }
          
   else if(duration === '<<')
     {   
     var select = document.getElementById("range_qe").value;                           //getting the selected value               
     if(day1 > "2009-01-01")                                                        //button will work if date is above 2009-01-01
         {
         if(select === 'today')
           {                                                                        // get_duration = document.getElementById('day2').value;
             get_duration = document.getElementById('day1_qe').value;
             var firstDay = new Date(get_duration);
             firstDay.setDate(firstDay.getDate() - 1);
             var lastDay = new Date(get_duration);
             lastDay.setDate(lastDay.getDate() - lastDay.getDay());
             day1 = dateFormat(firstDay, "yyyy-mm-dd");
             day2 = day1;                                                             
             document.getElementById('day2_qe').value = day1;
             document.getElementById('day1_qe').value = day1;
           }
         else if(select === 'week')
         {
            get_duration = document.getElementById('day1_qe').value;
            var firstDay = new Date(get_duration);
            firstDay.setDate(firstDay.getDate() - firstDay.getDay()-6);
            var lastDay = new Date(get_duration);
            lastDay.setDate(lastDay.getDate() - lastDay.getDay());
            day1 = dateFormat(firstDay, "yyyy-mm-dd");
            day2 = dateFormat(lastDay, "yyyy-mm-dd");
            document.getElementById('day2_qe').value = "From "+day1+" To "+day2;;
            document.getElementById('day1_qe').value = day1;
         }
         else if(select === 'month')
            {
             get_duration = document.getElementById('day1_qe').value;
             var date = new Date(get_duration);
             var firstDay = new Date(date.getFullYear(), date.getMonth() - 1, 1);
             var lastDay = new Date(date.getFullYear(), date.getMonth(), 0);
             day1 = dateFormat(firstDay, "yyyy-mm-dd");
             day2 = dateFormat(lastDay, "yyyy-mm-dd");
             day3 = dateFormat(firstDay, "mmm yyyy");
             document.getElementById('day2_qe').value = day3;
             document.getElementById('day1_qe').value = day1;
            }
        else if(select === 'year')
            {
             get_duration = document.getElementById('day1_qe').value;
             var date = new Date(get_duration);
             var firstDay = new Date(date.getFullYear() - 1, 0, 1);                 // it will give you first day of year
             var lastDay = new Date(date.getFullYear(), 0, 0);                      // it will give you last day of year
             day1 = dateFormat(firstDay, "yyyy-mm-dd");
             day2 = dateFormat(lastDay, "yyyy-mm-dd");
             day3 = dateFormat(firstDay, "yyyy");                                   //we will print value in this format
             document.getElementById('day2_qe').value = day3;
             document.getElementById('day1_qe').value = day1;
            }
         }
     }
     else if(duration === '>>')                                                      // button will not work beyond current month last date,current month or current year thats why we stored value in week_date
     {//alert(week_date);
       var select = document.getElementById("range_qe").value;
       if(day2 < week_date)
         { 
             if(select === 'today')
             {                                    
                get_duration = document.getElementById('day1_qe').value;
                var firstDay = new Date(get_duration);
                firstDay.setDate(firstDay.getDate() + 1);
                var lastDay = new Date(get_duration);
                lastDay.setDate(lastDay.getDate() - lastDay.getDay());
                day1 = dateFormat(firstDay, "yyyy-mm-dd");
                day2 = day1;
                document.getElementById('day2_qe').value = day1;
                document.getElementById('day1_qe').value = day1;
              }
             else  if(select === 'week')
             {
                 get_duration = document.getElementById('day1_qe').value;
                 var firstDay = new Date(get_duration);
                 firstDay.setDate(firstDay.getDate() - firstDay.getDay() + 8);
                 var lastDay = new Date(get_duration);
                 lastDay.setDate(lastDay.getDate() - lastDay.getDay() + 14);                                
                 day1 = dateFormat(firstDay, "yyyy-mm-dd");
                 day2 = dateFormat(lastDay, "yyyy-mm-dd");
                 document.getElementById('day2_qe').value = "From "+day1+" To "+day2;;
                 document.getElementById('day1_qe').value = day1; 
              }
             else if(select === 'month')
             {
                 get_duration = document.getElementById('day1_qe').value;
                 var date = new Date(get_duration);
                 var firstDay = new Date(date.getFullYear(), date.getMonth() + 1, 1);
                 var lastDay = new Date(date.getFullYear(), date.getMonth()+2, 0);
                 day1 = dateFormat(firstDay, "yyyy-mm-dd");
                 day2 = dateFormat(lastDay, "yyyy-mm-dd");
                 day3 = dateFormat(firstDay, "mmm yyyy");
                 document.getElementById('day2_qe').value = day3;
                 document.getElementById('day1_qe').value = day1;
             }
             else if(select === 'year')
             {
                 get_duration = document.getElementById('day1_qe').value;
                 var date = new Date(get_duration);
                 var firstDay = new Date(date.getFullYear() + 1, 0, 1);
                 var lastDay = new Date(date.getFullYear() + 2, 0, 0);
                 day1 = dateFormat(firstDay, "yyyy-mm-dd");
                 day2 = dateFormat(lastDay, "yyyy-mm-dd");
                 day3 = dateFormat(firstDay, "yyyy");
                 document.getElementById('day2_qe').value = day3;
                 document.getElementById('day1_qe').value = day1;
             }
         }
     }
      
 if(document.getElementById("range_qe").value === "range")
 {
     $(function()                                                                   //function for date-pick
     {
         $( "#day1_qe" ).datepicker('destroy');
         $( "#day1_qe" ).datepicker({ dateFormat: 'yy-mm-dd',yearRange: "1922:2015" , changeYear: true,   background: '#ff0000', dayNamesMin: ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'] });
     }); 
    $(function()                                                                    //function for date-pick
     {
         $( "#day2_qe" ).datepicker('destroy');
         $( "#day2_qe" ).datepicker({ dateFormat: 'yy-mm-dd',yearRange: "1922:2015" , changeYear: true,   background: '#ff0000', dayNamesMin: ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'] });
     }); 
     day1 = document.getElementById('day1_qe').value;
     day2 = document.getElementById('day2_qe').value;
 }
 else
 {
     $( "#day1_qe" ).datepicker('destroy');
     $( "#day2_qe" ).datepicker('destroy');  
    // alert(date1);
 } 
date2 = day1+"/"+day2;    
 
$.post('data_connect.php', { date1: date2 }, function(result) { 
    var obj;
    
    var str2 = 'No Data';                                                           //diaplay this not data is there
    if(result.indexOf(str2) === -1)                                                  // check result value and str2 value equal or not
    {
        var obj = jQuery.parseJSON(result);                                         //parsing retrieve value
    }
     // deleting previous table row before inserting new value 
    var table1 = document.getElementById('dyn_t_qe');                                  //take an object of table id dyn_t
    var rowCount = table1.rows.length - 1;                                          // count total row
    for(var i=rowCount; i>1; i--)                                                   // loop for deleting row
    {
        var row = table1.rows[i];                    
        table1.deleteRow(i);
        rowCount--;
    }
     // inserting table row with new values
    var table = document.getElementById('dyn_t_qe');
    var i,j,total_row = obj.b;                                                      // it will total number of value
    var initial_cell = 1;                                                           //initial cell = 2 bcoz in array data we want start from 2
    var total_cell = 7;                                                            // total_cell bcoz we want data till only
    var rowCount = table.rows.length;

    for(j=0;j<total_row;j++)
    {
    var cell_no = 0;                                                                //for every row cell_no start from 0
    var row = table.insertRow(rowCount);                                            //inerting row
    if(j % 2 === 0)                                                                  //display row in alternate colour
    row.bgColor = 'grey';
    else
    row.bgColor = '#4f4d4d';
    for(i=initial_cell;i<total_cell;i++)                                            //loop for create and inserting value in cell
        {
        var cell1 = row.insertCell(cell_no);                                        //create cell by cell_number
        
            if(i === initial_cell + 1)                                               // if cell is for date then convert yyyy-mm-dd format to 
            {
                element1 = dateFormat(obj.a[i], "dd mmm yyyy");
            }
            else if(i === initial_cell + 2)                                               // if cell is for date then convert yyyy-mm-dd format to 
            {
                if(obj.a[i] === "00:00:00")
                {
                    obj.a[i] = "";
                }
                 var time1;
               time1 = tConvert(obj.a[i]);
                element1 = time1;
            } 
       
              else
                {
                  element1 = obj.a[i];
                }
        cell1.innerHTML = element1;
        cell_no++;         
    }
 initial_cell = initial_cell + 7;
 total_cell = total_cell + 7;
 }
 // hide/unhide table cell for historical data
 if(day1 < "2014-10-01")
{
 
    var table1 = document.getElementById('dyn_t_qe');                                  //take an object of table id dyn_t
    var rowCount = table1.rows.length - 1;                                          // count total row
    for(var i=rowCount; i>1; i--)                                                   // loop for deleting row
    {
        var row = table1.rows[i];                    
        //table1.deleteRow(i);
        row.deleteCell(1);
        row.deleteCell(1);
        row.deleteCell(2);
        rowCount--;
    }
    document.getElementById("exp_time").style.display = 'none';
    document.getElementById("forcast").style.display = 'none';
    document.getElementById("result").style.display = 'none';
    document.getElementById("edate").style.display = 'none';
}
else
{
    $('#exp_time').show();
    $('#forcast').show();
    $('#result').show();
    $('#edate').show();    
}
 
});
}
   var   sort1_check = 0, sort2_check = 0;                                           //counter variable for counting sort button press
 // function for sorting value by company name or date
function sorting_qe(value)
  {
      var order;
      if(value === 'sort1')
        {
            sort1_check++;
            if(sort1_check % 2 === 0)
            {
                order = "desc";
            }
            else if(sort1_check % 2 !== 0)
            {
                order = "asc";
            }
         }
      else if(value === 'sort2')
        {
             sort2_check++;
             if(sort2_check % 2 === 0)  
             {
                order = "desc";
             }
             else if(sort2_check % 2 !== 0)
             {
                order = "asc";
             }
         }
    // alert(date1);
      var ar_data = {     
                date1    : date2,
                sort_value  : value,
                order : order
            };
          
      $.post('sort_data_connect.php', { ar_data : ar_data }, function(result) { 
               var obj;
 
    var str2 = 'No Data';  
    //diaplay this not data is there
    
    if(result.indexOf(str2) === -1)                                                  // check result value and str2 value equal or not
    {
        var obj = jQuery.parseJSON(result);                                         //parsing retrieve value
    }
     // deleting previous table row before inserting new value 
    var table1 = document.getElementById('dyn_t_qe');                                  //take an object of table id dyn_t
    var rowCount = table1.rows.length - 1;                                          // count total row
    for(var i=rowCount; i>1; i--)                                                   // loop for deleting row
    {
        var row = table1.rows[i];                    
        table1.deleteRow(i);
        rowCount--;
    }
     // inserting table row with new values
    var table = document.getElementById('dyn_t_qe');
    var i,j,total_row = obj.b;                                                      // it will total number of value
    var initial_cell = 1;                                                           //initial cell = 2 bcoz in array data we want start from 2
    var total_cell = 7;                                                            // total_cell bcoz we want data till only
    var rowCount = table.rows.length;

    for(j=0;j<total_row;j++)
    {
    var cell_no = 0;                                                                //for every row cell_no start from 0
    var row = table.insertRow(rowCount);                                            //inerting row
    if(j % 2 === 0)                                                                  //display row in alternate colour
    row.bgColor = 'grey';
    else
    row.bgColor = '#4f4d4d';
    for(i=initial_cell;i<total_cell;i++)                                            //loop for create and inserting value in cell
        {
        var cell1 = row.insertCell(cell_no);                                        //create cell by cell_number
        
            if(i === initial_cell + 1)                                               // if cell is for date then convert yyyy-mm-dd format to 
            {
                element1 = dateFormat(obj.a[i], "dd mmm yyyy");
            }
            else if(i === initial_cell + 2)                                               // if cell is for date then convert yyyy-mm-dd format to 
            {
                if(obj.a[i] === "00:00:00")
                {
                    obj.a[i] = "";
                }
                  var time1;
               time1 = tConvert(obj.a[i]);
                element1 = time1;
            }
            
       
              else  if(i === initial_cell + 3)                  
                {
                      element1 = "";                     
                }
              else
                {
                  element1 = obj.a[i];
                }
        cell1.innerHTML = element1;
        cell_no++;         
    }
 initial_cell = initial_cell + 7;
 total_cell = total_cell + 7;
 }
  if(day1 < "2014-10-01")
{
 
    var table1 = document.getElementById('dyn_t_qe');                                  //take an object of table id dyn_t
    var rowCount = table1.rows.length - 1;                                          // count total row
    for(var i=rowCount; i>1; i--)                                                   // loop for deleting row
    {
        var row = table1.rows[i];                    
        //table1.deleteRow(i);
        row.deleteCell(1);
        row.deleteCell(1);
        row.deleteCell(2);
        rowCount--;
    }
    document.getElementById("exp_time").style.display = 'none';
    document.getElementById("forcast").style.display = 'none';
    document.getElementById("result").style.display = 'none';
    document.getElementById("edate").style.display = 'none';
}
else
{
    $('#exp_time').show();
    $('#forcast').show();
    $('#result').show();
    $('#edate').show();
    
}
        });
}
function tConvert (time) {
  // Check correct time format and split into components
  time = time.toString ().match (/^([01]\d|2[0-3])(:)([0-5]\d)(:[0-5]\d)?$/) || [time];

  if (time.length > 1) { // If time format correct
    time = time.slice (1);  // Remove full string match value
    //alert(time);
    time[5] = +time[0] < 12 ? 'AM' : 'PM'; // Set AM/PM
    time[0] = +time[0] % 12 || 12; // Adjust hours
    time[3] = " ";
  }
  return time.join (''); // return adjusted time or original string
}




