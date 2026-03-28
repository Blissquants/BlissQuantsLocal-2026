/*$('.tags').mouseover(function() {
   alert("this.id");
});*/
  /*  SELECT ROUND(`ATM_vol`,0),
   COUNT(`ATM_vol`) AS `value_occurrence` 
    FROM     `vol_ACC`
    GROUP BY `ATM_vol`
    ORDER BY `value_occurrence` DESC
    LIMIT    1;*/
	/* connector php:
         * heatmap_connect for data of  heat map of vol
         * vol_connect for all data of vol for all script wth min,max and current (used in both heatmap chart and table data)
         * vol_graph_connect for all vol data for particular script
         * 
         */
         var min,max,max_vol,min_vol, get_duration;
$('#chartdiv_vol_delta').css({
             top: 200,
             left: 600           
         });
$(document).ready(function() { 
 
 range_sel_delta(); 
  get_five_day_movement(); // call to function

});
var date1 = "2014-01-09/2014-12-31",date2,day1,day2,day3,week_date,c_date;  
var sort,sort_count = 0,search,cnt = 0;
var ar_data;

function range_sel_delta() //passing selected duration today,week or month
{    c_date = new Date();
                       // todays date     
         date1 = dateFormat(c_date, "yyyy-mm-dd");  

           
     search = document.getElementById('search1').value;  
  make_chart(search);
   
}

        
            
            
            
$(document).keypress(function(event){
    if(event.keyCode == 13){
 var search = document.getElementById('search1').value;
 //alert(search);
 document.getElementById('search_value').value=search;
 
  location.href = "BlissDelta_Data.php? search="+search;
       
    }
});
function make_chart(c_name2)
{
    var clr = [];    
    var chartData;
    //var get_duration_val = document.getElementById("range2").options[document.getElementById("range2").selectedIndex].text;;
   
    // function for get value from url 
    chartData = generateChartData(c_name2);
 var data1 =  c_name2 + " IV  Min-Max  :    " + max_vol +"-"+ min_vol + "";
var chart = AmCharts.makeChart("chartdiv_vol_delta", {
    "type": "serial",
    "theme": "none",
    "color" : "#fff",
    "pathToImages": "amstockchart/amcharts/images/",
    "dataProvider": chartData,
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
       "categoryBalloonDateFormat": "DD MMM, JJ:NN:SS"      
    },
   "categoryField": "date",
   
    "categoryAxis": {
        "parseDates": true,
        "axisColor": "#DADADA",
        "minorGridEnabled": true,
        "minPeriod": "mm",
       "equalSpacing" : false,
       /*for proper time format in axis with equal spacing*/
       "autoGridCount" :false,
       "gridCount" :6
       // "dateFormats": [{period:'mm',format:'JJ:NN'}]
    },
   
});

