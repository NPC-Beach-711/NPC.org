<?php 

include 'db.php';
$conn = OpenCon();

$data = $_POST;

//print_R($_POST);
if($data['customType'] =="maindata")
{

     $selectsql = "select id from user_details where (ip='".$data["ip"]."' AND pageName='".$data["pageName"]."')";
    
    $id = '';
    if ($selectresult=mysqli_query($conn,$selectsql))
        {
            //$rowcount=mysqli_num_rows($selectresult);
            while($row = mysqli_fetch_assoc($selectresult)) {
                $id = $row['id'];
                //break;
            }
            
            if($id){
                //echo " inside ";
                 $sql1 = "INSERT INTO user_access_log (user_detail_id, access_content, createdDate)
                VALUES ('".$id."','".$data["subPage"]."','".date('Y-m-d H:i:s')."')";
                mysqli_query($conn,$sql1);
                $return_arr = array("id" => $id);
                echo json_encode($return_arr);
            }
        }
        
    if(!$id) {    
        $sql = "INSERT INTO user_details (ip, pageName, countryName, stateName, lat, longi,city,browserDetail,languange,timezone,createdDate)
        VALUES ('".$data["ip"]."','".$data["pageName"]."','".$data["country"]."','".$data["state"]."','".$data["latitude"]."',
        '".$data["longitude"]."','".$data["city"]."','".$data["user_agent"]."','".$data["languange"]."','".$data["timezone"]."','".date('Y-m-d H:i:s')."')";
        $result = mysqli_query($conn,$sql);
        $idd = mysqli_insert_id($conn);

        $sql2 = "INSERT INTO user_access_log (user_detail_id, access_content, createdDate)
                VALUES ('".$idd."','".$data["subPage"]."','".date('Y-m-d H:i:s')."')";
        mysqli_query($conn,$sql2);

        $return_arr = array("id" => $idd);
        echo json_encode($return_arr);
    } 
}

if($data['customType'] =="pdfdata")
{
     $sql = "INSERT INTO user_access_log (user_detail_id, access_content, createdDate)
    VALUES ('".$data["user_detail_id"]."','".$data["access_content"]."','".date('Y-m-d H:i:s')."')";

    $result = mysqli_query($conn,$sql);
}

if($data['customType'] =="1listPage")
{
     $sql = "select u.*,GROUP_CONCAT(concat(ul.access_content,' ::  ',ul.createdDate)  separator ',<br/>') as ac from user_details as u left join user_access_log as ul on u.id = ul.user_detail_id where u.pageName='DYNAMICDELIVERY' group by u.id order by u.createdDate desc";
    $selectresult = mysqli_query($conn,$sql);
    //$selectresult=mysqli_fetch_assoc($result);
    

    $result = array();
    $i=0;
    while($row = mysqli_fetch_assoc($selectresult)) {
        $return_arr = array();
        array_push($return_arr, $row['createdDate']);
        array_push($return_arr, $row['pageName']);
        array_push($return_arr, $row['countryName']."/".$row['stateName']."/".$row['city']);
        //array_push($return_arr, $row['city']);
        array_push($return_arr, $row['browserDetail']);
        array_push($return_arr, $row['ip']);
        array_push($return_arr, $row['lat']."/".$row['longi']);
        //array_push($return_arr, $row['longi']);
        //array_push($return_arr, $row['timezone']);
        array_push($return_arr, $row['ac']);
        //$return_arr.push($row['ip']); 
        //$return_arr.push($row['pageName']); 
        // $return_arr[$i] = $row['country']; 
        // $return_arr[$i] = $row['city']; 
        // $return_arr[$i] = $row['browserDetail']; 
        // $return_arr[$i] = $row['createdDate']; 
        // $return_arr[$i] = $row['lat'].'/'.$row['langi']; 
        // $return_arr[$i] = $row['timezone']; 
        $result[$i] = $return_arr;
        $i++;
    }
    echo json_encode($result);
   // print_R($row);
    //exit;
}


