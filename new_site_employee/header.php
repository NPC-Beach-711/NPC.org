<!DOCTYPE html>

<?php 
// $ip = "";
// $country_name = '';
// $state_name = '';
// $city_name = "";
// $latitude = "";
// $longitude = "";
// $timezone = "";

// function getUserIP()
// {
//     // Get real visitor IP behind CloudFlare network
//     if (isset($_SERVER["HTTP_CF_CONNECTING_IP"])) {
//               $_SERVER['REMOTE_ADDR'] = $_SERVER["HTTP_CF_CONNECTING_IP"];
//               $_SERVER['HTTP_CLIENT_IP'] = $_SERVER["HTTP_CF_CONNECTING_IP"];
//     }
//     $client  = @$_SERVER['HTTP_CLIENT_IP'];
//     $forward = @$_SERVER['HTTP_X_FORWARDED_FOR'];
//     $remote  = $_SERVER['REMOTE_ADDR'];

//     if(filter_var($client, FILTER_VALIDATE_IP))
//     {
//         $ip = $client;
//     }
//     elseif(filter_var($forward, FILTER_VALIDATE_IP))
//     {
//         $ip = $forward;
//     }
//     else
//     {
//         $ip = $remote;
//     }

//     return $ip;
// }


// $ip = getUserIP(); 

// if($ip){

// $ipdat = @json_decode(file_get_contents( 
//     "http://www.geoplugin.net/json.gp?ip=" . $ip)); 
   
//     $country_name = $ipdat->geoplugin_countryName;
// 	$state_name = $ipdat->geoplugin_regionName;
//     $city_name = $ipdat->geoplugin_city;
//     $latitude = $ipdat->geoplugin_latitude;
//     $longitude = $ipdat->geoplugin_longitude;
//     $timezone = $ipdat->geoplugin_timezone;
// }
//$dataJson = json_encode($data);
?>

<html lang="en">
  <head>

  <meta property='og:title' content='Employment Opportunities'/>
<!-- <meta property='og:image' content='//chartingthecourse.npc.org/images/og_image_1.jpeg'/>
<meta property='og:description' content='Website'/>
<meta property='og:url' content='//chartingthecourse.npc.org'/> -->

  
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Employment Opportunities</title>

   
    <!-- Bootstrap -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" rel="stylesheet" type="text/css">
    <link href="/new_site_employee/css/ccus.css" rel="stylesheet" type="text/css">
    <link href="/new_site_employee/css/custom1.css?" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Roboto:400,700,900&display=swap" rel="stylesheet">
 <?php 
