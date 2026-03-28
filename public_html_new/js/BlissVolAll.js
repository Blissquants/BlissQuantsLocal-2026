var min,max, get_duration,strike_selected;
$( document ).on( 'keydown', function ( e ) {
if ( e.keyCode === 27 ) {
        $('#chartdiv_vol_all').hide();
    }
});

$(document).on('click', function(e) 
{
 
            var ac = "result";
       
   
       
        
        $('img').click(function()
                            { //a
                        var image_name = $(this).attr('name');
                        //alert(image_name);
                        var image_name2 = image_name.split('/');
                        
                        if(image_name2[1])
                        {                    
                            var strike_num = image_name2[1].split('-');
                             
                            showdata2(image_name2[0],strike_num[0],strike_num[1]);
                        }
                        else
                        {var image_name_spread = image_name.split('|');
                             
                            show_spread_chart(image_name_spread[0],image_name_spread[1],image_name_spread[2]);
                               
                        }
                            });  
});
function for_hover(ids)
{
 
   document.getElementById(ids).style.backgroundColor = "#ff0000";
   
}
function for_hout(ids)
{
 
   document.getElementById(ids).style.backgroundColor = "rgb(132,194,37)";
   
}
var date1 = "2014-01-09/2014-12-31",date2,day1,day2,day3,week_date;  
var sort,sort_count = 0,search,cnt = 0;
function range_sel(duration) //passing selected duration today,week or month
{    
    if(duration === 'sort')
    {
        sort_count++;
        if(sort_count % 2 === 0)
        {
           sort = "desc";
          // search = "";
        }
        else if(sort_count % 2 !== 0)
        {
           sort = "asc";
         //  search = "";
        }
    }
    else if(duration === 'week' || duration === 'fifteen' || duration === 'one_m' || duration === 'three_m' || duration === 'all' || duration === '1day')
    {
        sort = "desc";
      //  search = "";
    }
    else
    {
        sort = "desc";
       // search = duration;        
    }
 search =  document.getElementById('search1').value;
     get_duration = document.getElementById("range").value;
    // according to select option date will display   
   if(get_duration === 'week')
     {
         var c_date = new Date();
         var firstDay = new Date(c_date);
         firstDay.setDate(firstDay.getDate() - 7);                                  // 7 days before date
         var lastDay = c_date;                                                      // todays date
     
         day1 = dateFormat(firstDay, "yyyy-mm-dd");                                 //formating date
         day2 = dateFormat(lastDay, "yyyy-mm-dd");        
     }
     else if(get_duration === 'fifteen')
     {
         var c_date = new Date();
         var firstDay = new Date(c_date);
         firstDay.setDate(firstDay.getDate() - 15);                                 // 15 days before date
         var lastDay = c_date;                                                      // todays date     
         day1 = dateFormat(firstDay, "yyyy-mm-dd");                                 //formating date
         day2 = dateFormat(lastDay, "yyyy-mm-dd");         
     }
    else if(get_duration === 'one_m')
     {
         var c_date = new Date();
         var firstDay = new Date(c_date);
         firstDay.setDate(firstDay.getDate() - 30);                                 // 1 month before date
         var lastDay = c_date;                                                      // todays date
     
         day1 = dateFormat(firstDay, "yyyy-mm-dd");                                 //formating date
         day2 = dateFormat(lastDay, "yyyy-mm-dd");          
     }
     else if(get_duration === 'three_m')
     {
            var c_date = new Date();
         var firstDay = new Date(c_date);
         firstDay.setDate(firstDay.getDate() - 91);                                 // 3 Month before date
         var lastDay = c_date;                                                      // todays date     
         day1 = dateFormat(firstDay, "yyyy-mm-dd");                                 //formating date
         day2 = dateFormat(lastDay, "yyyy-mm-dd");         
     } 
     else if(get_duration === 'all')
     {
            var c_date = new Date();
         var firstDay = new Date(c_date);
         firstDay.setDate(firstDay.getDate() - 400);                                 // all days before date
         var lastDay = c_date;                                                      // todays date     
         day1 = dateFormat(firstDay, "yyyy-mm-dd");                                 //formating date
         day2 = dateFormat(lastDay, "yyyy-mm-dd");         
     } 
     else if(get_duration === '1day')
     {
         var c_date = new Date();
         var firstDay = new Date(c_date);
         firstDay.setDate(firstDay.getDate());                                  // 7 days before date
         var lastDay = c_date;                                                      // todays date
     
         day1 = dateFormat(firstDay, "yyyy-mm-dd");                                 //formating date
         day2 = dateFormat(lastDay, "yyyy-mm-dd");        
        
     }
date1 = day1+"/"+day2; 
                  
             
 var ar_data = {     
            date1 : date1,
            sort  : sort,
            search : search
            };
             // alert(ar_data['search']);
$.post('vol_all_connect.php', { ar_data : ar_data }, function(result) { 
 //alert(result);
    var obj;    
    var str2 = 'No Data';    //display this not data is there
  
    if(result.indexOf(str2) == -1)                                                  // check result value and str2 value equal or not
    {        
        var obj = jQuery.parseJSON(result);                                         //parsing retrieve value     
         //alert(obj.b);
    
        $('#vol-table').DataTable( {
        data: obj.a,
        
        "bDestroy": true,//destroy last table 
					"processing": true,
					
                                         "deferRender": true,
                                         "lengthMenu": [5,10, 25, 50, 100,500],
                                         "iDisplayLength": 50,
                                         // "searching": true,
                                         "scrollY":  "350px",
                                         "dom":' <"top">t<"bottom"p>l',
                                         "order": [[ 0, "asc" ]],
                                            language: {

                                                    oPaginate: {
                                             "sNext":">",
                                           "sPrevious":"<",
                                     },
                                     "sEmptyTable": "No result scheduled",
                                            "sInfoFiltered": "" //remove filter label text on searching
                                        },
        columns: [
            { title: "Script" },
            { title: "Strike" },
            { title: "Min-Max IV" },
            { title: "Current IV" },
            { title: "delta" },
            { title: "Chart" },
            { title: "Options" }
           
           
            
        ]
    } );
   
    // $.fn.DataTable.ext.pager.numbers_length = 5; //paginate number on button
   // $('.dataTables_filter input').addClass('form-control control_color');
  $('.dataTables_length select').addClass('control_color');
    }  
    
 });

 $.post('vol_spread.php', function(result) { 
 
    var obj;    
    var str2 = 'No Data';    //display this not data is there
 //alert(result);
    if(result.indexOf(str2) == -1)                                                  // check result value and str2 value equal or not
    {        
        var obj = jQuery.parseJSON(result);                                         //parsing retrieve value     
         
    
        $('#spread-table').DataTable( {
        data: obj.a,
        
        "bDestroy": true,//destroy last table 
					"processing": true,
					
                                         "deferRender": true,
                                         "lengthMenu": [5,10, 25, 50, 100],
                                         "iDisplayLength": 50,
                                         // "searching": true,
                                         "scrollY":  "350px",
                                         "dom":' <"top">t<"bottom"p>l',
                                         "order": [[ 0, "asc" ]],
                                            language: {

                                                    oPaginate: {
                                             "sNext":">",
                                           "sPrevious":"<",
                                     },
                                     "sEmptyTable": "No result scheduled",
                                            "sInfoFiltered": "" //remove filter label text on searching
                                        },
        columns: [
            { title: "Script" },
            { title: "Strike" },
            { title: "vol" },
            { title: "spread" },
            { title: "premium" },
            { title: "options" },
             { title: "graph" }
           
            
        ]
    } );
   
    // $.fn.DataTable.ext.pager.numbers_length = 5; //paginate number on button
   // $('.dataTables_filter input').addClass('form-control control_color');
  $('.dataTables_length select').addClass('control_color');
    }  
    
 });
}
  $('#chartdiv_vol_all_all').css({
             top: 200,
             left: 600           
         });

  function show_chart(strName)
                {                     
                                                                                // function call when click on image 
                          $('#chartdiv_vol_all').show();
                        
                        make_chart(strName,max,min);                                               // create chart function (blissearning.php)                    
                 
                 }

