     var min,max, get_duration;
         /*hide on escape button*/

function range_sel() //passing selected duration today,week or month
{
    var datatable = $('#iv_vol-table').DataTable();
 
datatable.clear()
        .draw();
    
    
  search =  document.getElementById('search1').value;
 // alert(search);
$.post('iv_vol_connect.php', { search : search }, function(result) { 
    // alert("fsdf");
    var obj;    
    var str2 = 'No Data';    //display this not data is there
 
    if(result.indexOf(str2) == -1)                                                  // check result value and str2 value equal or not
    {   //  alert(result); 
        var obj = jQuery.parseJSON(result);   
      //  alert(result); 
     // alert(obj.a);
       /* var
        for()
        {
            
        }*/
        
       //+- alert(obj);//parsing retrieve value   
     //  alert(obj.b);
        $('#iv_vol-table').DataTable( {
                     data: obj.a,        
                    "bDestroy": true,//destroy last table 
                    "processing": true,

                     "deferRender": true,
                     "lengthMenu": [5,10, 25, 50, 100],
                     "iDisplayLength": 20,
                     // "searching": true,
                      "paging": false,
                     "scrollY":  "700px",
                     "dom":' <"top">t<"bottom"p>',
                     "order": [[ 1, "asc" ]],
                        language: {

                            oPaginate: {
                           "sNext":">",
                           "sPrevious":"<"
                                },
                            "sEmptyTable": "No result scheduled",
                            "sInfoFiltered": "" //remove filter label text on searching
                        },
                    "aoColumnDefs": [ /* to disable sorting for column*/
                                { 'bSortable': false, 'aTargets': [ 9,10 ] }
                            ],
                        columns: [
                            { title: "Stock" },
                            { title: "Sector" },
                            { title: "Pr.closed <br> Price" },
                            { title: "Oct-Nov-<br>Dec Mov%" },
                            { title: obj.b+"<br> IV" },
                            { title: "<span style=' text-decoration: underline;'> NSE <br>close vol</span>" },
                            { title: "BQ close" },
                             { title: "<span style=' text-decoration: underline;'>Oct-17 Q<br> Avg IV</span>" },
                            { title: "<span style=' text-decoration: underline;'>Oct-17 Q<br> Min-Max IV </span>" },
                          
                           { title: "<span style=' text-decoration: underline;'>July-17 Q<br> Avg IV </span>" },
                            { title: "<span style=' text-decoration: underline;'>Avg IV <br>2014... </span>" },
                           { title: "<span style=' text-decoration: underline;'>Avg IV <br>2017...</span>" },
                           { title: "Result day<br> Min-Max IV " },
                            { title: "Result Day" },
                            { title: "Market <br> Cap(Cr)" },
                            { title: "Beta" }
                            
                        ]
                } );
   
  
    $('.dataTables_length select').addClass('control_color');
   
    }
   
   
 });
 
}
function showdata2(eq)
{ //alert("ff");
   
    document.getElementById("get_name").value = eq;  
   
   var eq;
  
   
   //search = eq;
   //
    $('#chartdiv_vol').show();
    
    $('#chartdiv_vol').css({
        top: 200,
        left: 400 
    });
           
    /*var mql = window.matchMedia("screen and (max-width: 1000px)")
    if (mql.matches){ // if media query matches
     //alert("Window is 800px or wider")
     
     $('#chartdiv_vol').css({
                 top: 200,
                 left: 400           
             });
    }
    else{
     // do something else
    }*/
   
    
     make_chart(eq);                                      // create chart function (blissearning.php)  
     
}
function showdata_daily_vol(eq,chart_div)
{ 
   
    document.getElementById("get_name").value = eq;  
   
  
   //
  $("#"+chart_div).show();
    

       
     make_chart_daily_vol(eq,chart_div);                                      // create chart function (blissearning.php)  
 //  alert(chart_div);
}
//hide chaRT onload


 var c_name = "";
 var chart;

