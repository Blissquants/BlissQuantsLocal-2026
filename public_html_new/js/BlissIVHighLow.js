
         var min,max, get_duration;
         /*hide on escape button*/
$( document ).on( 'keydown', function ( e ) {
if ( e.keyCode === 27 ) {
        $('#chartdiv_vol').hide();
    }
});
/*display chart on icon click*/
$(document).on('click', function(e) 
{
    $('img').click(function()
        { //a
           var image_name = $(this).attr('name');
          showdata2(image_name);
         // alert(image_name);
        });  
});

var date1 = "2014-01-09/2014-12-31",date2,day1,day2,day3,week_date;  
var sort,sort_count = 0,search,cnt = 0;
function range_sel(duration) //passing selected duration today,week or month
{   
   /* if(duration === 'sort')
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
    }*/
 /*if search argument passed to function then take duration by id else take duration by argument value*/
    if (duration === "search")
    { 
        search =  document.getElementById('search1').value;
        get_duration = document.getElementById('range').value;
    }
    else
    {
        get_duration = duration;
    }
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
    /* else if(get_duration === 'fifteen')
     {
         var c_date = new Date();
         var firstDay = new Date(c_date);
         firstDay.setDate(firstDay.getDate() - 15);                                 // 15 days before date
         var lastDay = c_date;                                                      // todays date     
         day1 = dateFormat(firstDay, "yyyy-mm-dd");                                 //formating date
         day2 = dateFormat(lastDay, "yyyy-mm-dd");         
     }*/
    else if(get_duration === 'one_m')
     {
         var c_date = new Date();
         var firstDay = new Date(c_date);
         firstDay.setDate(firstDay.getDate() - 30);                                 // 1 month before date
         var lastDay = c_date;                                                      // todays date
     
         day1 = dateFormat(firstDay, "yyyy-mm-dd");                                 //formating date
         day2 = dateFormat(lastDay, "yyyy-mm-dd");          
     }
   /*  else if(get_duration === 'three_m')
     {
            var c_date = new Date();
         var firstDay = new Date(c_date);
         firstDay.setDate(firstDay.getDate() - 91);                                 // 3 Month before date
         var lastDay = c_date;                                                      // todays date     
         day1 = dateFormat(firstDay, "yyyy-mm-dd");                                 //formating date
         day2 = dateFormat(lastDay, "yyyy-mm-dd");         
     } */
   /*  else if(get_duration === 'all')
     {
            var c_date = new Date();
         var firstDay = new Date(c_date);
         firstDay.setDate(firstDay.getDate() - 400);                                 // all days before date
         var lastDay = c_date;                                                      // todays date     
         day1 = dateFormat(firstDay, "yyyy-mm-dd");                                 //formating date
         day2 = dateFormat(lastDay, "yyyy-mm-dd");         
     } */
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
            date1 : get_duration,
            search : search
            };
            // $(".modal").show();
            /*get high low data from highlow_vol table in bliss database*/
$.post('highlow_vol_connect.php', { ar_data : ar_data }, function(result) { 
    
    var obj;    
    var str2 = 'No Data';    //display this not data is there
 
    if(result.indexOf(str2) == -1)                                                  // check result value and str2 value equal or not
    {       //  alert(result);
        var obj = jQuery.parseJSON(result);                                         //parsing retrieve value     
     //  alert(obj.a);
        $('#vol-table').DataTable( {
                     data: obj.a,        
                    "bDestroy": true,//destroy last table 
                    "processing": true,

                     "deferRender": true,
                     "lengthMenu": [5,10, 25, 50, 100],
                     "iDisplayLength": 150,
                      "paging": false,
              "scrollY":  "600px",
                     "dom":' <"top">t<"bottom"p>',
                     "order": [[ 5, "asc" ]],
                        language: {

                            oPaginate: {
                           "sNext":">",
                           "sPrevious":"<"
                                },
                            "sEmptyTable": "No result scheduled",
                            "sInfoFiltered": "" //remove filter label text on searching
                        },
                    "aoColumnDefs": [ /* to disable sorting for column*/
                                { 'bSortable': false, 'aTargets': [ 1,3 ] }
                            ],
                        columns: [
                            { title: "Company Name" },
                            { title: "CMP" },
                            { title: "High IV" },
                            { title: "Low IV" },
                            { title: "Current IV" },
                            { title: "Chart" }
                        ]
                } );
  //   alert(obj.c);
    var last_update_time = obj.d;
  //alert(last_update_time);
    document.getElementById('last_update').innerHTML = "Last Updated " + last_update_time;
    $('.dataTables_length select').addClass('control_color');
    
    } 
 });
 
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

