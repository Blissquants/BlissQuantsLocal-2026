$( document ).ready(function() {
    
});
function range_sel() //passing selected duration today,week or month
{
    var datatable = $('#beta-table').DataTable();
 
datatable.clear()
        .draw();
    
    search =  document.getElementById('search1').value;
 
  
$.post('beta_connect.php', { search : search }, function(result) { 
    // alert("fsdf");
    var obj;    
    var str2 = 'No Data';    //display this not data is there
 
    if(result.indexOf(str2) == -1)                                                  // check result value and str2 value equal or not
    {    // alert(result); 
        var obj = jQuery.parseJSON(result);   
       // alert(result); 
      //alert(obj.a);
       /* var
        for()
        {
            
        }*/
        
       //+- alert(obj);//parsing retrieve value   
    //   alert(obj.a);
        $('#beta-table').DataTable( {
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
                            { title: "Stock" },
                            { title: "Sector" },
                            { title: "Prev closed Price" },
                            { title: "Daily Movement" },
                            { title: "Beta 1 year Range" },
                             { title: "Oct-17 Quarter Beta" },
                            { title: "July-17 Quarter Beta " },
                          { title: "April-17 Quarter Beta " },
                           { title: "Jan-17 Quarter Beta " },
                            
                        ]
                } );
   
  
    $('.dataTables_length select').addClass('control_color');
   
    }
   
   
 });
 
}