//time format convertor
function hours_am_pm(time) {
        var hours = time[0] + time[1];
        var min = time[3] + time[4];
        if (hours < 12) {
            return hours + ':' + min + ' AM';
        } else {
            hours=hours - 12;
            hours=(hours.length < 10) ? '0'+hours:hours;
            return hours+ ':' + min + ' PM';
        }
    }
  // shades in heatmap 
function shadeColor2(color, percent) {   
    var f=parseInt(color.slice(1),16),t=percent<0?0:255,p=percent<0?percent*-1:percent,R=f>>16,G=f>>8&0x00FF,B=f&0x0000FF;
    return "#"+(0x1000000+(Math.round((t-R)*p)+R)*0x10000+(Math.round((t-G)*p)+G)*0x100+(Math.round((t-B)*p)+B)).toString(16).slice(1);
}
// to show chart
function showdata2(eq,strike,option)
{
         cnt = 0;
    var get_duration = document.getElementById("range").value;  
    //var eq;
    var max,min;
   
    
    
date1 = day1+"/"+day2;  
//search = eq;
sort = "DESC";


 var ar_data = {     
            date1 : date1,
            sort  : sort,
            strike : strike,
            search : eq,
            option : option
            };
       //  alert(strike);  
$.post('vol_all_connect.php', { ar_data : ar_data }, function(result) { 
    var obj;    
    var str2 = 'No Data';                                                           //display this not data is there

   //alert(result);
    if(result.indexOf(str2) == -1)                                                  // check result value and str2 value equal or not
    {        
        var obj = jQuery.parseJSON(result);                                         //parsing retrieve value     
    }  
     /*st = obj.a[0][0] + "<br>Max : " +  obj.a[0][1] + "<br>Min : " +  obj.a[0][2] + "<br>Current : " +  obj.a[0][3]  ;
    // alert(st);
     if(st != "")
        {
            //alert(st);
            var title = st;
            $('<p class="tooltip"></p>').html(title).appendTo('body').fadeIn(10);
  
        }*/
    max = obj.a[0][2];
    strike_selected = obj.a[0][1];
   // alert("fds");
    
    });
    
    
         
         $('#chartdiv_vol_all').css({
             top: 200,
             left: 600           
         });
        
    // });
       
     $('#chartdiv_vol_all').show();
   
                         make_chart(eq,max,strike_selected,strike,option);                                      // create chart function (blissearning.php)                    
                 
  
}
function show_spread_chart(eq,option,strike)
{ 
     $('#chartdiv_vol_all').show();
         
    var clr = [];    
    var chartData;
    
  //  var get_duration_val = document.getElementById("range2").options[document.getElementById("range2").selectedIndex].text;;
        
   // var data1 =  c_name2 + " IV  Min-Max  :    " + max + " strike: " +strike_selected+ " " +option + "     Blue mark is an expiry week";
    // function for get value from url 
  
    chartData = generateChartData_spread(eq,option,strike);

                   
var chart = AmCharts.makeChart("chartdiv_vol_all", {    
    "type": "serial",
    "theme": "none",
    "color" : "#fff",
    "pathToImages": "amstockchart/amcharts/images/",
    
    "dataProvider": chartData,                       // data pass from chartData array
   // "dataDateFormat" = "YYYY-MM-DD, JJ:NN:SS",
    "valueAxes": [{
        "id":"v1",
        "axisColor": "#84C225",
        "axisThickness": 2,
        "gridAlpha": 0,
        "axisAlpha": 1,        
        "position": "left",
        "color":"#84C225"
    }],
    "graphs": [{
        "valueAxis": "v1",
        "lineColor": "#84C225",
        //"customBullet": "bliss_icon.ico",
        "bulletSize": "15",
        "bulletBorderThickness": 50,
        "hideBulletsCount": 50,
        "title": "spread",     
        "valueField": "spread",
       "balloonText": "[[delta_text]]" ,
		"fillAlphas": 0
    }],
    
        "legend": {                                     // line colour with information at below
        //"useGraphSettings": true,
         "color" : "#84C225",                           // text colour 
        // "data" :[{title: data1}],   
         verticalGap : 0,
         fontSize : 10,
         markerType : "none",
         autoMargins : false,
         marginLeft : 0,
       //  labelText : data1,
        
         //textClickEnabled:true,
         switchable : false,
         position:"top"
         
      //  switchType : "V",         
    },
    "ChartScrollbarSettings ": {
       
        "enabled" : false
        
    },
   
    "chartCursor": {
        "cursorPosition": "mouse",
        "categoryBalloonColor": "#0000ff",
        "categoryBalloonEnabled": true,
       "categoryBalloonDateFormat": "DD MMM, JJ:NN:SS",        
    },
   "categoryField": "date",
   
    "categoryAxis": {
        "parseDates": true,
        "axisColor": "#DADADA",
        "minorGridEnabled": true,
        "minPeriod": "mm",
        "equalSpacing" : true
      //  "dateFormats": [{period:"hh",format:"YYYY-MM-DD,HH:NN:SS"}]
    }
});

chart.addListener("dataUpdated", zoomChart);

zoomChart();                               // create chart function (blissearning.php)                    
                 
  
}
//show chart on hover