//chart.addListener("dataUpdated", zoomChart);

}
  var curr_date = new Date(); // gives current date
  
  
  var curr_date1= new Date();
   curr_date1.setDate(curr_date1.getDate() - 1); // it will give previous day date
   curr_date1 = dateFormat(curr_date1, "yyyy-mm-dd");  
   date2 = curr_date1; // settind date2 to previous date
 //function for prebvious date--------------------
    function prevdate()
    {
       
        var pdate=c_date;
        var pday=pdate.getDay();
        pdate.setDate(pdate.getDate() -6); // decrease six day to current date
         date2 = pdate;  
         c_date = date2;
        get_five_day_movement() // call function
       // alert(c_date);
    };
   function nextdate()
    {
     
        var pdate=c_date;
      //    alert(c_date);
        var pday=pdate.getDay();
        pdate.setDate(pdate.getDate() + 5); // add five day to current date
         date2 = pdate;  

         c_date = date2;

        get_five_day_movement() //call function
      //  alert(c_date);
    }; 
    
    curr_date = dateFormat(curr_date, "yyyy-mm-dd");  
    //end of function----------------------
    function get_five_day_movement(){
      
         date2 = dateFormat(date2, "yyyy-mm-dd"); //set date formate to yyyy-mm-dd
           if(date2 == curr_date || date2 == curr_date1 || date2 > curr_date) //check wheter date is equal to current date,previous date or greater then current date
       {
           date2 = curr_date1; // when date is more then current date it set date to current date
           //alert(date2);
           document.getElementById("b2").style.display= "none"; //disable next button
       }
       else
       {
           document.getElementById("b2").style.display= "inline"; // enable next button
       }
        // alert(date2);
    //last five day movement code starting------------------
    //alert(date1);
      $.ajaxSetup({async: false});
    ar_data = {    date1 : date2, //date
            c_name2 : search // company name
            };
     // alert(ar_data['c_name2']);
     
    $.post('BlissDelta_Delta_connect.php', { ar_data : ar_data }, function(result) { //send data to blissdelta_delta_connect.php page
    
    var obj;    
    var str2 = 'No Data';    //display this not data is there
//   alert(result);
    if(result.indexOf(str2) == -1)                                                  // check result value and str2 value equal or not
    {        
        var obj = jQuery.parseJSON(result); 
         var comp_name= obj.b;
       $( function() {
   var availableTags = comp_name;
    $( "#search1" ).autocomplete({
       source: function (request, response) { // function for alphabetical order in autocomplete searchbox
            var term = $.ui.autocomplete.escapeRegex(request.term)
                , startsWithMatcher = new RegExp("^" + term, "i")
                , startsWith = $.grep(availableTags, function(value) {
                    return startsWithMatcher.test(value.label || value.value || value);
                })
                , containsMatcher = new RegExp(term, "i")
                , contains = $.grep(availableTags, function (value) {
                    return $.inArray(value, startsWith) < 0 && 
                        containsMatcher.test(value.label || value.value || value);
                });
            
            response(startsWith.concat(contains));
        }  
     // source: availableTags
    });
  } );
          //parsing retrieve value     
       // alert(obj.a);
            $('#delta-table').DataTable( {
        data: obj.a,
        
        "bDestroy": true,//destroy last table 
					"processing": true,
					
                                         "deferRender": true,
                                         "lengthMenu": [5,10, 25, 50, 100],
                                         "iDisplayLength": 5,
                                         "bSort" : false,
                                       //   "searching": true,
                                       //  "scrollY":  "350px",
                                        "bPaginate": false,
                                     
                                       
                                         "dom":' <"top">t<"bottom"p>',
                                     "order": [[ 0, "desc" ]],
                                            language: {

                                                    oPaginate: {
                                             "sNext":">",
                                           "sPrevious":"<",
                                     },
                                     "sEmptyTable": "No result scheduled",
                                            "sInfoFiltered": "" //remove filter label text on searching
                                        },
        columns: [
            { title: "Date" },
             { title: "High-Low" },
              { title: "Diffrence" }
        ]
        
    } );
    
 
    // $.fn.DataTable.ext.pager.numbers_length = 5; //paginate number on button
   // $('.dataTables_filter input').addClass('form-control control_color');
  //$('.dataTables_length select').addClass('control_color');
    }  
    
  
 });
}
function generateChartData(c_name2) 
{   
    var nope = "";
    var arr_data = [];
    var time;
    date1 = dateFormat(date1, "yyyy-mm-dd");  
    $.ajaxSetup({async: false});
     ar_data = {     
            date1 : date1,
            c_name2 : c_name2
            };
         //   alert(ar_data['date1']);
         
    $.post('vol_graph_connect.php',{ ar_data : ar_data }, function(result)                       // retrive values from india vix table
    {        
        var str2 = 'No Data';
    //alert(result);
        if(result.indexOf(str2) === -1)
        {   
            arr_data = jQuery.parseJSON(result);
            max_vol = arr_data.max;
            min_vol = arr_data.min;
           // alert(max_vol);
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
     var newDate ;
      var data =   c_name2 + " IV  Min-Max  :    " +  + "";
       document.getElementById("openvol").innerHTML =arr_data.a[1];
      var vols,strike,call_price,spot_price,delta,days_of_expiry,lineColor;
//alert(arr_data.a.length + " " + arr_data.a[j+2]);
    for (var i = 0; i < (arr_data.a.length/8); i++) {       
     
       arr_data.a[j] = dateFormat(arr_data.a[j], "yyyy/mm/dd");  
       
       
 newDate = new Date(arr_data.a[j]+ " " + arr_data.a[j+2]);// + " " + arr_data.a[j+2]); if we do both date and time then chart is not visisble in mozila

        //  newDate = newDate    
        /*  if(get_duration === '1day')
     {
        var newDate = new Date(arr_data.a[j+2]);      
         newDate.setMinutes(newDate.getMinutes() + i);
     }  */
        
         vols = parseFloat(arr_data.a[j+1]);
        
        strike = arr_data.a[j+5];
        call_price = arr_data.a[j+6];
        spot_price = arr_data.a[j+7];
        delta= "IV: " + vols + "<br>delta: " + arr_data.a[j+4] + "<br>strike: " + arr_data.a[j+5]+ "<br>Call Price: " + arr_data.a[j+6]+ "<br>Spot Price: " + arr_data.a[j+7];
    
       days_of_expiry = parseFloat(arr_data.a[j+3]);
       lineColor = "#84C225";
    //AmCharts.formatDate(newDate, "DD MMM, YYYY");
   /* if(days_of_expiry < 4 )
        lineColor = "#0000FF";*/
    
        chartData.push({
            date: newDate,
            vols: vols,
            lineColor: lineColor,
            time:time,
            delta_text:delta
           
        });
        j = j+8;
    }
    if(days_of_expiry === 1)
    {
      days_of_expiry = 1.5;  
    }
     var vol = option_implied_volatility(true,spot_price,strike,0,(days_of_expiry-1)/365,call_price) * 100;
    
     //   var vol = option_implied_volatility(true,spot_price,strike,0,(days_of_expiry-1)/365,call_price) * 100;
   //  alert(days_of_expiry + " " + call_price);
      var current_time = new Date().getHours() + ':' + new Date().getMinutes() ;
      
       var current_day=new Date().getDay();
     //alert(current_time);
    /* if current time is more than 3 pm or day is saturday or sunday then only show previous time*/
    if(current_time > '15:50' || current_day === '6' || current_day === '0')
    {
       document.getElementById("nextvol").innerHTML = Math.round(vol);
   }
   else
   {
        document.getElementById("nextvol").innerHTML = '-';
   }
       
    return chartData;
   
}
// this method is called when chart is first inited as we listen for "dataUpdated" event
function zoomChart() {
    // different zoom methods can be used - zoomToIndexes, zoomToDates, zoomToCategoryValues
    chart.zoomToIndexes(chart.dataProvider.length - 20, chart.dataProvider.length + 10);
}



function probability(price, target, days, volatility) {
  
  var p = price;
  var q = target;
  var t = days / 365;
  var v = volatility;
  
  var vt = v*Math.sqrt(t);
  var lnpq = Math.log(q/p);
  
  var d1 = lnpq / vt;
  
  var y = Math.floor(1/(1+.2316419*Math.abs(d1))*100000)/100000;
  var z = Math.floor(.3989423*Math.exp(-((d1*d1)/2))*100000)/100000;
  var y5 = 1.330274*Math.pow(y,5);
  var y4 = 1.821256*Math.pow(y,4);
  var y3 = 1.781478*Math.pow(y,3);
  var y2 = 0.356538*Math.pow(y,2);
  var y1 = 0.3193815*y;
  var x = 1-z*(y5-y4+y3-y2+y1);
  x = Math.floor(x*100000)/100000;
  
  if (d1<0) {x=1-x};
 
  var pbelow = Math.floor(x*1000)/10; 
  var pabove = Math.floor((1-x)*1000)/10;
             
  return [pbelow,pabove];
}

function probability_above(price, target, days, volatility) {
  return probability(price, target, days, volatility)[1];
}

function probability_below(price, target, days, volatility) {
  return probability(price, target, days, volatility)[0];
}

function ndist(z) {
  return (1.0/(Math.sqrt(2*Math.PI)))*Math.exp(-0.5*z);
  //??  Math.exp(-0.5*z*z)
}
 
function N(z) {
  b1 =  0.31938153;
  b2 = -0.356563782;
  b3 =  1.781477937;
  b4 = -1.821255978;
  b5 =  1.330274429;
  p  =  0.2316419;
  c2 =  0.3989423;
  a=Math.abs(z);
  if (a>6.0) {return 1.0;} 
  t = 1.0/(1.0+a*p);
  b = c2*Math.exp((-z)*(z/2.0));
  n = ((((b5*t+b4)*t+b3)*t+b2)*t+b1)*t;
  n = 1.0-b*n;
  if (z < 0.0) {n = 1.0 - n;}
  return n;
}  
 
function fraction(z) {
// given a decimal number z, return a string with whole number + fractional string
// i.e.  z = 4.375, return "4 3/8"
 
  var whole = Math.floor(z);
  var fract = z - whole;
  var thirtytwos = Math.round(fract*32);
  if (thirtytwos == 0) {return whole + " ";}  //(if fraction is < 1/64)
  if (thirtytwos == 32) {return whole + 1;}  //(if fraction is > 63/64)
 
//32's non-trivial denominators: 2,4,8,16
  if (thirtytwos/16 == 1) { return whole + " 1/2";}
 
  if (thirtytwos/8 == 1) { return whole + " 1/4";}
  if (thirtytwos/8 == 3) { return whole + " 3/4";}
 
  if (thirtytwos/4 == Math.floor(thirtytwos/4)) {return whole + " " + thirtytwos/4 + "/8";}
 
  if (thirtytwos/2 == Math.floor(thirtytwos/2)) {return whole + " " + thirtytwos/2 + "/16";}
    else return whole + " " + thirtytwos + "/32";
 
} //end function
function black_scholes(call,S,X,r,v,t) { 
// call = Boolean (to calc call, call=True, put: call=false)
// S = stock prics, X = strike price, r = no-risk interest rate
// v = volitility (1 std dev of S for (1 yr? 1 month?, you pick)
// t = time to maturity
 
// define some temp vars, to minimize function calls
  var sqt = Math.sqrt(t);
  var Nd2;  //N(d2), used often
  var nd1;  //n(d1), also used often
  var ert;  //e(-rt), ditto
  var delta;  //The delta of the option
 
  d1 = (Math.log(S/X) + r*t)/(v*sqt) + 0.5*(v*sqt);
  d2 = d1 - (v*sqt);
 
  if (call) {
    delta = N(d1);
    Nd2 = N(d2);
  } else { //put
    delta = -N(-d1);
    Nd2 = -N(-d2);
  }
 
  ert = Math.exp(-r*t);
  nd1 = ndist(d1);
 
  gamma = nd1/(S*v*sqt);
  vega = S*sqt*nd1;
  theta = -(S*v*nd1)/(2*sqt) - r*X*ert*Nd2;
  rho = X*t*ert*Nd2;
 
  return ( S*delta-X*ert *Nd2);
 
} //end of black_scholes
 
function option_implied_volatility(call,S,X,r,t,o) { 
// call = Boolean (to calc call, call=True, put: call=false)
// S = stock prics, X = strike price, r = no-risk interest rate
// t = time to maturity
// o = option price
 
// define some temp vars, to minimize function calls
  sqt = Math.sqrt(t);
  MAX_ITER = 100;
  ACC = 0.0001;
 
  sigma = (o/S)/(0.398*sqt);
  for (i=0;i<MAX_ITER;i++) {
    price = black_scholes(call,S,X,r,sigma,t);
    diff = o-price;
    if (Math.abs(diff) < ACC) return sigma;
    d1 = (Math.log(S/X) + r*t)/(sigma*sqt) + 0.5*sigma*sqt;
    vega = S*sqt*ndist(d1);
    sigma = sigma+diff/vega;
  }
  return "Error, failed to converge";
 
} //end of option_implied_volatility

/*function call_iv(s,x,r,t,o) 
{ 
    return option_implied_volatility(true,s,x,r/100,t/365,o); 
}​*/