if($data['customType'] =="listPage")
{
     $sql = "select u.*,GROUP_CONCAT(concat(ul.access_content,' ::  ',ul.createdDate)  separator ',<br/>') as ac from user_details as u left join user_access_log as ul on u.id = ul.user_detail_id where u.pageName='DYNAMICDELIVERY' group by u.id order by u.createdDate desc";
    $selectresult = mysqli_query($conn,$sql);
    //$selectresult=mysqli_fetch_assoc($result);
    

    $result = array();
    $i=0;
    while($row = mysqli_fetch_assoc($selectresult)) {
        $return_arr = array();
        array_push($return_arr, $row['createdDate']);
        array_push($return_arr, $row['pageName']);
        array_push($return_arr, $row['countryName']."/".$row['stateName']."/".$row['city']);
        //array_push($return_arr, $row['city']);
        array_push($return_arr, $row['browserDetail']);
        array_push($return_arr, $row['ip']);
        array_push($return_arr, $row['lat']."/".$row['longi']);
        //array_push($return_arr, $row['longi']);
        //array_push($return_arr, $row['timezone']);
        array_push($return_arr, $row['ac']);
        //$return_arr.push($row['ip']); 
        //$return_arr.push($row['pageName']); 
        // $return_arr[$i] = $row['country']; 
        // $return_arr[$i] = $row['city']; 
        // $return_arr[$i] = $row['browserDetail']; 
        // $return_arr[$i] = $row['createdDate']; 
        // $return_arr[$i] = $row['lat'].'/'.$row['langi']; 
        // $return_arr[$i] = $row['timezone']; 
        $result[$i] = $return_arr;
        $i++;
    }
    echo json_encode($result);
   // print_R($row);
    //exit;
}


if($data['customType'] =="newhtml")
{

 	$sql = "SELECT us.access_content, count(us.access_content) as cc FROM `user_access_log` as us left join user_details as u on u.id = us.user_detail_id where us.access_content='https://www.gaffneycline.com/carbon-capture-use-and-storage-ccus-project-evaluations' group by us.access_content order by cc desc";
     //$sql = "select u.*,GROUP_CONCAT(concat(ul.access_content,' ::  ',ul.createdDate)  separator ',<br/>') as ac from user_details as u left join user_access_log as ul on u.id = ul.user_detail_id where u.pageName='DYNAMICDELIVERY' group by u.id order by u.createdDate desc";
    $selectresult = mysqli_query($conn,$sql);
    $i=0;
	$resultStr = "";
	while($row = mysqli_fetch_assoc($selectresult)) {
    
    $sqll = "SELECT u.countryName,count(u.ip) as cc, concat(round(( count(u.ip)/(SELECT count(access_content) as ccount FROM user_access_log where access_content = '".$row['access_content']."' group by access_content) * 100 ),2),'%') AS percentage
FROM user_access_log as us 
left join user_details as u on u.id = us.user_detail_id
where us.access_content = '".$row['access_content']."'  
group by u.countryName	
ORDER BY  cc desc";
    $countryResult = mysqli_query($conn,$sqll);
    	$countryStr = "";
    	while($row1 = mysqli_fetch_assoc($countryResult)) {
        		
    	$countryStr = $countryStr.'<li class="list-group-item"><div class="row"><div class="col-sm-11" >'.$row1['countryName'].'</div><div class="col-sm-1" >'.$row1['percentage'].'</div></div></li>';
        
        }
	//$return_arr = array();
    $resultStr = $resultStr.'<div class="card"><div class="card-header" id="heading'.$i.'">
    <div class="row" class="btn btn-link" data-toggle="collapse" data-target="#collapse'.$i.'"><div class="col-sm-10"><h6 class="m-0">'.$row['access_content'].'</h6></div>
    <div class="col-sm-2"><h6 class="m-0">'.'Access Count : '.$row['cc'].'</h6></div>
    </div>
    </div><div id="collapse'.$i.'" class="collapse" aria-labelledby="heading'.$i.'" data-parent="#accordionList">
    <div class="card-body p-0"><ul class="list-group">'.$countryStr.'
    </ul></div></div></div>';    	
    $i++;
	}
 echo $resultStr;
}   


CloseCon($conn);
exit;

?>