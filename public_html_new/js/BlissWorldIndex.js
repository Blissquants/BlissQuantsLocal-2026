setInterval(function() 
        {
           display_wi_table();
        }, 3000);
$(document).ready(function() {
    display_wi_table();
    
});
/*function clear_storage(){
  //  localStorage.clear();
    //alert("fd");
     //localStorage.setItem("previous_value", "");
}*/
var pre_value = [];
function display_wi_table(){
    // var select1 = document.getElementsByName("quality").value; 
     var select1 = $('#filterDay label.active input').val();
   //alert(select1);
    $.post('world_indices_connect.php', { data : select1 }, function(result) {          
    var obj;    
    var str2 = 'No Data';                                                           //display this not data is there
//alert(result);
    if(result.indexOf(str2) === -1)                                                  // check result value and str2 value equal or not
    {        
        var obj = jQuery.parseJSON(result);                                         //parsing retrieve value     
    }
   
 //alert(pre_value);
    var table1 = document.getElementById('wi_dyn_table2');
    var rowCount = table1.rows.length - 1;                                          // count total row
    for(var i=rowCount; i>0; i--)                                                   // loop for deleting row
    {
        var row = table1.rows[i];                    
        table1.deleteRow(i);
        rowCount--;
    }

        
        var table = document.getElementById('wi_dyn_table2');
    var i,j,font_color,total_row = obj.b;                                                      // it will total number of value
    var total_cell = 6;                                                            // total_cell bcoz we want data till only
    var rowCount = table.rows.length;
    var d = new Date();
    var n = d.getDay(); //give current day value in integer eg:-monday=1
//alert(total_row );
   for(j=0;j<total_row;j++)
    {           
    var cell_no = 0;                                                                //for every row cell_no start from 0
    var row = table.insertRow(rowCount);                                            //inerting row
    if(j % 2 == 0)                                                                  //display row in alternate colour
    row.bgColor = 'grey';
    for(i=0;i<6;i++)                                            //loop for create and inserting value in cell
        {
        var cell1 = row.insertCell(cell_no);                                        //create cell by cell_number
           font_color = '#696969';
                var stime=obj.a[j][1];
           
                  var currenttimeless25min= convertsystemtimeless25();
                  var currenttimemore10min= convertsystemtimemore10();
                 var lasttradetime =   ConvertTimeformat("24", stime);
                 
             /*     if (pre_value.length == obj.a.length)  {
                         font_color = '#696969';
                    if(currenttimeless25min < lasttradetime && lasttradetime < currenttimemore10min  )
                    {
                        
                        font_color = '#ffffff';
                        
                    }
                    else
                    {
                        font_color = '#696969';
                    }
                  }  */
                // alert(n);
            if(i == 0)                                               // if cell is for date then convert yyyy-mm-dd format to 
            
            {
                  if(currenttimeless25min < lasttradetime && lasttradetime < currenttimemore10min && n != 6 && n != 0)
                    {
                        
                        font_color = '#ffffff';
                        
                    }
                    else
                    {
                        font_color = '#696969';
                    }
                   cell1.style.color = font_color;
               
               element1 = obj.a[j][4];
            }
            else if(i == 1)                                          // if cell is for date then convert yyyy-mm-dd format to 
            {
                 
                  if(currenttimeless25min < lasttradetime && lasttradetime < currenttimemore10min && n != 6 && n != 0)
                    {
                        
                        font_color = '#ffffff';
                        
                    }
                    else
                    {
                        font_color = '#696969';
                    }
                    cell1.style.color = font_color;
               
                element1 = obj.a[j][6];
            }
            
              else  if(i == 3)                  
                {
                  cell1.style.color  = '#696969';
               if (pre_value.length == obj.a.length)  {
                     if(currenttimeless25min < lasttradetime && lasttradetime < currenttimemore10min && obj.a[j][3] < 0 && n != 6 && n != 0)
                    {
                        cell1.style.color = '#ff0000';
                    }
                    else if(currenttimeless25min < lasttradetime && lasttradetime < currenttimemore10min && obj.a[j][3] > 0 && n != 6 && n != 0)
                    {
                        cell1.style.color = '#07DA0F';
                    }
                    else
                    {
                        if(currenttimeless25min < lasttradetime && lasttradetime < currenttimemore10min && n != 6 && n != 0)
                    {
                        
                        font_color = '#ffffff';
                        
                    }
                    else
                    {
                        font_color = '#696969';
                    }
                        
                        cell1.style.color = font_color;
                    }
                }  
                        
                    element1 = /*pre_value[j][0]+ "---" +*/Math.round( obj.a[j][0] * 10 )/ 10 ;
                }
                 else  if(i == 2)                  
                {
                   cell1.style.color  = '#696969';
                  
                   // alert(currenttimeless15min);
                    if(currenttimeless25min < lasttradetime && lasttradetime < currenttimemore10min && n != 6 && n != 0)
                    {
                        
                        font_color = '#ffffff';
                        
                    }
                    else
                    {
                        font_color = '#696969';
                    }
                    cell1.style.color = font_color;
                
                    element1 = obj.a[j][1].toUpperCase();
                    element1 = element1.replace(/(\d+)([A-Z])/g, '$1 $2');/*space between number and letter*/
                  
                   
                //  element1 =  element1.split('P').join(' '); 
                   /* var element1 = element1;
element1 = element1.replace(/(\d+)/g, function (_, num){
    console.log(num);
    return ' ' + num + ' ';
});*/
                }
                else  if(i == 4)                  
                {       
                    cell1.style.color  = '#696969';
                    if ( pre_value.length == obj.a.length)  {
                    
                      
                    if(currenttimeless25min < lasttradetime && lasttradetime < currenttimemore10min && obj.a[j][3] < 0 && n != 6 && n != 0)
                    {
                        cell1.style.color = '#ff0000';
                    }
                    else if(currenttimeless25min < lasttradetime && lasttradetime < currenttimemore10min && obj.a[j][3] > 0 && n != 6 && n != 0)
                    
                    { 
                        cell1.style.color = '#07DA0F';
                    }
                    else
                    {
                        if(currenttimeless25min < lasttradetime && lasttradetime < currenttimemore10min && n != 6 && n != 0)
                    {
                        
                        font_color = '#ffffff';
                        
                    }
                    else
                    {
                        font_color = '#696969';
                    }
                        cell1.style.color = font_color;
                    }
                }  
                    
                    if(obj.a[j][3] > 0)
                    {
                         element1 ='+'+Math.round( obj.a[j][3] * 10 )/ 10 ; 
                    }
                    else
                    {
                        element1 =Math.round( obj.a[j][3] * 10 )/ 10 ; 
                    }
                }
              else
                {
                     cell1.style.color  = '#696969';
                       if ( pre_value.length == obj.a.length)  {
                    
                      
                    if(currenttimeless25min < lasttradetime && lasttradetime < currenttimemore10min && obj.a[j][3] < 0 && n != 6 && n != 0)
                    {
                        cell1.style.color = '#ff0000';
                    }
                    else if(currenttimeless25min < lasttradetime && lasttradetime < currenttimemore10min && obj.a[j][3] > 0 && n != 6 && n != 0)
                    
                    { 
                        cell1.style.color = '#07DA0F';
                    }
                    else
                    {
                        if(currenttimeless25min < lasttradetime && lasttradetime < currenttimemore10min && n != 6 && n != 0)
                    {
                        
                        font_color = '#ffffff';
                        
                    }
                    else
                    {
                        font_color = '#696969';
                    }
                        cell1.style.color = font_color;
                    }
                }  
                    
                    // cell1.style.color = '#696969';
              
                  element1 = Math.round( obj.a[j][2] * 10 )/ 10 + "%";
              }
                
        cell1.innerHTML = element1;
       cell1.style.width = "700px";    
        cell_no++; 

        }
    
     }
     pre_value = obj.a; 
    
 //localStorage.removeItem('previous_value');
 //alert(JSON.parse(localStorage.getItem("previous_value")));
// localStorage.setItem("previous_value", JSON.stringify(obj.a));
 // alert(JSON.parse(localStorage.getItem("previous_value")));
     });


}

                 function convertsystemtimeless25(){
                    var dat= new Date();
                    dat.setMinutes(dat.getMinutes()-25);
                    var hours = dat.getHours();
                    var minutes = dat.getMinutes();
                    if (hours < 10) hours = "0" + hours;
                    if (minutes < 10) minutes = "0" + minutes;
                    return hours + ':' + minutes;
                    }
                    function convertsystemtimemore10(){
                    var dat= new Date();
                    dat.setMinutes(dat.getMinutes()+10);
                    var hours = dat.getHours();
                    var minutes = dat.getMinutes();
                    if (hours < 10) hours = "0" + hours;
                    if (minutes < 10) minutes = "0" + minutes;
                    return hours + ':' + minutes;
                    }
  function ConvertTimeformat(format, str) {
                        var time = str;
                        var hours = Number(time.match(/^(\d+)/)[1]);
                        var minutes = Number(time.match(/:(\d+)/)[1]);
                        var AMPM = time.match(/\s(.*)$/)[1];
                        if (AMPM == "PM" && hours < 12) hours = hours + 12;
                        if (AMPM == "AM" && hours == 12) hours = hours - 12;
                        var sHours = hours.toString();
                        var sMinutes = minutes.toString();
                        if (hours < 10) sHours = "0" + sHours;
                        if (minutes < 10) sMinutes = "0" + sMinutes;
                      return sHours + ":" + sMinutes; 
                     }