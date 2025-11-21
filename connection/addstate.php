<?php 

include 'db.php';
$conn = OpenCon();



//     $selectsql =  "select id,lat,longi from user_details where stateName ='' and lat != '' order by id asc limit 200,50;";
    
//     //$id = '';
//     if ($selectresult=mysqli_query($conn,$selectsql))
//         {
//             //$rowcount=mysqli_num_rows($selectresult);
//             while($row = mysqli_fetch_assoc($selectresult)) {
//                 	//$id = $row['id'];
//             		echo " row ".$row['id'];
//             		echo "<br/>";
//             		if($row['lat'] && $row['longi']){
//                     			$state_name = "";
//                     			$ipdat = "";	
//                     			$ipdat = @json_decode(file_get_contents( 
//     								"http://www.geoplugin.net/extras/location.gp?lat=".trim($row['lat'])."&lon=".trim($row['longi'])."&format=json")); 
   
//     							$state_name = $ipdat->geoplugin_region;
    							
//                     	if($state_name){
//                 			//echo " inside ";
//                  			$sql1 = "Update user_details set stateName = '".$state_name."' where id='".$row['id']."'";
//                 			mysqli_query($conn,$sql1);
//                     	}
//             		}
//                 //break;
//             }
//     }


//     $selectsql =  "select id,ip from user_details where lat = '' order by id asc limit 0,50;";
    
//     //$id = '';
//     if ($selectresult=mysqli_query($conn,$selectsql))
//         {
//             //$rowcount=mysqli_num_rows($selectresult);
//             while($row = mysqli_fetch_assoc($selectresult)) {
//                 	//$id = $row['id'];
//             		echo " row ".$row['id']."   ".$row['ip'];
//             		echo "<br/>";
//             		if($row['ip'] && $row['id']){
//                     			$state_name = $country_name = $city_name = $latitude = $longitude = $timezone = "";
//                     			$ipdat = "";	
//                     			$ipdat = @json_decode(file_get_contents( 
//     								"http://www.geoplugin.net/json.gp?ip=".trim($row['ip']))); 
   
//     							$country_name = $ipdat->geoplugin_countryName;
//     							$city_name = $ipdat->geoplugin_city;
//     							$latitude = $ipdat->geoplugin_latitude;
//     							$longitude = $ipdat->geoplugin_longitude;
//     							$timezone = $ipdat->geoplugin_timezone;
// 								$state_name = $ipdat->geoplugin_regionName;
    							
//                     	if($latitude){
//                 			//echo " inside ";
//                  			echo $sql1 = "Update user_details set stateName = '".$state_name."',countryName = '".$country_name."',city = '".$city_name."'
//                             ,lat = '".$latitude."',longi = '".$longitude."',timezone = '".$timezone."' where id='".$row['id']."'";
//                 			mysqli_query($conn,$sql1);
//                     	}
//             		}
//                 //break;
//             }
//     }


            
CloseCon($conn);
exit;

?>