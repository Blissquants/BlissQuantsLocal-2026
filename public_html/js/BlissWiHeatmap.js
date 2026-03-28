
/*$(function() 
{
   range_heatmap_w();
});

/*setInterval(function() 
        {
           range_heatmap_w();
        }, 1500);*/
  
function range_heatmap_w() //passing selected duration today,week or month
{ 
//alert(date1);
//alert("result");
    $.post('wi2.php', { }, function(result) {          
    var obj;    
    var str2 = 'No Data';                                                           //display this not data is there
 //alert(result);
    if(result.indexOf(str2) === -1)                                                  // check result value and str2 value equal or not
    {        
        var obj = jQuery.parseJSON(result);                                         //parsing retrieve value     
    }
    
    var table1 = document.getElementById('wi_dyn_table');
    var rowCount = table1.rows.length - 1;
    //alert(rowCount);
    table1.style.width = "100%";
    for(var i=rowCount; i>=0; i--) 
    {
       // var row = table1.rows[i];
        table1.deleteRow(i);
        ///alert(i);
        rowCount--;
       // alert(rowCount);
    }
    
  //  var table = document.getElementById('wi_dyn_table');
    var i,j,total_row = obj.b;                                                      // it will total number of value
  //  var rowCount = table1.rows.length;
  //  alert(rowCount); 
    var colour1,colour2 ;//= "#84C225";
     colour1 = "#FFCCCC";
      //colour2 = "#e3f2ce";
      colour2 = "#84C225";
       //alert(colour1);
    for(j=0;j<total_row;j++)
    {  
                if(j % 9 === 0)
                {
                    var cell_no = 0;                                                                //for every row cell_no start from 0
                    var row = table1.insertRow(table1.rows.length);                            //inerting row

                }           
                var cell1 = row.insertCell(j % 9);                                        //create cell by cell_number
                element1 = obj.a[j][5]+"<br><span style='color:blue'>"+Math.round( obj.a[j][2] * 10 ) / 10+"</span><br><b>"+Math.round( obj.a[j][3] * 10 ) / 10+"%</b>";             
                cell1.innerHTML = element1;          
                cell1.style.height = '100px';
                cell1.style.width = '100px';
               // cell1.width = "22%";
                if(obj.a[j][4] < 0)   
                 {//colour = "#ff0000";
                    
                     colour1 = blend(colour1,"#ff8181",  0.05)
                    cell1.bgColor = colour1;
                    //cell1.innerHTML = colour1;
                }
                 else
                 {
                     colour2 = shadeColor2(colour2, 0.05);
                    cell1.bgColor = colour2;
                }                      
            }       
     });


}
function blendRGBColors(c0, c1, p) {
    var f=c0.split(","),t=c1.split(","),R=parseInt(f[0].slice(4)),G=parseInt(f[1]),B=parseInt(f[2]);
    return "rgb("+(Math.round((parseInt(t[0].slice(4))-R)*p)+R)+","+(Math.round((parseInt(t[1])-G)*p)+G)+","+(Math.round((parseInt(t[2])-B)*p)+B)+")";
}
function blend(color1, color2, percent){
    if (color1.length > 7) return blendRGBColors(color1,color2,percent);
    else return blendColors(color1,color2,percent);
}
function blendColors(c0, c1, p) {
    var f=parseInt(c0.slice(1),16),t=parseInt(c1.slice(1),16),R1=f>>16,G1=f>>8&0x00FF,B1=f&0x0000FF,R2=t>>16,G2=t>>8&0x00FF,B2=t&0x0000FF;
    return "#"+(0x1000000+(Math.round((R2-R1)*p)+R1)*0x10000+(Math.round((G2-G1)*p)+G1)*0x100+(Math.round((B2-B1)*p)+B1)).toString(16).slice(1);
}
function shadeColor2(color, percent) {   
    var f=parseInt(color.slice(1),16),t=percent<0?0:255,p=percent<0?percent*-1:percent,R=f>>16,G=f>>8&0x00FF,B=f&0x0000FF;
    return "#"+(0x1000000+(Math.round((t-R)*p)+R)*0x10000+(Math.round((t-G)*p)+G)*0x100+(Math.round((t-B)*p)+B)).toString(16).slice(1);
}