//   $useragent=$_SERVER['HTTP_USER_AGENT'];
// $isMobile="";
// if(preg_match('/(android|bb\d+|meego).+mobile|avantgo|bada\/|blackberry|blazer|compal|elaine|fennec|hiptop|iemobile|ip(hone|od)|iris|kindle|lge |maemo|midp|mmp|netfront|opera m(ob|in)i|palm( os)?|phone|p(ixi|re)\/|plucker|pocket|psp|series(4|6)0|symbian|treo|up\.(browser|link)|vodafone|wap|windows (ce|phone)|xda|xiino/i',$useragent)||preg_match('/1207|6310|6590|3gso|4thp|50[1-6]i|770s|802s|a wa|abac|ac(er|oo|s\-)|ai(ko|rn)|al(av|ca|co)|amoi|an(ex|ny|yw)|aptu|ar(ch|go)|as(te|us)|attw|au(di|\-m|r |s )|avan|be(ck|ll|nq)|bi(lb|rd)|bl(ac|az)|br(e|v)w|bumb|bw\-(n|u)|c55\/|capi|ccwa|cdm\-|cell|chtm|cldc|cmd\-|co(mp|nd)|craw|da(it|ll|ng)|dbte|dc\-s|devi|dica|dmob|do(c|p)o|ds(12|\-d)|el(49|ai)|em(l2|ul)|er(ic|k0)|esl8|ez([4-7]0|os|wa|ze)|fetc|fly(\-|_)|g1 u|g560|gene|gf\-5|g\-mo|go(\.w|od)|gr(ad|un)|haie|hcit|hd\-(m|p|t)|hei\-|hi(pt|ta)|hp( i|ip)|hs\-c|ht(c(\-| |_|a|g|p|s|t)|tp)|hu(aw|tc)|i\-(20|go|ma)|i230|iac( |\-|\/)|ibro|idea|ig01|ikom|im1k|inno|ipaq|iris|ja(t|v)a|jbro|jemu|jigs|kddi|keji|kgt( |\/)|klon|kpt |kwc\-|kyo(c|k)|le(no|xi)|lg( g|\/(k|l|u)|50|54|\-[a-w])|libw|lynx|m1\-w|m3ga|m50\/|ma(te|ui|xo)|mc(01|21|ca)|m\-cr|me(rc|ri)|mi(o8|oa|ts)|mmef|mo(01|02|bi|de|do|t(\-| |o|v)|zz)|mt(50|p1|v )|mwbp|mywa|n10[0-2]|n20[2-3]|n30(0|2)|n50(0|2|5)|n7(0(0|1)|10)|ne((c|m)\-|on|tf|wf|wg|wt)|nok(6|i)|nzph|o2im|op(ti|wv)|oran|owg1|p800|pan(a|d|t)|pdxg|pg(13|\-([1-8]|c))|phil|pire|pl(ay|uc)|pn\-2|po(ck|rt|se)|prox|psio|pt\-g|qa\-a|qc(07|12|21|32|60|\-[2-7]|i\-)|qtek|r380|r600|raks|rim9|ro(ve|zo)|s55\/|sa(ge|ma|mm|ms|ny|va)|sc(01|h\-|oo|p\-)|sdk\/|se(c(\-|0|1)|47|mc|nd|ri)|sgh\-|shar|sie(\-|m)|sk\-0|sl(45|id)|sm(al|ar|b3|it|t5)|so(ft|ny)|sp(01|h\-|v\-|v )|sy(01|mb)|t2(18|50)|t6(00|10|18)|ta(gt|lk)|tcl\-|tdg\-|tel(i|m)|tim\-|t\-mo|to(pl|sh)|ts(70|m\-|m3|m5)|tx\-9|up(\.b|g1|si)|utst|v400|v750|veri|vi(rg|te)|vk(40|5[0-3]|\-v)|vm40|voda|vulc|vx(52|53|60|61|70|80|81|83|85|98)|w3c(\-| )|webc|whit|wi(g |nc|nw)|wmlb|wonu|x700|yas\-|your|zeto|zte\-/i',substr($useragent,0,4)))
// { 
//  $isMobile="1"; 
  ?>
  
<style>
    body {
    background-size: auto !important;
    }
  </style>

  	

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
        <!-- <script type="text/javascript" src="general.js"></script> -->
        <?php 
        // if($_SERVER['REQUEST_URI']=="/" || $_SERVER['REQUEST_URI'] == "/index.php" || $_SERVER['REQUEST_URI'] == "/aboutnpc.php" || $_SERVER['REQUEST_URI'] == "/slingmodel.php" || $_SERVER['REQUEST_URI'] == "/presentations.php" || $_SERVER['REQUEST_URI'] == "/downloads.php") { 
        //     $subPageName =  "CHARTINGTHECOURSE/".str_replace("/","",$_SERVER['REQUEST_URI']);
            ?>
        <!-- <script>
            $(document).ready(function(){
	        $.ajax({ url: "save.php",
            type : "post",
            dataType: 'json',
            cache: false,
            data : { pageName:'CHARTINGTHECOURSE', subPage :"<?php echo $subPageName; ?>", customType:'maindata',ip: '<?php echo $ip; ?>', user_agent: '<?php echo $_SERVER["HTTP_USER_AGENT"]; ?>', 
                languange: navigator.language, country:"<?php echo $country_name; ?>", state:"<?php echo $state_name; ?>", city:"<?php echo $city_name; ?>",
            latitude:"<?php echo $latitude; ?>", longitude:"<?php echo $longitude; ?>",timezone:"<?php echo $timezone; ?>"},
			success: function(res){
                //var len = res.length;
                //alert(res.id);
                $(".setReturnId").attr('id',res.id);
			   //alert(" done");
            }});

            $('a[name="submit1"]').click(function(event) {
                event.preventDefault();
                event.stopPropagation();
                var link = $(this).attr('data-name')
                var linkFilter = link.replace("/files/",'');
            	if(linkFilter.indexOf("youtu.be") > -1){
               // if(linkFilter.includes("youtu.be")){
                    linkFilter = "<?php echo $subPageName; ?>"+"--"+linkFilter;
                }

                $.ajax({ url: "save.php",
                    type : "post",
                    dataType: 'json',
                    cache: false,
                    data : { customType:'pdfdata', user_detail_id:$(".setReturnId").attr('id'),access_content:linkFilter},
                    success: function(){
                       // alert("done");
                    }});

                    window.open(link, '_blank');

            });  
            
        
    });
            </script> -->
             <?php //} ?>

  </head>
  <body>