function hidedata() 
{
        if(cnt == 0)
        $('#chartdiv_vol_all').hide();
    /* $('#chartdiv_vol_all').css({
             top: 0,
             left: 0,             
         })*/
   $(this).unbind('mousemove');  //remove mouse move function
}

$(function() 
{
  
   $('#chartdiv_vol_all').hide();
});
$(document).on('click', function(e) 
{
   // if($("#chartdiv_vol_all").css('visibility') !== 'hidden')
       if ($(e.target).closest('#chartdiv_vol_all').length ) 
        {
           $('#chartdiv_vol_all').hide();
           cnt = 0;
        } 
});
 var c_name = "";
function make_chart(c_name2,max,strike_selected,strike,option)
{   
    var clr = [];    
    var chartData;
 
  //  var get_duration_val = document.getElementById("range2").options[document.getElementById("range2").selectedIndex].text;;
        
    var data1 =  c_name2 + " IV  Min-Max  :    " + max + " strike: " +strike_selected+ " " +option + "     Blue mark is an expiry week";
    // function for get value from url 
  
    chartData = generateChartData(c_name2,strike,option);

var chart = AmCharts.makeChart("chartdiv_vol_all", {    
    "type": "serial",
    "theme": "none",
    "color" : "#fff",
    "pathToImages": "amstockchart/amcharts/images/",
    
    "dataProvider": chartData,                       // data pass from chartData array
   // "dataDateFormat" = "YYYY-MM-DD, JJ:NN:SS",
    "valueAxes": [{
        "id":"v1",
        "axisColor": "#84C225",
        "axisThickness": 2,
        "gridAlpha": 0,
        "axisAlpha": 1,        
        "position": "left",
        "color":"#84C225"
    }],
    "graphs": [{
        "valueAxis": "v1",
        "lineColor": "#84C225",
        //"customBullet": "bliss_icon.ico",
        "bulletSize": "15",
        "bulletBorderThickness": 50,
        "hideBulletsCount": 50,
        "title": "Vol",
        "lineColorField" : "lineColor",
        "fillColorsField" : "lineColor",
       // "balloonText": "[[iv_text]]" ,
        "valueField": "vols",
        "balloonText": "[[delta_text]]" ,
		"fillAlphas": 0
    }],
    
        "legend": {                                     // line colour with information at below
        //"useGraphSettings": true,
         "color" : "#84C225",                           // text colour 
        // "data" :[{title: data1}],   
         verticalGap : 0,
         fontSize : 10,
         markerType : "none",
         autoMargins : false,
         marginLeft : 0,
         labelText : data1,
        
         //textClickEnabled:true,
         switchable : false,
         position:"top"
         
      //  switchType : "V",         
    },
    "ChartScrollbarSettings ": {
       
        "enabled" : false
        
    },
   
    "chartCursor": {
        "cursorPosition": "mouse",
        "categoryBalloonColor": "#0000ff",
        "categoryBalloonEnabled": true,
       "categoryBalloonDateFormat": "DD MMM, JJ:NN:SS",        
    },
   "categoryField": "date",
   
    "categoryAxis": {
        "parseDates": true,
        "axisColor": "#DADADA",
        "minorGridEnabled": true,
        "minPeriod": "mm",
        "equalSpacing" : true
      //  "dateFormats": [{period:"hh",format:"YYYY-MM-DD,HH:NN:SS"}]
    }
});

chart.addListener("dataUpdated", zoomChart);

zoomChart();
}
function generateChartData(c_name2,strike,option) 
{  
    var nope = "";
    var arr_data = [];
    var time;
    
    $.ajaxSetup({async: false});
    var ar_data = {     
            date1 : date1,
            c_name2 : c_name2,
            strike : strike,
            option : option
            };
        //    alert(ar_data['option']);
    $.post('vol_all_graph_connect.php',{ ar_data : ar_data }, function(result)                       // retrive values from india vix table
    {        
        var str2 = 'No Data';
      //alert(result);
        if(result.indexOf(str2) === -1)
        {   
            arr_data = jQuery.parseJSON(result);
        }
        else
        {
            nope = "no"; 
        }
       
    });	
    // 
   var chartData = [];
    var i=0,j=0;
    var st = "";
//alert(new Date(arr_data.a[j] + " " + arr_data.a[j+2]));
    for (var i = 0; i < parseInt(arr_data.b); i++) {
       
     
       arr_data.a[j] = dateFormat(arr_data.a[j], "yyyy/mm/dd");  
       
 var newDate = new Date(arr_data.a[j]+ " " + arr_data.a[j+2]);// + " " + arr_data.a[j+2]); if we do both date and time then chart is not visisble in mozila

        //  newDate = newDate    
        /*  if(get_duration === '1day')
     {
        var newDate = new Date(arr_data.a[j+2]);      
         newDate.setMinutes(newDate.getMinutes() + i);
     }  */
        var vols = parseFloat(arr_data.a[j+1]);
       var strike = arr_data.a[j+5];
       var call_price = arr_data.a[j+6];
          var spot_price = arr_data.a[j+7];
        var delta= "IV : " + vols + "<br>delta: " + arr_data.a[j+4] + "<br>strike: " + arr_data.a[j+5]+ "<br>Call Price: " + arr_data.a[j+6]+ "<br>Spot Price: " + arr_data.a[j+7];
       
      var days_of_expiry = parseFloat(arr_data.a[j+3]);
      var lineColor = "#84C225";
    //AmCharts.formatDate(newDate     , "DD MMM, YYYY");
    if(days_of_expiry < 4 )
        lineColor = "#0000FF";
    
        chartData.push({
            date: newDate,
            vols: vols,
            lineColor: lineColor,
            time:time,
            delta_text:delta
            
        });
        j = j+8;
    }
    return chartData;
}
// this method is called when chart is first inited as we listen for "dataUpdated" event
function zoomChart() {
    // different zoom methods can be used - zoomToIndexes, zoomToDates, zoomToCategoryValues
    chart.zoomToIndexes(chart.dataProvider.length - 20, chart.dataProvider.length + 10);
}

