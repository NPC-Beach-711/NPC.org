<?php
//error_reporting(2);
//include database configuration file
include_once "connection/db.php";

$conn = OpenCon();

if($_GET['p'] == "all"){
$queryText = "SELECT * FROM user_details ORDER BY id DESC";
$filename = "user_details_all_time.csv";
} else if($_GET['p'] == "previous"){
$queryText = "SELECT u.* FROM user_access_log as ua LEFT JOIN user_details as u ON u.id = ua.user_detail_id WHERE YEAR(ua.createdDate) = YEAR(CURRENT_DATE - INTERVAL 1 MONTH) AND MONTH(ua.createdDate) = MONTH(CURRENT_DATE - INTERVAL 1 MONTH) GROUP BY u.id ORDER BY u.id DESC";
$filename = "user_details_previous_month.csv";
} else if($_GET['p'] == "current"){
$queryText = "SELECT u.* FROM user_access_log as ua LEFT JOIN user_details as u ON u.id = ua.user_detail_id WHERE MONTH(ua.createdDate) = MONTH(CURRENT_DATE()) AND YEAR(ua.createdDate) = YEAR(CURRENT_DATE()) ORDER BY u.id DESC";
$filename = "user_details_current_month.csv";
} else {
$queryText = "SELECT * FROM user_details ORDER BY id DESC";
$filename = "user_details_all_time.csv";
}
//get records from database
$selectresult = mysqli_query($conn,$queryText);
//$query = $db->query();

if ($selectresult) { 
		// it return number of rows in the table. 
		$result = mysqli_num_rows($selectresult); 
		if ($result > 0) { 
			 	$delimiter = ",";
    			//$filename = "user_details_" . date('Y-m-d') . ".csv";
        		//$filename = $filename;

    			//create a file pointer
    			$f = fopen('php://memory', 'w');

    			//set column headers
    			$fields = array('id', 'ip', 'pageName', 'countryName', 'stateName', 'lat','longi','city','browserDetail','timezone','createdDate','languange');
    			fputcsv($f, $fields, $delimiter);

    			//output each row of the data, format line as csv and write to file pointer
    			while($row = mysqli_fetch_assoc($selectresult)) {
        			//$status = ($row['status'] == '1')?'Active':'Inactive';
        			$lineData = array($row['id'], $row['ip'], $row['pageName'], $row['countryName'], $row['stateName'], $row['lat'], $row['longi'], $row['city'], $row['browserDetail'] , $row['timezone'] , $row['createdDate'] , $row['languange'] );
        			fputcsv($f, $lineData, $delimiter);
    			}

    			//move back to beginning of file
    			fseek($f, 0);

    			//set headers to download file rather than displayed
    			header('Content-Type: text/csv');
    			header('Content-Disposition: attachment; filename="' . $filename . '";');

    			//output all remaining data on a file pointer
    			fpassthru($f);
           }
}
                                


CloseCon($conn);
exit;

?>