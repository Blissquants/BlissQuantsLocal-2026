<html>
    <head>
        <meta http-equiv="content-type" content="text/html; charset=utf-8"/>
    <title>
    OHLC Chart
    </title>
        <script type="text/javascript" src="amstockchart/amcharts/amcharts.js"></script>
        <script type="text/javascript" src="amstockchart/amcharts/serial.js"></script>
        <script type="text/javascript" src="amstockchart/amcharts/themes/light.js"></script>
 <script src="dateformat.js"></script>
 <script src="jquery-1.9.1.js"></script>
  <script src="script.js"></script>
   <script src="jquery-ui.js"></script>
        <style>
     #chartdiv {
	width		: 100%;
	height		: 500px;
	font-size	: 11px;
         background-color: rgb(58, 53, 49);
}	
</style>
<script>
   
    var clr = [];
    var chartData;
    // function for get value from url 
    chartData = generateChartData();
    
    var chart = AmCharts.makeChart("chartdiv", {
    "type": "serial",
    "theme": "none",
    "pathToImages": "amstockchart/amcharts/images/",
    "color": "#fff",
    "valueAxes": [{
       // "position": "left",
        "axisColor": "#FFF",
    }],
    "graphs": [{
        "id": "g1",
        "balloonText": "Open:<b>[[open]]</b><br>Low:<b>[[low]]</b><br>High:<b>[[high]]</b><br>Close:<b>[[close]]</b><br>Change:<b>[[change]]</b><br>Previous Close:<b>[[p_close]]</b><br>",
        "closeField": "close",
        "fillColors": "#84C225",
        "highField": "high",
        "lineColor": "#84C225",
        "fillAlphas" : 1,
		"lineAlpha": 1,
        "lowField": "low",
		"fillAlphas": 0.9,
        "negativeFillColors": "#ff0000",
        "negativeLineColor": "#ff0000",
        "openField": "open",
        "title": "Price:",
        "type": "candlestick",
        "valueField": "close",
        "lineThickness": 2,
        "inside" : true,
       // "proCandlesticks":true
    }],
    "chartScrollbar": {        
        "autoGridCount": true,
        //"graph": "g1",
        "scrollbarHeight": 5,        
        "selectedBackgroundColor": '#84C225',
        "selectedGraphLineColor": 'ff0000',
        "color":"#ffffff",
        "scrollbarHeight": 20
    },
    "chartCursor": {
     "valueLineEnabled":true,
      "valueLineBalloonEnabled":true,
      "cursorPosition": "mouse",
        "categoryBalloonColor": "#0000ff",
        "categoryBalloonEnabled": true,
        "categoryBalloonDateFormat": "MMM YYYY" ,
        "fillColor": "#0000ff"
    },
    "categoryField": "date",
    "categoryAxis": {
        "parseDates": true,
        "minPeriod" : "MM",
        "startOnAxis" :false
    },
	exportConfig:{
	  menuRight: '21px',
      menuBottom: '31px',
      menuItems: [{
      icon: 'amstockchart/amcharts/images/export.png',
      format: 'png'	  
      }]  
	},
    "dataProvider": chartData 
});

chart.addListener("rendered", zoomChart);
zoomChart();

function generateChartData() {
   
    function getUrlVars() {
    var vars = {};
    var parts = window.location.href.replace(/[?&]+([^=&]+)=([^&]*)/gi, function(m,key,value) {
        vars[key] = value;
    });
    return vars;
    }
    var obj;
      var c_name2 =  getUrlVars()["Name"];                                        //it will give the code name of company which is pass from BlissEarning.js
      $.ajaxSetup({async: false});                                               // to run jquery ajax fast we have to false syncronization
      $.post('ohlc_connect.php', { c_name: c_name2 }, function(result) {         // retrieve OHLC value from ohlc_connect.php by company code name
             obj = jQuery.parseJSON(result);
             
             });
    
   var chartData = [];
    var i=0,j=0;
    var st = "";

    for (var i = 0; i < parseInt(obj.b); i++) {
        // we create date objects here. In your data, you can have date strings
        // and then set format of your dates using chart.dataDateFormat property,
        // however when possible, use date objects, as this will speed up chart rendering.
        var newDate = new Date(obj.a[j+1]);
       // newDate.setDate(newDate.getDate() + i);
       if(Number(obj.a[j+3]) != 0 && Number(obj.a[j+6]) !=0)
       {
       var open = Number(obj.a[j+3]);
        var high = Number(obj.a[j+4]);
         var low = Number(obj.a[j+5]);
        var close = Number(obj.a[j+6]);
        var change = Number(obj.a[j+2]);
        var p_close = Number(obj.a[j+7]);
        chartData.push({
            date: newDate,
            open: open,
            high: high,
            low: low,
            close: close,
            change: change,
            p_close: p_close
        });
    }
        j = j+8;
    }
 
    return chartData;
}
// this method is called when chart is first inited as we listen for "dataUpdated" event
function zoomChart() {
    // different zoom methods can be used - zoomToIndexes, zoomToDates, zoomToCategoryValues
    chart.zoomToIndexes(chart.dataProvider.length - 20, chart.dataProvider.length + 10);
}

        </script>
    </head>
    <body>       
        <div id="chartdiv"></div>
       
    </body>
</html>