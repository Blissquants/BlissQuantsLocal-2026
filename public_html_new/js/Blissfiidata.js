$.post('Bliss_Fii_data_connect.php', { ar_data : ar_data }, function(result) { 
    
    var obj;    
    var str2 = 'No Data';    //display this not data is there
 //  alert(result);
    if(result.indexOf(str2) == -1)                                                  // check result value and str2 value equal or not
    {        
        var obj = jQuery.parseJSON(result);                                         //parsing retrieve value     
        
    
        $('#fii-table').DataTable( {
        data: obj.a,
        
        "bDestroy": true,//destroy last table 
					"processing": true,
					
                                         "deferRender": true,
                                         "lengthMenu": [5,10, 25, 50, 100],
                                         "iDisplayLength": 10,
                                         // "searching": true,
                                         "scrollY":  "350px",
                                         "dom":' <"top">t<"bottom"p>',
                                         "order": [[ 5, "asc" ]],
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
             { title: "FII Net Profit/Lose" },
              { title: "DII Net Profit/Loss" },
           
           
            
        ]
    } );
    
  
    // $.fn.DataTable.ext.pager.numbers_length = 5; //paginate number on button
   // $('.dataTables_filter input').addClass('form-control control_color');
  $('.dataTables_length select').addClass('control_color');
    }  
    
  
 });