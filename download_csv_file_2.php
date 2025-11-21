<!DOCTYPE html>
<html>
<head>
  <meta name="viewport" content="width=device-width, initial-scale=1">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>

<script>
$(document).ready(function() {
   
	$( "#yearButton" ).on( "click", function() {
    	var yearSelect = $('#yearSelect').find(":selected").val();
    	if(yearSelect != "0"){
        	//alert("download_csv_full_by_year.php?p="+yearSelect);
        	window.location="download_csv_full_by_year.php?p="+yearSelect; 
        }
	});

	$( "#monthButton" ).on( "click", function() {
    	var monthSelect = $('#monthSelect').find(":selected").val();
    	if(monthSelect != "0"){
        	window.location="download_csv_full_by_month.php?p="+monthSelect; 
        }
	});
});    
</script>



</head>
<body>

<div class="container">

	
  
<?php 
	$yearsArray[] = date('Y'); 
	$yearsArray[] = date("Y",strtotime ( '-1 year' , strtotime ( date('Y-m-d') ) )) ;
	$yearsArray[] = date("Y",strtotime ( '-2 year' , strtotime ( date('Y-m-d') ) )) ;


	$monthArray[date('m_Y_F')] = date('F  Y');
	$monthArray[date("m_Y_F",strtotime ( '-1 month' , strtotime ( date('Y-m-d') ) ))] = date("F  Y",strtotime ( '-1 month' , strtotime ( date('Y-m-d') ) )) ;
	$monthArray[date("m_Y_F",strtotime ( '-2 month' , strtotime ( date('Y-m-d') ) )) ] = date("F Y",strtotime ( '-2 month' , strtotime ( date('Y-m-d') ) )) ;
	// print_r($monthArray);
	// exit;
?>
<br/>
<br/>
	<div class="row">
    	<div class="col-lg-12">
        	<h2>Yearly Export</h2>
    	</div>
    </div>
    
	<div class="row">
    	<div class="col-lg-4">
        	<select class="form-select" aria-label="Default select example" id="yearSelect">
  				<option selected value="0">Select Year</option>
            	<?php 
     				foreach($yearsArray as $year){
        				echo "<option value='".$year."'>".$year."</option>";
     				}
    				?>
			</select>
			
		</div>

    	<div class="col-lg-4">
			<button type="button" class="btn btn-primary" id="yearButton">Export Csv for Year</button>
		</div>
		<div class="col-lg-4">

		</div>
  	</div>
<br/>
<br/>
<br/>
<!-- <br/>
<br/>
<br/> -->
<div class="row">
    	<div class="col-lg-12">
        	<h2>Monthly Export</h2>
    	</div>
    </div>
    
	<div class="row">
    	<div class="col-lg-4">
        	<select class="form-select" aria-label="Default select example" id="monthSelect">
  				<option selected value="0">Select Month</option>
            	<?php 
     				foreach($monthArray as $k=>$month){
        				echo "<option value='".$k."'>".$month."</option>";
     				}
    				?>
			</select>
			
		</div>

    	<div class="col-lg-4">
			<button type="button" class="btn btn-primary" id="monthButton">Export Csv for Month</button>
		</div>
		<div class="col-lg-4">

		</div>
  	</div>

<br/>
<br/>
<br/>
<div class="row">
    <div class="col-lg-12">
        	<h2>All Time Records</h2>
    </div>
</div>
<div class="row">
	<div class="col-lg-4">
		<a href="download_csv_user_access_log.php?p=all" class="btn btn-primary pull-right">Export User Access Log</a>
	</div>
	<div class="col-lg-4">
		<a href="download_csv_user_detail.php?p=all" class="btn btn-primary pull-right">Export User Details</a>
	</div>
	<div class="col-lg-4">
	</div>
</div>
<br/>
<br/>
<br/>
<div class="row">
    <div class="col-lg-12">
        	<h2>Current Month Records</h2>
    </div>
</div>
<div class="row">
	<div class="col-lg-4">
		<a href="download_csv_user_access_log.php?p=current" class="btn btn-primary pull-right">Export User Access Log</a>
	</div>
	<div class="col-lg-4">
		<a href="download_csv_user_detail.php?p=current" class="btn btn-primary pull-right">Export User Details</a>
	</div>
	<div class="col-lg-4">
	</div>
</div>
<br/>
<br/>
<br/>
<div class="row">
    <div class="col-lg-12">
        	<h2>Previous Month Records</h2>
    </div>
</div>
<div class="row">
	<div class="col-lg-4">
		<a href="download_csv_user_access_log.php?p=previous" class="btn btn-primary pull-right">Export User Access Log</a>
	</div>
	<div class="col-lg-4">
		<a href="download_csv_user_detail.php?p=previous" class="btn btn-primary pull-right">Export User Details</a>
	</div>
	<div class="col-lg-4">
	</div>
</div>
<br/>
<br/>
</div> 

</body>
</html>
