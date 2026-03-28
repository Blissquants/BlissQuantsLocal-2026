
         var min,max, get_duration;
         /*hide on escape button*/


var date1 = "2014-01-09/2014-12-31",date2,day1,day2,day3,week_date;  
var sort,sort_count = 0,search,cnt = 0;
function range_sel(duration) //passing selected duration today,week or month
{   
  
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
  
    else if(get_duration === 'one_m')
     {
         var c_date = new Date();
         var firstDay = new Date(c_date);
         firstDay.setDate(firstDay.getDate() - 30);                                 // 1 month before date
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
            date1 : get_duration,
            search : search
            };
            // $(".modal").show();
            /*get high low data from highlow_vol table in bliss database*/
$.post('theta_game_connect.php', { ar_data : ar_data }, function(result) { 
    
    var obj;    
    var str2 = 'No Data';    //display this not data is there
 
    if(result.indexOf(str2) == -1)                                                  // check result value and str2 value equal or not
    {         //alert(result);
        
        var obj = jQuery.parseJSON(result);                                         //parsing retrieve value     
        //alert( obj.b );
      // obj.a[4] = option_implied_volatility(true,obj.a[1],obj.a[5],0,(obj.a[6]-1)/365,obj.a[4]) * 100;
     // obj.a[4] = option_implied_volatility(true,"128","127.5",0,(9-1)/365,obj.a[4]) * 100;
    //    alert( obj.a[4]);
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
                     "order": [[ 5, "desc" ]],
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
                            { title: "Date" },
                            { title: "Prev IV" },
                            { title: "Current IV" },
                            { title: "Change" },
                            { title: "Theta + vol" },
                            
                        ]
                } );
  //   alert(obj.c);
    var last_update_time = obj.b;
  //alert(last_update_time);
    document.getElementById('last_update').innerHTML = "Last Closed date " + last_update_time;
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
