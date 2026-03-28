
         var min,max, get_duration;
         /*hide on escape button*/


var date1 = "2014-01-09/2014-12-31",date2,day1,day2,day3,week_date;  
var sort,sort_count = 0,search,cnt = 0;
/*refresh on enter*/
document.addEventListener('keyup', function(e){
  if(e.keyCode == 13)
    window.location.reload();
});

$(function()                                                                   //function for date-pick
     {
         
        // $( "#day1_vq" ).datepicker('destroy');
         $( "#day1_vq" ).datepicker({ dateFormat: 'd M yy',yearRange: "2008:2018" , changeYear: true ,   background: '#FFFFFF', dayNamesMin: ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'] });
     $('#day1_vq').datepicker('setDate', 'today');

}); 
function range_sel() //passing selected duration today,week or month
{    var datatable = $('#vol-table').DataTable();
 
        datatable.clear()
        .draw();
    
    
    $(".modal_load").show();
    
    
   
    search =  document.getElementById('search1').value;
    get_duration = document.getElementById('day1_vq').value;
  // alert("df");
 /*if search argument passed to function then take duration by id else take duration by argument value*/
    /*if (duration === "search")
    { 
        
      
    }
    else
    {
        search = "";
      //  get_duration = duration;
    }*/
    date = dateFormat(get_duration, "yyyy-mm-dd");   
 //alert(date);
 // according to select option date will display   
 
  
                  
             
            var ar_data = {     
            date1 : date,
            search : search
            };
          //  alert(ar_data['search']);
            /*get high low data from highlow_vol table in bliss database*/
$.post('intraday_IV_connect.php', { ar_data : ar_data }, function(result) { 
    
    var obj;    
    var str2 = 'No Data';    //display this not data is there
 
    if(result.indexOf(str2) == -1)                                                  // check result value and str2 value equal or not
    {    //alert(result);   
        var obj = jQuery.parseJSON(result);   
      //  alert(obj.a.1);
       /* var
        for()
        {
            
        }*/
        
       //+- alert(obj);//parsing retrieve value   
    //   alert(obj.a);
        $('#vol-table').DataTable( {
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
                                { 'bSortable': false, 'aTargets': [ 1,2,3,4,5 ] }
                            ],
                        columns: [
                            { title: "Company Name" },
                            { title: "Sector" },
                            { title: "9:30 AM IV" },
                            { title: "12:30 PM IV" },
                            { title: "3:15 PM IV" },
                             { title: "4:0 PM IV" },
                            { title: "High / Low IV difference   " },
                         
                        ]
                } );
   
  
    $('.dataTables_length select').addClass('control_color');
     var last_update_time = obj.b;
    // alert(last_update_time);
    document.getElementById('last_update').innerHTML = "Last Updated " + last_update_time;
    }
   
    $(".modal_load").hide();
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