function generateChartData_spread(c_name2,option,strike) 
{ 
    var nope = "";
    var arr_data = [];
    var time;
    
    $.ajaxSetup({async: false});
    var ar_data = { 
        date1 : date1,
            c_name2 : c_name2,
            option : option,
            strike : strike
            };
           
        //   alert(ar_data['strike']);
    $.post('vol_spread_graph_connect.php',{ ar_data : ar_data }, function(result)                       // retrive values from india vix table
    {        
        var str2 = 'No Data';
         
        if(result.indexOf(str2) === -1)
        {   
            arr_data = jQuery.parseJSON(result);
        }
        else
        {
            nope = "no"; 
        }
       
    });	
    // 
   var chartData = [];
    var i=0,j=0;
    var st = "";
    var newDate,strike,vol_2,premium_2,spread,delta;
//alert(new Date(arr_data.a[j] + " " + arr_data.a[j+2]));
    for (var i = 0; i < parseInt(arr_data.b); i++) {
       arr_data.a[j] = dateFormat(arr_data.a[j], "yyyy/mm/dd");  
       
 newDate = new Date(arr_data.a[j]+ " " + arr_data.a[j+1]);// + " " + arr_data.a[j+2]); if we do both date and time then chart is not visisble in mozila

  
       
        spread = parseFloat(arr_data.a[j+3]);
        strike = arr_data.a[j+4];
        vol_2 = arr_data.a[j+5];
        premium_2 = arr_data.a[j+6];
          delta = "Spread : " + spread + "<br>strike: " + strike + "<br>vol: " + vol_2+ "<br>premium: " + premium_2;
    // alert(spread);
        chartData.push({
            date: newDate,
            spread: spread,
            delta_text:delta
            
        });
        j = j+7;
    }
    return chartData;
}