// this method is called when chart is first inited as we listen for "dataUpdated" event
function zoomChart() {
    // different zoom methods can be used - zoomToIndexes, zoomToDates, zoomToCategoryValues
    
    chart.zoomToIndexes(chart.dataProvider.length - 20, chart.dataProvider.length + 10);
    
}
function make_chart_daily_vol(c_name2,chart_div)
{
   var clr = [];    
    var chartData;
   // var get_duration_val = document.getElementById("range2").options[document.getElementById("range2").selectedIndex].text;;
    var data1 =  c_name2;// + " IV  Min-Max  :    Blue mark is an expiry week";
    // function for get value from url 
    chartData = generateChartData_daily_vol(c_name2);
var first_vol=Object.values(chartData[0])[1];// get first value
var chart = AmCharts.makeChart(chart_div, {    
    "type": "serial",
    "theme": "none",
    "color" : "#fff",
    "pathToImages": "amstockchart/amcharts/images/",
    
    "dataProvider": chartData,                       // data pass from chartData array
   // "dataDateFormat" = "YYYY-MM-DD, JJ:NN:SS",
    "valueAxes": [{
        "id":"v1",
        "axisColor": "#84C225",
        "axisThickness": 0,
        "gridAlpha": 0,
        "axisAlpha": 0,        
        "position": "left",
        "color":"#84C225",
        "labelsEnabled":false,
        "dashLength" : 30
    }],
    "graphs": [{
        "valueAxis": "v1",
        "lineColor": "#84C225",
        //"customBullet": "bliss_icon.ico",
        "bulletSize": "15",
        "bulletBorderThickness": 50,
        "hideBulletsCount": 50,
        "title": data1,
         "fillAlphas": 0.3,
         "negativeBase": first_vol,      
         "negativeLineColor": "#FF0000",
        "fillColorsField": "lineColor",
        "lineColorField" : "lineColor",
       
       // "balloonText": "[[iv_text]]" ,
        "valueField": "vols",
        "balloonText": "[[vols]]" ,
		
    }],
    
        "legend": {                                     // line colour with information at below
        //"useGraphSettings": true,
         "color" : "#FFF",                           // text colour 
         //"data" :[{title: data1 }],   
        verticalGap : 0,
         fontSize : 12,
       "markerSize" : 10,
         //markerType : "none",
        // autoMargins : false,
        /// marginLeft : 0,
         //labelText : data1,
         
        "valueText": " [[delta_text]]",
        "valueWidth" : 400,
        "valueAlign" : "left",
         //textClickEnabled:true,
         switchable : false,
         position:"top"
         
      //  switchType : "V",         
    } ,
    "ChartScrollbarSettings ": {
       
        "enabled" : false
        
    },
   "trendLines": [
		{
			"initialValue": 25,
			"initialXValue": 25,
			"finalValue": 11,
			"finalXValue": 12
		}
	],
        
    "chartCursor": {
        "cursorPosition": "mouse",
        "categoryBalloonColor": "#0000ff",
        "categoryBalloonEnabled": true,
       "categoryBalloonDateFormat": "DD MMM, JJ:NN:SS",   
        "cursorColor":"#0000FF",  
        "valueLineBalloonEnabled": true,
        "valueLineEnabled": true,
    },
   "categoryField": "date",
    "valueScrollbar": {
        "autoGridCount":true
    },
    "categoryAxis": {
         "parseDates": true,
        "axisColor": "#DADADA",
        "minorGridEnabled": true,
        "minPeriod": "mm",
       "equalSpacing" : true,
      "gridThickness": 0,
      "axisAlpha":0,
      
      "gridCount":0
       /*for proper time format in axis with equal spacing*/
    //   "autoGridCount" :false,
       
      //  "dateFormats": [{period:"hh",format:"YYYY-MM-DD,HH:NN:SS"}]
    }
});

chart.addListener("dataUpdated", zoomChart);
  
//zoomChart();

}
function generateChartData_daily_vol(c_name2) 
{    
    var nope = "";
    var arr_data = [];
    var time;
     var c_date = new Date();
         
         day1 = dateFormat(c_date, "yyyy-mm-dd");                                 //formating date
       //  day1 = '2017-12-12';
    date1 = day1 + "/" + day1;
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
      // alert(result);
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
   var newDate,vols,strike,call_price,spot_price,delta,days_of_expiry,lineColor,vol_diff;
    for (var i = 0; i < parseInt(arr_data.b); i++) 
    { 
        arr_data.a[j] = dateFormat(arr_data.a[j], "yyyy/mm/dd");         
        newDate = new Date(arr_data.a[j]+ " " + arr_data.a[j+2]);// + " " + arr_data.a[j+2]); if we do both date and time then chart is not visisble in mozila

        vols = parseFloat(arr_data.a[j+1]);
        strike = arr_data.a[j+5];
        call_price = arr_data.a[j+6];
        spot_price = arr_data.a[j+7];
        delta= "ATM Intraday IV : " + vols + "<br>  Delta: " + arr_data.a[j+4] + "<br>  Strike: " + arr_data.a[j+5]+ "<br>  Call Price: " + arr_data.a[j+6]+ "<br>Spot Price: " + arr_data.a[j+7];
       
         days_of_expiry = parseFloat(arr_data.a[j+3]);
         lineColor = "#84C225";
         
                 /*  if(vols > parseFloat(arr_data.a[1]))
                   {
                       lineColor = "#FF0000";
                      
                  }    
                  else{
                       lineColor = "#84C225";
                  }*/
                vol_diff = vols  - arr_data.a[1] ;
               
       /* delta.push({
            date: newDate,
            vols: vols,
            delta:arr_data.a[j+4],
            time:time,
            delta_text:delta
            
        });*/
        if(days_of_expiry < 4 )
        { 
            lineColor = "#0000FF";
        }
        
        chartData.push({
            date: newDate,
            vols: vols,
            lineColor: lineColor,
            time:time,
            delta_text:delta,
            vol_diff : vol_diff
            
        });
    
        j = j+8;
    
    }
    return chartData;
 //   return chartData;
}

