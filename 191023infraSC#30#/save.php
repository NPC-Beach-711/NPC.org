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
                $return_arr = array("id" => $id);
                echo json_encode($return_arr);
            }
        }
        
    if(!$id) {    
        $sql = "INSERT INTO user_details (ip, pageName, countryName, lat,longi,city,browserDetail,languange,timezone,createdDate)
        VALUES ('".$data["ip"]."','".$data["pageName"]."','".$data["country"]."','".$data["latitude"]."',
        '".$data["longitude"]."','".$data["city"]."','".$data["user_agent"]."','".$data["languange"]."','".$data["timezone"]."','".date('Y-m-d H:i:s')."')";
        $result = mysqli_query($conn,$sql);
        $id = mysqli_insert_id($conn);
        $return_arr = array("id" => $id);
        echo json_encode($return_arr);
    } 
}

if($data['customType'] =="pdfdata")
{
     $sql = "INSERT INTO user_access_log (user_detail_id, access_content, createdDate)
    VALUES ('".$data["user_detail_id"]."','".$data["access_content"]."','".date('Y-m-d H:i:s')."')";

    $result = mysqli_query($conn,$sql);
}

if($data['customType'] =="listPage")
{
     $sql = "select u.*,GROUP_CONCAT(concat(ul.access_content,' ::  ',ul.createdDate)  separator ',<br/>') as ac from user_details as u left join user_access_log as ul on u.id = ul.user_detail_id group by u.id order by u.createdDate desc";
    $selectresult = mysqli_query($conn,$sql);
    //$selectresult=mysqli_fetch_assoc($result);
    

    $result = array();
    $i=0;
    while($row = mysqli_fetch_assoc($selectresult)) {
        $return_arr = array();
        array_push($return_arr, $row['createdDate']);
        array_push($return_arr, $row['pageName']);
        array_push($return_arr, $row['countryName']."/".$row['city']);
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

CloseCon($conn);
exit;

?>