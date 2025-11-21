<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">

<html xmlns="http://www.w3.org/1999/xhtml">

	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
		<meta name="generator" content="Adobe GoLive" />
		<title>Carbon Capture, Utilization & Storage Study</title>
        <meta name="author" content="Arthur Cadeaux" />
        <script src="https://code.jquery.com/jquery-3.3.1.js"></script>
        <script src="https://cdn.datatables.net/1.10.20/js/jquery.dataTables.min.js"></script> 
        <script src="https://cdn.datatables.net/fixedheader/3.1.6/js/dataTables.fixedHeader.min.js"></script> 
        
        <link rel="stylesheet" href="https://cdn.datatables.net/1.10.20/css/jquery.dataTables.min.css">
        <link rel="stylesheet" href="https://cdn.datatables.net/fixedheader/3.1.6/css/fixedHeader.dataTables.min.css">
        
        <!-- <script type="text/javascript" src="general.js"></script> -->
        <script>


$(document).ready(function() {
    
    var dataSet = '';
    $.ajax({ url: "save.php",
            type : "post",
            dataType: 'json',
            cache: false,
            data : { customType:'listPage'},
			success: function(res){
                //console.log(" response ",res);
                var dataSet = res;
                callDataTable(dataSet);
            }});

   function callDataTable(dataSet){


    $('#example').DataTable( {
        data: dataSet,
        fixedHeader: {
            header: true,
            footer: true
        },
        "pageLength": 100,
        columns: [
            { title: "Access Date",width: '10%' },
            { title: "Page Name",width: '5%' },
            { title: "Country/city",width: '5%' },
            //{ title: "City" },
            { title: "Browser Detail",width: '10%' },
            { title: "Ip",width: '5%' },
            { title: "Lattitude/Longitude",width: '10%' },
            //{ title: "Longitude" },
            //{ title: "Timezone" ,width: '5%'},
            { title: "Downloaded Pages",width: '55%'}

        ],
        //"ordering": false,
        //"autoWidth": false,
        //"paging": false,
        "columnDefs": [
            { "orderable": false, "targets": 6 },
            { "orderable": false, "targets": 2 },
            { "orderable": false, "targets": 3 },
            { "orderable": false, "targets": 5 }
        ],
        "order": [[0, 'desc']],
        //fixedColumns: false
    } );
   }
} );
    
            </script>
	</head>

	<body>
    <table id="example" class="display" width="100%">
    <thead>
            <tr>
                <th>Access Date</th>
                <th>Page Name</th>
                <th>Country/city</th>
                <th>Browser Detail</th>
                <th>Ip</th>
                <th>Lattitude/Longitude</th>
                <th>Downloaded Pages</th>
            </tr>
        </thead>
    <tfoot>
            <tr>
                <th>Access Date</th>
                <th>Page Name</th>
                <th>Country/city</th>
                <th>Browser Detail</th>
                <th>Ip</th>
                <th>Lattitude/Longitude</th>
                <th>Downloaded Pages</th>
            </tr>
        </tfoot>
    </table>

	</body>

</html>