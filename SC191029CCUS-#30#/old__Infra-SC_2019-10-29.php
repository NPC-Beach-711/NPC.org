<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">




<?php
$ip = "";
$country_name = '';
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

// function getVisIpAddr() {

//     if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
//         return $_SERVER['HTTP_CLIENT_IP'];
//     }
//     else if (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
//         return $_SERVER['HTTP_X_FORWARDED_FOR'];
//     }
//     else {
//         return $_SERVER['REMOTE_ADDR'];
//     }
// }

$ip = getUserIP();

if($ip){

$ipdat = @json_decode(file_get_contents(
    "http://www.geoplugin.net/json.gp?ip=" . $ip));

    $country_name = $ipdat->geoplugin_countryName;
    $city_name = $ipdat->geoplugin_city;
    $latitude = $ipdat->geoplugin_latitude;
    $longitude = $ipdat->geoplugin_longitude;
    $timezone = $ipdat->geoplugin_timezone;
}
//$dataJson = json_encode($data);
?>





<html xmlns="http://www.w3.org/1999/xhtml">

	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
		<meta name="generator" content="Adobe GoLive" />
		<title>U.S. Oil and Natural Gas Transportation Infrastructure Study</title>
		<meta name="author" content="Arthur Cadeaux" />

        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
        <!-- <script type="text/javascript" src="general.js"></script> -->
        <script>
            $(document).ready(function(){
	        $.ajax({ url: "save.php",
            type : "post",
            dataType: 'json',
            cache: false,
            data : { pageName:'infra_sc_2019_10_29', customType:'maindata',ip: '<?php echo $ip; ?>', user_agent: '<?php echo $_SERVER["HTTP_USER_AGENT"]; ?>', 
                languange: navigator.language, country:"<?php echo $country_name; ?>", city:"<?php echo $city_name; ?>",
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
               

                $.ajax({ url: "save.php",
                    type : "post",
                    dataType: 'json',
                    cache: false,
                    data : { customType:'pdfdata', user_detail_id:$(".setReturnId").attr('id'),access_content:link},
                    success: function(){
                       // alert("done");
                    }});

                    window.open(link, '_blank');

                //alert($(this).attr('data-name'));
                //window.
            });  
            
        
    });
    // function onClickOnPdf(fileName){
    //     //$(this).attr('href');
    //     alert("filenamne   ",fileName);

    // }
    
    //getUserDetail();
            </script>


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
	</head>

	<body>
                <table width="720" border="0" cellspacing="2" cellpadding="0">
<tr>
				<td>
				  <div align="center" class="setReturnId" id="">
		        <h2><b><font size="+2 " color="#003399">National Petroleum Council</font></b></h2>
		        <h2><font color="#003399">U.S. Oil and Natural Gas Transportation Infrastructure Study</font></h2>
<p><b><font size="+2" color="#003399">Materials for Study Committee Review<br />
  October 29, 2019</font></b>		  </p>
				  </div>
                                  <p align="left"><strong><br />
			      Draft Report Materials</strong>                                    </p>
                                  
                  <h3 align="center"><em><strong>Dynamic Delivery –</strong></em><strong><br />
                                  <em>America&rsquo;s Evolving Oil and Natural Gas Transportation Infrastructure</em></strong></h3>
                                  <p><a href="javascript:void();" name="submit1" data-name="Infra-Exec_Summary_2019-10-29.pdf" title="Executive Summary" target="new">Executive Summary</a> (including Preface) (.pdf)</p>
                                  <p><a href="javascript:void();" name="submit1" data-name="INF-Ch1_S-D_2019-10-29.pdf" title="Chapter 1" target="new">Chapter 1 – Supply and Demand</a> (.pdf)</p>
                                  <p><a href="javascript:void();" name="submit1" data-name="INF-Ch2_IRMA_2019-10-29.pdf" title="Chapter 2" target="new">Chapter 2 – Infrastructure Resiliency, Mapping, and Analysis</a> (.pdf)</p>
                                  <p><a href="javascript:void();" name="submit1" data-name="INF-Ch3_PSSLO 2019-10-29.pdf" title="Chapter 3" target="new">Chapter 3 – Permitting, Siting, and Community Engagement</a> (.pdf)</p>
                                  <p><a href="javascript:void();" name="submit1" data-name="INF-Ch4_TAD-2019-10-29.pdf" title="Chapter 4" target="new">Chapter 4 – Technology Advancement and Deployment</a> (.pdf)</p>
                                  <p><a href="javascript:void();" name="submit1" data-name="Infra-App_A_2019-10-29.pdf" title="Appendix A" target="new">Appendix A – Request Letter and Description of NPC</a> (.pdf)</p>
                                  <p><a href="javascript:void();" name="submit1" data-name="Infra-App_B_2019-10-29.pdf" title="Appendix B" target="new">Appendix B – Study Group Rosters</a> (.pdf)</p>
<p align="left">&nbsp;</p></td>
</tr>
    </table>
	</body>

</html>
