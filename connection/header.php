<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">

<?php 
$ip = "";
$country_name = '';
$state_name = '';
$city_name = "";
$latitude = "";
$longitude = "";
$timezone = "";

function getUserIP()
{
    // Get real visitor IP behind CloudFlare network
    if (isset($_SERVER["HTTP_CF_CONNECTING_IP"])) {
              $_SERVER['REMOTE_ADDR'] = $_SERVER["HTTP_CF_CONNECTING_IP"];
              $_SERVER['HTTP_CLIENT_IP'] = $_SERVER["HTTP_CF_CONNECTING_IP"];
    }
    $client  = @$_SERVER['HTTP_CLIENT_IP'];
    $forward = @$_SERVER['HTTP_X_FORWARDED_FOR'];
    $remote  = $_SERVER['REMOTE_ADDR'];

    if(filter_var($client, FILTER_VALIDATE_IP))
    {
        $ip = $client;
    }
    elseif(filter_var($forward, FILTER_VALIDATE_IP))
    {
        $ip = $forward;
    }
    else
    {
        $ip = $remote;
    }

    return $ip;
}

$ip = getUserIP(); 

if($ip){

$ipdat = @json_decode(file_get_contents( 
    "http://www.geoplugin.net/json.gp?ip=" . $ip)); 
   
    $country_name = $ipdat->geoplugin_countryName;
    $city_name = $ipdat->geoplugin_city;
    $latitude = $ipdat->geoplugin_latitude;
    $longitude = $ipdat->geoplugin_longitude;
    $timezone = $ipdat->geoplugin_timezone;
	$state_name = $ipdat->geoplugin_regionName;

}
//$dataJson = json_encode($data);
?>

<html xmlns="http://www.w3.org/1999/xhtml">

	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
		<meta name="generator" content="Adobe GoLive" />
		<title>NPC Video Archives</title>
		<meta name="author" content="Arthur Cadeaux" />
        <style type="text/css">
        a:link {
	text-decoration: none;
}
a:visited {
	text-decoration: none;
}
a:hover {
	text-decoration: none;
}
a:active {
	text-decoration: none;
}
        </style>


<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
        <!-- <script type="text/javascript" src="general.js"></script> -->
        <?php //if($_SERVER['REQUEST_URI']=="/" || $_SERVER['REQUEST_URI'] == "/index.php" || $_SERVER['REQUEST_URI'] == "/events.php" || $_SERVER['REQUEST_URI'] == "/downloads.php") { 
            $subPageName =  str_replace("/","",$_SERVER['REQUEST_URI']);
            ?>
        <script>
            $(document).ready(function(){
	        $.ajax({ url: "connection/save.php",
            type : "post",
            dataType: 'json',
            cache: false,
            data : { pageName:'VIDEOARCHIVES', subPage :"<?php echo $subPageName; ?>",customType:'maindata',ip: '<?php echo $ip; ?>', user_agent: '<?php echo $_SERVER["HTTP_USER_AGENT"]; ?>', 
                languange: navigator.language, country:"<?php echo $country_name; ?>",state:"<?php echo $state_name; ?>", city:"<?php echo $city_name; ?>",
            latitude:"<?php echo $latitude; ?>", longitude:"<?php echo $longitude; ?>",timezone:"<?php echo $timezone; ?>"},
			success: function(res){
                //var len = res.length;
                //alert(res.id);
                $(".setReturnId").attr('id',res.id);
			   //alert(" done");
            }});
            
//             $('iframe[name="submitv"]').click(function(event) {
            
            
//                 event.preventDefault();
//                 event.stopPropagation();
//                 var link = $(this).attr('src')
//                 var linkFilter = link.replace("/files/",'');
// alert(link);
//                 if(linkFilter.includes("youtu.be")){
//                     linkFilter = "<?php echo $subPageName; ?>"+"--"+linkFilter;
//                 }

//                 $.ajax({ url: "connection/save.php",
//                     type : "post",
//                     dataType: 'json',
//                     cache: false,
//                     data : { customType:'pdfdata', user_detail_id:$(".setReturnId").attr('id'),access_content:linkFilter},
//                     success: function(){
//                        // alert("done");
//                     }});

//                     //window.open(link, '_blank');

//                 //alert($(this).attr('data-name'));
//                 //window.
//             });

            $('a[name="submitv"]').click(function(event) {
                event.preventDefault();
                event.stopPropagation();
                var link = $(this).attr('data-name')
                var linkFilter = link.replace("/files/",'');

                if(linkFilter.includes("youtu.be")){
                    linkFilter = "<?php echo $subPageName; ?>"+"--"+linkFilter;
                }

                $.ajax({ url: "connection/save.php",
                    type : "post",
                    dataType: 'json',
                    cache: false,
                    data : { customType:'pdfdata', user_detail_id:$(".setReturnId").attr('id'),access_content:linkFilter},
                    success: function(){
                       // alert("done");
                    }});

                    window.open(link, '_blank');

                //alert($(this).attr('data-name'));
                //window.
            });  
            
        
    });

            </script>
        <?php //} ?>

	</head>

	<body>

