<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<title>HARNESSING HYDROGEN tracking</title>
<link href="https://fonts.googleapis.com/css?family=Roboto:400,500|Open+Sans" rel="stylesheet">
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
<link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons"/>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>
<script>
$(document).ready(function() {
    var dataSet = '';
    $.ajax({ url: "save.php",
            type : "post",
            //dataType: 'json',
            cache: false,
            data : { customType:'micro_hh'},
			success: function(res){
            $("#accordionList").html(res);
                //console.log(" response ",res);
                // var dataSet = res;
                // callDataTable(dataSet);
            }});

} );    
            </script>

<style type="text/css">
    .bs-example{
        margin: 20px;
    }
.card-header{
background-color:white;
}
.list-group{
padding:2%;
}
.list-group-item{
border : none;
border-bottom : 2px solid rgba(0,0,0,.125);
}
</style>
</head>
<body>
<div class="bs-example">
<h3>HARNESSING HYDROGEN tracking from 04/23/2024 to <?php echo date("m/d/Y"); ?></h3>
	<div>
    	<div class="card">
        <div class="card-header">
        <div class="row">
        <div class="col-sm-10">
        File Name
        </div>
        <div class="col-sm-2">
        Access count
        </div>
        </div>
        </div>
        </div>
	</div>
    <div class="accordion" id="accordionList">
    </div>
</div>
</body>
</html>                                                        