// to show chart
function showdata2(eq)
{
   cnt = 0;
   //var get_duration = document.getElementById("range").value;  
   var eq;
   var max,min;
   date1 = day1+"/"+day2;  
   //search = eq;
   //
   sort = "DESC";
          
    $('#chartdiv_vol').css({
        top: 200,
        left: 600 
    });
         
    var mql = window.matchMedia("screen and (max-width: 1000px)")
    if (mql.matches){ // if media query matches
     //alert("Window is 800px or wider")
     $('#chartdiv_vol').css({
                 top: 200,
                 left: 400           
             });
    }
    else{
     // do something else
    }
    $('#chartdiv_vol').show();
     make_chart(eq,max,min);                                      // create chart function (blissearning.php)                    
}
//hide chaRT onload
$(function() 
{  
   $('#chartdiv_vol').hide();
});

 var c_name = "";
function make_chart(c_name2)
{
    var clr = [];    
    var chartData;
   // var get_duration_val = document.getElementById("range2").options[document.getElementById("range2").selectedIndex].text;;
    var data1 =  c_name2;// + " IV  Min-Max  :    Blue mark is an expiry week";
    // function for get value from url 
    chartData = generateChartData(c_name2);
//alert(chartData);
var chart = AmCharts.makeChart("chartdiv_vol", {    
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
       "equalSpacing" : true,
       /*for proper time format in axis with equal spacing*/
       "autoGridCount" :false,
       "gridCount" :6
      //  "dateFormats": [{period:"hh",format:"YYYY-MM-DD,HH:NN:SS"}]
    }
});

chart.addListener("dataUpdated", zoomChart);

zoomChart();
}
function generateChartData(c_name2) 
{   
    var nope = "";
    var arr_data = [];
    var time;
    
    $.ajaxSetup({async: false});
    var ar_data = {     
            date1 : date1,
            c_name2 : c_name2
            };
            //alert(ar_data['c_name2']);
         /*get graph data*/ 
    $.post('vol_graph_connect.php',{ ar_data : ar_data }, function(result)                       // retrive values from india vix table
    {        
        var str2 = 'No Data';
    //    alert(result);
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
    //alert(arr_data.a);
   var chartData = [];
    var i=0,j=0;
    var st = "";
   var newDate,vols,strike,call_price,spot_price,delta,days_of_expiry,lineColor;
    for (var i = 0; i < parseInt(arr_data.b); i++) 
    { 
        arr_data.a[j] = dateFormat(arr_data.a[j], "yyyy/mm/dd");         
        newDate = new Date(arr_data.a[j]+ " " + arr_data.a[j+2]);// + " " + arr_data.a[j+2]); if we do both date and time then chart is not visisble in mozila

        vols = parseFloat(arr_data.a[j+1]);
        strike = arr_data.a[j+5];
        call_price = arr_data.a[j+6];
        spot_price = arr_data.a[j+7];
        delta= "IV : " + vols + "<br>delta: " + arr_data.a[j+4] + "<br>strike: " + arr_data.a[j+5]+ "<br>Call Price: " + arr_data.a[j+6]+ "<br>Spot Price: " + arr_data.a[j+7];
       
         days_of_expiry = parseFloat(arr_data.a[j+3]);
         lineColor = "#84C225";
        
        if(days_of_expiry < 4 )
        { 
            lineColor = "#0000FF";
        }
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

